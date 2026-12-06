<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Services\Import\NewsImporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use ZipArchive;

/**
 * Halaman "Migrasi Berita": unggah dump database website lama (+ zip gambar)
 * lalu impor berita langsung dari dashboard, tanpa perlu akses SSH di cPanel.
 */
class ImportController extends Controller
{
    public function index()
    {
        return view('admin.import', [
            'importedCount' => News::whereNotNull('legacy_source')->count(),
            'maxUpload' => ini_get('upload_max_filesize'),
        ]);
    }

    public function run(Request $request)
    {
        $request->validate([
            'database' => 'required|file|max:204800',
            'images' => 'nullable|file|mimes:zip|max:512000',
            'table' => 'nullable|string|max:64|regex:/^\w+$/',
        ], [], ['database' => 'file database', 'images' => 'zip gambar']);

        @set_time_limit(600);
        $work = storage_path('app/private/import/'.Str::uuid());
        File::ensureDirectoryExists($work);

        try {
            $db = $request->file('database');
            $ext = strtolower($db->getClientOriginalExtension());
            if (! in_array($ext, ['sql', 'gz', 'sqlite', 'sqlite3', 'db', 'zip'], true)) {
                return back()->withErrors(['database' => 'Format harus .sql, .sql.gz, .sqlite, .db, atau .zip']);
            }

            $dbName = $ext === 'gz' ? 'dump.sql.gz' : 'database.'.$ext;
            $db->move($work, $dbName);
            $dbPath = $work.'/'.$dbName;
            $imagesDir = null;

            if ($ext === 'zip') {
                $extracted = $work.'/db';
                $this->unzip($dbPath, $extracted);
                $dbPath = $this->findDatabaseFile($extracted)
                    ?? throw new \RuntimeException('Tidak ada file .sql / .sqlite di dalam zip.');
                $imagesDir = $extracted; // zip boleh sekaligus berisi folder gambar
            }

            if ($request->hasFile('images')) {
                $imagesDir = $work.'/images';
                $this->unzip($request->file('images')->getRealPath(), $imagesDir);
            }

            $importer = new NewsImporter(dryRun: $request->boolean('dry_run'), overwrite: ! $request->boolean('skip_existing'));
            $importer->setImagesDir($imagesDir);
            $report = $importer->importFile($dbPath, $request->table ?: null);
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['database' => 'Import gagal: '.$e->getMessage()]);
        } finally {
            File::deleteDirectory($work);
        }

        return back()->with('report', $report)->with(
            'success',
            $report['dry_run'] ? 'Simulasi selesai. Periksa hasilnya, lalu jalankan import sungguhan.' : 'Import berita selesai.'
        );
    }

    private function unzip(string $zipPath, string $to): void
    {
        $zip = new ZipArchive;
        if ($zip->open($zipPath) !== true) {
            throw new \RuntimeException('File zip tidak dapat dibuka.');
        }
        File::ensureDirectoryExists($to);
        // Ekstrak hanya file yang aman (database & gambar), cegah path traversal.
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            if (str_contains($name, '..') || str_starts_with($name, '/') || str_ends_with($name, '/')) {
                continue;
            }
            if (preg_match('#(^|/)(vendor|node_modules)/#', $name) || ! preg_match('/\.(sql|gz|sqlite3?|db|jpe?g|png|gif|webp)$/i', $name)) {
                continue;
            }
            $target = $to.'/'.$name;
            File::ensureDirectoryExists(dirname($target));
            copy('zip://'.$zipPath.'#'.$name, $target);
        }
        $zip->close();
    }

    private function findDatabaseFile(string $dir): ?string
    {
        $found = collect(File::allFiles($dir))->map->getPathname();

        return $found->first(fn ($p) => preg_match('/\.sql(\.gz)?$/i', $p))
            ?? $found->first(fn ($p) => preg_match('/\.(sqlite3?|db)$/i', $p));
    }
}
