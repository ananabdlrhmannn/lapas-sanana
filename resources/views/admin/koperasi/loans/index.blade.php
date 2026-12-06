@extends('admin.layout')
@section('title', 'Pinjaman Koperasi')
@section('content')
<div class="page-heading"><h1>Pinjaman Anggota</h1><a href="{{ route('admin.koperasi.loans.create') }}" class="btn btn-accent"><i class="bi bi-plus-lg"></i> Pinjaman Baru</a></div>
<div class="row g-3 mb-4">
  <div class="col-md-6"><div class="card"><div class="card-body"><div class="small text-muted">Pinjaman berjalan</div><div class="fs-4 fw-bold">{{ $activeCount }}</div></div></div></div>
  <div class="col-md-6"><div class="card bg-navy text-white"><div class="card-body"><div class="small opacity-75">Total sisa piutang</div><div class="fs-4 fw-bold">{{ rupiah($outstanding) }}</div></div></div></div>
</div>
<div class="card">
  <div class="card-body border-bottom"><form class="row g-2">
    <div class="col-md-7"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama anggota / nomor pinjaman"></div>
    <div class="col-md-3"><select name="status" class="form-select"><option value="">Semua</option><option value="berjalan" @selected(request('status') === 'berjalan')>Berjalan</option><option value="lunas" @selected(request('status') === 'lunas')>Lunas</option></select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-outline-secondary">Cari</button></div>
  </form></div>
  <div class="table-responsive"><table class="table table-hover mb-0">
    <thead><tr><th>No.</th><th>Anggota</th><th>Tanggal</th><th class="text-end">Pokok</th><th>Angsuran</th><th class="text-end">Sisa</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($loans as $l)
      <tr>
        <td class="small fw-semibold">{{ $l->loan_no }}</td>
        <td>{{ $l->member->name }}</td>
        <td class="small">{{ $l->date->format('d/m/Y') }}</td>
        <td class="text-end">{{ rupiah($l->principal, false) }}</td>
        <td class="small">{{ rupiah($l->installment, false) }} × {{ $l->tenor_months }}</td>
        <td class="text-end fw-semibold">{{ rupiah($l->remaining, false) }}</td>
        <td><span class="badge text-bg-{{ $l->status === 'lunas' ? 'success' : 'warning' }}">{{ ucfirst($l->status) }}</span></td>
        <td class="text-end"><a href="{{ route('admin.koperasi.loans.show', $l) }}" class="btn btn-sm btn-light">Detail</a></td>
      </tr>
    @empty
      <tr><td colspan="8" class="text-center text-muted py-5">Belum ada pinjaman.</td></tr>
    @endforelse
    </tbody>
  </table></div>
  @if ($loans->hasPages())<div class="card-body">{{ $loans->links() }}</div>@endif
</div>
@endsection
