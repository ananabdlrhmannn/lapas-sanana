<?php

namespace App\Services\Import;

use App\Models\Category;
use App\Models\News;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PDO;
use RuntimeException;

/**
 * Migrasi berita dari website Lapas Sanana lama ke website baru.
 *
 * Sumber yang didukung:
 *   - file dump .sql / .sql.gz (export phpMyAdmin / mysqldump)
 *   - file database SQLite (.sqlite / .db)
 *   - koneksi database Laravel (mis. "legacy" -> MySQL website lama)
 *
 * Aman dijalankan berulang: berita yang sudah pernah diimpor akan diperbarui,
 * bukan digandakan. Slug lama dipertahankan sehingga URL /berita/{slug} tetap sama.
 */
class NewsImporter
{
    /** Alias nama kolom yang umum dipakai pada tabel berita. */
    private const ALIASES = [
        'id' => ['id', 'news_id', 'id_berita', 'berita_id', 'post_id'],
        'title' => ['title', 'judul', 'judul_berita', 'post_title', 'nama', 'name'],
        'slug' => ['slug', 'judul_seo', 'seo', 'permalink', 'post_name'],
        'content' => ['content', 'isi', 'isi_berita', 'body', 'konten', 'post_content', 'deskripsi', 'description', 'text'],
        'excerpt' => ['excerpt', 'ringkasan', 'summary', 'intro', 'post_excerpt', 'kutipan'],
        'thumbnail' => ['thumbnail', 'image', 'gambar', 'foto', 'cover', 'featured_image', 'picture', 'img', 'thumb'],
        'category' => ['category', 'kategori', 'category_name', 'nama_kategori'],
        'category_id' => ['category_id', 'kategori_id', 'id_kategori'],
        'published_at' => ['published_at', 'tanggal', 'tgl', 'tanggal_publish', 'tgl_posting', 'date', 'post_date', 'publish_date'],
        'is_published' => ['is_published', 'status', 'published', 'publish', 'aktif', 'is_active', 'post_status'],
        'views' => ['views', 'dibaca', 'hits', 'view_count', 'viewed'],
        'created_at' => ['created_at'],
        'updated_at' => ['updated_at', 'modified_at'],
    ];

    private const TABLE_CANDIDATES = ['news', 'berita', 'posts', 'artikel', 'articles', 'tbl_berita'];

    private array $imageIndex = [];

    private ?string $imagesDir = null;

    public array $report = [];

    public function __construct(
        private string $sourceLabel = 'lapas_sanana_lama',
        private bool $dryRun = false,
        private bool $overwrite = true,
    ) {
        $this->resetReport();
    }

    public function setImagesDir(?string $dir): static
    {
        $this->imagesDir = $dir && is_dir($dir) ? rtrim($dir, '/') : null;
        $this->imageIndex = [];
        if ($this->imagesDir) {
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($this->imagesDir, \FilesystemIterator::SKIP_DOTS));
            foreach ($it as $file) {
                $p = $file->getPathname();
                if (preg_match('#/(vendor|node_modules|\.git)/#', $p)) {
                    continue;
                }
                if (preg_match('/\.(jpe?g|png|gif|webp|bmp|svg)$/i', $p)) {
                    $this->imageIndex[strtolower($file->getFilename())][] = $p;
                }
            }
        }

