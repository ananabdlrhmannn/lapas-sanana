@extends('layouts.app')
@section('title', 'Kontak')

@section('content')
  @include('partials.page-title', ['title' => 'Kontak'])
  <section class="section pt-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-5">
          <div class="form-card h-100">
            <h3 class="fw-bold mb-4">{{ setting('site_full_name') }}</h3>
            <div class="info-box"><i class="bi bi-geo-alt"></i><div><h3>Alamat</h3><p>{{ setting('address') }}</p></div></div>
            @if (setting('phone'))<div class="info-box"><i class="bi bi-telephone"></i><div><h3>Telepon</h3><p>{{ setting('phone') }}</p></div></div>@endif
            @if (setting('whatsapp'))<div class="info-box"><i class="bi bi-whatsapp"></i><div><h3>WhatsApp</h3><p><a href="https://wa.me/{{ preg_replace('/\D/', '', setting('whatsapp')) }}" target="_blank" rel="noopener noreferrer">{{ setting('whatsapp') }}</a></p></div></div>@endif
            @if (setting('email'))<div class="info-box"><i class="bi bi-envelope"></i><div><h3>Email</h3><p><a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></p></div></div>@endif
            @if (setting('service_hours'))<div class="info-box mb-0"><i class="bi bi-clock"></i><div><h3>Jam Layanan</h3><p>{{ setting('service_hours') }}</p></div></div>@endif
          </div>
        </div>
        <div class="col-lg-7">
          <iframe src="{{ setting('map_embed') }}" class="w-100 rounded shadow-sm" style="min-height:420px;border:0;height:100%;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta lokasi"></iframe>
        </div>
      </div>
    </div>
  </section>
@endsection
