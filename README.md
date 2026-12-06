# Website Resmi Lapas Kelas IIB Sanana

Website resmi **Lembaga Pemasyarakatan Kelas IIB Sanana** (Kanwil Ditjenpas Maluku Utara), dibangun dengan **Laravel 12**.
Tampilannya mengikuti website [Kanwil Ditjenpas Maluku Utara](https://pemasyarakatanmalut.com): header biru tua, carousel berita, Portal Layanan, Berita, Video, Galeri, dan footer dengan peta.

## Fitur

**Website publik**
- Beranda: carousel (slider atau berita unggulan), Portal Layanan, berita terbaru, video YouTube, galeri foto
- Berita: daftar, kategori, pencarian, halaman detail, jumlah pembaca, berita terkait, tombol bagikan
- URL berita **sama dengan website lama** (`/berita/{slug}`), jadi tautan lama tetap berfungsi
- Menu Informasi Publik / Tentang Kami / Layanan dibuat otomatis dari **Halaman & Dokumen** (DIPA, LKJIP, Renstra, Struktur Organisasi, dst., dengan lampiran PDF yang bisa dibaca langsung)
- Pendaftaran kunjungan online, pengaduan masyarakat dengan **nomor tiket** dan cek status
- **Struktur Organisasi** (`/struktur-organisasi`): bagan pejabat (nama, jabatan, NIP, foto) yang dikelola dari dashboard

**Dashboard admin** (`/login`)
- Statistik, grafik publikasi 12 bulan, berita terpopuler, pengaduan & kunjungan terbaru
- Berita (editor teks kaya + unggah gambar), kategori, slider, galeri (unggah banyak sekaligus), video, halaman & dokumen, struktur organisasi
- Pengaduan (status + tanggapan yang dapat dilihat pelapor), kunjungan (status, chat WhatsApp, cetak surat izin PDF)
- Pengguna dengan 6 peran yang terpisah: **Administrator** (semua), **Humas**, **Pelayanan**, **Keuangan**, **BMN**, **Kepegawaian**

**Modul internal** (hanya untuk staf yang login, sesuai perannya)
- **Keuangan → Koperasi**: buku kas (masuk/keluar, bukti, laporan cetak & CSV), anggota, simpanan pokok/wajib/sukarela,
  pinjaman (bunga flat, jadwal angsuran, status lunas otomatis), warung (barang & stok, belanja, kasir, nota, laba kotor).
  Simpanan, pinjaman, angsuran, belanja, dan penjualan **otomatis tercatat di buku kas**.
- **BMN**: daftar aset (kode barang, NUP, nilai, kondisi, lokasi, penanggung jawab), foto & dokumen PDF per aset,
  **QR Code** per aset + cetak label; hasil scan hanya bisa dibuka staf yang sudah login. Ekspor CSV.
- **Kepegawaian**: data pegawai (NIP, pangkat/golongan, TMT, jabatan, bagian), foto, dokumen (SK, ijazah, SKP, dll.),
  pengingat kenaikan pangkat & pensiun di dashboard, ekspor CSV.
- File modul internal disimpan di `storage/app/private` (tidak bisa diakses langsung dari internet).
- Pengaturan website (identitas, kontak, media sosial, peta, teks beranda)
- **Migrasi Berita**: impor berita dari website lama langsung dari dashboard

**Keamanan**: pembatasan percobaan login, akun bisa dinonaktifkan, pembersihan HTML (anti-XSS) untuk isi berita, honeypot & rate-limit pada formulir publik, header keamanan, admin tidak terindeks mesin pencari.

Semua library tampilan (Bootstrap, ikon, font, editor, grafik) disimpan di `public/vendor`, jadi **tidak perlu `npm run build`** dan tidak bergantung pada CDN.

---

## Menjalankan di komputer (lokal)

Kebutuhan: PHP 8.2+ (ekstensi `pdo_sqlite`/`pdo_mysql`, `gd`, `zip`, `mbstring`) dan Composer.

```bash
git clone https://github.com/USERNAME/lapas-sanana.git
cd lapas-sanana
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite          # Windows: type nul > database\database.sqlite
php artisan migrate --seed
php artisan serve
```

Buka http://127.0.0.1:8000, dan http://127.0.0.1:8000/login untuk admin.
Perintah `--seed` membuat akun admin `admin@lapassanana.go.id`. Kata sandinya ditampilkan di terminal (atau isi `ADMIN_PASSWORD` di `.env` sebelum seed). **Segera ganti kata sandi setelah login.**

---

## Migrasi berita dari website lama

Website lama menyimpan berita di MySQL (database `lapas_sanana`, tabel `news`) dan gambar di `public/storage/news`.
Pengimpor otomatis mengenali struktur tabel lama, dan juga nama kolom umum lainnya (`judul`, `isi_berita`, `gambar`, `tanggal`, `kategori`, dll.).

Yang dipindahkan: judul, **slug (URL tetap sama)**, isi, ringkasan, kategori, gambar utama, gambar di dalam isi berita, tanggal, status tayang, jumlah dibaca.
Proses **aman diulang**: berita yang sudah diimpor diperbarui, tidak digandakan.

### Cara 1 — dari dashboard (tanpa SSH, cocok untuk cPanel)
1. Di phpMyAdmin hosting lama: pilih database → **Export** → Quick → SQL → unduh file `.sql`.
2. Zip folder `public/storage` (atau `storage/app/public`) dari website lama bila gambar belum ada di hosting baru.
3. Login admin → **Migrasi Berita** → unggah file `.sql` (+ zip gambar) → biarkan **Simulasi dulu** tercentang → Proses.
4. Bila hasil simulasi sudah benar, hapus centang simulasi lalu Proses lagi.

### Cara 2 — lewat terminal (artisan)
```bash
# dari file dump phpMyAdmin / mysqldump
php artisan berita:import /path/lapas_sanana.sql --images=/path/website-lama --dry-run -v
php artisan berita:import /path/lapas_sanana.sql --images=/path/website-lama

# dari file SQLite website lama
php artisan berita:import /path/website-lama/database/database.sqlite --images=/path/website-lama

# langsung dari database MySQL lama (atur LEGACY_DB_* di .env)
php artisan berita:import --connection=legacy --images=/home/user/public_html_lama
```
Opsi lain: `--table=berita` (nama tabel lain), `--skip-existing` (jangan timpa yang sudah diimpor).

> Jika website baru dipasang di hosting yang sama dan folder `public/storage/news` lama disalin ke `public/storage/news` website baru, gambar langsung terbaca tanpa perlu `--images`.

---

## Pemasangan di cPanel

1. Buat database MySQL + user di cPanel.
2. Unggah proyek (lewat GitHub Actions di bawah, atau File Manager) ke mis. `/home/USER/lapas-sanana`.
3. Arahkan **document root** domain/subdomain (mis. `lapassanana.pemasyarakatanmalut.com`) ke `/home/USER/lapas-sanana/public`.
   Bila tidak bisa, salin isi folder `public/` ke `public_html/` lalu ubah dua path di `public_html/index.php` menjadi `__DIR__.'/../lapas-sanana/...'`.
4. Buat file `.env` di server (contoh dari `.env.example`): `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://...`, `DB_CONNECTION=mysql` + kredensial database, `CACHE_STORE=file`.
5. Di **Terminal cPanel**: `php artisan key:generate && php artisan migrate --seed --force && php artisan config:cache && php artisan route:cache && php artisan view:cache`
6. Pastikan folder `storage/`, `bootstrap/cache/` dan `public/storage/` bisa ditulis (755).

File unggahan disimpan langsung di `public/storage/...` (tanpa symlink `storage:link`), sama seperti website lama.

### Deploy otomatis dari GitHub
Workflow `.github/workflows/deploy.yml` mengunggah via FTP setiap push ke `main`:
1. GitHub → Settings → Secrets and variables → Actions → **Secrets**: `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`, `FTP_SERVER_DIR` (mis. `/lapas-sanana/`).
2. Tab **Variables**: `DEPLOY_ENABLED` = `true`.
3. Setelah deploy yang mengubah database, jalankan `php artisan migrate --force` di Terminal cPanel.

Workflow `tests.yml` menjalankan tes otomatis di setiap push/PR.

---

## Struktur penting

| Lokasi | Isi |
|---|---|
| `app/Services/Import/` | `SqlDumpReader` (pembaca file .sql tanpa MySQL) & `NewsImporter` |
| `app/Console/Commands/ImportBerita.php` | Perintah `php artisan berita:import` |
| `app/Http/Controllers/Admin/` | Semua controller dashboard |
| `app/Support/HtmlSanitizer.php` | Pembersih HTML isi berita |
| `app/Http/Controllers/Admin/{Koperasi,Bmn,Kepegawaian}` | Modul internal |
| `app/Support/PrivateFile.php` | Penyimpanan file privat (dokumen pegawai, aset, bukti kas) |
| `resources/views/layouts/` | Header, menu, footer website |
| `public/assets/css/style.css` | Gaya tampilan website (warna `#07213D` & emas `#EEBF63`) |
| `config/lapas.php` | Tautan Kementerian di menu Tentang Kami |

## Tes
```bash
php artisan test
```
