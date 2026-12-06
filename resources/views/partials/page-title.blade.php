<div class="page-title">
  <div class="container">
    <h1>{{ $title }}</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="{{ route('home') }}">Beranda</a></li>
        @foreach ($crumbs ?? [] as $label => $url)
          <li>@if ($url)<a href="{{ $url }}">{{ $label }}</a>@else{{ $label }}@endif</li>
        @endforeach
        <li class="current">{{ \Illuminate\Support\Str::limit($current ?? $title, 60) }}</li>
      </ol>
    </nav>
  </div>
</div>
