<div class="{{ $col ?? 'col-xl-4 col-md-6' }}">
  <article>
    <a href="{{ route('news.show', $item->slug) }}">
      <div class="post-img">
        <img src="{{ $item->thumbnail_url }}" class="img-fluid" alt="{{ $item->title }}" loading="lazy">
      </div>
      <p class="post-category">{{ $item->category->name ?? 'Berita' }}</p>
      <h2 class="title">{{ $item->title }}</h2>
      <time datetime="{{ optional($item->published_at)->toDateString() }}">{{ tanggal_id($item->published_at) }}</time>
    </a>
  </article>
</div>
