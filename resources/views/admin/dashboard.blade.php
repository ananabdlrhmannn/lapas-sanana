@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
<div class="page-heading">
  <div>
    <h1>Selamat datang, {{ auth()->user()->name }}</h1>
    <div class="text-muted small">{{ auth()->user()->role_label }} · {{ tanggal_id(now(), 'l, d F Y') }}</div>
  </div>
</div>

{{-- ================= KEUANGAN / KOPERASI ================= --}}
@isset($keuangan)
  <h2 class="h5 fw-bold text-secondary mb-3"><i class="bi bi-cash-stack"></i> Koperasi</h2>
  <div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3"><div class="stat-card bg-navy"><div class="value fs-4">{{ rupiah($keuangan['balance']) }}</div><div class="label">Saldo Kas Koperasi</div><i class="bi bi-wallet2"></i></div></div>
    <div class="col-sm-6 col-xl-3"><div class="stat-card bg-teal"><div class="value fs-4">{{ rupiah($keuangan['in']) }}</div><div class="label">Kas Masuk Bulan Ini</div><i class="bi bi-arrow-down-circle"></i></div></div>
    <div class="col-sm-6 col-xl-3"><div class="stat-card bg-rose"><div class="value fs-4">{{ rupiah($keuangan['out']) }}</div><div class="label">Kas Keluar Bulan Ini</div><i class="bi bi-arrow-up-circle"></i></div></div>
    <div class="col-sm-6 col-xl-3"><div class="stat-card bg-gold"><div class="value fs-4">{{ rupiah($keuangan['outstanding']) }}</div><div class="label">Piutang Pinjaman ({{ $keuangan['active_loans'] }} aktif)</div><i class="bi bi-bank"></i></div></div>
  </div>
  <div class="row g-4 mb-5">
    <div class="col-xl-7"><div class="card h-100">
      <div class="card-header d-flex justify-content-between">Transaksi Kas Terakhir <a href="{{ route('admin.koperasi.cash.index') }}" class="small">Buku Kas</a></div>
      <div class="table-responsive"><table class="table mb-0">
        @forelse ($keuangan['recent_cash'] as $c)
          <tr><td class="small text-nowrap">{{ $c->date->format('d/m/Y') }}</td><td class="small">{{ $c->category }}<div class="text-muted">{{ \Illuminate\Support\Str::limit($c->description, 60) }}</div></td><td class="text-end fw-semibold {{ $c->type === 'masuk' ? 'text-success' : 'text-danger' }}">{{ $c->type === 'masuk' ? '+' : '−' }}{{ rupiah($c->amount, false) }}</td></tr>
        @empty
          <tr><td class="text-muted">Belum ada transaksi.</td></tr>
        @endforelse
      </table></div>
    </div></div>
    <div class="col-xl-5"><div class="card h-100">
      <div class="card-header">Warung</div>
      <div class="card-body">
        <div class="d-flex justify-content-between mb-2"><span>Penjualan hari ini</span><strong>{{ rupiah($keuangan['sales_today']) }}</strong></div>
        <div class="d-flex justify-content-between mb-3"><span>Anggota aktif</span><strong>{{ $keuangan['members'] }}</strong></div>
        <a href="{{ route('admin.koperasi.sales.create') }}" class="btn btn-accent w-100 mb-3"><i class="bi bi-cart-plus"></i> Buka Kasir Warung</a>
        @if ($keuangan['low_stock']->isNotEmpty())
          <div class="small fw-semibold text-danger mb-1"><i class="bi bi-exclamation-triangle"></i> Stok menipis</div>
          @foreach ($keuangan['low_stock'] as $p)<div class="d-flex justify-content-between small border-bottom py-1"><span>{{ $p->name }}</span><span class="badge text-bg-danger">{{ $p->stock }} {{ $p->unit }}</span></div>@endforeach
        @endif
      </div>
    </div></div>
  </div>
@endisset

