@extends('layouts.app')
@section('title', 'Pendaftaran Kunjungan')

@section('content')
  @include('partials.page-title', ['title' => 'Pendaftaran Kunjungan', 'crumbs' => ['Layanan' => null]])
  <section class="section pt-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="info-box"><i class="bi bi-person-vcard"></i><div><h3>Siapkan Identitas</h3><p>Pengunjung wajib membawa KTP asli yang sama dengan NIK yang didaftarkan.</p></div></div>
          <div class="info-box"><i class="bi bi-calendar-check"></i><div><h3>Jadwal Kunjungan</h3><p>{{ setting('service_hours') }}. Pilih tanggal sesuai jadwal layanan yang berlaku.</p></div></div>
          <div class="info-box"><i class="bi bi-shield-check"></i><div><h3>Konfirmasi Petugas</h3><p>Petugas akan menghubungi Anda melalui nomor HP/WhatsApp untuk konfirmasi status pendaftaran.</p></div></div>
          <div class="info-box"><i class="bi bi-cash-coin"></i><div><h3>Gratis</h3><p>Layanan kunjungan tidak dipungut biaya apa pun.</p></div></div>
        </div>
        <div class="col-lg-8">
          <div class="form-card">
            @include('partials.alerts')
            <form action="{{ route('services.visit.store') }}" method="POST" novalidate>
              @csrf
              <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
              <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Nama Pengunjung *</label><input type="text" name="visitor_name" class="form-control" value="{{ old('visitor_name') }}" required maxlength="100"></div>
                <div class="col-md-6"><label class="form-label">NIK (16 digit) *</label><input type="text" name="nik" class="form-control" value="{{ old('nik') }}" required inputmode="numeric" maxlength="16" pattern="[0-9]{16}"></div>
                <div class="col-md-6"><label class="form-label">Nomor HP / WhatsApp *</label><input type="tel" name="phone" class="form-control" value="{{ old('phone') }}" required maxlength="20"></div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" maxlength="100"></div>
                <div class="col-md-6"><label class="form-label">Nama Warga Binaan *</label><input type="text" name="prisoner_name" class="form-control" value="{{ old('prisoner_name') }}" required maxlength="100"></div>
                <div class="col-md-6"><label class="form-label">Hubungan dengan Warga Binaan *</label><input type="text" name="relationship" class="form-control" value="{{ old('relationship') }}" required maxlength="100" placeholder="mis. Orang tua, Istri, Anak"></div>
                <div class="col-md-6"><label class="form-label">Tanggal Kunjungan *</label><input type="date" name="visit_date" class="form-control" value="{{ old('visit_date') }}" min="{{ now()->toDateString() }}" required></div>
                <div class="col-md-6"><label class="form-label">Sesi</label>
                  <select name="session" class="form-select">
                    <option value="">Pilih sesi</option>
                    @foreach ($sessions as $s)<option value="{{ $s }}" @selected(old('session') === $s)>{{ $s }}</option>@endforeach
                  </select>
                </div>
                <div class="col-12"><label class="form-label">Catatan</label><textarea name="notes" class="form-control" rows="3" maxlength="1000">{{ old('notes') }}</textarea></div>
                <div class="col-12"><button type="submit" class="btn btn-accent"><i class="bi bi-send me-1"></i> Kirim Pendaftaran</button></div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
