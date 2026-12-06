@extends('admin.layout')
@section('title', 'Penjualan Warung')
@section('content')
<div class="page-heading"><h1>Penjualan Warung</h1><a href="{{ route('admin.koperasi.sales.create') }}" class="btn btn-accent"><i class="bi bi-cart-plus"></i> Transaksi Baru (Kasir)</a></div>
<div class="row g-3 mb-4">
  <div class="col-md-6"><div class="card"><div class="card-body"><div class="small text-muted">Omzet periode</div><div class="fs-4 fw-bold">{{ rupiah($total) }}</div></div></div></div>
  <div class="col-md-6"><div class="card"><div class="card-body"><div class="small text-muted">Laba kotor periode</div><div class="fs-4 fw-bold text-success">{{ rupiah($profit) }}</div></div></div></div>
</div>
<div class="card">
  <div class="card-body border-bottom"><form class="row g-2">
    <div class="col-md-4"><input type="date" name="from" value="{{ $from->toDateString() }}" class="form-control"></div>
    <div class="col-md-4"><input type="date" name="to" value="{{ $to->toDateString() }}" class="form-control"></div>
    <div class="col-md-4 d-grid"><button class="btn btn-outline-secondary">Tampilkan</button></div>
  </form></div>
  <div class="table-responsive"><table class="table table-hover mb-0">
    <thead><tr><th>No. Nota</th><th>Tanggal</th><th>Pembeli</th><th>Item</th><th class="text-end">Total</th><th>Kasir</th><th></th></tr></thead>
    <tbody>
    @forelse ($sales as $s)
      <tr><td class="small fw-semibold">{{ $s->invoice_no }}</td><td class="small">{{ $s->date->format('d/m/Y') }}</td><td class="small">{{ $s->member->name ?? $s->customer ?? 'Umum' }}</td><td>{{ $s->items_count }}</td><td class="text-end">{{ rupiah($s->total, false) }}</td><td class="small">{{ $s->user->name ?? '' }}</td>
        <td class="text-end"><a href="{{ route('admin.koperasi.sales.show', $s) }}" class="btn btn-sm btn-light">Nota</a></td></tr>
    @empty
      <tr><td colspan="7" class="text-center text-muted py-5">Belum ada penjualan pada periode ini.</td></tr>
    @endforelse
    </tbody>
  </table></div>
  @if ($sales->hasPages())<div class="card-body">{{ $sales->links() }}</div>@endif
</div>
@endsection
