@extends('admin.layout')
@section('title', $page->exists ? 'Ubah Halaman' : 'Tambah Halaman')
@include('admin.partials.editor')
@section('content')
<div class="page-heading"><h1>{{ $page->exists ? 'Ubah Halaman' : 'Tambah Halaman' }}</h1><a href="{{ route('admin.pages.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a></div>
<form method="POST" action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}" enctype="multipart/form-data">@csrf @if ($page->exists) @method('PUT') @endif
  <div class="row g-4">
    <div class="col-lg-8"><div class="card"><div class="card-body">
      <div class="mb-3"><label class="form-label fw-semibold">Judul *</label><input type="text" name="title" class="form-control form-control-lg" value="{{ old('title', $page->title) }}" required maxlength="200"></div>
      <div class="mb-3"><label class="form-label fw-semibold">Slug</label><div class="input-group"><span class="input-group-text">/halaman/</span><input type="text" name="slug" class="form-control" value="{{ old('slug', $page->slug) }}" placeholder="otomatis dari judul"></div></div>
      <div><label class="form-label fw-semibold">Isi Halaman</label><textarea name="content" class="form-control rich-editor">{{ old('content', $page->content) }}</textarea></div>
    </div></div></div>
    <div class="col-lg-4">
      <div class="card mb-4"><div class="card-header">Pengaturan</div><div class="card-body">
        <div class="mb-3"><label class="form-label">Grup Menu</label><select name="menu_group" class="form-select">@foreach (\App\Models\Page::GROUPS as $k => $v)<option value="{{ $k }}" @selected(old('menu_group', $page->menu_group) === $k)>{{ $v }}</option>@endforeach</select></div>
        <div class="mb-3"><label class="form-label">Urutan</label><input type="number" name="sort_order" min="0" class="form-control" value="{{ old('sort_order', $page->sort_order ?? 0) }}"></div>
        <div class="mb-3"><label class="form-label">Tautan Eksternal</label><input type="url" name="external_url" class="form-control" value="{{ old('external_url', $page->external_url) }}" placeholder="Opsional, mis. https://..."><div class="form-text">Bila diisi, menu langsung membuka tautan ini.</div></div>
        <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="is_published" value="1" id="pub" @checked(old('is_published', $page->is_published))><label class="form-check-label" for="pub">Tayang</label></div>
        <button class="btn btn-accent w-100"><i class="bi bi-save"></i> Simpan</button>
      </div></div>
      <div class="card"><div class="card-header">Lampiran Dokumen</div><div class="card-body">
        @if ($page->attachment)
          <p class="small"><a href="{{ $page->attachment_url }}" target="_blank"><i class="bi bi-paperclip"></i> {{ basename($page->attachment) }}</a></p>
          <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="remove_attachment" value="1" id="rma"><label class="form-check-label small" for="rma">Hapus lampiran</label></div>
        @endif
        <input type="file" name="attachment" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
        <div class="form-text">PDF/Word/Excel/Gambar, maks 20 MB. PDF ditampilkan langsung di halaman.</div>
      </div></div>
    </div>
  </div>
</form>
@endsection