        return $this;
    }

    // ------------------------------------------------------------------ sumber

    public function importFile(string $path, ?string $table = null): array
    {
        $lower = strtolower($path);
        if (str_ends_with($lower, '.sql') || str_ends_with($lower, '.sql.gz') || str_ends_with($lower, '.txt')) {
            return $this->importSqlDump($path, $table);
        }
        if (preg_match('/\.(sqlite3?|db)$/', $lower) || $this->isSqliteFile($path)) {
            return $this->importSqlite($path, $table);
        }
        throw new RuntimeException('Format file tidak dikenali. Gunakan .sql, .sql.gz, .sqlite atau .db');
    }

    public function importSqlDump(string $path, ?string $table = null): array
    {
        $reader = new SqlDumpReader($path);
        $table = $table ?: $this->guessTable($reader->tables());
        $categories = [];
        foreach (['categories', 'kategori', 'news_categories'] as $catTable) {
            if ($reader->hasTable($catTable)) {
                foreach ($reader->rows($catTable) as $row) {
                    $id = $row['id'] ?? $row['id_kategori'] ?? null;
                    $name = $row['name'] ?? $row['nama'] ?? $row['nama_kategori'] ?? $row['kategori'] ?? null;
                    if ($id !== null && $name) {
                        $categories[$id] = $name;
                    }
                }
            }
        }

        return $this->importRows($reader->rows($table), $categories, "dump:{$table}");
    }

    public function importSqlite(string $path, ?string $table = null): array
    {
        $pdo = new PDO('sqlite:'.$path);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(PDO::FETCH_COLUMN);

        return $this->importFromPdo($pdo, $tables, $table, 'sqlite');
    }

    public function importConnection(string $connection, ?string $table = null): array
    {
        $pdo = DB::connection($connection)->getPdo();
        $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        $tables = match ($driver) {
            'mysql', 'mariadb' => $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN),
            'sqlite' => $pdo->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(PDO::FETCH_COLUMN),
            'pgsql' => $pdo->query("SELECT tablename FROM pg_tables WHERE schemaname='public'")->fetchAll(PDO::FETCH_COLUMN),
            default => throw new RuntimeException("Driver {$driver} belum didukung."),
        };

        return $this->importFromPdo($pdo, $tables, $table, $connection);
    }

    private function importFromPdo(PDO $pdo, array $tables, ?string $table, string $label): array
    {
        $table = $table ?: $this->guessTable($tables);
        $q = fn (string $t) => $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql' ? "`{$t}`" : "\"{$t}\"";
        $categories = [];
        foreach (['categories', 'kategori', 'news_categories'] as $catTable) {
            if (in_array($catTable, $tables, true)) {
                foreach ($pdo->query('SELECT * FROM '.$q($catTable))->fetchAll(PDO::FETCH_ASSOC) as $row) {
                    $id = $row['id'] ?? $row['id_kategori'] ?? null;
                    $name = $row['name'] ?? $row['nama'] ?? $row['nama_kategori'] ?? null;
                    if ($id !== null && $name) {
                        $categories[$id] = $name;
                    }
                }
            }
        }
        $stmt = $pdo->query('SELECT * FROM '.$q($table));
        $rows = (function () use ($stmt) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                yield $row;
            }
        })();

        return $this->importRows($rows, $categories, "{$label}:{$table}");
    }

    // ------------------------------------------------------------------ inti

    public function importRows(iterable $rows, array $categoryMap = [], string $from = 'array'): array
    {
        $this->resetReport();
        $this->report['source'] = $from;

        foreach ($rows as $i => $raw) {
            $this->report['total']++;
            try {
                $this->importOne($this->normalize((array) $raw, $categoryMap));
            } catch (\Throwable $e) {
                $this->report['failed']++;
                $this->report['errors'][] = 'Baris #'.($i + 1).': '.$e->getMessage();
            }
        }

        return $this->report;
    }

    private function normalize(array $raw, array $categoryMap): array
    {
        $lower = array_change_key_case($raw, CASE_LOWER);
        $get = function (string $field) use ($lower) {
            foreach (self::ALIASES[$field] as $alias) {
                if (array_key_exists($alias, $lower) && $lower[$alias] !== '' && $lower[$alias] !== null) {
                    return $lower[$alias];
                }
            }

            return null;
        };

        $category = $get('category');
        if (! $category && ($cid = $get('category_id')) !== null) {
            $category = $categoryMap[$cid] ?? null;
        }

        $published = $get('is_published');
        $isPublished = match (true) {
            $published === null => true,
            is_numeric($published) => (int) $published > 0,
            default => in_array(strtolower((string) $published), ['publish', 'published', 'aktif', 'active', 'y', 'ya', 'yes', 'true', 'tampil'], true),
        };

        $date = $this->parseDate($get('published_at')) ?? $this->parseDate($get('created_at'));

        return [
            'legacy_id' => is_numeric($get('id')) ? (int) $get('id') : null,
            'title' => trim(html_entity_decode((string) $get('title'), ENT_QUOTES | ENT_HTML5, 'UTF-8')),
            'slug' => $get('slug') ? Str::slug((string) $get('slug')) : null,
            'content' => (string) ($get('content') ?? ''),
            'excerpt' => $get('excerpt'),
            'thumbnail' => $get('thumbnail'),
            'category' => $category,
            'is_published' => $isPublished,
            'published_at' => $date,
            'views' => (int) ($get('views') ?? 0),
            'created_at' => $this->parseDate($get('created_at')) ?? $date,
            'updated_at' => $this->parseDate($get('updated_at')) ?? $this->parseDate($get('created_at')) ?? $date,
        ];
    }

    private function importOne(array $d): void
    {
        if ($d['title'] === '') {
            $this->report['skipped']++;
            $this->report['errors'][] = 'Dilewati: berita tanpa judul (id lama '.($d['legacy_id'] ?? '-').').';

            return;
        }

        $existing = null;
        if ($d['legacy_id'] !== null) {
            $existing = News::where('legacy_source', $this->sourceLabel)->where('legacy_id', $d['legacy_id'])->first();
        }
        if (! $existing && $d['slug']) {
            $existing = News::where('slug', $d['slug'])->first();
        }

        if ($existing && ! $this->overwrite) {
            $this->report['skipped']++;

            return;
        }

        $slug = $d['slug'] ?: Str::slug($d['title']);
        if (! $existing || $existing->slug !== $slug) {
            $slug = News::uniqueSlug($slug, $existing?->id);
        }

        $thumbnail = $this->resolveImage($d['thumbnail'], 'news');
        $content = $this->localizeContentImages($d['content']);

        $attributes = [
            'title' => Str::limit($d['title'], 250, ''),
            'slug' => $slug,
            'category_id' => $this->dryRun ? null : Category::findOrCreateByName($d['category'])?->id,
            'thumbnail' => $thumbnail,
            'excerpt' => $d['excerpt'],
            'content' => $content !== '' ? $content : '<p></p>',
            'is_published' => $d['is_published'],
            'published_at' => $d['published_at'] ?? now(),
            'views' => $d['views'],
            'legacy_source' => $this->sourceLabel,
            'legacy_id' => $d['legacy_id'],
        ];

        if ($this->dryRun) {
            $existing ? $this->report['updated']++ : $this->report['created']++;
            $this->report['preview'][] = ['title' => $attributes['title'], 'slug' => $slug, 'tanggal' => optional($attributes['published_at'])->format('Y-m-d'), 'aksi' => $existing ? 'perbarui' : 'baru'];

            return;
        }

        if ($existing) {
            $existing->fill($attributes);
            $existing->timestamps = false;
            $existing->save();
            $this->report['updated']++;
        } else {
            $news = new News($attributes);
            $news->timestamps = false;
            $news->created_at = $d['created_at'] ?? now();
            $news->updated_at = $d['updated_at'] ?? now();
            $news->save();
            $this->report['created']++;
        }
    }

    // ------------------------------------------------------------------ gambar

    /** Kembalikan path relatif di disk public (mis. "news/abc.jpg"), salin file bila ditemukan. */
    private function resolveImage(?string $value, string $defaultFolder): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        $original = $value;

        // URL penuh: ambil path-nya bila mengarah ke /storage/...
        if (preg_match('#^https?://#i', $value)) {
            $path = parse_url($value, PHP_URL_PATH) ?? '';
            if (! str_contains($path, '/storage/') && ! str_contains($path, '/uploads/')) {
                return $value; // gambar eksternal, biarkan apa adanya
            }
            $value = $path;
        }

        $relative = ltrim($value, '/');
        $relative = preg_replace('#^(public/)?(storage/)?(app/public/)?#', '', $relative);

        // Keamanan: hanya path gambar biasa yang boleh ditulis ke folder publik.
        if (str_contains($relative, '..') || ! preg_match('/\.(jpe?g|png|gif|webp)$/i', $relative)) {
            $this->report['images_missing']++;
            $this->report['missing_files'][] = $original.' (bukan file gambar, dilewati)';

            return null;
        }
        if (! str_contains($relative, '/')) {
            $relative = $defaultFolder.'/'.$relative;
        }

        $disk = Storage::disk('public');
        if ($disk->exists($relative)) {
            $this->report['images_found']++;

            return $relative;
        }

        $source = $this->findImageFile($relative);
        if ($source) {
            if (! $this->dryRun) {
                $disk->put($relative, file_get_contents($source));
            }
            $this->report['images_copied']++;

            return $relative;
        }

        $this->report['images_missing']++;
        $this->report['missing_files'][] = $original;

        return $relative;
    }

    private function findImageFile(string $relative): ?string
    {
        if (! $this->imagesDir) {
            return null;
        }
        foreach ([$relative, 'storage/app/public/'.$relative, 'public/storage/'.$relative, 'storage/'.$relative, 'public/'.$relative] as $candidate) {
            if (is_file($this->imagesDir.'/'.$candidate)) {
                return $this->imagesDir.'/'.$candidate;
            }
        }
        $matches = $this->imageIndex[strtolower(basename($relative))] ?? [];

        return $matches[0] ?? null;
    }

    private function localizeContentImages(string $html): string
    {
        if ($html === '' || ! str_contains($html, 'storage/')) {
            return $html;
        }

        return preg_replace_callback('#(src=["\'])([^"\']*?/?storage/[^"\']+)(["\'])#i', function ($m) {
            $path = $this->resolveImage($m[2], 'news');

            return $m[1].(preg_match('#^https?://#', $path) ? $path : '/storage/'.$path).$m[3];
        }, $html);
    }

    // ------------------------------------------------------------------ util

    private function guessTable(array $tables): string
    {
        $lower = array_map('strtolower', $tables);
        foreach (self::TABLE_CANDIDATES as $candidate) {
            $idx = array_search($candidate, $lower, true);
            if ($idx !== false) {
                return $tables[$idx];
            }
        }
        throw new RuntimeException('Tabel berita tidak ditemukan. Tabel yang tersedia: '.implode(', ', $tables).'. Gunakan opsi --table=nama_tabel.');
    }

    private function parseDate(mixed $value): ?Carbon
    {
        if ($value === null || $value === '' || str_starts_with((string) $value, '0000-00-00')) {
            return null;
        }
        try {
            return is_numeric($value) && (int) $value > 100000000
                ? Carbon::createFromTimestamp((int) $value)
                : Carbon::parse((string) $value);
        } catch (\Throwable) {
            return null;
        }
    }

    private function isSqliteFile(string $path): bool
    {
        $h = @fopen($path, 'rb');
        $head = $h ? fread($h, 16) : '';
        $h && fclose($h);

        return $head === "SQLite format 3\0";
    }

    private function resetReport(): void
    {
        $this->report = [
            'source' => null, 'dry_run' => $this->dryRun, 'total' => 0, 'created' => 0, 'updated' => 0,
            'skipped' => 0, 'failed' => 0, 'images_copied' => 0, 'images_found' => 0, 'images_missing' => 0,
            'missing_files' => [], 'errors' => [], 'preview' => [],
        ];
    }
}
