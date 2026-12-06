@extends('layouts.app')

@section('content')
  {{-- Beranda / Carousel --}}
  <section id="beranda">
    <div class="container">
      @php
        $slides = $sliders->isNotEmpty()
          ? $sliders->map(fn ($s) => ['img' => $s->image_url, 'title' => $s->title, 'caption' => $s->caption, 'link' => $s->link])
          : $featured->map(fn ($n) => ['img' => $n->thumbnail_url, 'title' => $n->title, 'caption' => $n->summary, 'link' => route('news.show', $n->slug)]);
      @endphp

      @if ($slides->isNotEmpty())
        <div id="carouselBeranda" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000" data-bs-pause="false">
          <div class="carousel-indicators">
            @foreach ($slides as $i => $s)
              <button type="button" data-bs-target="#carouselBeranda" data-bs-slide-to="{{ $i }}" class="{{ $i === 0 ? 'active' : '' }}" aria-label="Slide {{ $i + 1 }}"></button>
            @endforeach
          </div>
          <div class="carousel-inner">
            @foreach ($slides as $i => $s)
              <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                <img src="{{ $s['img'] }}" class="d-block w-100" alt="{{ $s['title'] }}">
                <div class="carousel-caption d-none d-md-block">
                  <h5 class="text-white">@if ($s['link'])<a href="{{ $s['link'] }}">{{ $s['title'] }}</a>@else{{ $s['title'] }}@endif</h5>
                  @if ($s['caption'])<p>{{ \Illuminate\Support\Str::limit($s['caption'], 220) }}</p>@endif
                </div>
              </div>
            @endforeach
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselBeranda" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span><span class="visually-hidden">Sebelumnya</span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselBeranda" data-bs-slide="next"><span class="carousel-control-next-icon"></span><span class="visually-hidden">Berikutnya</span></button>
        </div>
      @else
        <div class="hero-fallback">
          <img src="{{ asset('assets/img/foto-kantor.jpg') }}" alt="Gedung {{ setting('site_name') }}">
          <div class="overlay">
            <div>
              <h1>{{ setting('site_full_name') }}</h1>
              <p>{{ setting('site_tagline') }}</p>
            </div>
          </div>
        </div>
      @endif
    </div>
  </section>

  {{-- Portal Layanan --}}
  <section id="portal-layanan" class="services section">
    <div class="container section-title" data-aos="fade-up">
      <h2>Portal Layanan</h2>
      <p>Akses layanan publik {{ setting('site_full_name') }}</p>
    </div>
    <div class="container">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="service-item position-relative">
            <div class="icon"><i class="bi bi-people"></i></div>
            <a href="{{ route('services.visit') }}" class="stretched-link"><h3>Pendaftaran Kunjungan</h3></a>
            <p>Daftar kunjungan keluarga warga binaan secara online sebelum datang ke Lapas, sesuai jadwal dan ketentuan yang berlaku.</p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="service-item position-relative">
            <div class="icon"><i class="bi bi-megaphone"></i></div>
            <a href="{{ route('services.complaint') }}" class="stretched-link"><h3>Pengaduan Masyarakat</h3></a>
            <p>Sarana penyampaian pengaduan, kritik, dan saran masyarakat terkait layanan Pemasyarakatan secara transparan dan bertanggung jawab.</p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
          <div class="service-item position-relative">
            <div class="icon"><i class="bi bi-globe"></i></div>
            <a href="https://kemenimipas.go.id/" target="_blank" rel="noopener noreferrer" class="stretched-link"><h3>Portal Kemenimipas</h3></a>
            <p>Akses berbagai informasi dan layanan resmi Kementerian Imigrasi dan Pemasyarakatan secara terpadu melalui portal digital.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- Berita --}}
  <section id="berita" class="recent-posts section">
    <div class="container section-title" data-aos="fade-up">
      <h2>{{ setting('news_title') }}</h2>
      <p>{{ setting('news_subtitle') }}</p>
    </div>
    <div class="container">
      <div class="row gy-4" data-aos="fade-up" data-aos-delay="200">
        @forelse ($news as $item)
          @include('partials.news-card')
        @empty
          <div class="col-12"><p class="text-muted">Belum ada berita.</p></div>
        @endforelse
      </div>
      <div class="text-center mt-4" data-aos="fade-up">
        <a href="{{ route('news.index') }}" class="btn btn-outline-secondary">Berita Selengkapnya</a>
      </div>
    </div>
  </section>

  {{-- Video --}}
  @if ($video)
    <section id="video">
      <div class="container section-title" data-aos="fade-up">
        <h2>Video Terbaru</h2>
        <p>{{ setting('video_subtitle') }}</p>
      </div>
      <div class="container">
        <div class="ratio ratio-16x9" data-aos="fade-up" data-aos-delay="200">
          <iframe src="{{ $video->embed_url }}" title="{{ $video->title }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>
        </div>
      </div>
    </section>
  @endif

  {{-- Galeri --}}
  @if ($galleries->isNotEmpty())
    <section id="galeri" class="portfolio section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Galeri</h2>
        <p>{{ setting('gallery_subtitle') }}</p>
      </div>
      <div class="container">
        <div class="row gy-4" data-aos="fade-up" data-aos-delay="200">
          @foreach ($galleries as $g)
            <div class="col-lg-4 col-md-6 portfolio-item">
              <a href="{{ $g->image_url }}" data-gallery="gallery" class="glightbox preview-link" data-title="{{ $g->title }}">
                <img src="{{ $g->image_url }}" class="img-fluid rounded" alt="{{ $g->title }}" loading="lazy">
              </a>
            </div>
          @endforeach
        </div>
        <div class="text-center mt-4"><a href="{{ route('gallery') }}" class="btn btn-outline-secondary">Lihat Semua Galeri</a></div>
      </div>
    </section>
  @endif
@endsection
