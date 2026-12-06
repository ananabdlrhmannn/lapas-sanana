@extends('admin.layout')
@section('title', $official->exists ? 'Ubah Pejabat' : 'Tambah Pejabat')
@section('content')
<div class="page-heading">
  <h1>{{ $official->exists ? 'Ubah Pejabat' : 'Tambah Pejabat' }}</h1>
  <a href="{{ route('admin.officials.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>
<div class="card" style="max-width:820px"><div class="card-body">
  <form method="POST" action="{{ $official->exists ? route('admin.officials.update', $official) : route('admin.officials.store') }}" enctype="multipart/form-data">
    @csrf
    @if ($official->exists) @method('PUT') @endif
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label fw-semibold">Nama Lengkap & Gelar *</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $official->name) }}" required maxlength="150" placeholder="mis. Ahmad Fulan, S.H., M.H.">
      </div>
      <div class="col-md-6">
        <label class="form-label fw-semibold">Jabatan *</label>
        <input type="text" name="position" class="form-control" value="{{ old('position', $official->position) }}" required maxlength="150" list="jabatan-list" placeholder="mis. Kepala Lembaga Pemasyarakatan">
        <datalist id="jabatan-list">
          <option value="Kepala Lembaga Pemasyarakatan">
          <option value="Kepala Subbagian Tata Usaha">
          <option value="Kepala Kesatuan Pengamanan Lapas">
          <option value="Kepala Seksi Binadik dan Giatja">
          <option value="Kepala Seksi Administrasi Keamanan dan Ketertiban">
          <option value="Kepala Urusan Umum">
          <option value="Kepala Urusan Kepegawaian dan Keuangan">
          <option value="Kepala Subseksi Registrasi dan Bimbingan Kemasyarakatan">
          <option value="Kepala Subseksi Kegiatan Kerja">
          <option value="Kepala Subseksi Keamanan">
          <option value="Kepala Subseksi Pelaporan dan Tata Tertib">
        </datalist>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-semibold">NIP</label>
        <input type="text" name="nip" class="form-control" value="{{ old('nip', $official->nip_formatted) }}" inputmode="numeric" maxlength="21" placeholder="18 digit, boleh dengan spasi">
        <div class="form-text">Kosongkan bila tidak ada NIP.</div>
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold">Tingkat *</label>
        <select name="level" class="form-select">
          @foreach (\App\Models\Official::LEVELS as $k => $v)<option value="{{ $k }}" @selected((int) old('level', $official->level) === $k)>{{ $v }}</option>@endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold">Urutan</label>
        <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', $official->sort_order ?? 0) }}">
      </div>
      <div class="col-md-8">
        <label class="form-label fw-semibold">Foto (opsional)</label>
        @if ($official->photo)
          <div class="d-flex align-items-center gap-3 mb-2">
            <img src="{{ $official->photo_url }}" alt="" class="rounded-circle" style="width:72px;height:72px;object-fit:cover">
            <div class="form-check"><input class="form-check-input" type="checkbox" name="remove_photo" value="1" id="rmp"><label class="form-check-label small" for="rmp">Hapus foto</label></div>
          </div>
        @endif
        <input type="file" name="photo" class="form-control" accept="image/jpeg,image/png,image/webp">
        <div class="form-text">Foto formal, sebaiknya persegi. Maks 4 MB.</div>
      </div>
      <div class="col-md-4 d-flex align-items-end">
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="act" @checked(old('is_active', $official->is_active))><label class="form-check-label" for="act">Tampilkan di website</label></div>
      </div>
      <div class="col-12"><button class="btn btn-accent"><i class="bi bi-save"></i> Simpan</button></div>
    </div>
  </form>
</div></div>
@endsection
