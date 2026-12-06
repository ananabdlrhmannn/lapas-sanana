@extends('admin.layout')
@section('title', 'Pengaduan')
@section('content')
<div class="page-heading"><h1>Pengaduan Masyarakat</h1></div>
<div class="card">
  <div class="card-body border-bottom">
    <form class="row g-2">
      <div class="col-md-6"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, tiket, atau isi..."></div>
      <div class="col-md-4"><select name="status" class="form-select"><option value="">Semua status</option>@foreach (\App\Models\Complaint::STATUSES as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach</select></div>
      <div class="col-md-2 d-grid"><button class="btn btn-outline-secondary">Filter</button></div>
    </form>
  </div>
  <div class="table-responsive"><table class="table table-hover mb-0">
    <thead><tr><th>Tiket</th><th>Pelapor</th><th>Kategori</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse ($complaints as $c)
      <tr>
        <td class="small fw-semibold">{{ $c->ticket }}</td>
        <td>{{ $c->name }}<div class="small text-muted">{{ $c->contact }}</div></td>
        <td class="small">{{ $c->category }}</td>
        <td class="small text-nowrap">{{ tanggal_id($c->created_at, 'd M Y H:i') }}</td>
        <td><span class="badge text-bg-{{ ['baru' => 'danger', 'diproses' => 'warning', 'selesai' => 'success', 'ditolak' => 'secondary'][$c->status] ?? 'light' }}">{{ \App\Models\Complaint::STATUSES[$c->status] ?? $c->status }}</span></td>
        <td class="text-end"><a href="{{ route('admin.complaints.show', $c) }}" class="btn btn-sm btn-light">Detail</a></td>
      </tr>
    @empty
      <tr><td colspan="6" class="text-center text-muted py-5">Belum ada pengaduan.</td></tr>
    @endforelse
    </tbody>
  </table></div>
  @if ($complaints->hasPages())<div class="card-body">{{ $complaints->links() }}</div>@endif
</div>
@endsection
