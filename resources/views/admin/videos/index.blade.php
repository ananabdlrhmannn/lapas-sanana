@extends('admin.layout')
@section('title', 'Video')
@section('content')
<div class="page-heading"><h1>Video YouTube</h1></div>
<div class="row g-4">
  <div class="col-lg-4">
    <div class="card"><div class="card-header">Tambah Video</div><div class="card-body">
      <form method="POST" action="{{ route('admin.videos.store') }}">@csrf
        <div class="mb-3"><label class="form-label">Judul *</label><input type="text" name="title" class="form-control" required maxlength="200" value="{{ old('title') }}"></div>
        <div class="mb-3"><label class="form-label">Link YouTube *</label><input type="text" name="url" class="form-control" required placeholder="https://youtu.be/..." value="{{ old('url') }}"></div>
        <div class="mb-3"><label class="form-label">Keterangan</label><textarea name="description" class="form-control" rows="2" maxlength="500">{{ old('description') }}</textarea></div>
        <input type="hidden" name="is_published" value="1">
        <button class="btn btn-accent w-100"><i class="bi bi-plus-lg"></i> Tambah</button>
      </form>
    </div></div>
  </div>
  <div class="col-lg-8">
    @forelse ($videos as $v)
      <div class="card mb-3"><div class="card-body d-flex gap-3">
        <img src="{{ $v->thumb_url }}" alt="" style="width:160px;height:90px;object-fit:cover" class="rounded">
        <form method="POST" action="{{ route('admin.videos.update', $v) }}" class="flex-grow-1">@csrf @method('PUT')
          <input type="text" name="title" value="{{ $v->title }}" class="form-control form-control-sm mb-2" required>
          <input type="text" name="url" value="https://youtu.be/{{ $v->youtube_id }}" class="form-control form-control-sm mb-2" required>
          <div class="d-flex align-items-center gap-2">
            <div class="form-check form-switch mb-0"><input type="hidden" name="is_published" value="0"><input class="form-check-input" type="checkbox" name="is_published" value="1" id="v{{ $v->id }}" @checked($v->is_published)><label class="form-check-label small" for="v{{ $v->id }}">Tampil</label></div>
            <button class="btn btn-sm btn-light ms-auto"><i class="bi bi-check-lg"></i> Simpan</button>
          </div>
        </form>
        <form method="POST" action="{{ route('admin.videos.destroy', $v) }}" data-confirm="Hapus video?">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form>
      </div></div>
    @empty
      <div class="alert alert-light border">Belum ada video. Video terbaru yang aktif tampil di beranda.</div>
    @endforelse
  </div>
</div>
@endsection