{{-- ================= BMN ================= --}}
@isset($bmn)
  <h2 class="h5 fw-bold text-secondary mb-3"><i class="bi bi-buildings"></i> Barang Milik Negara</h2>
  <div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3"><div class="stat-card bg-navy"><div class="value">{{ number_format($bmn['count']) }}</div><div class="label">Total Aset Tercatat</div><i class="bi bi-buildings"></i></div></div>
    <div class="col-sm-6 col-xl-3"><div class="stat-card bg-teal"><div class="value fs-4">{{ rupiah($bmn['value']) }}</div><div class="label">Nilai Perolehan</div><i class="bi bi-cash-coin"></i></div></div>
    <div class="col-sm-6 col-xl-3"><div class="stat-card bg-rose"><div class="value">{{ ($bmn['conditions']['Rusak Ringan'] ?? 0) + ($bmn['conditions']['Rusak Berat'] ?? 0) }}</div><div class="label">Aset Rusak (ringan + berat)</div><i class="bi bi-tools"></i></div></div>
    <div class="col-sm-6 col-xl-3"><div class="stat-card bg-gold"><div class="value">{{ $bmn['no_files'] }}</div><div class="label">Aset Belum Ada Foto/PDF</div><i class="bi bi-image"></i></div></div>
  </div>
  <div class="row g-4 mb-5">
    <div class="col-xl-6"><div class="card h-100"><div class="card-header">Per Kategori</div><ul class="list-group list-group-flush">
      @forelse ($bmn['categories'] as $cat => $c)<li class="list-group-item d-flex justify-content-between"><a href="{{ route('admin.bmn.assets.index', ['category' => $cat]) }}" class="text-decoration-none text-dark">{{ $cat }}</a><span class="badge text-bg-light">{{ $c }}</span></li>
      @empty<li class="list-group-item text-muted">Belum ada aset.</li>@endforelse
    </ul></div></div>
    <div class="col-xl-6"><div class="card h-100"><div class="card-header d-flex justify-content-between">Aset Terbaru <a href="{{ route('admin.bmn.assets.create') }}" class="small">+ Tambah</a></div><ul class="list-group list-group-flush">
      @forelse ($bmn['recent'] as $a)<li class="list-group-item"><a href="{{ route('admin.bmn.assets.show', $a) }}" class="text-decoration-none text-dark fw-semibold">{{ $a->name }}</a><div class="small text-muted">{{ $a->full_code }} · {{ $a->location ?: 'Lokasi belum diisi' }}</div></li>
      @empty<li class="list-group-item text-muted">Belum ada aset.</li>@endforelse
    </ul></div></div>
  </div>
@endisset

{{-- ================= KEPEGAWAIAN ================= --}}
@isset($kepegawaian)
  <h2 class="h5 fw-bold text-secondary mb-3"><i class="bi bi-people-fill"></i> Kepegawaian</h2>
  <div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3"><div class="stat-card bg-navy"><div class="value">{{ $kepegawaian['count'] }}</div><div class="label">Pegawai Aktif</div><i class="bi bi-people"></i></div></div>
    <div class="col-sm-6 col-xl-3"><div class="stat-card bg-teal"><div class="value">{{ $kepegawaian['by_status']['PNS'] ?? 0 }} / {{ $kepegawaian['by_status']['PPPK'] ?? 0 }}</div><div class="label">PNS / PPPK</div><i class="bi bi-person-badge"></i></div></div>
    <div class="col-sm-6 col-xl-3"><div class="stat-card bg-gold"><div class="value">{{ $kepegawaian['by_gender']['L'] ?? 0 }} / {{ $kepegawaian['by_gender']['P'] ?? 0 }}</div><div class="label">Laki-laki / Perempuan</div><i class="bi bi-gender-ambiguous"></i></div></div>
    <div class="col-sm-6 col-xl-3"><div class="stat-card bg-rose"><div class="value">{{ $kepegawaian['incomplete'] }}</div><div class="label">Data Belum Lengkap</div><i class="bi bi-exclamation-circle"></i></div></div>
  </div>
  <div class="row g-4 mb-5">
    <div class="col-xl-6"><div class="card h-100"><div class="card-header">Perkiraan Kenaikan Pangkat (±6 bulan)</div><ul class="list-group list-group-flush">
      @forelse ($kepegawaian['promotions'] as $e)<li class="list-group-item d-flex justify-content-between"><span><a href="{{ route('admin.kepegawaian.employees.show', $e) }}" class="text-decoration-none text-dark fw-semibold">{{ $e->name }}</a><div class="small text-muted">{{ $e->rank_label }}</div></span><span class="small text-nowrap">{{ tanggal_id($e->next_promotion, 'd M Y') }}</span></li>
      @empty<li class="list-group-item text-muted small">Tidak ada (isi TMT pangkat agar terpantau).</li>@endforelse
    </ul></div></div>
    <div class="col-xl-6"><div class="card h-100"><div class="card-header">Pensiun dalam 12 Bulan</div><ul class="list-group list-group-flush">
      @forelse ($kepegawaian['retirements'] as $e)<li class="list-group-item d-flex justify-content-between"><span><a href="{{ route('admin.kepegawaian.employees.show', $e) }}" class="text-decoration-none text-dark fw-semibold">{{ $e->name }}</a><div class="small text-muted">{{ $e->position }}</div></span><span class="small text-nowrap">TMT {{ tanggal_id($e->retirement_date, 'd M Y') }}</span></li>
      @empty<li class="list-group-item text-muted small">Tidak ada.</li>@endforelse
    </ul></div></div>
  </div>
@endisset

