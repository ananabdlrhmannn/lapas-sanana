@extends('admin.layout')
@section('title', 'Pengguna')
@section('content')
<div class="page-heading"><h1>Pengguna</h1><a href="{{ route('admin.users.create') }}" class="btn btn-accent"><i class="bi bi-plus-lg"></i> Tambah Pengguna</a></div>
<div class="card"><div class="table-responsive"><table class="table mb-0">
  <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Login Terakhir</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
  <tbody>
  @foreach ($users as $user)
    <tr>
      <td class="fw-semibold">{{ $user->name }} @if ($user->id === auth()->id())<span class="badge text-bg-light">Anda</span>@endif</td>
      <td>{{ $user->email }}</td>
      <td>{{ $user->role_label }}</td>
      <td class="small">{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : '—' }}</td>
      <td>@if ($user->is_active)<span class="badge text-bg-success">Aktif</span>@else<span class="badge text-bg-secondary">Nonaktif</span>@endif</td>
      <td class="text-end text-nowrap">
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
        @if ($user->id !== auth()->id())
          <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" data-confirm="Hapus pengguna ini?">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form>
        @endif
      </td>
    </tr>
  @endforeach
  </tbody>
</table></div></div>
<div class="card mt-4"><div class="card-body small text-muted">
  <strong>Peran:</strong> Administrator — semua menu · Humas — berita, slider, galeri, video, halaman, struktur organisasi · Pelayanan — pengaduan & kunjungan · Keuangan — koperasi (kas, anggota, simpanan, pinjaman, warung) · BMN — aset, foto & PDF, QR Code · Kepegawaian — data & dokumen pegawai. Setiap bagian hanya melihat menunya sendiri.
</div></div>
@endsection
