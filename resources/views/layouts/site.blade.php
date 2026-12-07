@inject('content', 'App\Http\Controllers\FrontController')

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $settings->site_name }}@yield('title')</title>
  <meta name="description" content="{{ $settings->description }}">
  <link rel="icon" href="{{ asset('storage/app/public/' . $settings->favicon) }}" type="image/png">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Archivo:wght@400;500;600;700&family=Geist+Mono:wght@400&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('temp/custom/site/tokens.css') }}">
  <link rel="stylesheet" href="{{ asset('temp/custom/site/base.css') }}">
  <link rel="stylesheet" href="{{ asset('temp/custom/site/styles.css') }}">

  @section('styles')
  @show
</head>
<body>
  <a class="skip" href="#main">Skip to content</a>

  <header class="site-header">
    <div class="container nav" id="nav">
      <a class="brand" href="{{ route('home') }}" aria-label="{{ $settings->site_name }} home">
        @if ($settings->logo)
          <img class="brand-logo" src="{{ asset('storage/app/public/' . $settings->logo) }}" alt="">
        @else
          <span class="brand-mark" aria-hidden="true"></span>
        @endif
        <span class="brand-name">{{ $settings->site_name }}</span>
      </a>

      <nav class="nav-links" aria-label="Primary">
        <a href="{{ route('home') }}#sectors">Sectors</a>
        <a href="{{ route('home') }}#how">How it works</a>
        <a href="{{ route('home') }}#referral">Referral</a>
        <a href="{{ route('faq') }}">Questions</a>
      </nav>

      <div class="nav-actions">
        @auth
          <a class="btn btn--signal nav-cta" href="{{ url('/dashboard') }}">Dashboard</a>
        @else
          <a class="nav-link-btn" href="{{ route('login') }}">Log in</a>
          <a class="btn btn--signal nav-cta" href="{{ route('register') }}">Open an account</a>
        @endauth
        <button class="btn btn--outline nav-toggle" type="button" id="navToggle" aria-expanded="false" aria-controls="nav">Menu</button>
      </div>
    </div>
  </header>

  <div class="ticker" aria-hidden="true">
    <div class="ticker-track">
      <span>Oil &amp; gas</span><span>Real estate</span><span>Agro farming</span><span>Mining</span><span>Crypto trading</span><span>NFT</span>
      <span>Oil &amp; gas</span><span>Real estate</span><span>Agro farming</span><span>Mining</span><span>Crypto trading</span><span>NFT</span>
    </div>
  </div>

  <main id="main">
    @yield('content')
  </main>

  <footer class="footer">
    <div class="container">
      <p class="footer-mast">{{ $settings->site_name }}</p>
      <div class="footer-grid">
        <div>
          <h3>Platform</h3>
          <p>Funds are allocated across six sectors and managed from one account.</p>
        </div>
        <div>
          <h3>Pages</h3>
          <ul>
            <li><a href="{{ route('about') }}">About</a></li>
            <li><a href="{{ route('investment') }}">Sectors</a></li>
            <li><a href="{{ route('faq') }}">Questions</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
          </ul>
        </div>
        <div>
          <h3>Contact</h3>
          <ul>
            <li><a href="mailto:{{ $settings->contact_email }}">{{ $settings->contact_email }}</a></li>
            @if ($settings->address_o)
              <li><span class="small muted">{{ $settings->address_o }}</span></li>
            @endif
          </ul>
        </div>
      </div>
      <div class="footer-legal">
        <span>&copy; {{ date('Y') }} {{ $settings->site_name }}. All rights reserved.</span>
        <span>Investing carries risk. Returns are not guaranteed.</span>
      </div>
    </div>
  </footer>

  @if ($settings->tawk_to)
    {!! $settings->tawk_to !!}
  @endif

  @section('scripts')
    <script>
      (function () {
        var nav = document.getElementById('nav');
        var toggle = document.getElementById('navToggle');
        if (!nav || !toggle) return;
        toggle.addEventListener('click', function () {
          var open = nav.classList.toggle('is-open');
          toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
      })();
    </script>
  @show
</body>
</html>