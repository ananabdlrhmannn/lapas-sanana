@extends('admin.layout')
@section('title', 'Kasir Warung')
@section('content')
<div class="page-heading"><h1>Kasir Warung</h1><a href="{{ route('admin.koperasi.sales.index') }}" class="btn btn-light"><i class="bi bi-list"></i> Riwayat Penjualan</a></div>
@if ($products->isEmpty())
  <div class="alert alert-warning">Belum ada barang. <a href="{{ route('admin.koperasi.products.index') }}">Tambah barang & stok dulu</a>.</div>
@else
<form method="POST" action="{{ route('admin.koperasi.sales.store') }}" id="posForm">@csrf
<div class="row g-4">
  <div class="col-lg-8"><div class="card">
    <div class="card-body border-bottom">
      <input type="search" id="pSearch" class="form-control form-control-lg" placeholder="Ketik nama barang lalu Enter..." list="pList" autocomplete="off">
      <datalist id="pList">@foreach ($products as $p)<option value="{{ $p->name }}">@endforeach</datalist>
    </div>
    <div class="table-responsive"><table class="table mb-0">
      <thead><tr><th>Barang</th><th class="text-end">Harga</th><th style="width:120px">Jumlah</th><th class="text-end">Subtotal</th><th></th></tr></thead>
      <tbody id="cart"><tr class="empty"><td colspan="5" class="text-center text-muted py-5">Keranjang kosong</td></tr></tbody>
    </table></div>
  </div></div>
  <div class="col-lg-4"><div class="card"><div class="card-body">
    <div class="mb-3"><label class="form-label">Tanggal</label><input type="date" name="date" class="form-control" value="{{ now()->toDateString() }}" required></div>
    <div class="mb-3"><label class="form-label">Pembeli anggota (opsional)</label><select name="member_id" class="form-select"><option value="">Umum</option>@foreach ($members as $m)<option value="{{ $m->id }}">{{ $m->name }}</option>@endforeach</select></div>
    <div class="mb-3"><label class="form-label">Nama pembeli (opsional)</label><input type="text" name="customer" class="form-control" maxlength="150"></div>
    <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-2"><span class="fs-5">Total</span><span class="fs-3 fw-bold" id="total">Rp 0</span></div>
    <div class="mb-3"><label class="form-label small">Uang diterima</label><input type="text" id="paid" class="form-control money" inputmode="numeric"><div class="small mt-1">Kembalian: <strong id="change">Rp 0</strong></div></div>
    <button class="btn btn-accent btn-lg w-100"><i class="bi bi-check2-circle"></i> Simpan Transaksi</button>
  </div></div></div>
</div>
</form>
@endif
@endsection
@push('scripts')
<script>
  const products = @json($products);
  const cart = new Map();
  const fmt = n => 'Rp ' + Number(n).toLocaleString('id-ID');
  const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const body = document.getElementById('cart');
  function render() {
    body.innerHTML = '';
    if (!cart.size) { body.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-5">Keranjang kosong</td></tr>'; }
    let total = 0, i = 0;
    cart.forEach((qty, id) => {
      const p = products.find(x => x.id === id); const sub = p.sell_price * qty; total += sub;
      const tr = document.createElement('tr');
      tr.innerHTML = `<td>${esc(p.name)}<div class="small text-muted">stok ${+p.stock} ${esc(p.unit)}</div><input type="hidden" name="items[${i}][product_id]" value="${id}"></td>
        <td class="text-end">${fmt(p.sell_price)}</td>
        <td><input type="number" name="items[${i}][qty]" class="form-control form-control-sm" min="1" max="${p.stock}" value="${qty}" data-id="${id}"></td>
        <td class="text-end fw-semibold">${fmt(sub)}</td>
        <td class="text-end"><button type="button" class="btn btn-sm btn-light text-danger" data-del="${id}"><i class="bi bi-x-lg"></i></button></td>`;
      body.appendChild(tr); i++;
    });
    document.getElementById('total').textContent = fmt(total); window.__total = total; change();
  }
  function change() { const paid = +(document.getElementById('paid').value.replace(/\D/g, '') || 0); document.getElementById('change').textContent = fmt(Math.max(0, paid - (window.__total || 0))); }
  function add(name) {
    const p = products.find(x => x.name.toLowerCase() === name.toLowerCase()) || products.find(x => x.name.toLowerCase().includes(name.toLowerCase()));
    if (!p) return alert('Barang tidak ditemukan');
    if (p.stock < 1) return alert('Stok habis: ' + p.name);
    cart.set(p.id, Math.min((cart.get(p.id) || 0) + 1, p.stock)); render();
  }
  const s = document.getElementById('pSearch');
  s?.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); if (s.value.trim()) add(s.value.trim()); s.value = ''; } });
  s?.addEventListener('change', () => { if (products.some(p => p.name === s.value)) { add(s.value); s.value = ''; } });
  body?.addEventListener('input', e => { if (e.target.dataset.id) { cart.set(+e.target.dataset.id, Math.max(1, +e.target.value || 1)); clearTimeout(window.__t); window.__t = setTimeout(render, 400); } });
  body?.addEventListener('click', e => { const b = e.target.closest('[data-del]'); if (b) { cart.delete(+b.dataset.del); render(); } });
  document.getElementById('paid')?.addEventListener('input', change);
  document.getElementById('posForm')?.addEventListener('submit', e => { if (!cart.size) { e.preventDefault(); alert('Keranjang masih kosong.'); } });
</script>
@endpush
