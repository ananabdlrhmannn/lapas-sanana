# Panduan Administrator

Administrator bisa membuka **semua menu**: Humas, Pelayanan, Keuangan (Koperasi), BMN, Kepegawaian, dan menu **Sistem**:

- **Migrasi Berita**: memindahkan berita dari website lama.
- **Pengguna**: membuat dan mengatur akun petugas.
- **Pengaturan Website**: identitas, kontak, media sosial, peta.

Cara memakai menu tiap bagian ada di panduan bagian masing-masing (folder `02` s.d. `06`).

![Dashboard Administrator](../gambar/admin-dashboard.jpg)

Dashboard Administrator menampilkan ringkasan semua bagian: saldo kas koperasi, jumlah & nilai aset, jumlah pegawai,
pengingat naik pangkat/pensiun, pengaduan & kunjungan baru, serta statistik berita.

---

## 1. Mengelola pengguna

### 1.1 Peran yang tersedia

| Peran | Menu yang bisa dibuka |
|---|---|
| **Administrator** | Semua menu, termasuk Pengguna, Pengaturan, Migrasi Berita |
| **Humas (Konten Website)** | Berita, Kategori, Slider, Galeri, Video, Struktur Organisasi, Halaman & Dokumen |
| **Pelayanan (Pengaduan & Kunjungan)** | Pengaduan, Kunjungan |
| **Keuangan (Koperasi)** | Kas Koperasi, Anggota & Simpanan, Pinjaman, Kasir Warung, Barang & Stok |
| **BMN (Barang Milik Negara)** | Daftar Aset, Cetak Label QR |
| **Kepegawaian** | Data Pegawai |

> Hasil scan QR Code aset BMN bisa **dilihat** oleh semua petugas yang login, tetapi hanya **diubah** oleh bagian BMN.

### 1.2 Membuat akun baru

1. Buka **Sistem → Pengguna**, lalu klik **Tambah Pengguna**.
2. Isi **Nama** dan **Email**. Email dipakai untuk login.
3. Pilih **Peran** sesuai tugas.
4. Buat **Kata Sandi** awal: minimal 8 karakter, berisi huruf dan angka. Ketik dua kali.
5. Pastikan **Akun aktif** tercentang, lalu klik **Simpan**.
6. Berikan email & kata sandi awal kepada petugas **secara langsung** (jangan lewat grup), dan minta ia segera menggantinya.

![Daftar pengguna](../gambar/admin-users.jpg)
![Form tambah pengguna](../gambar/admin-user-form.jpg)

### 1.3 Reset kata sandi petugas yang lupa

Buka **Pengguna**, klik ikon pensil pada akun petugas, isi **Kata Sandi** baru dua kali, lalu **Simpan**.
Kosongkan kolom kata sandi bila tidak ingin mengubahnya.

### 1.4 Petugas pindah tugas atau mutasi

- **Pindah bagian**: ubah **Peran** akunnya.
- **Mutasi/pensiun**: hilangkan centang **Akun aktif**. Akun tidak bisa login lagi, tetapi riwayat datanya tetap ada.
  Cara ini lebih baik daripada menghapus akun.
- Kolom **Login Terakhir** membantu memeriksa akun yang sudah lama tidak dipakai.

> Anda tidak bisa menonaktifkan, menurunkan peran, atau menghapus **akun sendiri**.
> Ini mencegah website kehilangan Administrator. Sebaiknya ada **minimal 2 akun Administrator**.

---

## 2. Pengaturan website

Menu **Sistem → Pengaturan Website** mengatur teks yang tampil di seluruh website.

![Pengaturan website](../gambar/admin-settings.jpg)

| Bagian | Isi | Tampil di |
|---|---|---|
| Identitas | Nama singkat, nama lengkap, instansi induk, deskripsi | Header, judul halaman, footer, hasil pencarian Google |
| Kontak | Alamat, telepon, WhatsApp, email, jam layanan, peta | Footer, halaman Kontak, halaman Kunjungan |
| Media Sosial | Link Instagram, Facebook, X, TikTok, YouTube | Ikon di footer. Kosongkan bila tidak ada |
| Teks Beranda | Judul & subjudul bagian Berita, Video, Galeri | Beranda |

**Mengganti peta:**
1. Buka Google Maps, cari lokasi Lapas, lalu klik **Bagikan → Sematkan peta → Salin HTML**.
2. Tempel kode tersebut ke kolom peta, lalu **Simpan**. Sistem otomatis mengambil alamat petanya.

---

## 3. Migrasi berita dari website lama

