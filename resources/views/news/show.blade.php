@extends('layouts.app')
@section('title', $news->title)
@section('meta_description', $news->summary)
@section('meta_image', $news->thumbnail_url)
@section('og_type', 'article')

@section('content')
  @include('partials.page-title', ['title' => setting('news_title'), 'crumbs' => ['Berita' => route('news.index')], 'current' => $news->title])

  <section class="section pt-5">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-8">
          <article>
            @if ($news->category)
              <a href="{{ route('news.index', ['kategori' => $news->category->slug]) }}" class="badge text-bg-dark mb-3 text-decoration-none">{{ $news->category->name }}</a>
            @endif
            <h1 class="fw-bold mb-3" style="font-size: clamp(1.6rem, 3vw, 2.2rem);">{{ $news->title }}</h1>
            <div class="article-meta mb-4">
              <span><i class="bi bi-calendar3"></i> {{ tanggal_id($news->published_at, 'l, d F Y') }}</span>
              <span><i class="bi bi-eye"></i> {{ number_format($news->views, 0, ',', '.') }} kali dibaca</span>
            </div>
            @if ($news->thumbnail)
              <img src="{{ $news->thumbnail_url }}" alt="{{ $news->title }}" class="article-cover mb-4">
            @endif
            <div class="article-content">
              {!! $news->safe_content !!}
            </div>

            <hr class="my-4">
            <div class="d-flex align-items-center gap-2 share-links">
              <strong class="me-2">Bagikan:</strong>
              <a href="https://wa.me/?text={{ urlencode($news->title.' '.url()->current()) }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
              <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
              <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($news->title) }}" target="_blank" rel="noopener noreferrer" aria-label="X"><i class="bi bi-twitter-x"></i></a>
            </div>
          </article>

          @if ($related->isNotEmpty())
            <div class="recent-posts mt-5">
              <h3 class="fw-bold mb-4">Berita Terkait</h3>
              <div class="row gy-4">
                @foreach ($related as $item)
                  @include('partials.news-card')
                @endforeach
              </div>
            </div>
          @endif
        </div>

        <div class="col-lg-4 sidebar">
          @include('news.partials.sidebar')
        </div>
      </div>
    </div>
  </section>
@endsection
