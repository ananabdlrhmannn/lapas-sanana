@extends('admin.layout')
@section('title', 'Pengaturan Website')
@section('content')
<div class="page-heading"><h1>Pengaturan Website</h1></div>
@php
  $groups = [
    'Identitas' => ['site_name' => 'Nama singkat (di header)', 'site_full_name' => 'Nama lengkap instansi', 'site_tagline' => 'Tagline / instansi induk', 'site_description' => 'Deskripsi / visi singkat (footer & SEO)'],
    'Kontak' => ['address' => 'Alamat', 'phone' => 'Telepon', 'whatsapp' => 'Nomor WhatsApp layanan', 'email' => 'Email', 'service_hours' => 'Jam layanan', 'map_embed' => 'Link embed Google Maps (boleh tempel kode <iframe>)'],
    'Media Sosial' => ['instagram' => 'Instagram', 'facebook' => 'Facebook', 'twitter' => 'X / Twitter', 'tiktok' => 'TikTok', 'youtube' => 'YouTube'],
    'Teks Beranda' => ['news_title' => 'Judul bagian berita', 'news_subtitle' => 'Subjudul bagian berita', 'video_subtitle' => 'Subjudul bagian video', 'gallery_subtitle' => 'Subjudul bagian galeri'],
  ];
  $long = ['site_description', 'map_embed', 'news_subtitle', 'video_subtitle', 'gallery_subtitle', 'address'];
@endphp
<form method="POST" action="{{ route('admin.settings.update') }}">@csrf @method('PUT')
  @foreach ($groups as $title => $fields)
    <div class="card mb-4"><div class="card-header">{{ $title }}</div><div class="card-body"><div class="row g-3">
      @foreach ($fields as $key => $label)
        <div class="{{ in_array($key, $long) ? 'col-12' : 'col-md-6' }}">
          <label class="form-label">{{ $label }}</label>
          @if (in_array($key, $long))
            <textarea name="{{ $key }}" class="form-control" rows="2">{{ old($key, $s[$key] ?? '') }}</textarea>
          @else
            <input type="text" name="{{ $key }}" class="form-control" value="{{ old($key, $s[$key] ?? '') }}">
          @endif
        </div>
      @endforeach
    </div></div></div>
  @endforeach
  <button class="btn btn-accent btn-lg"><i class="bi bi-save"></i> Simpan Pengaturan</button>
</form>
@endsection
