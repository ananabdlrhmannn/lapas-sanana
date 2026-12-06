<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="robots" content="noindex, nofollow">
  <title>@yield('title', 'Dashboard') | Admin {{ setting('site_name') }}</title>
  <link rel="icon" href="{{ asset('assets/img/favicon.png') }}">
  <link href="{{ asset('vendor/fonts/fonts.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/admin.css') }}?v={{ filemtime(public_path('assets/css/admin.css')) }}" rel="stylesheet">
  @stack('head')
</head>
<body>
@php
  $u = auth()->user();
  $newComplaints = $u->hasRole('layanan') ? \App\Models\Complaint::where('status', 'baru')->count() : 0;
  $pendingVisits = $u->hasRole('layanan') ? \App\Models\Visit::where('status', 'menunggu')->count() : 0;
  $lowStock = $u->hasRole('keuangan') ? \App\Models\Koperasi\Product::where('is_active', true)->whereColumn('stock', '<=', 'min_stock')->count() : 0;
  $nav = function ($route, $icon, $label, $badge = 0) {
      $active = request()->routeIs($route.'*') && ! request()->routeIs('admin.bmn.assets.labels') ? 'active' : '';
      $b = $badge ? '<span class="badge rounded-pill text-bg-warning">'.$badge.'</span>' : '';
      $href = str_ends_with($route, '.') ? route($route.'index') : route($route);
      return '<a class="nav-link '.$active.'" href="'.$href.'"><i class="bi '.$icon.'"></i><span>'.e($label).'</span>'.$b.'</a>';
  };
@endphp
<aside class="admin-sidebar">
  <a href="{{ route('admin.dashboard') }}" class="brand">
    <img src="{{ asset('assets/img/logo-kemenimipas.png') }}" alt="">
    <span>Admin<br><small class="fw-normal opacity-75">{{ setting('site_name') }}</small></span>
  </a>
  <nav class="pb-4">
    {!! $nav('admin.dashboard', 'bi-speedometer2', 'Dashboard') !!}

    @if ($u->hasRole('editor'))
      <div class="nav-label">Humas</div>
      {!! $nav('admin.news.', 'bi-newspaper', 'Berita') !!}
      {!! $nav('admin.categories.', 'bi-tags', 'Kategori Berita') !!}
      {!! $nav('admin.sliders.', 'bi-images', 'Slider Beranda') !!}
      {!! $nav('admin.galleries.', 'bi-grid-3x3-gap', 'Galeri Foto') !!}
      {!! $nav('admin.videos.', 'bi-youtube', 'Video') !!}
      {!! $nav('admin.officials.', 'bi-diagram-3', 'Struktur Organisasi') !!}
      {!! $nav('admin.pages.', 'bi-file-earmark-text', 'Halaman & Dokumen') !!}
    @endif

    @if ($u->hasRole('layanan'))
      <div class="nav-label">Pelayanan</div>
      {!! $nav('admin.complaints.', 'bi-megaphone', 'Pengaduan', $newComplaints) !!}
      {!! $nav('admin.visits.', 'bi-people', 'Kunjungan', $pendingVisits) !!}
    @endif

    @if ($u->hasRole('keuangan'))
      <div class="nav-label">Keuangan · Koperasi</div>
      {!! $nav('admin.koperasi.cash.', 'bi-cash-stack', 'Kas Koperasi') !!}
      {!! $nav('admin.koperasi.members.', 'bi-person-vcard', 'Anggota & Simpanan') !!}
      {!! $nav('admin.koperasi.loans.', 'bi-bank', 'Pinjaman') !!}
      {!! $nav('admin.koperasi.sales.', 'bi-cart3', 'Kasir Warung') !!}
      {!! $nav('admin.koperasi.products.', 'bi-box-seam', 'Barang & Stok Warung', $lowStock) !!}
    @endif

    @if ($u->hasRole('bmn'))
      <div class="nav-label">BMN</div>
      {!! $nav('admin.bmn.assets.', 'bi-buildings', 'Daftar Aset') !!}
      <a class="nav-link {{ request()->routeIs('admin.bmn.assets.labels') ? 'active' : '' }}" href="{{ route('admin.bmn.assets.labels') }}" target="_blank"><i class="bi bi-qr-code"></i><span>Cetak Label QR</span></a>
    @endif

    @if ($u->hasRole('kepegawaian'))
      <div class="nav-label">Kepegawaian</div>
      {!! $nav('admin.kepegawaian.employees.', 'bi-people-fill', 'Data Pegawai') !!}
    @endif

    @if ($u->hasRole('admin'))
      <div class="nav-label">Sistem</div>
      {!! $nav('admin.import', 'bi-cloud-arrow-up', 'Migrasi Berita') !!}
      {!! $nav('admin.users.', 'bi-person-gear', 'Pengguna') !!}
      {!! $nav('admin.settings', 'bi-gear', 'Pengaturan Website') !!}
    @endif
  </nav>
</aside>

<div class="admin-main">
  <header class="admin-topbar">
    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-light sidebar-toggle" type="button" onclick="document.body.classList.toggle('sidebar-open')" aria-label="Menu"><i class="bi bi-list"></i></button>
      <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-box-arrow-up-right"></i> Lihat Website</a>
    </div>
    <div class="dropdown">
      <button class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-person-circle me-1"></i> {{ $u->name }}</button>
      <ul class="dropdown-menu dropdown-menu-end">
        <li><span class="dropdown-item-text small text-muted">{{ $u->role_label }}</span></li>
        <li><a class="dropdown-item" href="{{ route('admin.profile') }}"><i class="bi bi-key me-1"></i> Profil & Kata Sandi</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-1"></i> Keluar</button></form></li>
      </ul>
    </div>
  </header>

  <main class="admin-content">
    @if (session('success'))
      <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-1"></i> {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if ($errors->any())
      <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    @yield('content')
  </main>
  <footer class="text-center text-muted small py-3">&copy; {{ date('Y') }} {{ setting('site_full_name') }}</footer>
</div>

<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script>
  document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));
  // Input uang: otomatis diberi titik ribuan (1.500.000)
  const fmtMoney = el => { const d = el.value.replace(/\D/g, ''); el.value = d ? Number(d).toLocaleString('id-ID') : ''; };
  document.addEventListener('input', e => { if (e.target.classList.contains('money')) fmtMoney(e.target); });
  document.querySelectorAll('input.money').forEach(fmtMoney);
</script>
@stack('scripts')
</body>
</html>
