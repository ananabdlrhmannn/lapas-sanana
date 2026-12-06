@extends('admin.layout')
@section('title', 'Barang Warung')
@section('content')
<div class="page-heading">
  <h1>Barang & Stok Warung</h1>
  <div class="d-flex gap-2">
    <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#restockModal"><i class="bi bi-box-arrow-in-down"></i> Belanja / Tambah Stok</button>
    <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#productModal"><i class="bi bi-plus-lg"></i> Barang Baru</button>
  </div>
</div>
<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card"><div class="card-body"><div class="small text-muted">Jenis barang</div><div class="fs-4 fw-bold">{{ $products->total() }}</div></div></div></div>
  <div class="col-md-4"><div class="card"><div class="card-body"><div class="small text-muted">Nilai stok (harga beli)</div><div class="fs-4 fw-bold">{{ rupiah($stockValue) }}</div></div></div></div>
  <div class="col-md-4"><div class="card"><div class="card-body d-grid"><a href="{{ route('admin.koperasi.sales.create') }}" class="btn btn-accent btn-lg"><i class="bi bi-cart-plus"></i> Buka Kasir</a></div></div></div>
</div>
<div class="card mb-4">
  <div class="card-body border-bottom"><form class="row g-2">
    <div class="col-md-7"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari barang"></div>
    <div class="col-md-3"><div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="low" value="1" id="low" @checked(request('low'))><label class="form-check-label" for="low">Stok menipis saja</label></div></div>
    <div class="col-md-2 d-grid"><button class="btn btn-outline-secondary">Cari</button></div>
  </form></div>
  <div class="table-responsive"><table class="table mb-0">
    <thead><tr><th>Barang</th><th class="text-end">Harga Beli</th><th class="text-end">Harga Jual</th><th class="text-center">Stok</th><th class="text-center">Min.</th><th>Aktif</th><th></th></tr></thead>
    <tbody>
    @forelse ($products as $p)
      <tr>
        @php $fid = 'pf'.$p->id; @endphp
        <td><input form="{{ $fid }}" type="text" name="name" value="{{ $p->name }}" class="form-control form-control-sm" required><input form="{{ $fid }}" type="hidden" name="unit" value="{{ $p->unit }}"></td>
        <td style="width:130px"><input form="{{ $fid }}" type="text" name="buy_price" value="{{ $p->buy_price }}" class="form-control form-control-sm text-end money"></td>
        <td style="width:130px"><input form="{{ $fid }}" type="text" name="sell_price" value="{{ $p->sell_price }}" class="form-control form-control-sm text-end money"></td>
        <td class="text-center"><span class="badge text-bg-{{ $p->is_low_stock ? 'danger' : 'light' }} fs-6">{{ $p->stock }}</span> <span class="small text-muted">{{ $p->unit }}</span></td>
        <td style="width:80px"><input form="{{ $fid }}" type="number" name="min_stock" value="{{ $p->min_stock }}" class="form-control form-control-sm" min="0"></td>
        <td><div class="form-check form-switch"><input form="{{ $fid }}" type="hidden" name="is_active" value="0"><input form="{{ $fid }}" class="form-check-input" type="checkbox" name="is_active" value="1" @checked($p->is_active)></div></td>
        <td class="text-end text-nowrap">
          <form id="{{ $fid }}" method="POST" action="{{ route('admin.koperasi.products.update', $p) }}" class="d-inline">@csrf @method('PUT')<button class="btn btn-sm btn-light" title="Simpan"><i class="bi bi-check-lg"></i></button></form>
          <form method="POST" action="{{ route('admin.koperasi.products.destroy', $p) }}" class="d-inline" data-confirm="Hapus barang {{ $p->name }}?">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form>
        </td>
      </tr>
    @empty
      <tr><td colspan="7" class="text-center text-muted py-5">Belum ada barang. Klik <strong>Barang Baru</strong>.</td></tr>
    @endforelse
    </tbody>
  </table></div>
  @if ($products->hasPages())<div class="card-body">{{ $products->links() }}</div>@endif
</div>

<div class="card"><div class="card-header">Belanja Terakhir</div>
  <div class="table-responsive"><table class="table mb-0">
    @forelse ($purchases as $pu)
      <tr><td class="small">{{ $pu->date->format('d/m/Y') }}</td><td>{{ $pu->product->name ?? '-' }}</td><td class="small">{{ $pu->qty }} × {{ rupiah($pu->unit_cost, false) }}</td><td class="small">{{ $pu->supplier }}</td><td class="text-end">{{ rupiah($pu->total) }}</td>
        <td class="text-end"><form action="{{ route('admin.koperasi.purchases.destroy', $pu) }}" method="POST" data-confirm="Hapus catatan belanja? Stok akan dikurangi.">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form></td></tr>
    @empty
      <tr><td class="text-muted">Belum ada belanja.</td></tr>
    @endforelse
  </table></div>
</div>

<div class="modal fade" id="productModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <form method="POST" action="{{ route('admin.koperasi.products.store') }}">@csrf
    <div class="modal-header"><h5 class="modal-title">Barang Baru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body row g-3">
      <div class="col-8"><label class="form-label">Nama Barang</label><input type="text" name="name" class="form-control" required maxlength="150"></div>
      <div class="col-4"><label class="form-label">Satuan</label><input type="text" name="unit" class="form-control" value="pcs" list="units" required><datalist id="units"><option value="pcs"><option value="bungkus"><option value="botol"><option value="kotak"><option value="kg"><option value="liter"><option value="dus"></datalist></div>
      <div class="col-6"><label class="form-label">Harga Beli</label><input type="text" name="buy_price" class="form-control money" required inputmode="numeric"></div>
      <div class="col-6"><label class="form-label">Harga Jual</label><input type="text" name="sell_price" class="form-control money" required inputmode="numeric"></div>
      <div class="col-6"><label class="form-label">Stok Minimum</label><input type="number" name="min_stock" class="form-control" value="5" min="0"></div>
    </div>
    <div class="modal-footer"><button class="btn btn-accent">Simpan</button></div>
  </form>
</div></div></div>

<div class="modal fade" id="restockModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <form method="POST" action="{{ route('admin.koperasi.products.restock') }}">@csrf
    <div class="modal-header"><h5 class="modal-title">Belanja / Tambah Stok</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body row g-3">
      <div class="col-12"><label class="form-label">Barang</label><select name="product_id" class="form-select" required>@foreach (\App\Models\Koperasi\Product::orderBy('name')->get() as $p)<option value="{{ $p->id }}">{{ $p->name }} (stok {{ $p->stock }})</option>@endforeach</select></div>
      <div class="col-6"><label class="form-label">Tanggal</label><input type="date" name="date" class="form-control" value="{{ now()->toDateString() }}" required></div>
      <div class="col-6"><label class="form-label">Jumlah</label><input type="number" name="qty" class="form-control" min="1" required></div>
      <div class="col-6"><label class="form-label">Harga Beli Satuan</label><input type="text" name="unit_cost" class="form-control money" required inputmode="numeric"></div>
      <div class="col-6"><label class="form-label">Pemasok</label><input type="text" name="supplier" class="form-control" maxlength="150"></div>
      <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="record_cash" value="1" id="rcp" checked><label class="form-check-label" for="rcp">Catat sebagai kas keluar (Belanja Warung)</label></div></div>
    </div>
    <div class="modal-footer"><button class="btn btn-accent">Simpan</button></div>
  </form>
</div></div></div>
@endsection
