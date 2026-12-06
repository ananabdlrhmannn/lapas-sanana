<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun administrator awal. Kata sandi diambil dari ADMIN_PASSWORD di .env,
        // atau dibuat acak dan ditampilkan sekali di terminal.
        $email = env('ADMIN_EMAIL', 'admin@lapassanana.go.id');
        if (! User::where('email', $email)->exists()) {
            $password = env('ADMIN_PASSWORD') ?: Str::password(12, symbols: false);
            User::create(['name' => 'Administrator', 'email' => $email, 'role' => 'admin', 'is_active' => true, 'password' => $password]);
            $this->command?->warn("Akun admin dibuat: {$email} / {$password}  (segera ganti kata sandi setelah login)");
        }

        foreach (['Kegiatan', 'Pembinaan', 'Pelayanan', 'Pengumuman'] as $name) {
            Category::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
        }

        $pages = [
            'layanan' => ['Maklumat Pelayanan', 'Standar Pelayanan'],
            'informasi-publik' => ['Survey Kepuasan Pelayanan', 'DIPA', 'LKJIP', 'Rencana Strategis', 'Perjanjian Kinerja', 'Rencana Aksi atas Perjanjian Kinerja'],
            'tentang-kami' => ['Sejarah Lapas Sanana', 'Visi dan Misi', 'Struktur Organisasi'],
        ];
        foreach ($pages as $group => $titles) {
            foreach ($titles as $i => $title) {
                Page::firstOrCreate(['slug' => Str::slug($title)], [
                    'title' => $title, 'menu_group' => $group, 'sort_order' => $i + 1, 'is_published' => true,
                ]);
            }
        }
    }
}
