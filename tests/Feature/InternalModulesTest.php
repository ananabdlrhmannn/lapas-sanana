<?php

namespace Tests\Feature;

use App\Models\Bmn\Asset;
use App\Models\Kepegawaian\Employee;
use App\Models\Koperasi\Cash;
use App\Models\Koperasi\Loan;
use App\Models\Koperasi\Member;
use App\Models\Koperasi\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InternalModulesTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    public function test_roles_are_separated(): void
    {
        $map = [
            'keuangan' => 'admin.koperasi.cash.index',
            'bmn' => 'admin.bmn.assets.index',
            'kepegawaian' => 'admin.kepegawaian.employees.index',
            'editor' => 'admin.news.index',
            'layanan' => 'admin.complaints.index',
        ];
        foreach ($map as $role => $own) {
            $u = $this->user($role);
            $this->actingAs($u)->get(route('admin.dashboard'))->assertOk();
            foreach ($map as $otherRole => $route) {
                $this->actingAs($u)->get(route($route))->assertStatus($otherRole === $role ? 200 : 403);
            }
            $this->actingAs($u)->get(route('admin.users.index'))->assertForbidden();
        }
        $admin = $this->user('admin');
        foreach ($map as $route) {
            $this->actingAs($admin)->get(route($route))->assertOk();
        }
    }

    public function test_koperasi_cash_savings_loans_flow(): void
    {
        $u = $this->user('keuangan');
        $this->actingAs($u);

        $this->post(route('admin.koperasi.cash.store'), ['date' => '2026-12-01', 'type' => 'masuk', 'category' => 'Saldo Awal', 'amount' => 'Rp 10.000.000'])->assertSessionHasNoErrors();
        $this->assertSame(10_000_000, Cash::balance());

        $this->post(route('admin.koperasi.members.store'), ['member_no' => 'KOP-0001', 'name' => 'Budi', 'status' => 'aktif'])->assertSessionHasNoErrors();
        $m = Member::first();

        $this->post(route('admin.koperasi.savings.store', $m), ['date' => '2026-12-02', 'type' => 'pokok', 'direction' => 'setor', 'amount' => '100.000'])->assertSessionHasNoErrors();
        $this->post(route('admin.koperasi.savings.store', $m), ['date' => '2026-12-02', 'type' => 'pokok', 'direction' => 'tarik', 'amount' => '500.000'])->assertSessionHasErrors('amount');
        $this->assertSame(10_100_000, Cash::balance());

        // Pinjaman 1.000.000, bunga 1%/bln, 10 bulan -> angsuran 110.000, total 1.100.000
        $this->post(route('admin.koperasi.loans.store'), ['loan_no' => 'PJM-1', 'member_id' => $m->id, 'date' => '2026-12-03', 'principal' => '1.000.000', 'interest_rate' => 1, 'tenor_months' => 10, 'record_cash' => 1])->assertSessionHasNoErrors();
        $loan = Loan::first();
        $this->assertSame(110_000, $loan->installment);
        $this->assertSame(1_100_000, $loan->total);
        $this->assertSame(9_100_000, Cash::balance());

        $this->post(route('admin.koperasi.loans.pay', $loan), ['date' => '2026-12-20', 'amount' => '2.000.000'])->assertSessionHasErrors('amount');
        $this->post(route('admin.koperasi.loans.pay', $loan), ['date' => '2026-12-20', 'amount' => '1.100.000'])->assertSessionHasNoErrors();
        $this->assertSame('lunas', $loan->fresh()->status);
        $this->assertSame(10_200_000, Cash::balance());

        $this->get(route('admin.koperasi.loans.show', $loan))->assertOk()->assertSee('Lunas');
        $this->get(route('admin.koperasi.members.show', $m))->assertOk();
        $this->get(route('admin.koperasi.cash.report', ['from' => '2026-12-01', 'to' => '2026-12-31']))->assertOk()->assertSee('10.200.000');
        $this->get(route('admin.koperasi.cash.export', ['from' => '2026-12-01', 'to' => '2026-12-31']))->assertOk();

        // Transaksi otomatis tidak boleh dihapus langsung dari buku kas
        $auto = Cash::whereNotNull('source_type')->first();
        $this->delete(route('admin.koperasi.cash.destroy', $auto))->assertStatus(422);

        // Hapus pinjaman -> catatan kas pencairan & angsuran ikut hilang
        $this->delete(route('admin.koperasi.loans.destroy', $loan));
        $this->assertSame(10_100_000, Cash::balance());
    }

    public function test_warung_sale_updates_stock_and_cash(): void
    {
        $this->actingAs($this->user('keuangan'));
        $this->post(route('admin.koperasi.products.store'), ['name' => 'Kopi Sachet', 'unit' => 'pcs', 'buy_price' => '1.500', 'sell_price' => '2.000', 'min_stock' => 5]);
        $p = Product::first();
        $this->post(route('admin.koperasi.products.restock'), ['product_id' => $p->id, 'date' => now()->toDateString(), 'qty' => 20, 'unit_cost' => '1.500', 'record_cash' => 1]);
        $this->assertSame(20, $p->fresh()->stock);
        $this->assertSame(-30_000, Cash::balance());

        $this->post(route('admin.koperasi.sales.store'), ['date' => now()->toDateString(), 'items' => [['product_id' => $p->id, 'qty' => 50]]])->assertSessionHasErrors('items');
        $this->post(route('admin.koperasi.sales.store'), ['date' => now()->toDateString(), 'items' => [['product_id' => $p->id, 'qty' => 3]]])->assertRedirect();
        $this->assertSame(17, $p->fresh()->stock);
        $this->assertSame(-24_000, Cash::balance());

        $this->get(route('admin.koperasi.sales.index'))->assertOk()->assertSee('1.500'); // laba 3 x 500
        foreach (['admin.koperasi.sales.create', 'admin.koperasi.products.index', 'admin.koperasi.members.index', 'admin.koperasi.loans.index', 'admin.koperasi.loans.create', 'admin.koperasi.members.create'] as $r) {
            $this->get(route($r))->assertOk();
        }
    }

    public function test_bmn_assets_files_are_private_and_qr_scan_requires_login(): void
    {
        Storage::fake('local');
        $bmn = $this->user('bmn');
        $this->actingAs($bmn)->post(route('admin.bmn.assets.store'), [
            'code' => '3.10.01.02.001', 'nup' => '1', 'name' => 'Laptop Dinas', 'category' => 'Komputer dan TIK', 'value' => '12.500.000',
            'quantity' => 1, 'unit' => 'unit', 'condition' => 'Baik', 'status' => 'Aktif', 'location' => 'Ruang TU',
            'images' => [UploadedFile::fake()->image('laptop.jpg')],
            'documents' => [UploadedFile::fake()->create('bast.pdf', 100, 'application/pdf')],
        ])->assertSessionHasNoErrors();

        $asset = Asset::first();
        $this->assertSame(12_500_000, $asset->value);
        $this->assertCount(2, $asset->files);
        Storage::disk('local')->assertExists($asset->files->first()->path);

        $this->get(route('admin.bmn.assets.show', $asset))->assertOk()->assertSee($asset->scan_url);
        $this->get(route('admin.bmn.assets.labels'))->assertOk()->assertSee('Laptop Dinas');
        $this->get(route('admin.bmn.assets.export'))->assertOk();
        $this->get(route('admin.bmn.assets.index'))->assertOk()->assertSee('Laptop Dinas');

        // Duplikat kode+NUP ditolak
        $this->post(route('admin.bmn.assets.store'), ['code' => '3.10.01.02.001', 'nup' => '1', 'name' => 'X', 'category' => 'Komputer dan TIK', 'quantity' => 1, 'unit' => 'unit', 'condition' => 'Baik', 'status' => 'Aktif'])->assertSessionHasErrors('nup');

        // Scan QR: tamu diarahkan login, staf peran lain boleh melihat
        auth()->logout();
        $this->get($asset->scan_url)->assertRedirect(route('login'));
        $this->get(route('assets.file', $asset->files->first()))->assertRedirect(route('login'));
        $this->actingAs($this->user('layanan'))->get($asset->scan_url)->assertOk()->assertSee('Laptop Dinas')->assertDontSee('Ubah Data');
        $this->actingAs($this->user('layanan'))->get(route('assets.file', $asset->files->first()))->assertOk();
        // ...tetapi tidak bisa mengubah
        $this->actingAs($this->user('layanan'))->get(route('admin.bmn.assets.edit', $asset))->assertForbidden();
    }

    public function test_kepegawaian_employee_and_private_documents(): void
    {
        Storage::fake('local');
        $kp = $this->user('kepegawaian');
        $this->actingAs($kp)->post(route('admin.kepegawaian.employees.store'), [
            'name' => 'Siti Aminah, S.H.', 'nip' => '19900101 201501 2 001', 'gender' => 'P', 'birth_date' => '1990-01-01',
            'employment_status' => 'PNS', 'grade' => 'III/b', 'rank_tmt' => '2023-04-01', 'position' => 'Analis', 'is_active' => 1,
        ])->assertSessionHasNoErrors();
        $e = Employee::first();
        $this->assertSame('199001012015012001', $e->nip);
        $this->assertSame('Penata Muda Tingkat I', $e->rank);
        $this->assertSame('2048-02-01', $e->retirement_date->toDateString());
        $this->assertSame('2027-04-01', $e->next_promotion->toDateString());

        $this->post(route('admin.kepegawaian.documents.store', $e), ['type' => 'SK PNS', 'files' => [UploadedFile::fake()->create('sk.pdf', 50, 'application/pdf')]])->assertSessionHasNoErrors();
        $doc = $e->documents()->first();
        $this->get(route('admin.kepegawaian.documents.show', $doc))->assertOk();
        $this->get(route('admin.kepegawaian.employees.show', $e))->assertOk()->assertSee('19900101 201501 2 001');
        $this->get(route('admin.kepegawaian.employees.export'))->assertOk();
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Siti Aminah'); // kenaikan pangkat dalam 6 bulan

        // Bagian lain tidak bisa membuka dokumen pegawai
        $this->actingAs($this->user('bmn'))->get(route('admin.kepegawaian.documents.show', $doc))->assertForbidden();
        $this->actingAs($this->user('keuangan'))->get(route('admin.kepegawaian.employees.show', $e))->assertForbidden();
    }
}
