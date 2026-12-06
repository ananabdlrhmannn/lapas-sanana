<?php

namespace App\Services\Import;

use RuntimeException;

/**
 * Membaca baris data dari file dump MySQL/MariaDB (.sql) hasil export phpMyAdmin
 * atau mysqldump, tanpa perlu server MySQL. Mendukung:
 *  - INSERT INTO `tabel` (`kolom`, ...) VALUES (...), (...);
 *  - INSERT INTO `tabel` VALUES (...);  (urutan kolom diambil dari CREATE TABLE)
 *  - string dengan escape backslash maupun '' (dua kutip), NULL, angka, 0x... hex.
 */
class SqlDumpReader
{
    private string $sql;

    public function __construct(string $path)
    {
        if (! is_file($path)) {
            throw new RuntimeException("File dump tidak ditemukan: {$path}");
        }
        $sql = file_get_contents($path);
        if (str_starts_with($sql, "\x1f\x8b")) {
            $sql = gzdecode($sql) ?: throw new RuntimeException('File .sql.gz tidak dapat dibuka.');
        }
        // Hapus BOM UTF-8.
        $this->sql = preg_replace('/^\xEF\xBB\xBF/', '', $sql);
    }

    /** Daftar nama tabel yang punya CREATE TABLE atau INSERT di dump. */
    public function tables(): array
    {
        preg_match_all('/(?:CREATE\s+TABLE(?:\s+IF\s+NOT\s+EXISTS)?|INSERT\s+(?:IGNORE\s+)?INTO)\s+(?:`?\w+`?\.)?`?(\w+)`?/i', $this->sql, $m);

        return array_values(array_unique($m[1]));
    }

    public function hasTable(string $table): bool
    {
        return in_array(strtolower($table), array_map('strtolower', $this->tables()), true);
    }

    public function columns(string $table): array
    {
        $pattern = '/CREATE\s+TABLE(?:\s+IF\s+NOT\s+EXISTS)?\s+(?:`?\w+`?\.)?`?'.preg_quote($table, '/').'`?\s*\((.*?)\)\s*(?:ENGINE|TYPE|DEFAULT\s+CHARSET|CHARSET|COLLATE|;)/is';
        if (! preg_match($pattern, $this->sql, $m)) {
            return [];
        }
        $cols = [];
        foreach (preg_split('/,\s*\n/', $m[1]) as $line) {
            $line = trim($line);
            if (preg_match('/^`([^`]+)`/', $line, $c) || preg_match('/^"([^"]+)"/', $line, $c)) {
                $cols[] = $c[1];
            } elseif (preg_match('/^(\w+)\s+\w+/i', $line, $c) && ! preg_match('/^(PRIMARY|UNIQUE|KEY|INDEX|CONSTRAINT|FOREIGN|FULLTEXT|CHECK)\b/i', $line)) {
                $cols[] = $c[1];
            }
        }

        return $cols;
    }

    /** @return \Generator<array<string, mixed>> */
    public function rows(string $table): \Generator
    {
        $defaultColumns = $this->columns($table);
        $pattern = '/INSERT\s+(?:IGNORE\s+)?INTO\s+(?:`?\w+`?\.)?`?'.preg_quote($table, '/').'`?\s*(\(([^)]*)\))?\s*VALUES\s*/i';
        $offset = 0;

        while (preg_match($pattern, $this->sql, $m, PREG_OFFSET_CAPTURE, $offset)) {
            $columns = $defaultColumns;
            if (! empty($m[2][0])) {
                $columns = array_map(fn ($c) => trim($c, " `\"\t\r\n"), explode(',', $m[2][0]));
            }
            $pos = $m[0][1] + strlen($m[0][0]);
            [$tuples, $pos] = $this->parseTuples($pos);
            foreach ($tuples as $values) {
                if ($columns && count($columns) === count($values)) {
                    yield array_combine($columns, $values);
                } else {
                    // Kolom tidak diketahui: kembalikan indeks numerik.
                    yield $values;
                }
            }
            $offset = $pos;
        }
    }

    /** Parse "(..),(..);" mulai dari posisi $pos. */
    private function parseTuples(int $pos): array
    {
        $sql = $this->sql;
        $len = strlen($sql);
        $tuples = [];

        while ($pos < $len) {
            $ch = $sql[$pos];
            if ($ch === ';') {
                $pos++;
                break;
            }
            if ($ch !== '(') {
                $pos++;

                continue;
            }
            $pos++;
            $values = [];
            while ($pos < $len) {
                // lewati spasi
                while ($pos < $len && ctype_space($sql[$pos])) {
                    $pos++;
                }
                $ch = $sql[$pos];
                if ($ch === "'" || $ch === '"') {
                    $quote = $ch;
                    $pos++;
                    $buf = '';
                    while ($pos < $len) {
                        $c = $sql[$pos];
                        if ($c === '\\' && $pos + 1 < $len) {
                            $n = $sql[$pos + 1];
                            $buf .= match ($n) {
                                'n' => "\n", 'r' => "\r", 't' => "\t", '0' => "\0", 'Z' => "\x1a",
                                default => $n,
                            };
                            $pos += 2;

                            continue;
                        }
                        if ($c === $quote) {
                            if ($pos + 1 < $len && $sql[$pos + 1] === $quote) {
                                $buf .= $quote;
                                $pos += 2;

                                continue;
                            }
                            $pos++;
                            break;
                        }
                        $buf .= $c;
                        $pos++;
                    }
                    $values[] = $buf;
                } else {
                    $start = $pos;
                    while ($pos < $len && $sql[$pos] !== ',' && $sql[$pos] !== ')') {
                        $pos++;
                    }
                    $raw = trim(substr($sql, $start, $pos - $start));
                    $values[] = match (true) {
                        strcasecmp($raw, 'NULL') === 0 => null,
                        (bool) preg_match('/^0x([0-9a-f]+)$/i', $raw, $hx) => hex2bin($hx[1]),
                        (bool) preg_match('/^_binary\s*\'/i', $raw) => $raw,
                        default => is_numeric($raw) ? $raw + 0 : $raw,
                    };
                }
                while ($pos < $len && ctype_space($sql[$pos])) {
                    $pos++;
                }
                if ($pos < $len && $sql[$pos] === ',') {
                    $pos++;

                    continue;
                }
                if ($pos < $len && $sql[$pos] === ')') {
                    $pos++;
                    break;
                }
            }
            $tuples[] = $values;
        }

        return [$tuples, $pos];
    }
}
