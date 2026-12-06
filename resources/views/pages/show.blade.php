@extends('layouts.app')
@section('title', $page->title)

@section('content')
  @include('partials.page-title', ['title' => $page->title, 'crumbs' => isset(\App\Models\Page::GROUPS[$page->menu_group]) && $page->menu_group !== 'none' ? [\App\Models\Page::GROUPS[$page->menu_group] => null] : []])

  <section class="section pt-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          @if ($page->content)
            <div class="article-content mb-4">{!! $page->safe_content !!}</div>
          @endif

          @if ($page->attachment)
            @php $isPdf = str_ends_with(strtolower($page->attachment), '.pdf'); @endphp
            <div class="d-flex flex-wrap gap-2 mb-3">
              <a href="{{ $page->attachment_url }}" class="btn btn-accent" target="_blank" rel="noopener"><i class="bi bi-download me-1"></i> Unduh Dokumen</a>
            </div>
            @if ($isPdf)
              <div class="ratio" style="--bs-aspect-ratio: 130%;">
                <iframe src="{{ $page->attachment_url }}" title="{{ $page->title }}" class="border rounded"></iframe>
              </div>
            @elseif (preg_match('/\.(jpe?g|png)$/i', $page->attachment))
              <img src="{{ $page->attachment_url }}" alt="{{ $page->title }}" class="img-fluid rounded shadow-sm">
            @endif
          @endif

          @if (! $page->content && ! $page->attachment)
            <div class="alert alert-light border">Informasi untuk halaman ini sedang disiapkan.</div>
          @endif
        </div>
      </div>
    </div>
  </section>
@endsection
