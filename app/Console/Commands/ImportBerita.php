<?php

namespace App\Console\Commands;

use App\Services\Import\NewsImporter;
use Illuminate\Console\Command;

class ImportBerita extends Command
{
    protected $signature = 'berita:import
        {sumber? : Path file .sql / .sql.gz / .sqlite / .db dari website lama}
        {--connection= : Ambil langsung dari koneksi database (mis. "legacy", atur LEGACY_DB_* di .env)}
        {--table= : Nama tabel berita bila bukan "news"/"berita"}
        {--images= : Folder berisi gambar lama (mis. folder proyek lama, public/storage, atau storage/app/public)}
        {--source-label=lapas_sanana_lama : Label asal data, untuk mencegah duplikasi saat import diulang}
        {--dry-run : Simulasi saja, tidak menyimpan apa pun}
        {--skip-existing : Jangan perbarui berita yang sudah pernah diimpor}';

    protected $description = 'Migrasi berita dari website Lapas Sanana lama (dump SQL, SQLite, atau koneksi MySQL)';

    public function handle(): int
    {
        $importer = new NewsImporter(
            sourceLabel: $this->option('source-label'),
            dryRun: (bool) $this->option('dry-run'),
            overwrite: ! $this->option('skip-existing'),
        );
        $importer->setImagesDir($this->option('images'));

        try {
            if ($conn = $this->option('connection')) {
                $report = $importer->importConnection($conn, $this->option('table'));
            } elseif ($path = $this->argument('sumber')) {
                $report = $importer->importFile($path, $this->option('table'));
            } else {
                $this->error('Berikan path file database lama, atau gunakan --connection=legacy');

                return self::FAILURE;
            }
        } catch (\Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $this->newLine();
        $this->info(($report['dry_run'] ? '[SIMULASI] ' : '').'Sumber: '.$report['source']);
        $this->table(['Keterangan', 'Jumlah'], [
            ['Total baris dibaca', $report['total']],
            ['Berita baru', $report['created']],
            ['Berita diperbarui', $report['updated']],
            ['Dilewati', $report['skipped']],
            ['Gagal', $report['failed']],
            ['Gambar disalin', $report['images_copied']],
            ['Gambar sudah ada', $report['images_found']],
            ['Gambar tidak ditemukan', $report['images_missing']],
        ]);

        if ($report['preview'] && $this->output->isVerbose()) {
            $this->table(['Judul', 'Slug', 'Tanggal', 'Aksi'], array_map(fn ($r) => array_values($r), $report['preview']));
        }
        foreach (array_slice($report['missing_files'], 0, 20) as $f) {
            $this->warn('Gambar tidak ditemukan: '.$f);
        }
        foreach (array_slice($report['errors'], 0, 20) as $e) {
            $this->warn($e);
        }

        return $report['failed'] > 0 ? self::FAILURE : self::SUCCESS;
    }
}
