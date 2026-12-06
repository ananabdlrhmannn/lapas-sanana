@extends('admin.layout')
@section('title', 'Struktur Organisasi')
@section('content')
<div class="page-heading">
  <h1>Struktur Organisasi</h1>
  <div class="d-flex gap-2">
    <a href="{{ route('structure') }}" target="_blank" class="btn btn-light"><i class="bi bi-eye"></i> Lihat di Website</a>
    <a href="{{ route('admin.officials.create') }}" class="btn btn-accent"><i class="bi bi-plus-lg"></i> Tambah Pejabat</a>
  </div>
</div>
<div class="alert alert-light border small"><i class="bi bi-info-circle"></i> Bagan di website disusun per <strong>tingkat</strong> (Pimpinan di atas), lalu menurut <strong>urutan</strong> dari kecil ke besar.</div>

@forelse (\App\Models\Official::LEVELS as $level => $label)
  @continue(! $officials->has($level))
  <div class="card mb-4">
    <div class="card-header">{{ $label }}</div>
    <div class="table-responsive"><table class="table mb-0">
      <thead><tr><th style="width:64px"></th><th>Nama</th><th>Jabatan</th><th>NIP</th><th>Urutan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
      <tbody>
      @foreach ($officials[$level] as $o)
        <tr>
          <td>
            @if ($o->photo)<img src="{{ $o->photo_url }}" alt="" class="rounded-circle" style="width:44px;height:44px;object-fit:cover">
            @else<span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light fw-bold text-secondary" style="width:44px;height:44px">{{ $o->initials }}</span>@endif
          </td>
          <td class="fw-semibold">{{ $o->name }}</td>
          <td>{{ $o->position }}</td>
          <td class="small text-nowrap">{{ $o->nip_formatted ?? '—' }}</td>
          <td>{{ $o->sort_order }}</td>
          <td>@if ($o->is_active)<span class="badge text-bg-success">Tampil</span>@else<span class="badge text-bg-secondary">Disembunyikan</span>@endif</td>
          <td class="text-end text-nowrap">
            <a href="{{ route('admin.officials.edit', $o) }}" class="btn btn-sm btn-light" title="Ubah"><i class="bi bi-pencil"></i></a>
            <form action="{{ route('admin.officials.destroy', $o) }}" method="POST" class="d-inline" data-confirm="Hapus {{ $o->name }} dari struktur organisasi?">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger" title="Hapus"><i class="bi bi-trash"></i></button></form>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table></div>
  </div>
@empty
@endforelse

@if ($officials->isEmpty())
  <div class="card"><div class="card-body text-center py-5 text-muted">
    <i class="bi bi-diagram-3 fs-1 d-block mb-2"></i>
    Belum ada data. Klik <strong>Tambah Pejabat</strong> untuk mulai mengisi, mis. Kepala Lapas (tingkat Pimpinan).
  </div></div>
@endif
@endsection
