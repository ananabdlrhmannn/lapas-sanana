<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@hasSection('title')@yield('title') | {{ setting('site_name') }}@else{{ setting('site_full_name') }}@endif</title>
  <meta name="description" content="@yield('meta_description', setting('site_description'))">
  <meta property="og:site_name" content="{{ setting('site_name') }}">
  <meta property="og:title" content="@yield('title', setting('site_full_name'))">
  <meta property="og:description" content="@yield('meta_description', setting('site_description'))">
  <meta property="og:image" content="@yield('meta_image', asset('assets/img/logo-kemenimipas.png'))">
  <meta property="og:type" content="@yield('og_type', 'website')">
  <link rel="icon" href="{{ asset('assets/img/favicon.png') }}">
  <link href="{{ asset('vendor/fonts/fonts.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/glightbox/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}" rel="stylesheet">
  @stack('head')
</head>
<body>
  @include('layouts.partials.header')

  <main class="main">
    @yield('content')
  </main>

  @include('layouts.partials.footer')

  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center" aria-label="Kembali ke atas"><i class="bi bi-arrow-up-short"></i></a>

  <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('vendor/glightbox/glightbox.min.js') }}"></script>
  <script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}"></script>
  @stack('scripts')
</body>
</html>
