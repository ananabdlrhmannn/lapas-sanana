@extends('admin.layout')
@section('title', 'Galeri Foto')
@section('content')
<div class="page-heading"><h1>Galeri Foto</h1></div>
<div class="card mb-4"><div class="card-header">Unggah Foto</div><div class="card-body">
  <form method="POST" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data" class="row g-3">@csrf
    <div class="col-md-4"><input type="text" name="title" class="form-control" placeholder="Judul (opsional, berlaku untuk semua foto)" maxlength="200"></div>
    <div class="col-md-4"><input type="file" name="images[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple required></div>
    <div class="col-md-4 d-grid"><button class="btn btn-accent"><i class="bi bi-upload"></i> Unggah (maks 20 foto)</button></div>
  </form>
</div></div>
<div class="row g-3">
  @forelse ($galleries as $g)
    <div class="col-sm-6 col-lg-4 col-xxl-3">
      <div class="card gallery-tile h-100">
        <img src="{{ $g->image_url }}" alt="">
        <div class="card-body">
          <form method="POST" action="{{ route('admin.galleries.update', $g) }}">@csrf @method('PUT')
            <input type="text" name="title" value="{{ $g->title }}" class="form-control form-control-sm mb-2" required maxlength="200">
            <div class="d-flex gap-2 align-items-center">
              <input type="number" name="sort_order" value="{{ $g->sort_order }}" class="form-control form-control-sm" style="width:80px" min="0" title="Urutan">
              <div class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox" name="is_published" value="1" @checked($g->is_published) title="Tampil"></div>
              <button class="btn btn-sm btn-light ms-auto" title="Simpan"><i class="bi bi-check-lg"></i></button>
            </div>
          </form>
          <form method="POST" action="{{ route('admin.galleries.destroy', $g) }}" class="mt-2" data-confirm="Hapus foto ini?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger w-100"><i class="bi bi-trash"></i> Hapus</button></form>
        </div>
      </div>
    </div>
  @empty
    <div class="col-12"><div class="alert alert-light border">Belum ada foto.</div></div>
  @endforelse
</div>
<div class="mt-4">{{ $galleries->links() }}</div>
@endsection
