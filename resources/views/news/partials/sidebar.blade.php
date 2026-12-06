<div class="widget">
  <h3 class="widget-title">Cari Berita</h3>
  <form action="{{ route('news.index') }}" method="GET" class="d-flex gap-2">
    <input type="search" name="q" class="form-control" placeholder="Kata kunci..." value="{{ request('q') }}">
    <button class="btn btn-accent px-3" type="submit" aria-label="Cari"><i class="bi bi-search"></i></button>
  </form>
</div>

@if ($categories->isNotEmpty())
  <div class="widget categories">
    <h3 class="widget-title">Kategori</h3>
    <ul>
      <li><a href="{{ route('news.index') }}" class="{{ ! request('kategori') ? 'active' : '' }}"><span>Semua Berita</span></a></li>
      @foreach ($categories as $c)
        <li><a href="{{ route('news.index', ['kategori' => $c->slug]) }}" class="{{ request('kategori') === $c->slug ? 'active' : '' }}"><span>{{ $c->name }}</span><span class="text-muted">({{ $c->news_count }})</span></a></li>
      @endforeach
    </ul>
  </div>
@endif

@if (! empty($latest) && $latest->isNotEmpty())
  <div class="widget">
    <h3 class="widget-title">Berita Terbaru</h3>
    @foreach ($latest as $l)
      <div class="post-item">
        <img src="{{ $l->thumbnail_url }}" alt="" loading="lazy">
        <div>
          <h4><a href="{{ route('news.show', $l->slug) }}">{{ \Illuminate\Support\Str::limit($l->title, 70) }}</a></h4>
          <time>{{ tanggal_id($l->published_at) }}</time>
        </div>
      </div>
    @endforeach
  </div>
@endif
