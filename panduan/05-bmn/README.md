# Panduan BMN (Barang Milik Negara)

Peran **BMN** mencatat semua aset kantor beserta **foto** dan **dokumen PDF**-nya, serta membuat **QR Code**
yang ditempel di barang. Menu Anda: **Daftar Aset** dan **Cetak Label QR**.

---

## 1. Daftar aset

![Daftar aset](../gambar/bmn-index.jpg)

- Kotak atas menampilkan jumlah aset, total nilai perolehan, dan jumlah per kondisi (**Baik / Rusak Ringan / Rusak Berat**).
  Klik angka kondisi untuk menyaring.
- Cari berdasarkan nama, kode, merek, atau pemakai, lalu saring per kategori, lokasi, dan status.
- Secara bawaan, aset berstatus **Dihapus** tidak ditampilkan. Pilih status "Dihapus" untuk melihatnya.
- **Excel (CSV)** mengunduh daftar sesuai saringan, untuk laporan atau pencocokan dengan SIMAK/SAKTI.

---

## 2. Menambah aset

1. Klik **Tambah Aset**.
2. Isi data:

| Kolom | Keterangan |
|---|---|
| Kode Barang * | Sesuai kodefikasi BMN, mis. `3.10.01.02.001` |
| NUP | Nomor Urut Pendaftaran. Kombinasi kode + NUP tidak boleh dobel |
| Kategori * | Tanah, Gedung, Peralatan & Mesin, Alat Angkutan, Komputer & TIK, Surat Berharga / Dokumen, dll. |
| Nama Barang *, Merek/Tipe | mis. *Laptop*, *Merek X Tipe Y* |
| Spesifikasi | Nomor seri, nomor rangka/mesin, luas tanah, dsb. |
| Tanggal & Nilai Perolehan | Nilai **per satuan**. Total dihitung otomatis × jumlah |
| Jumlah, Satuan | mis. 12 unit (untuk barang sejenis yang dicatat satu baris) |
| Kondisi, Status | Status: Aktif / Dipinjam / Usul Hapus / Dihapus |
| Lokasi / Ruangan | Ketik atau pilih lokasi yang pernah diisi |
| Penanggung Jawab | Pemakai atau pemegang barang |

3. Di kanan, unggah **Foto barang** (boleh banyak, maks 8 MB per foto) dan **Dokumen PDF** seperti BAST, kuitansi,
   sertifikat tanah, BPKB/STNK, atau kontrak (maks 20 MB per file).
4. Klik **Simpan Aset**.

![Form aset](../gambar/bmn-form.jpg)

> Untuk **surat berharga** (sertifikat, BPKB), pilih kategori *Surat Berharga / Dokumen*, isi nomornya di Spesifikasi,
> lalu unggah hasil scan PDF-nya. **Dokumen asli tetap disimpan di tempat aman.**

---

## 3. Detail aset & QR Code

![Detail aset dengan QR Code](../gambar/bmn-show.jpg)

Halaman detail menampilkan semua data, galeri foto, daftar PDF (bisa dibuka atau diunduh), dan **QR Code** aset.

- **Unggah File**: menambah foto/PDF kapan saja, misalnya foto kondisi terbaru saat inventarisasi.
- Ikon tempat sampah pada foto/PDF menghapus file tersebut.
- **Ubah**: memperbarui data, misalnya kondisi menjadi rusak atau lokasi pindah ruangan.

---

## 4. Mencetak label QR

- Satu aset: buka detail aset, lalu klik **Cetak Label**.
- Banyak aset: di Daftar Aset, saring dulu (mis. lokasi "Ruang TU"), lalu klik **Cetak Label QR**.
  Semua aset hasil saringan dicetak, maksimal 300 sekaligus.

![Label QR](../gambar/bmn-labels.jpg)

Ukuran label **6,5 × 3,2 cm**, berisi QR, kode barang, NUP, nama barang, tahun, dan lokasi.

**Tips cetak:**
- Gunakan **kertas stiker/label A4**, lalu klik **Cetak**. Di dialog cetak, atur **Skala 100%** dan **Margin: Tidak ada/Minimum**.
- Untuk barang di luar ruangan, lapisi stiker dengan **selotip bening/laminasi** agar tahan lama.
- Tempel di bagian yang **mudah di-scan** tetapi tidak mudah tergores.

---

## 5. Scan QR Code

1. Buka **kamera HP** (atau aplikasi pemindai QR), lalu arahkan ke label.
2. Ketuk link yang muncul.
3. Bila belum login, akan muncul **halaman login**. Masuk dengan akun petugas.
4. Informasi aset tampil: data, foto, dan dokumen.

| Belum login | Setelah login |
|---|---|
| ![Scan - login](../gambar/bmn-scan-login.jpg) | ![Scan - hasil](../gambar/bmn-scan.jpg) |

- **Orang luar tidak bisa melihat** isi data aset walaupun memindai QR-nya.
- Petugas bagian lain **bisa melihat** tetapi **tidak bisa mengubah**. Tombol **Ubah Data** hanya muncul untuk bagian BMN.
- Scan QR mempermudah **stock opname/inventarisasi**: scan barang, lalu cocokkan lokasi & kondisinya.

---

## 6. Aset rusak, dipinjam, dan penghapusan

| Keadaan | Yang dilakukan |
|---|---|
| Barang rusak | Ubah **Kondisi** → Rusak Ringan/Berat, lalu unggah foto kerusakan |
| Dipinjam ke pihak lain | Ubah **Status** → Dipinjam, catat peminjam di Keterangan, lalu unggah BA pinjam pakai (PDF) |
| Diusulkan dihapus | **Status** → Usul Hapus |
| Sudah dihapusbukukan | **Status** → **Dihapus** dan unggah SK penghapusan. Data tetap tersimpan sebagai arsip |

> Tombol **Hapus Permanen** menghapus aset **beserta semua file**, dan tidak bisa dikembalikan.
> Gunakan hanya untuk data yang salah input, **bukan** untuk aset yang dihapusbukukan.

---

## 7. Inventarisasi berkala (disarankan)

1. Saring Daftar Aset per **lokasi**, lalu cetak/unduh daftarnya.
2. Datangi ruangan, lalu scan QR setiap barang.
3. Perbarui kondisi, lokasi, dan foto bila berubah.
4. Barang yang tidak ditemukan dicatat di Keterangan dan dilaporkan ke pimpinan.
5. Di dashboard, periksa kotak **"Aset Belum Ada Foto/PDF"** dan lengkapi.
