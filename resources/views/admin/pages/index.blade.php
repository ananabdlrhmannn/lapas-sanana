@extends('admin.layout')
@section('title', 'Halaman & Dokumen')
@section('content')
<div class="page-heading"><h1>Halaman & Dokumen</h1><a href="{{ route('admin.pages.create') }}" class="btn btn-accent"><i class="bi bi-plus-lg"></i> Tambah Halaman</a></div>
<div class="alert alert-light border small"><i class="bi bi-info-circle"></i> Halaman otomatis muncul di menu sesuai grupnya (Informasi Publik, Tentang Kami, Layanan). Cocok untuk DIPA, LKJIP, Renstra, Perjanjian Kinerja, Struktur Organisasi, Maklumat Pelayanan, dll. Lampirkan PDF agar bisa dibaca & diunduh.</div>
@forelse ($pages as $group => $items)
  <div class="card mb-4"><div class="card-header">{{ \App\Models\Page::GROUPS[$group] ?? $group }}</div>
    <div class="table-responsive"><table class="table mb-0">
      <thead><tr><th>Judul</th><th>Alamat</th><th>Lampiran</th><th>Urutan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
      <tbody>
      @foreach ($items as $p)
        <tr>
          <td class="fw-semibold">{{ $p->title }}</td>
          <td class="small text-muted">{{ $p->external_url ?: '/halaman/'.$p->slug }}</td>
          <td>@if ($p->attachment)<a href="{{ $p->attachment_url }}" target="_blank"><i class="bi bi-paperclip"></i></a>@else — @endif</td>
          <td>{{ $p->sort_order }}</td>
          <td>@if ($p->is_published)<span class="badge text-bg-success">Tayang</span>@else<span class="badge text-bg-secondary">Draf</span>@endif</td>
          <td class="text-end text-nowrap">
            <a href="{{ $p->url }}" target="_blank" class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a>
            <a href="{{ route('admin.pages.edit', $p) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
            <form action="{{ route('admin.pages.destroy', $p) }}" method="POST" class="d-inline" data-confirm="Hapus halaman ini?">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table></div>
  </div>
@empty
  <div class="alert alert-light border">Belum ada halaman.</div>
@endforelse
@endsection
