@extends('admin.layout')
@section('title', 'Kategori Berita')
@section('content')
<div class="page-heading"><h1>Kategori Berita</h1></div>
<div class="row g-4">
  <div class="col-lg-4">
    <div class="card"><div class="card-header">Tambah Kategori</div><div class="card-body">
      <form method="POST" action="{{ route('admin.categories.store') }}">@csrf
        <input type="text" name="name" class="form-control mb-3" placeholder="Nama kategori, mis. Pembinaan" required maxlength="60">
        <button class="btn btn-accent w-100"><i class="bi bi-plus-lg"></i> Tambah</button>
      </form>
    </div></div>
  </div>
  <div class="col-lg-8">
    <div class="card"><div class="table-responsive"><table class="table mb-0">
      <thead><tr><th>Nama</th><th>Jumlah Berita</th><th class="text-end">Aksi</th></tr></thead>
      <tbody>
      @forelse ($categories as $c)
        <tr>
          <td>
            <form method="POST" action="{{ route('admin.categories.update', $c) }}" class="d-flex gap-2">@csrf @method('PUT')
              <input type="text" name="name" value="{{ $c->name }}" class="form-control form-control-sm" required maxlength="60">
              <button class="btn btn-sm btn-light" title="Simpan"><i class="bi bi-check-lg"></i></button>
            </form>
          </td>
          <td>{{ $c->news_count }}</td>
          <td class="text-end"><form method="POST" action="{{ route('admin.categories.destroy', $c) }}" data-confirm="Hapus kategori? Berita di dalamnya menjadi tanpa kategori.">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form></td>
        </tr>
      @empty
        <tr><td colspan="3" class="text-muted text-center py-4">Belum ada kategori.</td></tr>
      @endforelse
      </tbody>
    </table></div></div>
  </div>
</div>
@endsection
