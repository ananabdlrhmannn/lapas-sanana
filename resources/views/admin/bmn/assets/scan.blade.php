<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>{{ $asset->name }} | BMN {{ setting('site_name') }}</title>
<link href="{{ asset('vendor/fonts/fonts.css') }}" rel="stylesheet">
<link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
<style>body{font-family:"Titillium Web",sans-serif;background:#f3f5f9}.top{background:#07213D;color:#fff}.card{border:0;border-radius:14px;box-shadow:0 2px 10px rgba(0,0,0,.06)}</style>
</head>
<body>
  <div class="top py-3 mb-3"><div class="container d-flex align-items-center gap-2"><img src="{{ asset('assets/img/logo-kemenimipas.png') }}" height="34" alt=""><div><div class="fw-bold">Informasi Barang Milik Negara</div><div class="small opacity-75">{{ setting('site_full_name') }}</div></div></div></div>
  <div class="container pb-4" style="max-width:720px">
    <div class="card mb-3"><div class="card-body">
      <div class="small text-muted">{{ $asset->category }}</div>
      <h1 class="h4 fw-bold mb-1">{{ $asset->name }}</h1>
      <div class="mb-3"><span class="badge text-bg-dark">{{ $asset->code }}</span> <span class="badge text-bg-secondary">NUP {{ $asset->nup ?: '-' }}</span>
        <span class="badge text-bg-{{ $asset->condition === 'Baik' ? 'success' : ($asset->condition === 'Rusak Ringan' ? 'warning' : 'danger') }}">{{ $asset->condition }}</span> <span class="badge text-bg-light">{{ $asset->status }}</span></div>
      <table class="table table-sm mb-0">
        <tr><th style="width:40%">Merek / Tipe</th><td>{{ $asset->brand ?: '—' }}</td></tr>
        <tr><th>Tahun Perolehan</th><td>{{ $asset->acquired_at ? tanggal_id($asset->acquired_at) : '—' }}</td></tr>
        <tr><th>Nilai Perolehan</th><td>{{ rupiah($asset->value) }}{{ $asset->quantity > 1 ? ' × '.$asset->quantity.' '.$asset->unit : '' }}</td></tr>
        <tr><th>Lokasi</th><td>{{ $asset->location ?: '—' }}</td></tr>
        <tr><th>Penanggung Jawab</th><td>{{ $asset->holder ?: '—' }}</td></tr>
        @if ($asset->specification)<tr><th>Spesifikasi</th><td>{!! nl2br(e($asset->specification)) !!}</td></tr>@endif
        @if ($asset->notes)<tr><th>Keterangan</th><td>{!! nl2br(e($asset->notes)) !!}</td></tr>@endif
      </table>
    </div></div>
    @if ($asset->images->isNotEmpty())
      <div class="row g-2 mb-3">@foreach ($asset->images as $f)<div class="col-6"><a href="{{ $f->url }}" target="_blank"><img src="{{ $f->url }}" class="img-fluid rounded" style="aspect-ratio:4/3;object-fit:cover;width:100%" alt=""></a></div>@endforeach</div>
    @endif
    @if ($asset->documents->isNotEmpty())
      <div class="card mb-3"><ul class="list-group list-group-flush">@foreach ($asset->documents as $f)<li class="list-group-item"><a href="{{ $f->url }}" target="_blank" class="text-decoration-none"><i class="bi bi-file-earmark-pdf text-danger"></i> {{ $f->title }}</a></li>@endforeach</ul></div>
    @endif
    <div class="d-flex gap-2">
      @if (auth()->user()->hasRole('bmn'))<a href="{{ route('admin.bmn.assets.edit', $asset) }}" class="btn btn-dark"><i class="bi bi-pencil"></i> Ubah Data</a>@endif
      <a href="{{ route('admin.dashboard') }}" class="btn btn-light">Dashboard</a>
    </div>
    <p class="small text-muted mt-3">Dilihat oleh {{ auth()->user()->name }} · {{ tanggal_id(now(), 'd F Y H:i') }}</p>
  </div>
</body></html>
