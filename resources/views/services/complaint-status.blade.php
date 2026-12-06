@extends('layouts.app')
@section('title', 'Cek Status Pengaduan')

@section('content')
  @include('partials.page-title', ['title' => 'Cek Status Pengaduan', 'crumbs' => ['Layanan' => null, 'Pengaduan' => route('services.complaint')]])
  <section class="section pt-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-7">
          <div class="form-card">
            <form method="GET" class="d-flex gap-2 mb-4">
              <input type="text" name="tiket" class="form-control text-uppercase" placeholder="Masukkan nomor tiket, mis. ADU-261206-AB12" value="{{ $ticket }}" required>
              <button class="btn btn-accent" type="submit">Cek</button>
            </form>
            @if ($ticket && ! $complaint)
              <div class="alert alert-warning mb-0">Nomor tiket tidak ditemukan.</div>
            @elseif ($complaint)
              @php $badge = ['baru' => 'secondary', 'diproses' => 'warning', 'selesai' => 'success', 'ditolak' => 'danger'][$complaint->status] ?? 'secondary'; @endphp
              <table class="table mb-0">
                <tr><th style="width:40%">Nomor Tiket</th><td>{{ $complaint->ticket }}</td></tr>
                <tr><th>Tanggal</th><td>{{ tanggal_id($complaint->created_at, 'd F Y H:i') }}</td></tr>
                <tr><th>Kategori</th><td>{{ $complaint->category }}</td></tr>
                <tr><th>Status</th><td><span class="badge text-bg-{{ $badge }}">{{ \App\Models\Complaint::STATUSES[$complaint->status] ?? $complaint->status }}</span></td></tr>
                @if ($complaint->admin_note)<tr><th>Tanggapan Petugas</th><td>{!! nl2br(e($complaint->admin_note)) !!}</td></tr>@endif
              </table>
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
