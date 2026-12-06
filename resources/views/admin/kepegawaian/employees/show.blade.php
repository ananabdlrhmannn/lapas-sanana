@extends('admin.layout')
@section('title', $employee->name)
@section('content')
<div class="page-heading">
  <h1>Profil Pegawai</h1>
  <div class="d-flex gap-2"><a href="{{ route('admin.kepegawaian.employees.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i></a><button onclick="window.print()" class="btn btn-light"><i class="bi bi-printer"></i> Cetak</button><a href="{{ route('admin.kepegawaian.employees.edit', $employee) }}" class="btn btn-accent"><i class="bi bi-pencil"></i> Ubah</a></div>
</div>
<div class="row g-4">
  <div class="col-xl-7">
    <div class="card mb-4"><div class="card-body d-flex gap-4">
      @if ($employee->photo)<img src="{{ route('admin.kepegawaian.employees.photo', $employee) }}" class="rounded" style="width:120px;height:150px;object-fit:cover" alt="">
      @else<div class="rounded bg-light d-flex align-items-center justify-content-center text-secondary" style="width:120px;height:150px"><i class="bi bi-person fs-1"></i></div>@endif
      <div>
        <h2 class="h4 fw-bold mb-1">{{ $employee->name }}</h2>
        <div class="text-muted mb-2">NIP. {{ $employee->nip_formatted ?: '—' }}</div>
        <div><span class="badge text-bg-dark">{{ $employee->employment_status }}</span> @unless ($employee->is_active)<span class="badge text-bg-secondary">Nonaktif</span>@endunless</div>
        <div class="mt-2">{{ $employee->position }}</div><div class="small text-muted">{{ $employee->unit }}</div>
      </div>
    </div></div>
    <div class="card"><div class="card-body"><table class="table mb-0">
      <tr><th style="width:38%">Pangkat / Golongan</th><td>{{ $employee->rank_label ?: '—' }}</td></tr>
      <tr><th>TMT Pangkat</th><td>{{ $employee->rank_tmt ? tanggal_id($employee->rank_tmt) : '—' }} @if ($employee->next_promotion)<span class="small text-muted">· perkiraan KP berikutnya {{ tanggal_id($employee->next_promotion, 'M Y') }}</span>@endif</td></tr>
      <tr><th>TMT Jabatan</th><td>{{ $employee->position_tmt ? tanggal_id($employee->position_tmt) : '—' }}</td></tr>
      <tr><th>Tempat, Tanggal Lahir</th><td>{{ collect([$employee->birth_place, $employee->birth_date ? tanggal_id($employee->birth_date).' ('.$employee->age.' th)' : null])->filter()->implode(', ') ?: '—' }}</td></tr>
      <tr><th>Jenis Kelamin</th><td>{{ ['L' => 'Laki-laki', 'P' => 'Perempuan'][$employee->gender] ?? '—' }}</td></tr>
      <tr><th>Pendidikan</th><td>{{ $employee->education ?: '—' }}</td></tr>
      <tr><th>Kontak</th><td>{{ $employee->phone ?: '—' }} {{ $employee->email ? '· '.$employee->email : '' }}</td></tr>
      <tr><th>Alamat</th><td>{{ $employee->address ?: '—' }}</td></tr>
      <tr><th>Perkiraan Pensiun (BUP {{ $employee->retirement_age }})</th><td>{{ $employee->retirement_date ? tanggal_id($employee->retirement_date) : '—' }}</td></tr>
      @if ($employee->notes)<tr><th>Catatan</th><td>{!! nl2br(e($employee->notes)) !!}</td></tr>@endif
    </table></div></div>
  </div>
  <div class="col-xl-5">
    <div class="card mb-4"><div class="card-header">Dokumen Kepegawaian</div>
      <ul class="list-group list-group-flush">
        @forelse ($employee->documents as $d)
          <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
            <a href="{{ route('admin.kepegawaian.documents.show', $d) }}" target="_blank" class="text-decoration-none small"><i class="bi {{ $d->is_image ? 'bi-file-earmark-image text-primary' : 'bi-file-earmark-pdf text-danger' }}"></i> <strong>{{ $d->type }}</strong><br><span class="text-muted">{{ $d->title }}</span></a>
            <span class="text-nowrap"><a href="{{ route('admin.kepegawaian.documents.show', $d) }}?download=1" class="btn btn-sm btn-light"><i class="bi bi-download"></i></a>
            <form action="{{ route('admin.kepegawaian.documents.destroy', $d) }}" method="POST" class="d-inline" data-confirm="Hapus dokumen ini?">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form></span>
          </li>
        @empty
          <li class="list-group-item text-muted small">Belum ada dokumen.</li>
        @endforelse
      </ul>
      <div class="card-body border-top">
        <form method="POST" action="{{ route('admin.kepegawaian.documents.store', $employee) }}" enctype="multipart/form-data">@csrf
          <div class="row g-2">
            <div class="col-md-6"><select name="type" class="form-select form-select-sm">@foreach (\App\Models\Kepegawaian\Employee::DOCUMENT_TYPES as $t)<option>{{ $t }}</option>@endforeach</select></div>
            <div class="col-md-6"><input type="text" name="title" class="form-control form-control-sm" placeholder="Judul (opsional)" maxlength="150"></div>
            <div class="col-12"><input type="file" name="files[]" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png" multiple required></div>
            <div class="col-12"><button class="btn btn-accent btn-sm w-100"><i class="bi bi-upload"></i> Unggah Dokumen</button></div>
          </div>
        </form>
        <div class="form-text">PDF/JPG/PNG maks 10 MB. Disimpan privat, hanya bisa dibuka bagian Kepegawaian & Administrator.</div>
      </div>
    </div>
    <form method="POST" action="{{ route('admin.kepegawaian.employees.destroy', $employee) }}" data-confirm="Hapus data pegawai ini beserta semua dokumennya? Untuk pegawai pensiun/mutasi, cukup nonaktifkan.">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus Data Pegawai</button></form>
  </div>
</div>
@endsection
