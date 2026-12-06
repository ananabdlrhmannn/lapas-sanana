<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\News;
use App\Models\User;
use App\Support\HtmlSanitizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_render(): void
    {
        $cat = Category::first();
        $news = News::create(['title' => 'Berita Uji', 'slug' => 'berita-uji', 'content' => '<p>Isi</p>', 'category_id' => $cat->id, 'is_published' => true, 'published_at' => now()->subDay()]);
        News::create(['title' => 'Draf Rahasia', 'slug' => 'draf-rahasia', 'content' => 'x', 'is_published' => false, 'published_at' => now()]);

        $this->get('/')->assertOk()->assertSee('Portal Layanan')->assertSee('Berita Uji')->assertDontSee('Draf Rahasia');
        $this->get('/berita')->assertOk()->assertSee('Berita Uji');
        $this->get('/berita?kategori='.$cat->slug)->assertOk()->assertSee('Berita Uji');
        $this->get('/berita?q=Uji')->assertOk()->assertSee('Berita Uji');
        $this->get('/berita/berita-uji')->assertOk()->assertSee('Isi');
        $this->get('/berita/draf-rahasia')->assertNotFound();
        foreach (['/galeri', '/kontak', '/struktur-organisasi', '/pengaduan', '/pengaduan/status', '/kunjungan', '/halaman/dipa', '/login'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->assertSame(1, $news->fresh()->views);
    }

    public function test_complaint_and_visit_submission(): void
    {
        $this->post('/pengaduan', ['name' => 'Budi', 'contact' => '0812', 'category' => 'Lainnya', 'message' => 'Pelayanan sangat baik sekali.'])
            ->assertRedirect('/pengaduan')->assertSessionHas('success');
        $c = Complaint::first();
        $this->get('/pengaduan/status?tiket='.$c->ticket)->assertSee($c->ticket);

        $this->post('/kunjungan', ['visitor_name' => 'Ani', 'nik' => '8201010101010001', 'phone' => '081234567890', 'prisoner_name' => 'Fulan', 'relationship' => 'Istri', 'visit_date' => now()->addDay()->toDateString()])
            ->assertRedirect('/kunjungan')->assertSessionHasNoErrors();
        $this->assertDatabaseCount('visits', 1);
    }

    public function test_admin_login_and_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'password' => 'Rahasia123']);
        $this->post('/login', ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => $user->email, 'password' => 'Rahasia123'])->assertRedirect(route('admin.dashboard'));
        foreach (['admin.dashboard', 'admin.news.index', 'admin.news.create', 'admin.categories.index', 'admin.sliders.index', 'admin.sliders.create', 'admin.galleries.index', 'admin.videos.index', 'admin.pages.index', 'admin.pages.create', 'admin.officials.index', 'admin.officials.create', 'admin.complaints.index', 'admin.visits.index', 'admin.users.index', 'admin.users.create', 'admin.settings', 'admin.import', 'admin.profile'] as $r) {
            $this->get(route($r))->assertOk();
        }
    }

    public function test_inactive_user_cannot_login_and_roles_are_enforced(): void
    {
        $inactive = User::factory()->create(['is_active' => false, 'password' => 'Rahasia123']);
        $this->post('/login', ['email' => $inactive->email, 'password' => 'Rahasia123'])->assertSessionHasErrors();

        $layanan = User::factory()->create(['role' => 'layanan']);
        $this->actingAs($layanan)->get(route('admin.complaints.index'))->assertOk();
        $this->actingAs($layanan)->get(route('admin.news.index'))->assertForbidden();
        $this->actingAs($layanan)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_editor_creates_news_with_image(): void
    {
        Storage::fake('public');
        $editor = User::factory()->create(['role' => 'editor']);
        $this->actingAs($editor)->post(route('admin.news.store'), [
            'title' => 'Kegiatan Pramuka WBP',
            'content' => '<p>Isi <a href="javascript:alert(1)">x</a></p>',
            'new_category' => 'Pramuka',
            'is_published' => 1,
            'thumbnail' => UploadedFile::fake()->image('foto.jpg', 2400, 1600),
        ])->assertRedirect(route('admin.news.index'));

        $n = News::first();
        $this->assertSame('kegiatan-pramuka-wbp', $n->slug);
        $this->assertSame('Pramuka', $n->category->name);
        Storage::disk('public')->assertExists($n->thumbnail);
        $this->assertStringNotContainsString('javascript:', $n->safe_content);
    }

    public function test_officials_crud_and_public_chart(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $this->actingAs($editor)->post(route('admin.officials.store'), [
            'name' => 'Ahmad Fulan, S.H.', 'position' => 'Kepala Lembaga Pemasyarakatan',
            'nip' => '19780101 200501 1 001', 'level' => 1, 'is_active' => 1,
        ])->assertRedirect(route('admin.officials.index'))->assertSessionHasNoErrors();

        $o = \App\Models\Official::first();
        $this->assertSame('197801012005011001', $o->nip);
        $this->get('/struktur-organisasi')->assertOk()->assertSee('Ahmad Fulan, S.H.')->assertSee('19780101 200501 1 001');
        $this->get('/')->assertSee('Struktur Organisasi')->assertDontSee('Unit Kerja');

        $this->actingAs($editor)->post(route('admin.officials.store'), ['name' => 'B', 'position' => 'X', 'nip' => '123', 'level' => 2])
            ->assertSessionHasErrors('nip');

        $this->actingAs($editor)->put(route('admin.officials.update', $o), ['name' => 'Ahmad Fulan, S.H., M.H.', 'position' => 'Kepala Lembaga Pemasyarakatan', 'nip' => '197801012005011001', 'level' => 1])
            ->assertSessionHasNoErrors();
        $this->get('/struktur-organisasi')->assertDontSee('M.H.'); // disembunyikan (is_active tidak dicentang)

        $this->actingAs($editor)->delete(route('admin.officials.destroy', $o))->assertRedirect();
        $this->assertDatabaseCount('officials', 0);
    }

    public function test_sanitizer(): void
    {
        $out = HtmlSanitizer::clean('<p onclick="x()">Hai</p><iframe src="https://evil.com"></iframe><iframe src="https://www.youtube.com/embed/abc"></iframe><img src="x" onerror="alert(1)">');
        $this->assertStringNotContainsString('onclick', $out);
        $this->assertStringNotContainsString('evil.com', $out);
        $this->assertStringContainsString('youtube.com/embed/abc', $out);
        $this->assertStringNotContainsString('onerror', $out);
        $this->assertSame("<p>Baris 1<br />\nBaris 2</p>", HtmlSanitizer::clean("Baris 1\nBaris 2"));
    }
}
