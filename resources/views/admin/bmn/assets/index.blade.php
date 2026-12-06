@extends('admin.layout')
@section('title', 'Daftar Aset BMN')
@section('content')
<div class="page-heading">
  <h1>Barang Milik Negara</h1>
  <div class="d-flex gap-2 flex-wrap">
    <a href="{{ route('admin.bmn.assets.labels', request()->query()) }}" target="_blank" class="btn btn-light"><i class="bi bi-qr-code"></i> Cetak Label QR</a>
    <a href="{{ route('admin.bmn.assets.export', request()->query()) }}" class="btn btn-light"><i class="bi bi-file-earmark-spreadsheet"></i> Excel (CSV)</a>
    <a href="{{ route('admin.bmn.assets.create') }}" class="btn btn-accent"><i class="bi bi-plus-lg"></i> Tambah Aset</a>
  </div>
</div>
<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="card"><div class="card-body"><div class="small text-muted">Jumlah aset (filter)</div><div class="fs-4 fw-bold">{{ number_format($totalCount) }}</div></div></div></div>
  <div class="col-md-3"><div class="card"><div class="card-body"><div class="small text-muted">Nilai perolehan</div><div class="fs-5 fw-bold">{{ rupiah($totalValue) }}</div></div></div></div>
  <div class="col-md-6"><div class="card"><div class="card-body d-flex gap-4">
    @foreach (\App\Models\Bmn\Asset::CONDITIONS as $c)
      <a href="{{ route('admin.bmn.assets.index', array_merge(request()->query(), ['condition' => $c])) }}" class="text-decoration-none"><div class="small text-muted">{{ $c }}</div><div class="fs-4 fw-bold {{ $c === 'Baik' ? 'text-success' : ($c === 'Rusak Ringan' ? 'text-warning' : 'text-danger') }}">{{ $byCondition[$c] ?? 0 }}</div></a>
    @endforeach
  </div></div></div>
</div>
<div class="card">
  <div class="card-body border-bottom"><form class="row g-2">
    <div class="col-md-3"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama, kode, merek, pemakai"></div>
    <div class="col-md-3"><select name="category" class="form-select"><option value="">Semua kategori</option>@foreach (\App\Models\Bmn\Asset::CATEGORIES as $c)<option @selected(request('category') === $c)>{{ $c }}</option>@endforeach</select></div>
    <div class="col-md-2"><select name="location" class="form-select"><option value="">Semua lokasi</option>@foreach ($locations as $l)<option @selected(request('location') === $l)>{{ $l }}</option>@endforeach</select></div>
    <div class="col-md-2"><select name="status" class="form-select"><option value="">Status aktif</option>@foreach (\App\Models\Bmn\Asset::STATUSES as $s)<option @selected(request('status') === $s)>{{ $s }}</option>@endforeach</select></div>
    <input type="hidden" name="condition" value="{{ request('condition') }}">
    <div class="col-md-2 d-flex gap-1"><button class="btn btn-outline-secondary flex-grow-1">Cari</button>@if (request()->query())<a href="{{ route('admin.bmn.assets.index') }}" class="btn btn-light" title="Reset"><i class="bi bi-x-lg"></i></a>@endif</div>
  </form></div>
  <div class="table-responsive"><table class="table table-hover mb-0">
    <thead><tr><th></th><th>Kode / NUP</th><th>Nama Barang</th><th>Lokasi</th><th class="text-end">Nilai</th><th>Kondisi</th><th>File</th><th></th></tr></thead>
    <tbody>
    @forelse ($assets as $a)
      <tr>
        <td style="width:70px">@if ($a->coverImage)<img src="{{ route('assets.file', $a->coverImage) }}" class="thumb-sm" style="width:60px;height:46px" alt="">@else<span class="thumb-sm d-inline-flex align-items-center justify-content-center text-muted" style="width:60px;height:46px"><i class="bi bi-box"></i></span>@endif</td>
        <td class="small text-nowrap fw-semibold">{{ $a->code }}<div class="text-muted fw-normal">NUP {{ $a->nup ?: '—' }}</div></td>
        <td>{{ $a->name }}<div class="small text-muted">{{ $a->category }}{{ $a->brand ? ' · '.$a->brand : '' }}</div></td>
        <td class="small">{{ $a->location ?: '—' }}<div class="text-muted">{{ $a->holder }}</div></td>
        <td class="text-end small">{{ rupiah($a->value * $a->quantity, false) }}@if ($a->quantity > 1)<div class="text-muted">{{ $a->quantity }} {{ $a->unit }}</div>@endif</td>
        <td><span class="badge text-bg-{{ $a->condition === 'Baik' ? 'success' : ($a->condition === 'Rusak Ringan' ? 'warning' : 'danger') }}">{{ $a->condition }}</span>@if ($a->status !== 'Aktif')<div><span class="badge text-bg-secondary">{{ $a->status }}</span></div>@endif</td>
        <td class="small">{{ $a->files_count ?: '—' }}</td>
        <td class="text-end text-nowrap"><a href="{{ route('admin.bmn.assets.show', $a) }}" class="btn btn-sm btn-light">Detail</a></td>
      </tr>
    @empty
      <tr><td colspan="8" class="text-center text-muted py-5">Belum ada aset.</td></tr>
    @endforelse
    </tbody>
  </table></div>
  @if ($assets->hasPages())<div class="card-body">{{ $assets->links() }}</div>@endif
</div>
@endsection
