@extends('admin.layout')
@section('title', 'Pinjaman Baru')
@section('content')
<div class="page-heading"><h1>Pinjaman Baru</h1><a href="{{ route('admin.koperasi.loans.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a></div>
@if ($members->isEmpty())
  <div class="alert alert-warning">Belum ada anggota aktif. <a href="{{ route('admin.koperasi.members.create') }}">Tambah anggota dulu</a>.</div>
@else
<div class="row g-4">
  <div class="col-lg-7"><div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.koperasi.loans.store') }}">@csrf
      <div class="row g-3">
        <div class="col-md-5"><label class="form-label">No. Pinjaman</label><input type="text" name="loan_no" class="form-control" value="{{ old('loan_no', $loanNo) }}" required></div>
        <div class="col-md-7"><label class="form-label">Tanggal Pencairan</label><input type="date" name="date" class="form-control" value="{{ old('date', now()->toDateString()) }}" required></div>
        <div class="col-12"><label class="form-label">Anggota *</label><select name="member_id" class="form-select" required><option value="">Pilih anggota</option>@foreach ($members as $m)<option value="{{ $m->id }}" @selected(old('member_id', $selected) == $m->id)>{{ $m->name }} ({{ $m->member_no }})</option>@endforeach</select></div>
        <div class="col-md-5"><label class="form-label">Pokok Pinjaman (Rp) *</label><input type="text" name="principal" id="lp" class="form-control money" value="{{ old('principal') }}" required inputmode="numeric"></div>
        <div class="col-md-3"><label class="form-label">Bunga % / bln</label><input type="number" name="interest_rate" id="lr" class="form-control" step="0.1" min="0" max="10" value="{{ old('interest_rate', 1) }}" required></div>
        <div class="col-md-4"><label class="form-label">Lama (bulan) *</label><input type="number" name="tenor_months" id="lt" class="form-control" min="1" max="120" value="{{ old('tenor_months', 10) }}" required></div>
        <div class="col-12"><label class="form-label">Keperluan</label><input type="text" name="purpose" class="form-control" value="{{ old('purpose') }}" maxlength="255"></div>
        <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="record_cash" value="1" id="rc" checked><label class="form-check-label" for="rc">Catat pencairan sebagai kas keluar</label></div></div>
        <div class="col-12"><button class="btn btn-accent"><i class="bi bi-save"></i> Simpan Pinjaman</button></div>
      </div>
    </form>
  </div></div></div>
  <div class="col-lg-5"><div class="card bg-light"><div class="card-body">
    <h6 class="fw-bold">Simulasi (bunga flat)</h6>
    <div class="d-flex justify-content-between"><span>Angsuran per bulan</span><strong id="simI">-</strong></div>
    <div class="d-flex justify-content-between"><span>Total dibayar</span><strong id="simT">-</strong></div>
    <div class="d-flex justify-content-between"><span>Total bunga</span><strong id="simB">-</strong></div>
    <p class="small text-muted mt-3 mb-0">Angsuran = pokok ÷ lama + pokok × bunga%, dibulatkan ke atas per Rp100.</p>
  </div></div></div>
</div>
@endif
@endsection
@push('scripts')
<script>
  const f = n => 'Rp ' + Number(n).toLocaleString('id-ID');
  function sim() {
    const p = +(document.getElementById('lp').value.replace(/\D/g, '') || 0), r = +document.getElementById('lr').value || 0, t = +document.getElementById('lt').value || 1;
    const i = Math.ceil((p / t + p * r / 100) / 100) * 100;
    document.getElementById('simI').textContent = f(i); document.getElementById('simT').textContent = f(i * t); document.getElementById('simB').textContent = f(i * t - p);
  }
  ['lp', 'lr', 'lt'].forEach(id => document.getElementById(id)?.addEventListener('input', sim)); sim();
</script>
@endpush
