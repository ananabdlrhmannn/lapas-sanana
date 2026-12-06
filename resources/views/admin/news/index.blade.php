@extends('admin.layout')
@section('title', 'Berita')

@section('content')
<div class="page-heading">
  <h1>Berita</h1>
  <a href="{{ route('admin.news.create') }}" class="btn btn-accent"><i class="bi bi-plus-lg"></i> Tulis Berita</a>
</div>

<div class="card">
  <div class="card-body border-bottom">
    <form class="row g-2">
      <div class="col-md-5"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul..."></div>
      <div class="col-md-3"><select name="category" class="form-select"><option value="">Semua kategori</option>@foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
      <div class="col-md-2"><select name="status" class="form-select"><option value="">Semua status</option><option value="publish" @selected(request('status') === 'publish')>Tayang</option><option value="draft" @selected(request('status') === 'draft')>Draf</option><option value="imported" @selected(request('status') === 'imported')>Hasil migrasi</option></select></div>
      <div class="col-md-2 d-grid"><button class="btn btn-outline-secondary"><i class="bi bi-funnel"></i> Filter</button></div>
    </form>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead><tr><th></th><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Dibaca</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
      <tbody>
      @forelse ($news as $n)
        <tr>
          <td style="width:84px"><img src="{{ $n->thumbnail_url }}" class="thumb-sm" alt=""></td>
          <td>
            <div class="fw-semibold">{{ $n->title }}</div>
            <div class="small text-muted">/berita/{{ \Illuminate\Support\Str::limit($n->slug, 50) }}
              @if ($n->is_featured)<span class="badge text-bg-warning ms-1">Unggulan</span>@endif
              @if ($n->legacy_source)<span class="badge text-bg-info ms-1">Migrasi</span>@endif
            </div>
          </td>
          <td class="small">{{ $n->category->name ?? '—' }}</td>
          <td class="small text-nowrap">{{ tanggal_id($n->published_at, 'd M Y') }}</td>
          <td class="small">{{ number_format($n->views) }}</td>
          <td>@if ($n->is_published)<span class="badge text-bg-success">Tayang</span>@else<span class="badge text-bg-secondary">Draf</span>@endif</td>
          <td class="text-end text-nowrap">
            <a href="{{ route('news.show', $n->slug) }}" target="_blank" class="btn btn-sm btn-light" title="Lihat"><i class="bi bi-eye"></i></a>
            <a href="{{ route('admin.news.edit', $n) }}" class="btn btn-sm btn-light" title="Ubah"><i class="bi bi-pencil"></i></a>
            <form action="{{ route('admin.news.destroy', $n) }}" method="POST" class="d-inline" data-confirm="Hapus berita ini?">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger" title="Hapus"><i class="bi bi-trash"></i></button></form>
          </td>
        </tr>
      @empty
        <tr><td colspan="7" class="text-center text-muted py-5">Belum ada berita.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  @if ($news->hasPages())<div class="card-body">{{ $news->links() }}</div>@endif
</div>
@endsection
