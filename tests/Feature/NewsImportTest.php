<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\News;
use App\Models\User;
use App\Services\Import\NewsImporter;
use App\Services\Import\SqlDumpReader;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NewsImportTest extends TestCase
{
    use RefreshDatabase;

    private function fixture(string $name): string
    {
        return base_path('tests/fixtures/'.$name);
    }

    public function test_reader_parses_phpmyadmin_dump_with_tricky_strings(): void
    {
        $rows = iterator_to_array((new SqlDumpReader($this->fixture('phpmyadmin-export.sql')))->rows('news'), false);

        $this->assertCount(3, $rows);
        $this->assertSame('Sertijab Kalapas Sanana; Estafet Kepemimpinan Berjalan Lancar', $rows[0]['title']);
        $this->assertStringContainsString('"Kita jaga integritas" (it\'s ok); titik koma', $rows[0]['content']);
        $this->assertStringContainsString("\r\n", $rows[0]['content']);
        $this->assertNull($rows[2]['published_at']);
    }

    public function test_import_phpmyadmin_dump_keeps_slugs_dates_and_copies_images(): void
    {
        Storage::fake('public');
        $importer = (new NewsImporter)->setImagesDir($this->fixture('legacy-images'));
        $report = $importer->importFile($this->fixture('phpmyadmin-export.sql'));

        $this->assertSame(3, $report['created']);
        $this->assertSame(0, $report['failed']);
        $this->assertSame(1, $report['images_missing']); // news/tidak-ada.jpg

        $n = News::where('legacy_id', 3)->first();
        $this->assertSame('sertijab-kalapas-sanana-1774708411', $n->slug);
        $this->assertSame('2026-05-02', $n->published_at->toDateString());
        $this->assertSame('2026-05-02 08:00:00', $n->created_at->toDateTimeString());
        $this->assertSame('Kegiatan', $n->category->name);
        $this->assertSame('news/foto-sertijab.jpg', $n->thumbnail);
        Storage::disk('public')->assertExists('news/foto-sertijab.jpg');
        Storage::disk('public')->assertExists('news/isi-1.jpg'); // gambar di dalam isi berita

        // Kategori "pembinaan" & "Kegiatan" tidak dobel karena huruf besar/kecil.
        $this->assertSame(2, Category::count());
        $this->assertFalse(News::where('legacy_id', 5)->first()->is_published);

        // Script berbahaya dibuang saat ditampilkan.
        $this->assertStringNotContainsString('<script', $n->safe_content);

        // Import ulang tidak menggandakan data.
        $again = (new NewsImporter)->setImagesDir($this->fixture('legacy-images'))->importFile($this->fixture('phpmyadmin-export.sql'));
        $this->assertSame(3, $again['updated']);
        $this->assertSame(3, News::count());
    }

    public function test_import_mysqldump_with_indonesian_columns_and_category_table(): void
    {
        Storage::fake('public');
        $report = (new NewsImporter)->setImagesDir($this->fixture('legacy-images'))->importFile($this->fixture('mysqldump-berita.sql'));

        $this->assertSame(2, $report['created']);
        $a = News::where('slug', 'layanan-kunjungan-online-dibuka')->first();
        $this->assertSame('Pelayanan', $a->category->name);
        $this->assertSame(123, $a->views);
        $this->assertTrue($a->is_published);
        $this->assertSame('news/foto-sertijab.jpg', $a->thumbnail);
        $this->assertFalse(News::where('slug', 'bakti-sosial')->first()->is_published);
    }

    public function test_dry_run_saves_nothing(): void
    {
        Storage::fake('public');
        $report = (new NewsImporter(dryRun: true))->importFile($this->fixture('phpmyadmin-export.sql'));

        $this->assertSame(3, $report['created']);
        $this->assertSame(0, News::count());
        $this->assertCount(3, $report['preview']);
    }

    public function test_artisan_command(): void
    {
        Storage::fake('public');
        $this->artisan('berita:import', ['sumber' => $this->fixture('mysqldump-berita.sql')])->assertSuccessful();
        $this->assertSame(2, News::count());
    }

    public function test_admin_can_import_from_dashboard(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $file = UploadedFile::fake()->createWithContent('lapas_sanana.sql', file_get_contents($this->fixture('phpmyadmin-export.sql')));

        $this->actingAs($admin)->post(route('admin.import.run'), ['database' => $file])
            ->assertRedirect()->assertSessionHas('report');

        $this->assertSame(3, News::count());
        $this->get('/berita/sertijab-kalapas-sanana-1774708411')->assertOk()->assertSee('Estafet Kepemimpinan');
    }

    public function test_editor_cannot_access_import(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $this->actingAs($editor)->get(route('admin.import'))->assertForbidden();
    }
}
