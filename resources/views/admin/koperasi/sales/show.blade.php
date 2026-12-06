@extends('admin.layout')
@section('title', 'Nota '.$sale->invoice_no)
@section('content')
<div class="page-heading d-print-none">
  <h1>Nota {{ $sale->invoice_no }}</h1>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.koperasi.sales.create') }}" class="btn btn-accent"><i class="bi bi-cart-plus"></i> Transaksi Baru</a>
    <button onclick="window.print()" class="btn btn-light"><i class="bi bi-printer"></i> Cetak</button>
  </div>
</div>
<div class="card mx-auto" style="max-width:420px"><div class="card-body" style="font-family:monospace">
  <div class="text-center fw-bold">WARUNG KOPERASI</div>
  <div class="text-center small mb-2">{{ setting('site_name') }}</div>
  <div class="small">{{ $sale->invoice_no }}<br>{{ tanggal_id($sale->date, 'd/m/Y') }} · Kasir: {{ $sale->user->name ?? '-' }}<br>Pembeli: {{ $sale->member->name ?? $sale->customer ?? 'Umum' }}</div>
  <hr>
  @foreach ($sale->items as $it)
    <div>{{ $it->product_name }}</div>
    <div class="d-flex justify-content-between small"><span>{{ $it->qty }} × {{ rupiah($it->price, false) }}</span><span>{{ rupiah($it->subtotal, false) }}</span></div>
  @endforeach
  <hr>
  <div class="d-flex justify-content-between fw-bold fs-5"><span>TOTAL</span><span>{{ rupiah($sale->total) }}</span></div>
  <div class="text-center small mt-3">Terima kasih</div>
</div></div>
<form method="POST" action="{{ route('admin.koperasi.sales.destroy', $sale) }}" class="text-center mt-3 d-print-none" data-confirm="Batalkan transaksi ini? Stok dikembalikan dan catatan kas dihapus.">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-circle"></i> Batalkan Transaksi</button></form>
@endsection
