<footer id="footer" class="footer dark-background">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-4 mb-4">
        <div class="map-responsive">
          <iframe src="{{ setting('map_embed') }}" width="100%" height="300" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta lokasi {{ setting('site_name') }}"></iframe>
        </div>
      </div>
      <div class="col-md-8">
        <h5 class="sitename mb-3">{{ setting('site_full_name') }}</h5>
        <p class="mb-3">{{ setting('site_description') }}</p>
        <ul class="contact-list">
          <li><i class="bi bi-geo-alt"></i>{{ setting('address') }}</li>
          <li>
            @if (setting('phone'))<i class="bi bi-telephone"></i>{{ setting('phone') }}@endif
            @if (setting('email'))<span class="ms-3"><i class="bi bi-envelope"></i>{{ setting('email') }}</span>@endif
          </li>
          @if (setting('service_hours'))<li><i class="bi bi-clock"></i>{{ setting('service_hours') }}</li>@endif
        </ul>
        <div class="social-links d-flex justify-content-center mb-3">
          @foreach (['instagram' => 'bi-instagram', 'facebook' => 'bi-facebook', 'twitter' => 'bi-twitter-x', 'tiktok' => 'bi-tiktok', 'youtube' => 'bi-youtube'] as $key => $icon)
            @if (setting($key))
              <a href="{{ setting($key) }}" target="_blank" rel="noopener noreferrer" aria-label="{{ ucfirst($key) }}"><i class="bi {{ $icon }}"></i></a>
            @endif
          @endforeach
          @if (setting('whatsapp'))
            <a href="https://wa.me/{{ preg_replace('/\D/', '', setting('whatsapp')) }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
          @endif
        </div>
      </div>
      <div class="copyright">
        &copy; {{ date('Y') }} {{ setting('site_name') }}. All Rights Reserved.
      </div>
    </div>
  </div>
</footer>
