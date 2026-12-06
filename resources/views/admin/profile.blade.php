@extends('admin.layout')
@section('title', 'Profil')
@section('content')
<div class="page-heading"><h1>Profil & Kata Sandi</h1></div>
<div class="card" style="max-width:640px"><div class="card-body">
  <form method="POST" action="{{ route('admin.profile.update') }}">@csrf @method('PUT')
    <div class="mb-3"><label class="form-label">Nama</label><input type="text" name="name" class="form-control" value="{{ old('name', auth()->user()->name) }}" required></div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" value="{{ auth()->user()->email }}" disabled></div>
    <hr>
    <p class="small text-muted">Isi bagian di bawah hanya bila ingin mengganti kata sandi.</p>
    <div class="mb-3"><label class="form-label">Kata Sandi Saat Ini</label><input type="password" name="current_password" class="form-control" autocomplete="current-password"></div>
    <div class="row g-3 mb-3">
      <div class="col-md-6"><label class="form-label">Kata Sandi Baru</label><input type="password" name="password" class="form-control" autocomplete="new-password"></div>
      <div class="col-md-6"><label class="form-label">Ulangi Kata Sandi Baru</label><input type="password" name="password_confirmation" class="form-control" autocomplete="new-password"></div>
    </div>
    <button class="btn btn-accent"><i class="bi bi-save"></i> Simpan</button>
  </form>
</div></div>
@endsection
