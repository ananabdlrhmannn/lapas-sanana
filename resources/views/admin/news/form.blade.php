@extends('admin.layout')
@section('title', $news->exists ? 'Ubah Berita' : 'Tulis Berita')
@include('admin.partials.editor')

@section('content')
<div class="page-heading">
  <h1>{{ $news->exists ? 'Ubah Berita' : 'Tulis Berita' }}</h1>
  <a href="{{ route('admin.news.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<form method="POST" action="{{ $news->exists ? route('admin.news.update', $news) : route('admin.news.store') }}" enctype="multipart/form-data">
  @csrf
  @if ($news->exists) @method('PUT') @endif
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card"><div class="card-body">
        <div class="mb-3"><label class="form-label fw-semibold">Judul *</label><input type="text" name="title" class="form-control form-control-lg" value="{{ old('title', $news->title) }}" required maxlength="250"></div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Slug URL</label>
          <div class="input-group"><span class="input-group-text">/berita/</span><input type="text" name="slug" class="form-control" value="{{ old('slug', $news->slug) }}" placeholder="otomatis dari judul"></div>
          <div class="form-text">Kosongkan agar dibuat otomatis. Mengubah slug berita lama akan mengubah alamat tautannya.</div>
        </div>
        <div class="mb-3"><label class="form-label fw-semibold">Isi Berita *</label><textarea name="content" class="form-control rich-editor">{{ old('content', $news->content) }}</textarea></div>
        <div><label class="form-label fw-semibold">Ringkasan</label><textarea name="excerpt" class="form-control" rows="3" maxlength="500" placeholder="Opsional — bila kosong diambil dari awal isi berita">{{ old('excerpt', $news->excerpt) }}</textarea></div>
      </div></div>
    </div>

    <div class="col-lg-4">
      <div class="card mb-4"><div class="card-header">Publikasi</div><div class="card-body">
        <div class="mb-3"><label class="form-label">Tanggal Publikasi</label><input type="datetime-local" name="published_at" class="form-control" value="{{ old('published_at', optional($news->published_at)->format('Y-m-d\TH:i')) }}"></div>
        <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" name="is_published" value="1" id="pub" @checked(old('is_published', $news->is_published))><label class="form-check-label" for="pub">Tayangkan di website</label></div>
        <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="is_featured" value="1" id="feat" @checked(old('is_featured', $news->is_featured))><label class="form-check-label" for="feat">Berita unggulan (carousel beranda bila slider kosong)</label></div>
        <button class="btn btn-accent w-100"><i class="bi bi-save"></i> Simpan</button>
      </div></div>

      <div class="card mb-4"><div class="card-header">Kategori</div><div class="card-body">
        <select name="category_id" class="form-select mb-2"><option value="">— Tanpa kategori —</option>@foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $news->category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select>
        <input type="text" name="new_category" class="form-control" placeholder="atau ketik kategori baru" value="{{ old('new_category') }}">
      </div></div>

      <div class="card"><div class="card-header">Gambar Utama</div><div class="card-body">
        @if ($news->thumbnail)
          <img src="{{ $news->thumbnail_url }}" class="img-fluid rounded mb-2" alt="">
          <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="remove_thumbnail" value="1" id="rm"><label class="form-check-label small" for="rm">Hapus gambar</label></div>
        @endif
        <input type="file" name="thumbnail" class="form-control" accept="image/jpeg,image/png,image/webp">
        <div class="form-text">JPG/PNG/WEBP, maks 5 MB. Gambar besar otomatis diperkecil.</div>
      </div></div>
    </div>
  </div>
</form>
@endsection
