<header id="header" class="header d-flex align-items-center fixed-top">
  <div class="container position-relative d-flex align-items-center justify-content-between">
    <a href="{{ route('home') }}" class="logo d-flex align-items-center">
      <img src="{{ asset('assets/img/logo-kemenimipas.png') }}" alt="Logo Kementerian Imigrasi dan Pemasyarakatan" class="me-2">
      <img src="{{ asset('assets/img/logo-ditjenpas.png') }}" alt="Logo Direktorat Jenderal Pemasyarakatan" class="me-2">
      <h5 class="sitename mb-0">{{ setting('site_name') }}</h5>
    </a>

    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>

        <li class="dropdown"><a href="#" class="{{ request()->routeIs('news.*') ? 'active' : '' }}"><span>Berita</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
          <ul>
            <li><a href="{{ route('news.index') }}">{{ setting('news_title') }}</a></li>
            @foreach ($navCategories as $cat)
              <li><a href="{{ route('news.index', ['kategori' => $cat->slug]) }}">{{ $cat->name }}</a></li>
            @endforeach
          </ul>
        </li>

        <li class="dropdown"><a href="#"><span>Layanan</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
          <ul>
            <li><a href="{{ route('services.visit') }}">Pendaftaran Kunjungan</a></li>
            <li><a href="{{ route('services.complaint') }}">Pengaduan Masyarakat</a></li>
            <li><a href="{{ route('services.complaint.status') }}">Cek Status Pengaduan</a></li>
            @foreach ($navPages->get('layanan', []) as $p)
              <li><a href="{{ $p->url }}" @if($p->external_url) target="_blank" rel="noopener noreferrer" @endif>{{ $p->title }}</a></li>
            @endforeach
          </ul>
        </li>

        <li class="dropdown"><a href="#"><span>Unit Kerja</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
          <ul>
            @foreach (config('lapas.unit_kerja') as $group => $units)
              @if (count($units) === 1 && $group === 'Kanwil')
                <li><a href="{{ $units[0][1] }}" target="_blank" rel="noopener noreferrer">{{ $units[0][0] }}</a></li>
              @else
                <li class="dropdown"><a href="#"><span>{{ $group }}</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                  <ul>
                    @foreach ($units as [$name, $url])
                      <li><a href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $name }}</a></li>
                    @endforeach
                  </ul>
                </li>
              @endif
            @endforeach
          </ul>
        </li>

        @if ($navPages->has('informasi-publik'))
          <li class="dropdown"><a href="#" class="{{ request()->is('halaman/*') ? '' : '' }}"><span>Informasi Publik</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              @foreach ($navPages->get('informasi-publik') as $p)
                <li><a href="{{ $p->url }}" @if($p->external_url) target="_blank" rel="noopener noreferrer" @endif>{{ $p->title }}</a></li>
              @endforeach
            </ul>
          </li>
        @endif

        <li><a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'active' : '' }}">Galeri</a></li>

        <li class="dropdown"><a href="#"><span>Tentang Kami</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
          <ul>
            @foreach (config('lapas.kementerian') as [$name, $url])
              <li><a href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $name }}</a></li>
            @endforeach
            @foreach ($navPages->get('tentang-kami', []) as $p)
              <li><a href="{{ $p->url }}" @if($p->external_url) target="_blank" rel="noopener noreferrer" @endif>{{ $p->title }}</a></li>
            @endforeach
            <li><a href="{{ route('contact') }}">Kontak</a></li>
          </ul>
        </li>
      </ul>
      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>
  </div>
</header>
