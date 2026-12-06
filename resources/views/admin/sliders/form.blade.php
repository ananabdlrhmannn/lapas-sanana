@extends('admin.layout')
@section('title', $slider->exists ? 'Ubah Slide' : 'Tambah Slide')
@section('content')
<div class="page-heading"><h1>{{ $slider->exists ? 'Ubah Slide' : 'Tambah Slide' }}</h1><a href="{{ route('admin.sliders.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a></div>
<div class="card"><div class="card-body">
  <form method="POST" action="{{ $slider->exists ? route('admin.sliders.update', $slider) : route('admin.sliders.store') }}" enctype="multipart/form-data">@csrf @if ($slider->exists) @method('PUT') @endif
    <div class="row g-3">
      <div class="col-md-8"><label class="form-label">Judul *</label><input type="text" name="title" class="form-control" value="{{ old('title', $slider->title) }}" required maxlength="200"></div>
      <div class="col-md-4"><label class="form-label">Urutan</label><input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', $slider->sort_order ?? 0) }}"></div>
      <div class="col-12"><label class="form-label">Keterangan</label><textarea name="caption" class="form-control" rows="2" maxlength="400">{{ old('caption', $slider->caption) }}</textarea></div>
      <div class="col-12"><label class="form-label">Tautan (opsional)</label><input type="text" name="link" class="form-control" value="{{ old('link', $slider->link) }}" placeholder="/berita/judul-berita atau https://..."></div>
      <div class="col-md-8">
        <label class="form-label">Gambar {{ $slider->exists ? '' : '*' }}</label>
        @if ($slider->image)<img src="{{ $slider->image_url }}" class="img-fluid rounded mb-2 d-block" style="max-height:200px" alt="">@endif
        <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp" @required(! $slider->exists)>
        <div class="form-text">Rasio 16:9 disarankan (mis. 1600×900 px).</div>
      </div>
      <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="act" @checked(old('is_active', $slider->is_active))><label class="form-check-label" for="act">Aktif</label></div></div>
      <div class="col-12"><button class="btn btn-accent"><i class="bi bi-save"></i> Simpan</button></div>
    </div>
  </form>
</div></div>
@endsection
