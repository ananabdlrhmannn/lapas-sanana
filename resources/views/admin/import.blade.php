@extends('admin.layout')
@section('title', 'Migrasi Berita')
@section('content')
<div class="page-heading"><h1>Migrasi Berita dari Website Lama</h1></div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="card"><div class="card-header">Unggah Database Lama</div><div class="card-body">
      <form method="POST" action="{{ route('admin.import.run') }}" enctype="multipart/form-data">@csrf
        <div class="mb-3">
          <label class="form-label fw-semibold">1. File database lama *</label>
          <input type="file" name="database" class="form-control" accept=".sql,.gz,.sqlite,.sqlite3,.db,.zip" required>
          <div class="form-text">Hasil <strong>Export</strong> phpMyAdmin (.sql / .sql.gz), file SQLite (.sqlite / .db), atau .zip berisi file tersebut (boleh sekaligus berisi folder gambar).</div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">2. Zip gambar berita (opsional)</label>
          <input type="file" name="images" class="form-control" accept=".zip">
          <div class="form-text">Zip folder <code>public/storage</code> atau <code>storage/app/public</code> dari website lama. Lewati bila website baru dipasang di hosting yang sama dan folder <code>public/storage/news</code> sudah ada.</div>
        </div>
        <div class="mb-3"><label class="form-label">Nama tabel berita</label><input type="text" name="table" class="form-control" placeholder="otomatis (news / berita / posts)"></div>
        <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="dry_run" value="1" id="dry" checked><label class="form-check-label" for="dry"><strong>Simulasi dulu</strong> (tidak menyimpan apa pun, hanya menampilkan hasil)</label></div>
        <div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="skip_existing" value="1" id="skip"><label class="form-check-label" for="skip">Jangan timpa berita yang sudah pernah diimpor</label></div>
        <button class="btn btn-accent" onclick="this.innerHTML='<span class=\'spinner-border spinner-border-sm\'></span> Memproses...'"><i class="bi bi-cloud-arrow-up"></i> Proses</button>
        <span class="small text-muted ms-2">Batas unggah server: {{ $maxUpload }}</span>
      </form>
    </div></div>
  </div>

  <div class="col-lg-5">
    <div class="card mb-4"><div class="card-body">
      <div class="d-flex align-items-center gap-3"><i class="bi bi-database-check fs-1 text-success"></i><div><div class="fs-3 fw-bold">{{ $importedCount }}</div><div class="text-muted">berita hasil migrasi di database</div></div></div>
    </div></div>
    <div class="card"><div class="card-header">Yang dilakukan proses ini</div><div class="card-body small">
      <ul class="mb-0 ps-3">
        <li><strong>Slug lama dipertahankan</strong>, jadi tautan <code>/berita/judul-berita</code> yang sudah tersebar tetap berfungsi.</li>
        <li>Tanggal publikasi, kategori, status tayang, dan jumlah dibaca ikut dipindahkan.</li>
        <li>Gambar utama & gambar di dalam isi berita disalin ke folder yang sama (<code>public/storage/news</code>).</li>
        <li>Aman diulang: berita yang sudah diimpor diperbarui, tidak digandakan.</li>
        <li>Mengenali kolom umum: <code>title/judul</code>, <code>content/isi</code>, <code>thumbnail/gambar</code>, <code>category/kategori</code>, <code>published_at/tanggal</code>, dsb.</li>
      </ul>
    </div></div>
  </div>
</div>

@if ($r = session('report'))
  <div class="card mt-4">
    <div class="card-header">{{ $r['dry_run'] ? 'Hasil Simulasi' : 'Hasil Import' }} <span class="text-muted fw-normal small">({{ $r['source'] }})</span></div>
    <div class="card-body">
      <div class="row text-center g-3 mb-3">
        @foreach (['total' => 'Dibaca', 'created' => 'Baru', 'updated' => 'Diperbarui', 'skipped' => 'Dilewati', 'failed' => 'Gagal', 'images_copied' => 'Gambar disalin', 'images_found' => 'Gambar sudah ada', 'images_missing' => 'Gambar hilang'] as $k => $label)
          <div class="col-6 col-md-3"><div class="p-2 border rounded"><div class="fs-4 fw-bold {{ in_array($k, ['failed', 'images_missing']) && $r[$k] ? 'text-danger' : '' }}">{{ $r[$k] }}</div><div class="small text-muted">{{ $label }}</div></div></div>
        @endforeach
      </div>
      @if ($r['dry_run'] && $r['preview'])
        <h6 class="fw-bold">Pratinjau (maks. 50)</h6>
        <div class="table-responsive mb-3" style="max-height:380px"><table class="table table-sm">
          <thead><tr><th>Judul</th><th>Slug</th><th>Tanggal</th><th>Aksi</th></tr></thead>
          <tbody>@foreach (array_slice($r['preview'], 0, 50) as $p)<tr><td>{{ $p['title'] }}</td><td class="small">{{ $p['slug'] }}</td><td class="small">{{ $p['tanggal'] }}</td><td><span class="badge text-bg-{{ $p['aksi'] === 'baru' ? 'success' : 'info' }}">{{ $p['aksi'] }}</span></td></tr>@endforeach</tbody>
        </table></div>
        <div class="alert alert-info mb-0">Bila sudah sesuai, hapus centang <strong>Simulasi dulu</strong> lalu proses lagi.</div>
      @endif
      @if ($r['missing_files'])
        <details class="mt-3"><summary class="text-danger">{{ count($r['missing_files']) }} gambar tidak ditemukan</summary><ul class="small mt-2">@foreach (array_slice($r['missing_files'], 0, 100) as $f)<li>{{ $f }}</li>@endforeach</ul><p class="small text-muted">Unggah zip gambar lama untuk melengkapinya; proses dapat diulang tanpa duplikasi.</p></details>
      @endif
      @if ($r['errors'])
        <details class="mt-3"><summary>Catatan ({{ count($r['errors']) }})</summary><ul class="small mt-2">@foreach (array_slice($r['errors'], 0, 100) as $e)<li>{{ $e }}</li>@endforeach</ul></details>
      @endif
    </div>
  </div>
@endif
@endsection
