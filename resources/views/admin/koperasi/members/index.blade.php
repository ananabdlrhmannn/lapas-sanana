@extends('admin.layout')
@section('title', 'Anggota Koperasi')
@section('content')
<div class="page-heading"><h1>Anggota & Simpanan</h1><a href="{{ route('admin.koperasi.members.create') }}" class="btn btn-accent"><i class="bi bi-person-plus"></i> Tambah Anggota</a></div>
<div class="card">
  <div class="card-body border-bottom"><form class="row g-2">
    <div class="col-md-7"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, nomor anggota, NIP"></div>
    <div class="col-md-3"><select name="status" class="form-select"><option value="">Semua status</option><option value="aktif" @selected(request('status') === 'aktif')>Aktif</option><option value="keluar" @selected(request('status') === 'keluar')>Keluar</option></select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-outline-secondary">Cari</button></div>
  </form></div>
  <div class="table-responsive"><table class="table table-hover mb-0">
    <thead><tr><th>No. Anggota</th><th>Nama</th><th>Bergabung</th><th class="text-end">Total Simpanan</th><th>Pinjaman Aktif</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($members as $m)
      <tr>
        <td class="small fw-semibold">{{ $m->member_no }}</td>
        <td>{{ $m->name }}<div class="small text-muted">{{ $m->phone }}</div></td>
        <td class="small">{{ $m->joined_at ? tanggal_id($m->joined_at, 'd M Y') : '—' }}</td>
        <td class="text-end">{{ rupiah(($m->setor_sum ?? 0) - ($m->tarik_sum ?? 0)) }}</td>
        <td>@if ($m->active_loans)<span class="badge text-bg-warning">{{ $m->active_loans }}</span>@else — @endif</td>
        <td><span class="badge text-bg-{{ $m->status === 'aktif' ? 'success' : 'secondary' }}">{{ ucfirst($m->status) }}</span></td>
        <td class="text-end"><a href="{{ route('admin.koperasi.members.show', $m) }}" class="btn btn-sm btn-light">Detail</a></td>
      </tr>
    @empty
      <tr><td colspan="7" class="text-center text-muted py-5">Belum ada anggota.</td></tr>
    @endforelse
    </tbody>
  </table></div>
  @if ($members->hasPages())<div class="card-body">{{ $members->links() }}</div>@endif
</div>
@endsection
