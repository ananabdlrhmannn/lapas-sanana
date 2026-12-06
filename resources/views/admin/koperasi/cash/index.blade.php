@extends('admin.layout')
@section('title', 'Kas Koperasi')
@section('content')
<div class="page-heading">
  <h1>Buku Kas Koperasi</h1>
  <div class="d-flex gap-2 flex-wrap">
    <a href="{{ route('admin.koperasi.cash.report', request()->query()) }}" target="_blank" class="btn btn-light"><i class="bi bi-printer"></i> Cetak Laporan</a>
    <a href="{{ route('admin.koperasi.cash.export', request()->query()) }}" class="btn btn-light"><i class="bi bi-file-earmark-spreadsheet"></i> Excel (CSV)</a>
    <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#cashModal"><i class="bi bi-plus-lg"></i> Catat Transaksi</button>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="card"><div class="card-body"><div class="small text-muted">Saldo awal periode</div><div class="fs-5 fw-bold">{{ rupiah($opening) }}</div></div></div></div>
  <div class="col-md-3"><div class="card"><div class="card-body"><div class="small text-muted">Masuk</div><div class="fs-5 fw-bold text-success">{{ rupiah($in) }}</div></div></div></div>
  <div class="col-md-3"><div class="card"><div class="card-body"><div class="small text-muted">Keluar</div><div class="fs-5 fw-bold text-danger">{{ rupiah($out) }}</div></div></div></div>
  <div class="col-md-3"><div class="card bg-navy text-white"><div class="card-body"><div class="small opacity-75">Saldo akhir periode · saldo kas saat ini</div><div class="fs-5 fw-bold">{{ rupiah($opening + $in - $out) }}</div><div class="small opacity-75">{{ rupiah($balance) }}</div></div></div></div>
</div>

<div class="card">
  <div class="card-body border-bottom">
    <form class="row g-2">
      <div class="col-md-2"><label class="small text-muted">Dari</label><input type="date" name="from" value="{{ $from->toDateString() }}" class="form-control"></div>
      <div class="col-md-2"><label class="small text-muted">Sampai</label><input type="date" name="to" value="{{ $to->toDateString() }}" class="form-control"></div>
      <div class="col-md-2"><label class="small text-muted">Jenis</label><select name="type" class="form-select"><option value="">Semua</option><option value="masuk" @selected(request('type') === 'masuk')>Masuk</option><option value="keluar" @selected(request('type') === 'keluar')>Keluar</option></select></div>
      <div class="col-md-2"><label class="small text-muted">Kategori</label><select name="category" class="form-select"><option value="">Semua</option>@foreach (array_merge(\App\Models\Koperasi\Cash::CATEGORIES_IN, \App\Models\Koperasi\Cash::CATEGORIES_OUT) as $c)<option @selected(request('category') === $c)>{{ $c }}</option>@endforeach</select></div>
      <div class="col-md-2"><label class="small text-muted">Uraian</label><input type="search" name="q" value="{{ request('q') }}" class="form-control"></div>
      <div class="col-md-2 d-grid align-items-end"><label class="small">&nbsp;</label><button class="btn btn-outline-secondary">Tampilkan</button></div>
    </form>
  </div>
  <div class="table-responsive"><table class="table table-hover mb-0">
    <thead><tr><th>Tanggal</th><th>Kategori</th><th>Uraian</th><th class="text-end">Masuk</th><th class="text-end">Keluar</th><th></th></tr></thead>
    <tbody>
    @forelse ($rows as $r)
      <tr>
        <td class="text-nowrap small">{{ $r->date->format('d/m/Y') }}</td>
        <td class="small">{{ $r->category }} @if ($r->is_automatic)<span class="badge text-bg-light" title="Dicatat otomatis">otomatis</span>@endif</td>
        <td class="small">{{ $r->description }} @if ($r->attachment)<a href="{{ route('admin.koperasi.cash.attachment', $r) }}" target="_blank" title="Bukti"><i class="bi bi-paperclip"></i></a>@endif</td>
        <td class="text-end text-success">{{ $r->type === 'masuk' ? rupiah($r->amount, false) : '' }}</td>
        <td class="text-end text-danger">{{ $r->type === 'keluar' ? rupiah($r->amount, false) : '' }}</td>
        <td class="text-end text-nowrap">
          @unless ($r->is_automatic)
            <form action="{{ route('admin.koperasi.cash.destroy', $r) }}" method="POST" class="d-inline" data-confirm="Hapus transaksi ini?">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form>
          @endunless
        </td>
      </tr>
    @empty
      <tr><td colspan="6" class="text-center text-muted py-5">Tidak ada transaksi pada periode ini.</td></tr>
    @endforelse
    </tbody>
  </table></div>
  @if ($rows->hasPages())<div class="card-body">{{ $rows->links() }}</div>@endif
</div>
<p class="small text-muted mt-2"><i class="bi bi-info-circle"></i> Transaksi bertanda <em>otomatis</em> berasal dari simpanan, pinjaman, angsuran, dan warung — ubah/hapus dari menu asalnya.</p>

<div class="modal fade" id="cashModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <form method="POST" action="{{ route('admin.koperasi.cash.store') }}" enctype="multipart/form-data">@csrf
    <div class="modal-header"><h5 class="modal-title">Catat Transaksi Kas</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="row g-3">
        <div class="col-6"><label class="form-label">Tanggal</label><input type="date" name="date" class="form-control" value="{{ old('date', now()->toDateString()) }}" required></div>
        <div class="col-6"><label class="form-label">Jenis</label><select name="type" id="cashType" class="form-select"><option value="masuk">Kas Masuk</option><option value="keluar" @selected(old('type') === 'keluar')>Kas Keluar</option></select></div>
        <div class="col-12"><label class="form-label">Kategori</label>
          <input type="text" name="category" class="form-control" list="catList" value="{{ old('category') }}" required maxlength="60" placeholder="Pilih atau ketik kategori">
          <datalist id="catList">@foreach (array_merge(\App\Models\Koperasi\Cash::CATEGORIES_IN, \App\Models\Koperasi\Cash::CATEGORIES_OUT) as $c)<option value="{{ $c }}">@endforeach</datalist>
        </div>
        <div class="col-12"><label class="form-label">Nominal (Rp)</label><input type="text" name="amount" class="form-control money" value="{{ old('amount') }}" required inputmode="numeric"></div>
        <div class="col-12"><label class="form-label">Uraian</label><input type="text" name="description" class="form-control" value="{{ old('description') }}" maxlength="255"></div>
        <div class="col-12"><label class="form-label">Bukti (opsional)</label><input type="file" name="attachment" class="form-control" accept=".jpg,.jpeg,.png,.webp,.pdf"></div>
      </div>
    </div>
    <div class="modal-footer"><button class="btn btn-accent"><i class="bi bi-save"></i> Simpan</button></div>
  </form>
</div></div></div>
@endsection
