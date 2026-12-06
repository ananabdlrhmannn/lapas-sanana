<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_disguised_files_never_keep_dangerous_extension(): void
    {
        Storage::fake('public');
        $editor = User::factory()->create(['role' => 'editor']);

        foreach (['x.html', 'x.svg', 'x.phtml', 'x.php5', 'x.js'] as $name) {
            $f = UploadedFile::fake()->createWithContent($name, "%PDF-1.4\n<script>alert(1)</script>\n%%EOF");
            $this->actingAs($editor)->post(route('admin.pages.store'), ['title' => 'Dok '.$name, 'menu_group' => 'none', 'attachment' => $f, 'is_published' => 1]);
        }
        $saved = \App\Models\Page::whereNotNull('attachment')->pluck('attachment');
        $this->assertTrue($saved->every(fn ($p) => str_ends_with($p, '.pdf')), 'Ada lampiran dengan ekstensi berbahaya: '.$saved->implode(', '));
        foreach (Storage::disk('public')->allFiles() as $path) {
            $this->assertMatchesRegularExpression('/\.pdf$/', $path);
        }

        $img = UploadedFile::fake()->createWithContent('a.html', base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7'));
        $this->postJson(route('admin.upload.image'), ['image' => $img]);
        foreach (Storage::disk('public')->allFiles() as $path) {
            $this->assertDoesNotMatchRegularExpression('/\.(html?|svg|php\d?|phtml|js)$/i', $path);
        }
    }

    public function test_slider_link_rejects_javascript(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'editor']))
            ->post(route('admin.sliders.store'), ['title' => 'X', 'link' => 'javascript:alert(1)', 'image' => UploadedFile::fake()->image('s.jpg'), 'is_active' => 1])
            ->assertSessionHasErrors('link');
    }

    public function test_csv_export_neutralises_formulas(): void
    {
        $u = User::factory()->create(['role' => 'keuangan']);
        $this->actingAs($u)->post(route('admin.koperasi.cash.store'), ['date' => now()->toDateString(), 'type' => 'masuk', 'category' => '=HYPERLINK("http://evil")', 'amount' => '1000']);
        $csv = $this->get(route('admin.koperasi.cash.export'))->streamedContent();
        $this->assertStringContainsString("'=HYPERLINK", $csv);
    }

    public function test_complaint_ticket_is_hard_to_guess_and_headers_present(): void
    {
        $c = Complaint::create(['name' => 'A', 'contact' => 'B', 'category' => 'Lainnya', 'message' => 'Pesan cukup panjang']);
        $this->assertMatchesRegularExpression('/^ADU-\d{6}-[A-Z0-9]{8}$/', $c->ticket);

        $this->get('/')->assertHeader('X-Frame-Options', 'SAMEORIGIN')->assertHeader('X-Content-Type-Options', 'nosniff');
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/admin')->assertHeader('Cache-Control', 'no-store, private');
    }

    public function test_guest_cannot_reach_any_admin_or_private_route(): void
    {
        foreach (['/admin', '/admin/news', '/admin/koperasi/kas', '/admin/bmn/aset', '/admin/kepegawaian/pegawai', '/admin/users', '/admin/migrasi-berita', '/aset/tokenpalsu'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
        $this->post('/admin/upload/image')->assertRedirect(route('login'));
    }

    public function test_upload_folder_is_protected_by_htaccess(): void
    {
        $this->assertFileExists(public_path('storage/.htaccess'));
        $this->assertStringContainsString('php_flag engine off', file_get_contents(public_path('storage/.htaccess')));
        $this->assertStringContainsString('^storage/', file_get_contents(public_path('.htaccess')));
    }
}
