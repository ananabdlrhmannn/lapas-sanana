@extends('admin.layout')
@section('title', $member->exists ? 'Ubah Anggota' : 'Tambah Anggota')
@section('content')
<div class="page-heading"><h1>{{ $member->exists ? 'Ubah Anggota' : 'Tambah Anggota' }}</h1><a href="{{ $member->exists ? route('admin.koperasi.members.show', $member) : route('admin.koperasi.members.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a></div>
<div class="card" style="max-width:820px"><div class="card-body">
  <form method="POST" action="{{ $member->exists ? route('admin.koperasi.members.update', $member) : route('admin.koperasi.members.store') }}">@csrf @if ($member->exists) @method('PUT') @endif
    <div class="row g-3">
      @if ($employees->isNotEmpty())
      <div class="col-12">
        <label class="form-label">Ambil dari data pegawai (opsional)</label>
        <select name="employee_id" id="empSelect" class="form-select">
          <option value="">— Bukan dari data pegawai / isi manual —</option>
          @foreach ($employees as $e)<option value="{{ $e->id }}" data-name="{{ $e->name }}" data-nip="{{ $e->nip }}" data-phone="{{ $e->phone }}" @selected(old('employee_id', $member->employee_id) == $e->id)>{{ $e->name }}{{ $e->nip ? ' — '.$e->nip : '' }}</option>@endforeach
        </select>
      </div>
      @endif
      <div class="col-md-4"><label class="form-label">No. Anggota *</label><input type="text" name="member_no" class="form-control" value="{{ old('member_no', $member->member_no) }}" required maxlength="20"></div>
      <div class="col-md-8"><label class="form-label">Nama *</label><input type="text" name="name" id="mName" class="form-control" value="{{ old('name', $member->name) }}" required maxlength="150"></div>
      <div class="col-md-6"><label class="form-label">NIP</label><input type="text" name="nip" id="mNip" class="form-control" value="{{ old('nip', $member->nip) }}" maxlength="21" inputmode="numeric"></div>
      <div class="col-md-6"><label class="form-label">No. HP</label><input type="text" name="phone" id="mPhone" class="form-control" value="{{ old('phone', $member->phone) }}" maxlength="30"></div>
      <div class="col-md-6"><label class="form-label">Tanggal Bergabung</label><input type="date" name="joined_at" class="form-control" value="{{ old('joined_at', optional($member->joined_at)->toDateString()) }}"></div>
      <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select"><option value="aktif">Aktif</option><option value="keluar" @selected(old('status', $member->status) === 'keluar')>Keluar</option></select></div>
      <div class="col-12"><label class="form-label">Catatan</label><textarea name="notes" class="form-control" rows="2">{{ old('notes', $member->notes) }}</textarea></div>
      <div class="col-12"><button class="btn btn-accent"><i class="bi bi-save"></i> Simpan</button></div>
    </div>
  </form>
</div></div>
@endsection
@push('scripts')
<script>
  document.getElementById('empSelect')?.addEventListener('change', e => {
    const o = e.target.selectedOptions[0]; if (!o || !o.value) return;
    document.getElementById('mName').value = o.dataset.name; document.getElementById('mNip').value = o.dataset.nip || ''; document.getElementById('mPhone').value = o.dataset.phone || '';
  });
</script>
@endpush
