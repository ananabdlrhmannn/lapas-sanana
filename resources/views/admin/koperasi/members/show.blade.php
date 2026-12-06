@extends('admin.layout')
@section('title', $member->name)
@section('content')
<div class="page-heading">
  <div><h1>{{ $member->name }}</h1><div class="text-muted">{{ $member->member_no }} · <span class="badge text-bg-{{ $member->status === 'aktif' ? 'success' : 'secondary' }}">{{ ucfirst($member->status) }}</span></div></div>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.koperasi.members.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i></a>
    <a href="{{ route('admin.koperasi.members.edit', $member) }}" class="btn btn-light"><i class="bi bi-pencil"></i> Ubah</a>
    <a href="{{ route('admin.koperasi.loans.create', ['member' => $member->id]) }}" class="btn btn-accent"><i class="bi bi-bank"></i> Ajukan Pinjaman</a>
  </div>
</div>

<div class="row g-3 mb-4">
  @foreach (\App\Models\Koperasi\Saving::TYPES as $k => $label)
    <div class="col-md-3"><div class="card"><div class="card-body"><div class="small text-muted">{{ $label }}</div><div class="fs-5 fw-bold">{{ rupiah($balances[$k]) }}</div></div></div></div>
  @endforeach
  <div class="col-md-3"><div class="card bg-navy text-white"><div class="card-body"><div class="small opacity-75">Total Simpanan</div><div class="fs-5 fw-bold">{{ rupiah($balances->sum()) }}</div></div></div></div>
</div>

<div class="row g-4">
  <div class="col-xl-7">
    <div class="card mb-4"><div class="card-header">Riwayat Simpanan</div>
      <div class="table-responsive"><table class="table mb-0">
        <thead><tr><th>Tanggal</th><th>Jenis</th><th>Keterangan</th><th class="text-end">Nominal</th><th></th></tr></thead>
        <tbody>
        @forelse ($member->savings as $s)
          <tr><td class="small">{{ $s->date->format('d/m/Y') }}</td><td class="small">{{ \App\Models\Koperasi\Saving::TYPES[$s->type] }}</td><td class="small">{{ $s->notes }}</td>
            <td class="text-end {{ $s->direction === 'setor' ? 'text-success' : 'text-danger' }}">{{ $s->direction === 'setor' ? '+' : '−' }}{{ rupiah($s->amount, false) }}</td>
            <td class="text-end"><form action="{{ route('admin.koperasi.savings.destroy', $s) }}" method="POST" data-confirm="Hapus transaksi simpanan ini? Catatan kasnya ikut terhapus.">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form></td></tr>
        @empty
          <tr><td colspan="5" class="text-muted text-center py-4">Belum ada simpanan.</td></tr>
        @endforelse
        </tbody>
      </table></div>
    </div>

    <div class="card"><div class="card-header">Pinjaman</div>
      <div class="table-responsive"><table class="table mb-0">
        <thead><tr><th>No.</th><th>Tanggal</th><th class="text-end">Pokok</th><th class="text-end">Sisa</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse ($member->loans as $l)
          <tr><td class="small">{{ $l->loan_no }}</td><td class="small">{{ $l->date->format('d/m/Y') }}</td><td class="text-end">{{ rupiah($l->principal, false) }}</td><td class="text-end">{{ rupiah($l->remaining, false) }}</td>
            <td><span class="badge text-bg-{{ $l->status === 'lunas' ? 'success' : 'warning' }}">{{ ucfirst($l->status) }}</span></td>
            <td class="text-end"><a href="{{ route('admin.koperasi.loans.show', $l) }}" class="btn btn-sm btn-light">Detail</a></td></tr>
        @empty
          <tr><td colspan="6" class="text-muted text-center py-4">Belum ada pinjaman.</td></tr>
        @endforelse
        </tbody>
      </table></div>
    </div>
  </div>

  <div class="col-xl-5">
    <div class="card mb-4"><div class="card-header">Setor / Tarik Simpanan</div><div class="card-body">
      <form method="POST" action="{{ route('admin.koperasi.savings.store', $member) }}">@csrf
        <div class="row g-2">
          <div class="col-6"><label class="form-label small">Tanggal</label><input type="date" name="date" class="form-control" value="{{ now()->toDateString() }}" required></div>
          <div class="col-6"><label class="form-label small">Transaksi</label><select name="direction" class="form-select"><option value="setor">Setor</option><option value="tarik">Tarik</option></select></div>
          <div class="col-12"><label class="form-label small">Jenis Simpanan</label><select name="type" class="form-select">@foreach (\App\Models\Koperasi\Saving::TYPES as $k => $v)<option value="{{ $k }}" @selected($k === 'wajib')>{{ $v }}</option>@endforeach</select></div>
          <div class="col-12"><label class="form-label small">Nominal (Rp)</label><input type="text" name="amount" class="form-control money" required inputmode="numeric"></div>
          <div class="col-12"><label class="form-label small">Keterangan</label><input type="text" name="notes" class="form-control" maxlength="255" placeholder="mis. Simpanan wajib Desember"></div>
          <div class="col-12"><button class="btn btn-accent w-100"><i class="bi bi-save"></i> Simpan</button></div>
        </div>
      </form>
    </div></div>
    <div class="card"><div class="card-body small">
      <div class="mb-1"><span class="text-muted">NIP:</span> {{ $member->nip ?: '—' }}</div>
      <div class="mb-1"><span class="text-muted">No. HP:</span> {{ $member->phone ?: '—' }}</div>
      <div class="mb-1"><span class="text-muted">Bergabung:</span> {{ $member->joined_at ? tanggal_id($member->joined_at) : '—' }}</div>
      @if ($member->notes)<div class="mt-2">{{ $member->notes }}</div>@endif
      <form method="POST" action="{{ route('admin.koperasi.members.destroy', $member) }}" class="mt-3" data-confirm="Hapus anggota ini beserta SEMUA simpanan, pinjaman, dan catatan kasnya?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus Anggota</button></form>
    </div></div>
  </div>
</div>
@endsection
