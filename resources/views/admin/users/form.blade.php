@extends('admin.layout')
@section('title', $user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna')
@section('content')
<div class="page-heading"><h1>{{ $user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna' }}</h1><a href="{{ route('admin.users.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a></div>
<div class="card" style="max-width:720px"><div class="card-body">
  <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">@csrf @if ($user->exists) @method('PUT') @endif
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label">Nama *</label><input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required></div>
      <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required></div>
      <div class="col-md-6"><label class="form-label">Peran *</label><select name="role" class="form-select" @disabled($user->id === auth()->id())>@foreach (\App\Models\User::ROLES as $k => $v)<option value="{{ $k }}" @selected(old('role', $user->role) === $k)>{{ $v }}</option>@endforeach</select>@if ($user->id === auth()->id())<input type="hidden" name="role" value="admin">@endif</div>
      <div class="col-md-6 d-flex align-items-end"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="act" @checked(old('is_active', $user->is_active))><label class="form-check-label" for="act">Akun aktif</label></div></div>
      <div class="col-md-6"><label class="form-label">Kata Sandi {{ $user->exists ? '(kosongkan bila tidak diubah)' : '*' }}</label><input type="password" name="password" class="form-control" autocomplete="new-password" @required(! $user->exists)></div>
      <div class="col-md-6"><label class="form-label">Ulangi Kata Sandi</label><input type="password" name="password_confirmation" class="form-control" autocomplete="new-password"></div>
      <div class="col-12 form-text">Minimal 8 karakter, berisi huruf dan angka.</div>
      <div class="col-12"><button class="btn btn-accent"><i class="bi bi-save"></i> Simpan</button></div>
    </div>
  </form>
</div></div>
@endsection
