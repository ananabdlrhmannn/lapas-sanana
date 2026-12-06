# Panduan Kepegawaian

Peran **Kepegawaian** mengelola **data pegawai** dan **dokumen kepegawaian** (SK, ijazah, SKP, dll.).
Menu Anda: **Data Pegawai**.

Dashboard Anda menampilkan jumlah pegawai aktif, PNS/PPPK, laki-laki/perempuan, dan **data yang belum lengkap**.
Ada juga dua daftar pengingat:
- **Perkiraan Kenaikan Pangkat** dalam ±6 bulan
- **Pensiun dalam 12 bulan**

---

## 1. Daftar pegawai

![Daftar pegawai](../gambar/pegawai-index.jpg)

- Kotak atas: jumlah per status (PNS, CPNS, PPPK, Honorer) dan jenis kelamin. Klik kotak status untuk menyaring.
- Cari berdasarkan nama, NIP, atau jabatan. Saring per status, bagian, dan golongan.
- Pilih **Nonaktif** pada saringan terakhir untuk melihat pegawai yang sudah pensiun/mutasi.
- **Excel (CSV)** mengunduh data pegawai sesuai saringan (DUK sederhana, rekap, dll.).

---

## 2. Menambah / mengubah data pegawai

1. Klik **Tambah Pegawai** (atau **Ubah** di halaman profil).
2. **Identitas**: nama & gelar, jenis kelamin, NIP (18 digit, boleh dengan spasi), tempat/tanggal lahir,
   pendidikan, HP, email, alamat.
3. **Kepegawaian**:
   - **Status**: PNS / CPNS / PPPK / Honorer.
   - **Golongan**: saat dipilih, **Pangkat terisi otomatis** (mis. III/b → Penata Muda Tingkat I).
   - **TMT Pangkat** dan **TMT Jabatan**.
   - **Jabatan**, **Bagian/Seksi**.
   - **Batas Usia Pensiun**: bawaan 58 tahun. Ubah sesuai ketentuan jabatannya (mis. 60 untuk jabatan tertentu).
4. **Foto** (opsional): pas foto formal.
5. Klik **Simpan**.

![Form pegawai](../gambar/pegawai-form.jpg)

---

## 3. Profil & dokumen pegawai

![Profil pegawai](../gambar/pegawai-show.jpg)

Halaman profil menampilkan data lengkap, **perkiraan kenaikan pangkat berikutnya**, dan **perkiraan tanggal pensiun**.

**Mengunggah dokumen:**
1. Di kotak **Dokumen Kepegawaian**, pilih **jenis dokumen**: SK CPNS, SK PNS, SK Kenaikan Pangkat, SK Jabatan,
   Ijazah, Transkrip, SKP, Sertifikat Diklat, KTP, KK, NPWP, Karpeg/KARIS/KARSU, BPJS, atau Lainnya.
2. Isi judul bila perlu (mis. *SK KP III/b 2023*).
3. Pilih file **PDF/JPG/PNG** (maks 10 MB, boleh beberapa sekaligus), lalu klik **Unggah Dokumen**.

Klik nama dokumen untuk membuka, atau ikon unduh untuk menyimpan. Nama file unduhan otomatis berisi *nama pegawai – jenis – judul*.

Tombol **Cetak** mencetak profil pegawai.

---

## 4. Cara sistem menghitung pengingat

| Pengingat | Perhitungan | Agar muncul, isi |
|---|---|---|
| Kenaikan pangkat | TMT pangkat terakhir **+ 4 tahun** (kenaikan pangkat reguler) | Status PNS/CPNS dan **TMT Pangkat** |
| Pensiun | Tanggal 1 bulan berikutnya setelah mencapai **batas usia pensiun** | **Tanggal Lahir** dan Batas Usia Pensiun |

> Ini **perkiraan** untuk membantu persiapan berkas. Kenaikan pangkat pilihan/jabatan fungsional bisa berbeda,
> jadi tetap ikuti ketentuan resmi BKN dan instansi.

---

## 5. Pegawai pensiun atau mutasi

- **Jangan dihapus.** Ubah data pegawai, lalu **hilangkan centang "Pegawai aktif"**.
  Data dan dokumennya tetap tersimpan sebagai arsip.
- Hapus data hanya bila **salah input** (mis. pegawai ganda). Penghapusan juga menghapus semua dokumennya.
- Bila pegawai punya akun login di website, minta **Administrator** menonaktifkan akunnya juga.

---

## 6. Kerahasiaan data

- Data dan dokumen pegawai (NIP, KTP, KK, alamat, dll.) **hanya bisa dibuka bagian Kepegawaian dan Administrator**.
  Bagian lain akan mendapat pesan 403.
- File tersimpan di folder privat server, sehingga **tidak bisa dibuka lewat link** oleh orang yang tidak login.
- Jangan mengirim dokumen pegawai lewat grup obrolan. Bila diperlukan pimpinan, cetak atau tunjukkan langsung dari sistem.
- Perbarui data setiap ada **SK baru** (kenaikan pangkat, mutasi jabatan) agar pengingat tetap akurat.
