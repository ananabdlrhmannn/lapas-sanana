@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
<div class="page-heading">
  <h1>Dashboard</h1>
  @if (auth()->user()->hasRole('editor'))<a href="{{ route('admin.news.create') }}" class="btn btn-accent"><i class="bi bi-plus-lg"></i> Tulis Berita</a>@endif
</div>

<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3"><div class="stat-card bg-navy"><div class="value">{{ number_format($stats['news']) }}</div><div class="label">Total Berita ({{ $stats['news_published'] }} tayang)</div><i class="bi bi-newspaper"></i></div></div>
  <div class="col-sm-6 col-xl-3"><div class="stat-card bg-teal"><div class="value">{{ number_format($stats['views'], 0, ',', '.') }}</div><div class="label">Total Pembaca Berita</div><i class="bi bi-eye"></i></div></div>
  <div class="col-sm-6 col-xl-3"><div class="stat-card bg-rose"><div class="value">{{ $stats['complaints_new'] }}</div><div class="label">Pengaduan Baru</div><i class="bi bi-megaphone"></i></div></div>
  <div class="col-sm-6 col-xl-3"><div class="stat-card bg-gold"><div class="value">{{ $stats['visits_pending'] }}</div><div class="label">Kunjungan Menunggu</div><i class="bi bi-people"></i></div></div>
</div>

<div class="row g-4">
  <div class="col-xl-8">
    <div class="card h-100">
      <div class="card-header">Publikasi Berita 12 Bulan Terakhir</div>
      <div class="card-body"><canvas id="newsChart" height="110"></canvas></div>
    </div>
  </div>
  <div class="col-xl-4">
    <div class="card h-100">
      <div class="card-header">Berita Terpopuler</div>
      <ul class="list-group list-group-flush">
        @forelse ($popularNews as $n)
          <li class="list-group-item d-flex justify-content-between gap-2">
            <a href="{{ route('news.show', $n->slug) }}" target="_blank" class="text-decoration-none text-dark small">{{ \Illuminate\Support\Str::limit($n->title, 70) }}</a>
            <span class="badge text-bg-light flex-shrink-0"><i class="bi bi-eye"></i> {{ $n->views }}</span>
          </li>
        @empty
          <li class="list-group-item text-muted">Belum ada data.</li>
        @endforelse
      </ul>
    </div>
  </div>

  <div class="col-xl-6">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between">Berita Terbaru <a href="{{ route('admin.news.index') }}" class="small">Semua</a></div>
      <div class="table-responsive">
        <table class="table mb-0">
          <tbody>
          @forelse ($latestNews as $n)
            <tr>
              <td style="width:80px"><img src="{{ $n->thumbnail_url }}" class="thumb-sm" alt=""></td>
              <td><div class="fw-semibold small">{{ \Illuminate\Support\Str::limit($n->title, 70) }}</div><div class="text-muted small">{{ tanggal_id($n->published_at) }} · {{ $n->category->name ?? 'Tanpa kategori' }}</div></td>
              <td class="text-end">@if ($n->is_published)<span class="badge text-bg-success">Tayang</span>@else<span class="badge text-bg-secondary">Draf</span>@endif</td>
            </tr>
          @empty
            <tr><td class="text-muted">Belum ada berita. Gunakan menu <strong>Migrasi Berita</strong> untuk mengimpor berita lama.</td></tr>
          @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-xl-6">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between">Pengaduan Terbaru <a href="{{ route('admin.complaints.index') }}" class="small">Semua</a></div>
      <ul class="list-group list-group-flush">
        @forelse ($complaints as $c)
          <li class="list-group-item d-flex justify-content-between"><span class="small"><strong>{{ $c->name }}</strong> — {{ $c->category }}<br><span class="text-muted">{{ $c->created_at->diffForHumans() }}</span></span><span class="badge text-bg-{{ $c->status === 'baru' ? 'danger' : 'light' }} align-self-center">{{ ucfirst($c->status) }}</span></li>
        @empty
          <li class="list-group-item text-muted small">Belum ada pengaduan.</li>
        @endforelse
      </ul>
    </div>
    <div class="card">
      <div class="card-header d-flex justify-content-between">Pendaftaran Kunjungan <a href="{{ route('admin.visits.index') }}" class="small">Semua</a></div>
      <ul class="list-group list-group-flush">
        @forelse ($visits as $v)
          <li class="list-group-item d-flex justify-content-between"><span class="small"><strong>{{ $v->visitor_name }}</strong> → {{ $v->prisoner_name }}<br><span class="text-muted">{{ tanggal_id($v->visit_date) }} {{ $v->session }}</span></span><span class="badge text-bg-{{ $v->status === 'menunggu' ? 'warning' : 'light' }} align-self-center">{{ ucfirst($v->status) }}</span></li>
        @empty
          <li class="list-group-item text-muted small">Belum ada pendaftaran.</li>
        @endforelse
      </ul>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
<script>
  new Chart(document.getElementById('newsChart'), {
    type: 'bar',
    data: { labels: @json($chart['labels']), datasets: [{ label: 'Berita', data: @json($chart['data']), backgroundColor: '#07213D', borderRadius: 6, maxBarThickness: 36 }] },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } } }
  });
</script>
@endpush
