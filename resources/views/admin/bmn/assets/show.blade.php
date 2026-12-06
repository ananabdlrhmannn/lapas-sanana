@extends('admin.layout')
@section('title', $asset->name)
@section('content')
<div class="page-heading">
  <div><h1>{{ $asset->name }}</h1><div class="text-muted">{{ $asset->full_code }} · {{ $asset->category }}</div></div>
  <div class="d-flex gap-2 flex-wrap">
    <a href="{{ route('admin.bmn.assets.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i></a>
    <a href="{{ route('admin.bmn.assets.labels', ['ids' => [$asset->id]]) }}" target="_blank" class="btn btn-light"><i class="bi bi-printer"></i> Cetak Label</a>
    <a href="{{ route('admin.bmn.assets.edit', $asset) }}" class="btn btn-accent"><i class="bi bi-pencil"></i> Ubah</a>
  </div>
</div>
<div class="row g-4">
  <div class="col-xl-8">
    <div class="card mb-4"><div class="card-body">
      <table class="table mb-0">
        <tr><th style="width:32%">Kode Barang / NUP</th><td>{{ $asset->code }} / {{ $asset->nup ?: '—' }}</td></tr>
        <tr><th>Merek / Tipe</th><td>{{ $asset->brand ?: '—' }}</td></tr>
        <tr><th>Spesifikasi</th><td>{!! nl2br(e($asset->specification ?: '—')) !!}</td></tr>
        <tr><th>Tanggal Perolehan</th><td>{{ $asset->acquired_at ? tanggal_id($asset->acquired_at) : '—' }}</td></tr>
        <tr><th>Nilai</th><td>{{ rupiah($asset->value) }} × {{ $asset->quantity }} {{ $asset->unit }} = <strong>{{ rupiah($asset->value * $asset->quantity) }}</strong></td></tr>
        <tr><th>Kondisi</th><td><span class="badge text-bg-{{ $asset->condition === 'Baik' ? 'success' : ($asset->condition === 'Rusak Ringan' ? 'warning' : 'danger') }}">{{ $asset->condition }}</span> <span class="badge text-bg-light">{{ $asset->status }}</span></td></tr>
        <tr><th>Lokasi</th><td>{{ $asset->location ?: '—' }}</td></tr>
        <tr><th>Penanggung Jawab</th><td>{{ $asset->holder ?: '—' }}</td></tr>
        @if ($asset->notes)<tr><th>Keterangan</th><td>{!! nl2br(e($asset->notes)) !!}</td></tr>@endif
      </table>
    </div></div>

    <div class="card mb-4"><div class="card-header">Foto ({{ $asset->images->count() }})</div><div class="card-body">
      <div class="row g-3">
        @forelse ($asset->images as $f)
          <div class="col-6 col-md-4"><div class="position-relative">
            <a href="{{ $f->url }}" target="_blank"><img src="{{ $f->url }}" class="img-fluid rounded" style="aspect-ratio:4/3;object-fit:cover;width:100%" alt="{{ $f->title }}"></a>
            <form action="{{ route('admin.bmn.assets.files.destroy', $f) }}" method="POST" class="position-absolute top-0 end-0 m-1" data-confirm="Hapus foto ini?">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form>
          </div></div>
        @empty
          <div class="col-12 text-muted small">Belum ada foto.</div>
        @endforelse
      </div>
    </div></div>

    <div class="card"><div class="card-header">Dokumen PDF ({{ $asset->documents->count() }})</div>
      <ul class="list-group list-group-flush">
        @forelse ($asset->documents as $f)
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <a href="{{ $f->url }}" target="_blank" class="text-decoration-none"><i class="bi bi-file-earmark-pdf text-danger"></i> {{ $f->title }} <span class="small text-muted">({{ number_format($f->size / 1024, 0, ',', '.') }} KB)</span></a>
            <span class="text-nowrap"><a href="{{ $f->url }}?download=1" class="btn btn-sm btn-light"><i class="bi bi-download"></i></a>
            <form action="{{ route('admin.bmn.assets.files.destroy', $f) }}" method="POST" class="d-inline" data-confirm="Hapus dokumen ini?">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form></span>
          </li>
        @empty
          <li class="list-group-item text-muted small">Belum ada dokumen.</li>
        @endforelse
      </ul>
    </div>
  </div>

  <div class="col-xl-4">
    <div class="card mb-4 text-center"><div class="card-header">QR Code</div><div class="card-body">
      <div data-qr="{{ $asset->scan_url }}" style="width:200px;margin:0 auto"></div>
      <div class="small text-muted mt-2">Hasil scan hanya dapat dibuka staf yang sudah login.</div>
      <div class="small mt-1"><a href="{{ $asset->scan_url }}" target="_blank">Coba buka hasil scan</a></div>
    </div></div>
    <div class="card mb-4"><div class="card-header">Unggah File</div><div class="card-body">
      <form method="POST" action="{{ route('admin.bmn.assets.upload', $asset) }}" enctype="multipart/form-data">@csrf
        <label class="form-label small">Foto</label><input type="file" name="images[]" class="form-control mb-2" accept="image/jpeg,image/png,image/webp" multiple>
        <label class="form-label small">PDF</label><input type="file" name="documents[]" class="form-control mb-3" accept="application/pdf" multiple>
        <button class="btn btn-accent w-100"><i class="bi bi-upload"></i> Unggah</button>
      </form>
    </div></div>
    <form method="POST" action="{{ route('admin.bmn.assets.destroy', $asset) }}" data-confirm="Hapus aset ini secara permanen beserta semua file? (Untuk aset yang sudah dihapusbukukan, sebaiknya ubah status menjadi 'Dihapus' saja.)">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger w-100"><i class="bi bi-trash"></i> Hapus Permanen</button></form>
  </div>
</div>
@endsection
@push('scripts') @include('admin.bmn.partials.qr-script') @endpush
