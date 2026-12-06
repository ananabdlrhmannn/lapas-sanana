@extends('layouts.app')
@section('title', 'Pengaduan Masyarakat')

@section('content')
  @include('partials.page-title', ['title' => 'Pengaduan Masyarakat', 'crumbs' => ['Layanan' => null]])
  <section class="section pt-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="info-box"><i class="bi bi-chat-square-text"></i><div><h3>Sampaikan dengan Jelas</h3><p>Tuliskan kronologi, waktu, dan lokasi kejadian agar pengaduan mudah ditindaklanjuti.</p></div></div>
          <div class="info-box"><i class="bi bi-ticket-perforated"></i><div><h3>Nomor Tiket</h3><p>Setelah terkirim, Anda mendapat nomor tiket untuk memantau status pengaduan.</p></div></div>
          <div class="info-box"><i class="bi bi-lock"></i><div><h3>Kerahasiaan</h3><p>Identitas pelapor dijaga kerahasiaannya oleh petugas.</p></div></div>
          <a href="{{ route('services.complaint.status') }}" class="btn btn-outline-secondary"><i class="bi bi-search me-1"></i> Cek Status Pengaduan</a>
        </div>
        <div class="col-lg-8">
          <div class="form-card">
            @include('partials.alerts')
            <form action="{{ route('services.complaint.store') }}" method="POST">
              @csrf
              <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
              <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Nama *</label><input type="text" name="name" class="form-control" value="{{ old('name') }}" required maxlength="100"></div>
                <div class="col-md-6"><label class="form-label">Nomor HP / Email *</label><input type="text" name="contact" class="form-control" value="{{ old('contact') }}" required maxlength="100"></div>
                <div class="col-12"><label class="form-label">Kategori *</label>
                  <select name="category" class="form-select" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $c)<option value="{{ $c }}" @selected(old('category') === $c)>{{ $c }}</option>@endforeach
                  </select>
                </div>
                <div class="col-12"><label class="form-label">Isi Pengaduan *</label><textarea name="message" class="form-control" rows="6" required minlength="10" maxlength="5000">{{ old('message') }}</textarea></div>
                <div class="col-12"><button type="submit" class="btn btn-accent"><i class="bi bi-send me-1"></i> Kirim Pengaduan</button></div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