Menu **Sistem → Migrasi Berita** memindahkan berita dari database website lama.
**Alamat berita lama tetap sama** (`/berita/judul-berita`), jadi tautan yang sudah dibagikan tidak rusak.

![Migrasi berita](../gambar/admin-import.jpg)

### Langkah

1. **Ambil database lama.** Di cPanel/phpMyAdmin website lama: pilih database, klik **Export**, pilih format **SQL**, lalu **Go**.
   Anda akan mendapat file `.sql`.
2. **Ambil gambar lama (bila perlu).** Zip folder `public/storage` (atau `storage/app/public`) website lama.
   Langkah ini bisa dilewati bila folder `public/storage/news` sudah disalin ke hosting baru.
3. Di menu **Migrasi Berita**, unggah file `.sql` (dan zip gambar bila ada).
4. Biarkan **Simulasi dulu** tercentang, lalu klik **Proses**. Periksa daftar pratinjau: judul, tanggal, jumlah.
5. Bila sudah benar, **hilangkan centang Simulasi dulu**, lalu **Proses** lagi.
6. Lihat ringkasan hasil: berita baru, diperbarui, gambar disalin, gambar tidak ditemukan.

**Catatan:**
- Proses ini **aman diulang**. Berita yang sudah dipindahkan akan diperbarui, tidak digandakan.
- Bila ada "gambar tidak ditemukan", unggah zip gambarnya lalu proses ulang.
- Bila file terlalu besar untuk diunggah (lihat "Batas unggah server"), minta bantuan teknisi untuk memakai perintah
  `php artisan berita:import` (lihat `README.md` di folder proyek).

---

## 4. Pekerjaan rutin Administrator

| Kapan | Yang dilakukan |
|---|---|
| Setiap minggu | Cek dashboard: pengaduan baru yang belum diproses, stok warung menipis, aset belum ada foto |
| Setiap bulan | **Cadangkan data** (lihat bagian 5). Periksa daftar Pengguna dan nonaktifkan akun yang tidak dipakai |
| Setiap ada mutasi | Nonaktifkan atau ubah peran akun petugas yang pindah |
| Setiap 3–6 bulan | Minta semua petugas mengganti kata sandi |

---

## 5. Cadangan data (backup)

Data website ada di **3 tempat**. Ketiganya harus dicadangkan:

| Data | Lokasi | Cara cadangkan |
|---|---|---|
| Database (berita, kas, aset, pegawai, dll.) | MySQL | phpMyAdmin → pilih database → **Export** → SQL |
| Gambar & dokumen publik (foto berita, galeri, PDF informasi publik) | folder `public/storage` | File Manager cPanel → pilih folder → **Compress** → unduh |
| File internal (dokumen pegawai, foto & PDF aset, bukti kas) | folder `storage/app/private` | File Manager cPanel → pilih folder → **Compress** → unduh |

Simpan file cadangan di **2 tempat** (misalnya laptop kantor dan flashdisk/penyimpanan dinas).
**Jangan** simpan di Google Drive pribadi atau grup WhatsApp, karena berisi data pribadi pegawai dan anggota.

---

## 6. Keamanan yang perlu dijaga Administrator

- File `.env` di hosting berisi kata sandi database. **Jangan pernah dibagikan.**
  Pastikan isinya `APP_ENV=production`, `APP_DEBUG=false`, dan `SESSION_SECURE_COOKIE=true`.
- Coba buka `https://alamat-website/.env` di browser. Hasilnya harus **403/404**, bukan isi file.
- Website harus memakai **https** (gembok di browser). Aktifkan SSL gratis di cPanel (AutoSSL / Let's Encrypt).
- Berikan peran **sesuai tugas saja**. Jangan menjadikan semua orang Administrator.
- Bila ada petugas yang keluar, **nonaktifkan akunnya hari itu juga**.

---

## 7. Masalah yang sering terjadi

| Masalah | Penyebab & solusi |
|---|---|
| Petugas tidak bisa login | Kata sandi salah atau akun nonaktif. Periksa di menu Pengguna, reset kata sandi |
| "Terlalu banyak percobaan login" | Salah 5 kali. Tunggu ±5 menit |
| Muncul **403** | Petugas membuka menu bagian lain. Periksa perannya |
| Muncul **419 Page Expired** | Halaman dibiarkan terlalu lama. Muat ulang (F5) lalu ulangi |
| Gambar gagal diunggah | Ukuran terlalu besar atau formatnya bukan JPG/PNG/WEBP. Perkecil gambar |
| Perubahan pengaturan tidak muncul | Muat ulang halaman dengan Ctrl+F5 |
| Error 500 di seluruh website | Hubungi teknisi. Biasanya masalah `.env`, izin folder `storage`, atau versi PHP |
