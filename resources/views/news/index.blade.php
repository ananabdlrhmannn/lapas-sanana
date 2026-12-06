@extends('layouts.app')
@section('title', $category ? 'Berita '.$category->name : setting('news_title'))

@section('content')
  @include('partials.page-title', ['title' => $category ? 'Berita: '.$category->name : setting('news_title'), 'crumbs' => $category ? ['Berita' => route('news.index')] : []])

  <section class="recent-posts section pt-5">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-8">
          @if ($q !== '')
            <p class="mb-4">Hasil pencarian untuk <strong>"{{ $q }}"</strong>: {{ $news->total() }} berita</p>
          @endif
          <div class="row gy-4">
            @forelse ($news as $item)
              <div class="col-md-6">
                <article>
                  <a href="{{ route('news.show', $item->slug) }}">
                    <div class="post-img"><img src="{{ $item->thumbnail_url }}" class="img-fluid" alt="{{ $item->title }}" loading="lazy"></div>
                    <p class="post-category">{{ $item->category->name ?? 'Berita' }}</p>
                    <h2 class="title">{{ $item->title }}</h2>
                    <time>{{ tanggal_id($item->published_at) }}</time>
                  </a>
                </article>
              </div>
            @empty
              <div class="col-12"><div class="alert alert-light border">Berita tidak ditemukan.</div></div>
            @endforelse
          </div>
          <div class="mt-5 d-flex justify-content-center">{{ $news->links() }}</div>
        </div>

        <div class="col-lg-4 sidebar">
          @include('news.partials.sidebar', ['latest' => null])
        </div>
      </div>
    </div>
  </section>
@endsection
