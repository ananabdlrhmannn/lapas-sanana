@extends('admin.layout')
@section('title', 'Detail Kunjungan')
@section('content')
<div class="page-heading"><h1>Detail Kunjungan</h1><a href="{{ route('admin.visits.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a></div>
<div class="row g-4">
  <div class="col-lg-7"><div class="card"><div class="card-body">
    <table class="table mb-0">
      <tr><th style="width:35%">Nama Pengunjung</th><td>{{ $visit->visitor_name }}</td></tr>
      <tr><th>NIK</th><td>{{ $visit->nik }}</td></tr>
      <tr><th>Nomor HP</th><td>{{ $visit->phone }} <a href="https://wa.me/{{ $visit->whatsapp_number }}" target="_blank" rel="noopener" class="ms-2 text-success"><i class="bi bi-whatsapp"></i> Chat</a></td></tr>
      <tr><th>Email</th><td>{{ $visit->email ?: '—' }}</td></tr>
      <tr><th>Warga Binaan</th><td>{{ $visit->prisoner_name }}</td></tr>
      <tr><th>Hubungan</th><td>{{ $visit->relationship }}</td></tr>
      <tr><th>Jadwal</th><td>{{ tanggal_id($visit->visit_date, 'l, d F Y') }} {{ $visit->session ? '— Sesi '.$visit->session : '' }}</td></tr>
      <tr><th>Catatan</th><td>{!! nl2br(e($visit->notes ?: '—')) !!}</td></tr>
      <tr><th>Didaftarkan</th><td>{{ tanggal_id($visit->created_at, 'd F Y H:i') }}</td></tr>
    </table>
  </div></div></div>
  <div class="col-lg-5"><div class="card"><div class="card-header">Status</div><div class="card-body">
    <form method="POST" action="{{ route('admin.visits.update', $visit) }}">@csrf @method('PUT')
      <div class="mb-3"><select name="status" class="form-select">@foreach (\App\Models\Visit::STATUSES as $k => $v)<option value="{{ $k }}" @selected($visit->status === $k)>{{ $v }}</option>@endforeach</select></div>
      <div class="mb-3"><label class="form-label">Catatan Petugas</label><textarea name="admin_note" class="form-control" rows="3">{{ $visit->admin_note }}</textarea></div>
      <button class="btn btn-accent w-100"><i class="bi bi-save"></i> Simpan</button>
    </form>
    <a href="{{ route('admin.visits.pdf', $visit) }}" target="_blank" class="btn btn-outline-secondary w-100 mt-3"><i class="bi bi-file-earmark-pdf"></i> Cetak Surat Izin Kunjungan</a>
    <form method="POST" action="{{ route('admin.visits.destroy', $visit) }}" class="mt-3" data-confirm="Hapus data kunjungan?">@csrf @method('DELETE')<button class="btn btn-outline-danger w-100 btn-sm"><i class="bi bi-trash"></i> Hapus</button></form>
  </div></div></div>
</div>
@endsection
