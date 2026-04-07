<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Slide Tackle') — Sports Marketing & Management</title>
  <meta name="description" content="@yield('meta_desc', $settings['meta_description'] ?? 'Slide Tackle - Sports Marketing & Management')" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="/slide-tackle-laravel/public/css/style.css" />
<link rel="stylesheet" href="{{ asset('css/style.css') }}">

  @stack('styles')
</head>

<body>

  <!-- NAVBAR -->
  <!-- NAVBAR -->
  <nav id="navbar">
    <a href="{{ route('home') }}" class="nav-logo">SLIDE<span>TACKLE</span></a>

    <div class="nav-links">
      <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
      <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
      <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Services</a>
      <a href="{{ route('work') }}" class="{{ request()->routeIs('work') ? 'active' : '' }}">Work</a>
      <a href="{{ route('clients') }}" class="{{ request()->routeIs('clients') ? 'active' : '' }}">Clients</a>
      <a href="{{ route('insights') }}" class="{{ request()->routeIs('insights*') ? 'active' : '' }}">Insights</a>
      <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
    </div>

    <div class="nav-actions">
      <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '919999999999' }}" target="_blank" class="btn btn-whatsapp btn-sm nav-cta">
        <i class="fab fa-whatsapp"></i> WhatsApp Us
      </a>
      <a href="{{ route('admin.login') }}" class="btn btn-outline-primary btn-sm nav-cta ms-2">
        <i class="fas fa-user"></i> Login
      </a>

      <button id="theme-toggle" class="theme-switch ms-2" aria-label="Toggle theme" title="Toggle theme">
  <span class="theme-switch__track">
    <span class="theme-switch__thumb"></span>
  </span>
</button>
    </div>

    <button class="hamburger" aria-label="Toggle menu"><span></span><span></span><span></span></button>
  </nav>


  <div class="mobile-menu">
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('about') }}">About</a>
    <a href="{{ route('services') }}">Services</a>
    <a href="{{ route('work') }}">Work</a>
    <a href="{{ route('clients') }}">Clients</a>
    <a href="{{ route('insights') }}">Insights</a>
    <a href="{{ route('contact') }}">Contact</a>
  </div>

  @yield('content')

  <!-- Sticky WhatsApp -->
  <a id="sticky-wa" href="https://wa.me/{{ $settings['whatsapp_number'] ?? '919999999999' }}" target="_blank" title="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
  </a>

  <!-- FOOTER -->
  <footer>
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-4">
          <div class="footer-logo">SLIDE<span>TACKLE</span></div>
          <p class="footer-tagline">{{ $settings['footer_tagline'] ?? 'Helping sports clubs, academies, venues, and businesses grow.' }}</p>
          <div class="social-icons mt-4">
            <a href="{{ $settings['instagram_url'] ?? '#' }}" class="social-icon" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="{{ $settings['facebook_url'] ?? '#' }}" class="social-icon" target="_blank"><i class="fab fa-facebook-f"></i></a>
            <a href="{{ $settings['linkedin_url'] ?? '#' }}" class="social-icon" target="_blank"><i class="fab fa-linkedin-in"></i></a>
            <a href="{{ $settings['youtube_url'] ?? '#' }}" class="social-icon" target="_blank"><i class="fab fa-youtube"></i></a>
          </div>
        </div>
        <div class="col-6 col-lg-2">
          <div class="footer-heading">Company</div>
          <div class="footer-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('services') }}">Services</a>
            <a href="{{ route('work') }}">Work</a>
          </div>
        </div>
        <div class="col-6 col-lg-2">
          <div class="footer-heading">More</div>
          <div class="footer-links">
            <a href="{{ route('clients') }}">Clients</a>
            <a href="{{ route('insights') }}">Insights</a>
            <a href="{{ route('contact') }}">Contact</a>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="footer-heading">Contact</div>
          <div class="footer-contact-item"><i class="fas fa-map-marker-alt"></i><span>{{ $settings['location'] ?? 'Bangalore, India' }}</span></div>
          <div class="footer-contact-item"><i class="fab fa-whatsapp"></i><a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '919999999999' }}" target="_blank" style="color:var(--muted)">+91 {{ substr($settings['whatsapp_number'] ?? '919999999999', 2) }}</a></div>
          <div class="footer-contact-item"><i class="fas fa-envelope"></i><a href="mailto:{{ $settings['email'] ?? 'hello@slidetackle.com' }}" style="color:var(--muted)">{{ $settings['email'] ?? 'hello@slidetackle.com' }}</a></div>
          <a href="{{ route('contact') }}" class="btn btn-primary btn-sm mt-3">Get a Proposal</a>
        </div>
      </div>
      <div class="footer-bottom">
        <p>© {{ date('Y') }} Slide Tackle. All rights reserved.</p>
        <div class="social-icons">
          <a href="{{ $settings['instagram_url'] ?? '#' }}" class="social-icon" target="_blank"><i class="fab fa-instagram"></i></a>
          <a href="{{ $settings['linkedin_url'] ?? '#' }}" class="social-icon" target="_blank"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/main.js') }}"></script>
  @stack('scripts')
</body>

</html>