@extends('admin.layout')
@section('title', 'Detail Pengaduan')
@section('content')
<div class="page-heading"><h1>Pengaduan {{ $complaint->ticket }}</h1><a href="{{ route('admin.complaints.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a></div>
<div class="row g-4">
  <div class="col-lg-7"><div class="card"><div class="card-body">
    <table class="table">
      <tr><th style="width:30%">Nama</th><td>{{ $complaint->name }}</td></tr>
      <tr><th>Kontak</th><td>{{ $complaint->contact }}</td></tr>
      <tr><th>Kategori</th><td>{{ $complaint->category }}</td></tr>
      <tr><th>Tanggal</th><td>{{ tanggal_id($complaint->created_at, 'l, d F Y H:i') }}</td></tr>
    </table>
    <h6 class="fw-bold">Isi Pengaduan</h6>
    <div class="p-3 bg-light rounded">{!! nl2br(e($complaint->message)) !!}</div>
  </div></div></div>
  <div class="col-lg-5"><div class="card"><div class="card-header">Tindak Lanjut</div><div class="card-body">
    <form method="POST" action="{{ route('admin.complaints.update', $complaint) }}">@csrf @method('PUT')
      <div class="mb-3"><label class="form-label">Status</label><select name="status" class="form-select">@foreach (\App\Models\Complaint::STATUSES as $k => $v)<option value="{{ $k }}" @selected($complaint->status === $k)>{{ $v }}</option>@endforeach</select></div>
      <div class="mb-3"><label class="form-label">Tanggapan / Catatan</label><textarea name="admin_note" class="form-control" rows="5" maxlength="3000">{{ old('admin_note', $complaint->admin_note) }}</textarea><div class="form-text">Tanggapan dapat dilihat pelapor melalui menu Cek Status Pengaduan.</div></div>
      <button class="btn btn-accent w-100"><i class="bi bi-save"></i> Simpan</button>
    </form>
    <form method="POST" action="{{ route('admin.complaints.destroy', $complaint) }}" class="mt-3" data-confirm="Hapus pengaduan ini?">@csrf @method('DELETE')<button class="btn btn-outline-danger w-100 btn-sm"><i class="bi bi-trash"></i> Hapus</button></form>
  </div></div></div>
</div>
@endsection
