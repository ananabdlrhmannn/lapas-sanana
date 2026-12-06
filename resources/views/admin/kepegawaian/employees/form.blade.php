@extends('admin.layout')
@section('title', $employee->exists ? 'Ubah Pegawai' : 'Tambah Pegawai')
@section('content')
@php $E = \App\Models\Kepegawaian\Employee::class; @endphp
<div class="page-heading"><h1>{{ $employee->exists ? 'Ubah Data Pegawai' : 'Tambah Pegawai' }}</h1><a href="{{ $employee->exists ? route('admin.kepegawaian.employees.show', $employee) : route('admin.kepegawaian.employees.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a></div>
<form method="POST" action="{{ $employee->exists ? route('admin.kepegawaian.employees.update', $employee) : route('admin.kepegawaian.employees.store') }}" enctype="multipart/form-data">@csrf @if ($employee->exists) @method('PUT') @endif
<div class="row g-4">
  <div class="col-lg-8">
    <div class="card mb-4"><div class="card-header">Identitas</div><div class="card-body"><div class="row g-3">
      <div class="col-md-8"><label class="form-label fw-semibold">Nama Lengkap & Gelar *</label><input type="text" name="name" class="form-control" value="{{ old('name', $employee->name) }}" required maxlength="150"></div>
      <div class="col-md-4"><label class="form-label fw-semibold">Jenis Kelamin</label><select name="gender" class="form-select"><option value="">—</option><option value="L" @selected(old('gender', $employee->gender) === 'L')>Laki-laki</option><option value="P" @selected(old('gender', $employee->gender) === 'P')>Perempuan</option></select></div>
      <div class="col-md-6"><label class="form-label fw-semibold">NIP</label><input type="text" name="nip" class="form-control" value="{{ old('nip', $employee->nip_formatted) }}" maxlength="21" inputmode="numeric" placeholder="18 digit"></div>
      <div class="col-md-3"><label class="form-label fw-semibold">Tempat Lahir</label><input type="text" name="birth_place" class="form-control" value="{{ old('birth_place', $employee->birth_place) }}" maxlength="100"></div>
      <div class="col-md-3"><label class="form-label fw-semibold">Tanggal Lahir</label><input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', optional($employee->birth_date)->toDateString()) }}"></div>
      <div class="col-md-6"><label class="form-label fw-semibold">Pendidikan Terakhir</label><input type="text" name="education" class="form-control" value="{{ old('education', $employee->education) }}" maxlength="100" placeholder="mis. S1 Hukum"></div>
      <div class="col-md-3"><label class="form-label fw-semibold">No. HP</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $employee->phone) }}" maxlength="30"></div>
      <div class="col-md-3"><label class="form-label fw-semibold">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $employee->email) }}" maxlength="150"></div>
      <div class="col-12"><label class="form-label fw-semibold">Alamat</label><textarea name="address" class="form-control" rows="2" maxlength="500">{{ old('address', $employee->address) }}</textarea></div>
    </div></div></div>
    <div class="card"><div class="card-header">Kepegawaian</div><div class="card-body"><div class="row g-3">
      <div class="col-md-4"><label class="form-label fw-semibold">Status *</label><select name="employment_status" class="form-select">@foreach ($E::STATUSES as $s)<option @selected(old('employment_status', $employee->employment_status) === $s)>{{ $s }}</option>@endforeach</select></div>
      <div class="col-md-4"><label class="form-label fw-semibold">Golongan</label><select name="grade" id="grade" class="form-select"><option value="">—</option>@foreach ($E::GRADES as $g => $r)<option value="{{ $g }}" data-rank="{{ $r }}" @selected(old('grade', $employee->grade) === $g)>{{ $g }} — {{ $r }}</option>@endforeach</select></div>
      <div class="col-md-4"><label class="form-label fw-semibold">TMT Pangkat</label><input type="date" name="rank_tmt" class="form-control" value="{{ old('rank_tmt', optional($employee->rank_tmt)->toDateString()) }}"></div>
      <div class="col-md-12"><label class="form-label fw-semibold">Pangkat</label><input type="text" name="rank" id="rank" class="form-control" value="{{ old('rank', $employee->rank) }}" maxlength="60" placeholder="otomatis dari golongan"></div>
      <div class="col-md-8"><label class="form-label fw-semibold">Jabatan</label><input type="text" name="position" class="form-control" value="{{ old('position', $employee->position) }}" maxlength="150"></div>
      <div class="col-md-4"><label class="form-label fw-semibold">TMT Jabatan</label><input type="date" name="position_tmt" class="form-control" value="{{ old('position_tmt', optional($employee->position_tmt)->toDateString()) }}"></div>
      <div class="col-md-8"><label class="form-label fw-semibold">Bagian / Seksi</label><input type="text" name="unit" class="form-control" value="{{ old('unit', $employee->unit) }}" list="unitList" maxlength="100"><datalist id="unitList">@foreach ($E::UNITS as $u)<option value="{{ $u }}">@endforeach</datalist></div>
      <div class="col-md-4"><label class="form-label fw-semibold">Batas Usia Pensiun</label><input type="number" name="retirement_age" class="form-control" min="50" max="70" value="{{ old('retirement_age', $employee->retirement_age ?? 58) }}"></div>
      <div class="col-12"><label class="form-label fw-semibold">Catatan</label><textarea name="notes" class="form-control" rows="2" maxlength="2000">{{ old('notes', $employee->notes) }}</textarea></div>
    </div></div></div>
  </div>
  <div class="col-lg-4">
    <div class="card mb-4"><div class="card-header">Foto</div><div class="card-body">
      @if ($employee->photo)
        <img src="{{ route('admin.kepegawaian.employees.photo', $employee) }}" class="rounded mb-2" style="width:120px;height:150px;object-fit:cover" alt="">
        <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="remove_photo" value="1" id="rmp"><label class="form-check-label small" for="rmp">Hapus foto</label></div>
      @endif
      <input type="file" name="photo" class="form-control" accept="image/jpeg,image/png,image/webp">
    </div></div>
    <div class="card mb-4"><div class="card-body"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="act" @checked(old('is_active', $employee->is_active))><label class="form-check-label" for="act">Pegawai aktif</label></div><div class="form-text">Nonaktifkan bila pensiun/mutasi; data tetap tersimpan.</div></div></div>
    <button class="btn btn-accent btn-lg w-100"><i class="bi bi-save"></i> Simpan</button>
  </div>
</div>
</form>
@endsection
@push('scripts')
<script>document.getElementById('grade').addEventListener('change', e => { const r = e.target.selectedOptions[0]?.dataset.rank; if (r) document.getElementById('rank').value = r; });</script>
@endpush
