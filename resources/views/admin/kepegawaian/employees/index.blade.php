@extends('admin.layout')
@section('title', 'Data Pegawai')
@section('content')
<div class="page-heading">
  <h1>Data Pegawai</h1>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.kepegawaian.employees.export', request()->query()) }}" class="btn btn-light"><i class="bi bi-file-earmark-spreadsheet"></i> Excel (CSV)</a>
    <a href="{{ route('admin.kepegawaian.employees.create') }}" class="btn btn-accent"><i class="bi bi-person-plus"></i> Tambah Pegawai</a>
  </div>
</div>
<div class="row g-3 mb-4">
  @foreach (\App\Models\Kepegawaian\Employee::STATUSES as $st)
    <div class="col-6 col-md-2"><a href="{{ route('admin.kepegawaian.employees.index', ['status' => $st]) }}" class="text-decoration-none"><div class="card"><div class="card-body py-3"><div class="small text-muted">{{ $st }}</div><div class="fs-4 fw-bold text-dark">{{ $byStatus[$st] ?? 0 }}</div></div></div></a></div>
  @endforeach
  <div class="col-6 col-md-2"><div class="card"><div class="card-body py-3"><div class="small text-muted">Laki-laki</div><div class="fs-4 fw-bold">{{ $byGender['L'] ?? 0 }}</div></div></div></div>
  <div class="col-6 col-md-2"><div class="card"><div class="card-body py-3"><div class="small text-muted">Perempuan</div><div class="fs-4 fw-bold">{{ $byGender['P'] ?? 0 }}</div></div></div></div>
</div>
<div class="card">
  <div class="card-body border-bottom"><form class="row g-2">
    <div class="col-md-3"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama, NIP, jabatan"></div>
    <div class="col-md-2"><select name="status" class="form-select"><option value="">Semua status</option>@foreach (\App\Models\Kepegawaian\Employee::STATUSES as $s)<option @selected(request('status') === $s)>{{ $s }}</option>@endforeach</select></div>
    <div class="col-md-3"><select name="unit" class="form-select"><option value="">Semua bagian</option>@foreach ($units as $u)<option @selected(request('unit') === $u)>{{ $u }}</option>@endforeach</select></div>
    <div class="col-md-2"><select name="grade" class="form-select"><option value="">Golongan</option>@foreach (array_keys(\App\Models\Kepegawaian\Employee::GRADES) as $g)<option @selected(request('grade') === $g)>{{ $g }}</option>@endforeach</select></div>
    <div class="col-md-2 d-flex gap-1"><select name="aktif" class="form-select"><option value="1">Aktif</option><option value="0" @selected(request('aktif') === '0')>Nonaktif</option></select><button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button></div>
  </form></div>
  <div class="table-responsive"><table class="table table-hover mb-0">
    <thead><tr><th></th><th>Nama / NIP</th><th>Pangkat / Gol.</th><th>Jabatan</th><th>Status</th><th>Dok.</th><th></th></tr></thead>
    <tbody>
    @forelse ($employees as $e)
      <tr>
        <td style="width:56px">@if ($e->photo)<img src="{{ route('admin.kepegawaian.employees.photo', $e) }}" class="rounded-circle" style="width:42px;height:42px;object-fit:cover" alt="">@else<span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-secondary" style="width:42px;height:42px"><i class="bi bi-person"></i></span>@endif</td>
        <td><div class="fw-semibold">{{ $e->name }}</div><div class="small text-muted">{{ $e->nip_formatted ?: 'Tanpa NIP' }}</div></td>
        <td class="small">{{ $e->rank_label ?: '—' }}</td>
        <td class="small">{{ $e->position ?: '—' }}<div class="text-muted">{{ $e->unit }}</div></td>
        <td><span class="badge text-bg-light">{{ $e->employment_status }}</span></td>
        <td class="small">{{ $e->documents_count ?: '—' }}</td>
        <td class="text-end"><a href="{{ route('admin.kepegawaian.employees.show', $e) }}" class="btn btn-sm btn-light">Detail</a></td>
      </tr>
    @empty
      <tr><td colspan="7" class="text-center text-muted py-5">Belum ada data pegawai.</td></tr>
    @endforelse
    </tbody>
  </table></div>
  @if ($employees->hasPages())<div class="card-body">{{ $employees->links() }}</div>@endif
</div>
@endsection
