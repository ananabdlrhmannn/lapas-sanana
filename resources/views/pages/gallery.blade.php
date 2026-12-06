@extends('layouts.app')
@section('title', 'Galeri')

@section('content')
  @include('partials.page-title', ['title' => 'Galeri'])
  <section class="portfolio section pt-5">
    <div class="container">
      <p class="text-muted mb-4">{{ setting('gallery_subtitle') }}</p>
      <div class="row gy-4">
        @forelse ($galleries as $g)
          <div class="col-lg-4 col-md-6 portfolio-item">
            <a href="{{ $g->image_url }}" data-gallery="gallery" class="glightbox preview-link" data-title="{{ $g->title }}" data-description="{{ $g->description }}">
              <img src="{{ $g->image_url }}" class="img-fluid rounded" alt="{{ $g->title }}" loading="lazy">
            </a>
          </div>
        @empty
          <div class="col-12"><div class="alert alert-light border">Belum ada foto di galeri.</div></div>
        @endforelse
      </div>
      <div class="mt-5 d-flex justify-content-center">{{ $galleries->links() }}</div>
    </div>
  </section>
@endsection