{{-- ================= PELAYANAN ================= --}}
@isset($layanan)
  <h2 class="h5 fw-bold text-secondary mb-3"><i class="bi bi-megaphone"></i> Pelayanan</h2>
  <div class="row g-3 mb-3">
    <div class="col-sm-4"><div class="stat-card bg-rose"><div class="value">{{ $layanan['complaints_new'] }}</div><div class="label">Pengaduan Baru</div><i class="bi bi-megaphone"></i></div></div>
    <div class="col-sm-4"><div class="stat-card bg-gold"><div class="value">{{ $layanan['visits_pending'] }}</div><div class="label">Kunjungan Menunggu</div><i class="bi bi-hourglass-split"></i></div></div>
    <div class="col-sm-4"><div class="stat-card bg-teal"><div class="value">{{ $layanan['visits_today'] }}</div><div class="label">Jadwal Kunjungan Hari Ini</div><i class="bi bi-calendar-check"></i></div></div>
  </div>
  <div class="row g-4 mb-5">
    <div class="col-xl-6"><div class="card h-100">
      <div class="card-header d-flex justify-content-between">Pengaduan Terbaru <a href="{{ route('admin.complaints.index') }}" class="small">Semua</a></div>
      <ul class="list-group list-group-flush">
        @forelse ($layanan['complaints'] as $c)
          <li class="list-group-item d-flex justify-content-between"><span class="small"><strong>{{ $c->name }}</strong> — {{ $c->category }}<br><span class="text-muted">{{ $c->created_at->diffForHumans() }}</span></span><span class="badge text-bg-{{ $c->status === 'baru' ? 'danger' : 'light' }} align-self-center">{{ ucfirst($c->status) }}</span></li>
        @empty<li class="list-group-item text-muted small">Belum ada pengaduan.</li>@endforelse
      </ul>
    </div></div>
    <div class="col-xl-6"><div class="card h-100">
      <div class="card-header d-flex justify-content-between">Pendaftaran Kunjungan <a href="{{ route('admin.visits.index') }}" class="small">Semua</a></div>
      <ul class="list-group list-group-flush">
        @forelse ($layanan['visits'] as $v)
          <li class="list-group-item d-flex justify-content-between"><span class="small"><strong>{{ $v->visitor_name }}</strong> → {{ $v->prisoner_name }}<br><span class="text-muted">{{ tanggal_id($v->visit_date) }} {{ $v->session }}</span></span><span class="badge text-bg-{{ $v->status === 'menunggu' ? 'warning' : 'light' }} align-self-center">{{ ucfirst($v->status) }}</span></li>
        @empty<li class="list-group-item text-muted small">Belum ada pendaftaran.</li>@endforelse
      </ul>
    </div></div>
  </div>
@endisset

{{-- ================= HUMAS ================= --}}
@isset($humas)
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h5 fw-bold text-secondary mb-0"><i class="bi bi-newspaper"></i> Humas</h2>
    <a href="{{ route('admin.news.create') }}" class="btn btn-accent btn-sm"><i class="bi bi-plus-lg"></i> Tulis Berita</a>
  </div>
  <div class="row g-3 mb-3">
    <div class="col-sm-4"><div class="stat-card bg-navy"><div class="value">{{ number_format($humas['news']) }}</div><div class="label">Total Berita ({{ $humas['news_published'] }} tayang)</div><i class="bi bi-newspaper"></i></div></div>
    <div class="col-sm-4"><div class="stat-card bg-teal"><div class="value">{{ number_format($humas['views'], 0, ',', '.') }}</div><div class="label">Total Pembaca Berita</div><i class="bi bi-eye"></i></div></div>
    <div class="col-sm-4"><div class="stat-card bg-gold"><div class="value">{{ $humas['galleries'] }}</div><div class="label">Foto Galeri</div><i class="bi bi-images"></i></div></div>
  </div>
  <div class="row g-4 mb-4">
    <div class="col-xl-8"><div class="card h-100"><div class="card-header">Publikasi Berita 12 Bulan Terakhir</div><div class="card-body"><canvas id="newsChart" height="110"></canvas></div></div></div>
    <div class="col-xl-4"><div class="card h-100"><div class="card-header">Berita Terpopuler</div><ul class="list-group list-group-flush">
      @forelse ($humas['popular'] as $n)
        <li class="list-group-item d-flex justify-content-between gap-2"><a href="{{ route('news.show', $n->slug) }}" target="_blank" class="text-decoration-none text-dark small">{{ \Illuminate\Support\Str::limit($n->title, 70) }}</a><span class="badge text-bg-light flex-shrink-0"><i class="bi bi-eye"></i> {{ $n->views }}</span></li>
      @empty<li class="list-group-item text-muted">Belum ada data.</li>@endforelse
    </ul></div></div>
  </div>
  @push('scripts')
  <script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
  <script>
    new Chart(document.getElementById('newsChart'), {
      type: 'bar',
      data: { labels: @json($humas['chart']['labels']), datasets: [{ label: 'Berita', data: @json($humas['chart']['data']), backgroundColor: '#07213D', borderRadius: 6, maxBarThickness: 36 }] },
      options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } } }
    });
  </script>
  @endpush
@endisset
@endsection
