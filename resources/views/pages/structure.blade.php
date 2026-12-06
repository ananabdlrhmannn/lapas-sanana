@extends('layouts.app')
@section('title', 'Struktur Organisasi')

@section('content')
  @include('partials.page-title', ['title' => 'Struktur Organisasi', 'crumbs' => ['Tentang Kami' => null]])

  <section class="section pt-5 org-chart">
    <div class="container">
      <p class="text-center text-muted mb-5">Susunan pejabat {{ setting('site_full_name') }}</p>

      @forelse ($levels as $level => $people)
        <div class="org-level org-level-{{ $level }}" data-aos="fade-up">
          @if ($levels->count() > 1)<div class="org-level-label">{{ \App\Models\Official::LEVELS[$level] ?? '' }}</div>@endif
          <div class="row justify-content-center g-4">
            @foreach ($people as $o)
              <div class="{{ $level === 1 ? 'col-sm-8 col-md-5 col-lg-4' : 'col-sm-6 col-md-4 col-lg-3' }}">
                <div class="org-card">
                  @if ($o->photo)
                    <img src="{{ $o->photo_url }}" alt="{{ $o->name }}" class="org-photo" loading="lazy">
                  @else
                    <div class="org-photo org-initials">{{ $o->initials }}</div>
                  @endif
                  <div class="org-position">{{ $o->position }}</div>
                  <div class="org-name">{{ $o->name }}</div>
                  @if ($o->nip_formatted)<div class="org-nip">NIP. {{ $o->nip_formatted }}</div>@endif
                </div>
              </div>
            @endforeach
          </div>
        </div>
      @empty
        <div class="alert alert-light border text-center">Data struktur organisasi sedang disiapkan.</div>
      @endforelse
    </div>
  </section>
@endsection
