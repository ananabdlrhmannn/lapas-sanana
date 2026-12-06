@extends('admin.layout')
@section('title', $asset->exists ? 'Ubah Aset' : 'Tambah Aset')
@section('content')
<div class="page-heading"><h1>{{ $asset->exists ? 'Ubah Aset' : 'Tambah Aset' }}</h1><a href="{{ $asset->exists ? route('admin.bmn.assets.show', $asset) : route('admin.bmn.assets.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a></div>
<form method="POST" action="{{ $asset->exists ? route('admin.bmn.assets.update', $asset) : route('admin.bmn.assets.store') }}" enctype="multipart/form-data">@csrf @if ($asset->exists) @method('PUT') @endif
<div class="row g-4">
  <div class="col-lg-8"><div class="card"><div class="card-body"><div class="row g-3">
    <div class="col-md-5"><label class="form-label fw-semibold">Kode Barang *</label><input type="text" name="code" class="form-control" value="{{ old('code', $asset->code) }}" required maxlength="30" placeholder="mis. 3.10.01.02.001"></div>
    <div class="col-md-3"><label class="form-label fw-semibold">NUP</label><input type="text" name="nup" class="form-control" value="{{ old('nup', $asset->nup) }}" maxlength="20"></div>
    <div class="col-md-4"><label class="form-label fw-semibold">Kategori *</label><select name="category" class="form-select" required>@foreach (\App\Models\Bmn\Asset::CATEGORIES as $c)<option @selected(old('category', $asset->category) === $c)>{{ $c }}</option>@endforeach</select></div>
    <div class="col-md-7"><label class="form-label fw-semibold">Nama Barang *</label><input type="text" name="name" class="form-control" value="{{ old('name', $asset->name) }}" required maxlength="200"></div>
    <div class="col-md-5"><label class="form-label fw-semibold">Merek / Tipe</label><input type="text" name="brand" class="form-control" value="{{ old('brand', $asset->brand) }}" maxlength="150"></div>
    <div class="col-12"><label class="form-label fw-semibold">Spesifikasi / Uraian</label><textarea name="specification" class="form-control" rows="3" maxlength="2000">{{ old('specification', $asset->specification) }}</textarea></div>
    <div class="col-md-4"><label class="form-label fw-semibold">Tanggal Perolehan</label><input type="date" name="acquired_at" class="form-control" value="{{ old('acquired_at', optional($asset->acquired_at)->toDateString()) }}"></div>
    <div class="col-md-4"><label class="form-label fw-semibold">Nilai Satuan (Rp)</label><input type="text" name="value" class="form-control money" value="{{ old('value', $asset->value) }}" inputmode="numeric"></div>
    <div class="col-md-2"><label class="form-label fw-semibold">Jumlah</label><input type="number" name="quantity" class="form-control" min="1" value="{{ old('quantity', $asset->quantity) }}" required></div>
    <div class="col-md-2"><label class="form-label fw-semibold">Satuan</label><input type="text" name="unit" class="form-control" value="{{ old('unit', $asset->unit) }}" required maxlength="20"></div>
    <div class="col-md-4"><label class="form-label fw-semibold">Kondisi *</label><select name="condition" class="form-select">@foreach (\App\Models\Bmn\Asset::CONDITIONS as $c)<option @selected(old('condition', $asset->condition) === $c)>{{ $c }}</option>@endforeach</select></div>
    <div class="col-md-4"><label class="form-label fw-semibold">Status *</label><select name="status" class="form-select">@foreach (\App\Models\Bmn\Asset::STATUSES as $c)<option @selected(old('status', $asset->status) === $c)>{{ $c }}</option>@endforeach</select></div>
    <div class="col-md-4"><label class="form-label fw-semibold">Lokasi / Ruangan</label><input type="text" name="location" class="form-control" value="{{ old('location', $asset->location) }}" list="locs" maxlength="150"><datalist id="locs">@foreach ($locations as $l)<option value="{{ $l }}">@endforeach</datalist></div>
    <div class="col-md-6"><label class="form-label fw-semibold">Penanggung Jawab / Pemakai</label><input type="text" name="holder" class="form-control" value="{{ old('holder', $asset->holder) }}" maxlength="150"></div>
    <div class="col-12"><label class="form-label fw-semibold">Keterangan</label><textarea name="notes" class="form-control" rows="2" maxlength="2000">{{ old('notes', $asset->notes) }}</textarea></div>
  </div></div></div></div>
  <div class="col-lg-4">
    <div class="card mb-4"><div class="card-header">{{ $asset->exists ? 'Tambah File' : 'Foto & Dokumen' }}</div><div class="card-body">
      <label class="form-label small fw-semibold"><i class="bi bi-image"></i> Foto barang (boleh banyak)</label>
      <input type="file" name="images[]" class="form-control mb-3" accept="image/jpeg,image/png,image/webp" multiple>
      <label class="form-label small fw-semibold"><i class="bi bi-file-earmark-pdf"></i> Dokumen PDF (BAST, kuitansi, sertifikat, BPKB, dsb.)</label>
      <input type="file" name="documents[]" class="form-control" accept="application/pdf" multiple>
      <div class="form-text">Foto maks 8 MB, PDF maks 20 MB per file. Disimpan privat — hanya bisa dibuka staf yang login.</div>
    </div></div>
    <button class="btn btn-accent btn-lg w-100"><i class="bi bi-save"></i> Simpan Aset</button>
  </div>
</div>
</form>
@endsection
