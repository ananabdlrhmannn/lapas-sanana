@extends('admin.layout')
@section('title', 'Slider Beranda')
@section('content')
<div class="page-heading">
  <h1>Slider Beranda</h1>
  <a href="{{ route('admin.sliders.create') }}" class="btn btn-accent"><i class="bi bi-plus-lg"></i> Tambah Slide</a>
</div>
<div class="alert alert-light border small"><i class="bi bi-info-circle"></i> Bila tidak ada slide aktif, carousel beranda otomatis menampilkan berita unggulan/terbaru yang memiliki gambar.</div>

<div class="card mb-4"><div class="card-body">
  <form method="POST" action="{{ route('admin.sliders.from-news') }}" class="row g-2 align-items-center">@csrf
    <div class="col-md-9"><select name="news_id" class="form-select" required><option value="">Buat slide cepat dari berita...</option>@foreach ($recentNews as $n)<option value="{{ $n->id }}">{{ \Illuminate\Support\Str::limit($n->title, 100) }}</option>@endforeach</select></div>
    <div class="col-md-3 d-grid"><button class="btn btn-outline-secondary"><i class="bi bi-lightning"></i> Jadikan Slide</button></div>
  </form>
</div></div>

<div class="card"><div class="table-responsive"><table class="table mb-0">
  <thead><tr><th></th><th>Judul</th><th>Urutan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
  <tbody>
  @forelse ($sliders as $s)
    <tr>
      <td style="width:120px"><img src="{{ $s->image_url }}" class="thumb-sm" style="width:110px;height:62px" alt=""></td>
      <td><div class="fw-semibold">{{ $s->title }}</div><div class="small text-muted">{{ \Illuminate\Support\Str::limit($s->caption, 90) }}</div></td>
      <td>{{ $s->sort_order }}</td>
      <td>@if ($s->is_active)<span class="badge text-bg-success">Aktif</span>@else<span class="badge text-bg-secondary">Nonaktif</span>@endif</td>
      <td class="text-end text-nowrap">
        <a href="{{ route('admin.sliders.edit', $s) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
        <form action="{{ route('admin.sliders.destroy', $s) }}" method="POST" class="d-inline" data-confirm="Hapus slide ini?">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form>
      </td>
    </tr>
  @empty
    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada slide.</td></tr>
  @endforelse
  </tbody>
</table></div></div>
@endsection
