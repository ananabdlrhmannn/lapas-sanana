# Panduan Keuangan (Koperasi)

Peran **Keuangan** mengelola koperasi pegawai. Menu Anda ada di bagian **KEUANGAN · KOPERASI**:

| Menu | Kegunaan |
|---|---|
| **Kas Koperasi** | Buku kas: semua uang masuk & keluar, saldo, laporan |
| **Anggota & Simpanan** | Data anggota, setor/tarik simpanan pokok, wajib, sukarela |
| **Pinjaman** | Pinjaman anggota, jadwal & pembayaran angsuran |
| **Kasir Warung** | Mencatat penjualan warung |
| **Barang & Stok Warung** | Daftar barang, harga, stok, belanja barang |

![Dashboard keuangan](../gambar/keuangan-dashboard.jpg)

---

## 0. Prinsip penting: buku kas terisi otomatis

Anda **tidak perlu mencatat dua kali**. Transaksi berikut otomatis masuk ke **Buku Kas**:

| Kegiatan | Tercatat di kas sebagai |
|---|---|
| Anggota **setor** simpanan | Masuk – *Simpanan Anggota* |
| Anggota **tarik** simpanan | Keluar – *Penarikan Simpanan* |
| **Pencairan** pinjaman | Keluar – *Pencairan Pinjaman* |
| **Angsuran** pinjaman | Masuk – *Angsuran Pinjaman* |
| **Penjualan** warung | Masuk – *Penjualan Warung* |
| **Belanja** barang warung | Keluar – *Belanja Warung* |

Transaksi otomatis diberi label **otomatis** di buku kas. Untuk mengubah atau menghapusnya, lakukan dari **menu asalnya**
(misalnya hapus angsurannya di halaman pinjaman), maka catatan kasnya ikut terhapus.

---

## 1. Memulai: isi saldo awal

Lakukan sekali, saat pertama kali memakai sistem:

1. Buka **Kas Koperasi**, lalu klik **Catat Transaksi**.
2. Isi **Tanggal** (mis. 1 Januari), **Jenis: Kas Masuk**, **Kategori: Saldo Awal**, dan **Nominal** = uang kas yang ada saat ini.
3. Klik **Simpan**.

![Catat transaksi kas](../gambar/kop-kas-modal.jpg)

---

## 2. Buku Kas

![Buku kas](../gambar/kop-kas.jpg)

- **Catat Transaksi**: untuk uang masuk/keluar di luar simpanan, pinjaman, dan warung.
  Contoh: biaya operasional, ATK, pembagian SHU, pendapatan lain.
- **Bukti (opsional)**: lampirkan foto nota/kuitansi (JPG/PNG/PDF). Ikon klip pada baris transaksi membukanya.
- Ketik nominal tanpa titik, misalnya `1500000`. Sistem otomatis menampilkan `1.500.000`.
- **Filter**: pilih rentang tanggal, jenis, kategori, atau cari uraian.
- Kotak ringkasan: **Saldo awal periode**, **Masuk**, **Keluar**, **Saldo akhir periode**, dan saldo kas saat ini.
- **Cetak Laporan**: laporan buku kas resmi per periode, siap dicetak dan ditandatangani bendahara.
- **Excel (CSV)**: mengunduh data untuk diolah di Excel.

---

## 3. Anggota & Simpanan

### 3.1 Menambah anggota

1. **Anggota & Simpanan**, lalu klik **Tambah Anggota**.
2. Bila anggota adalah pegawai, pilih namanya di **"Ambil dari data pegawai"**. Nama, NIP, dan HP akan terisi otomatis.
3. **No. Anggota** dibuat otomatis (KOP-0001, KOP-0002, …) tetapi boleh diubah.
4. Klik **Simpan**.

### 3.2 Setor / tarik simpanan

