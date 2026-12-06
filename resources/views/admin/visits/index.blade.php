@extends('admin.layout')
@section('title', 'Kunjungan')
@section('content')
<div class="page-heading"><h1>Pendaftaran Kunjungan</h1></div>
<div class="card">
  <div class="card-body border-bottom">
    <form class="row g-2">
      <div class="col-md-4"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama pengunjung / warga binaan"></div>
      <div class="col-md-3"><input type="date" name="date" value="{{ request('date') }}" class="form-control"></div>
      <div class="col-md-3"><select name="status" class="form-select"><option value="">Semua status</option>@foreach (\App\Models\Visit::STATUSES as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach</select></div>
      <div class="col-md-2 d-grid"><button class="btn btn-outline-secondary">Filter</button></div>
    </form>
  </div>
  <div class="table-responsive"><table class="table table-hover mb-0">
    <thead><tr><th>Pengunjung</th><th>Warga Binaan</th><th>Jadwal</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse ($visits as $v)
      <tr>
        <td>{{ $v->visitor_name }}<div class="small text-muted">{{ $v->phone }}</div></td>
        <td>{{ $v->prisoner_name }}<div class="small text-muted">{{ $v->relationship }}</div></td>
        <td class="small text-nowrap">{{ tanggal_id($v->visit_date, 'd M Y') }} {{ $v->session }}</td>
        <td><span class="badge text-bg-{{ ['menunggu' => 'warning', 'disetujui' => 'success', 'ditolak' => 'danger', 'selesai' => 'secondary'][$v->status] ?? 'light' }}">{{ \App\Models\Visit::STATUSES[$v->status] ?? $v->status }}</span></td>
        <td class="text-end text-nowrap">
          <a href="https://wa.me/{{ $v->whatsapp_number }}" target="_blank" rel="noopener" class="btn btn-sm btn-light text-success" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
          <a href="{{ route('admin.visits.show', $v) }}" class="btn btn-sm btn-light">Detail</a>
        </td>
      </tr>
    @empty
      <tr><td colspan="5" class="text-center text-muted py-5">Belum ada pendaftaran.</td></tr>
    @endforelse
    </tbody>
  </table></div>
  @if ($visits->hasPages())<div class="card-body">{{ $visits->links() }}</div>@endif
</div>
@endsection