1. Buka **Detail** anggota.
2. Di kotak **Setor / Tarik Simpanan**, pilih tanggal, transaksi (**Setor**/**Tarik**), jenis simpanan, dan nominal.
3. Klik **Simpan**.

![Detail anggota](../gambar/kop-member.jpg)

- Saldo tiap jenis simpanan tampil di bagian atas halaman anggota.
- Penarikan **tidak bisa melebihi saldo** jenis simpanan tersebut.
- Salah catat? Hapus baris simpanan itu (ikon tempat sampah), lalu catat ulang.

---

## 4. Pinjaman

### 4.1 Membuat pinjaman

1. **Pinjaman**, lalu klik **Pinjaman Baru** (atau tombol **Ajukan Pinjaman** dari halaman anggota).
2. Pilih **Anggota**, lalu isi **Pokok Pinjaman**, **Bunga % per bulan**, dan **Lama (bulan)**.
3. Lihat kotak **Simulasi** di kanan untuk angsuran per bulan, total dibayar, dan total bunga.
4. Biarkan **"Catat pencairan sebagai kas keluar"** tercentang bila uang dicairkan dari kas koperasi.
5. Klik **Simpan Pinjaman**.

![Pinjaman baru](../gambar/kop-loan-form.jpg)

**Rumus (bunga flat):**
`Angsuran per bulan = (Pokok ÷ Lama) + (Pokok × Bunga%)`, dibulatkan ke atas per Rp100.

> Contoh: pokok Rp3.000.000, bunga 1%/bulan, 12 bulan
> → (3.000.000 ÷ 12) + (3.000.000 × 1%) = 250.000 + 30.000 = **Rp280.000/bulan**, total Rp3.360.000.

### 4.2 Mencatat angsuran

1. Buka **Detail** pinjaman.
2. Di kotak **Bayar Angsuran**, nominal sudah terisi sebesar 1× angsuran (bisa diubah bila membayar lebih/kurang).
3. Klik **Catat Angsuran**.

![Detail pinjaman](../gambar/kop-loan-show.jpg)

- **Jadwal Angsuran**: baris **merah** berarti sudah lewat jatuh tempo dan belum terbayar.
- Bila total pembayaran sudah sama dengan total pinjaman, status otomatis menjadi **Lunas**.
- Pembayaran tidak bisa melebihi sisa pinjaman.
- Tombol **Cetak** mencetak rincian pinjaman untuk arsip atau diberikan ke anggota.

---

## 5. Warung

### 5.1 Barang & stok

Menu **Barang & Stok Warung**:

![Barang warung](../gambar/kop-products.jpg)

- **Barang Baru**: nama, satuan, harga beli, harga jual, stok minimum. Stok awal = 0.
- **Belanja / Tambah Stok**: pilih barang, jumlah, harga beli satuan, dan pemasok.
  Stok bertambah, dan biaya belanja tercatat sebagai kas keluar (bisa dimatikan).
- Ubah harga atau stok minimum langsung di tabel, lalu klik tanda centang.
- Stok di bawah batas minimum ditandai **merah** dan muncul di dashboard serta angka di menu sidebar.

### 5.2 Kasir

1. Buka **Kasir Warung**.
2. Ketik nama barang di kotak pencarian, lalu tekan **Enter**. Ulangi untuk barang lain.
3. Ubah **Jumlah** bila membeli lebih dari satu, atau klik **×** untuk membatalkan barang.
4. Pilih **Pembeli anggota** atau isi nama pembeli (opsional).
5. Isi **Uang diterima** untuk melihat kembalian.
6. Klik **Simpan Transaksi**. Nota tampil dan bisa **dicetak**.

![Kasir warung](../gambar/kop-kasir.jpg)

- Sistem menolak penjualan bila **stok tidak cukup**.
- Salah transaksi? Buka nota, lalu klik **Batalkan Transaksi**. Stok dikembalikan dan catatan kas dihapus.
- Menu **Kasir Warung → Riwayat Penjualan** menampilkan omzet dan **laba kotor** per periode.

---

## 6. Tutup buku bulanan (disarankan)

1. Hitung uang tunai fisik dan cocokkan dengan **saldo kas saat ini**.
2. Hitung stok fisik warung dan cocokkan dengan stok di sistem. Bila ada selisih, catat sebagai belanja atau koreksi.
3. Periksa pinjaman yang angsurannya **lewat jatuh tempo** (baris merah).
4. Buka **Kas Koperasi**, pilih tanggal 1 sampai akhir bulan, lalu klik **Cetak Laporan** dan tandatangani.
5. Unduh **Excel (CSV)** sebagai arsip.

> Data anggota, simpanan, dan pinjaman bersifat **rahasia**. Hanya bagian Keuangan dan Administrator yang dapat melihatnya.
