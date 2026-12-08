@inject('content', 'App\Http\Controllers\FrontController')

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="color-scheme" content="light dark">
  <title>{{ $settings->site_name }}@yield('title')</title>
  <meta name="description" content="{{ $settings->description }}">
  <link rel="icon" href="{{ asset('storage/app/public/' . $settings->favicon) }}" type="image/png">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('temp/custom/site/tokens.css') }}">
  <link rel="stylesheet" href="{{ asset('temp/custom/site/base.css') }}">
  <link rel="stylesheet" href="{{ asset('temp/custom/site/styles.css') }}">

  @section('styles')
  @show

  <script>
    // Apply the stored theme before paint so there is no flash on load.
    (function () {
      try {
        var saved = localStorage.getItem('gg-theme');
        var param = new URLSearchParams(location.search).get('theme');
        var theme = param === 'dark' || param === 'light'
          ? param
          : (saved || document.documentElement.dataset.theme || 'light');
        document.documentElement.dataset.theme = theme;
      } catch (e) {}
    })();
  </script>
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>

  <header class="site-header">
    <div class="guest-top">
      <a class="brand" href="{{ route('home') }}" aria-label="{{ $settings->site_name }} home">
        @if ($settings->logo)
          <img class="brand-logo" src="{{ asset('storage/app/public/' . $settings->logo) }}" alt="">
        @else
          <span class="mark" aria-hidden="true">{{ mb_substr($settings->site_name ?? 'G', 0, 1) }}</span>
        @endif
        <span class="brand-copy">
          <strong>{{ $settings->site_name }}</strong>
          <small>Invest across real businesses</small>
        </span>
      </a>

      <nav class="guest-nav" aria-label="Primary">
        <a href="{{ route('investment') }}">Plans</a>
        <a href="{{ route('home') }}#how">How it works</a>
        <a href="{{ route('home') }}#referral">Referral</a>
        <a href="{{ route('faq') }}">Questions</a>
        @auth
          <a class="btn" href="{{ url('/dashboard') }}">Dashboard</a>
        @else
          <a href="{{ route('login') }}">Sign in</a>
          <a class="btn" href="{{ route('register') }}">Open an account</a>
        @endauth
        <button class="theme-toggle" type="button" data-theme-toggle aria-pressed="false">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>
          <span data-theme-label>Dark mode</span>
        </button>
      </nav>

      <details class="guest-mobile-menu">
        <summary aria-label="Open menu">Menu</summary>
        <nav aria-label="Mobile">
          <a href="{{ route('investment') }}">Plans</a>
          <a href="{{ route('home') }}#how">How it works</a>
          <a href="{{ route('home') }}#referral">Referral</a>
          <a href="{{ route('faq') }}">Questions</a>
          @auth
            <a class="btn" href="{{ url('/dashboard') }}">Dashboard</a>
          @else
            <a href="{{ route('login') }}">Sign in</a>
            <a class="btn" href="{{ route('register') }}">Open an account</a>
          @endauth
          <button class="theme-toggle" type="button" data-theme-toggle aria-pressed="false">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>
            <span data-theme-label>Dark mode</span>
          </button>
        </nav>
      </details>
    </div>
  </header>

  <main id="main">
    @yield('content')
  </main>

  <footer class="site-footer">
    <div class="footer-grid">
      <div class="footer-brand">
        <a class="brand" href="{{ route('home') }}">
          @if ($settings->logo)
            <img class="brand-logo" src="{{ asset('storage/app/public/' . $settings->logo) }}" alt="">
          @else
            <span class="mark" aria-hidden="true">{{ mb_substr($settings->site_name ?? 'G', 0, 1) }}</span>
          @endif
          <span class="brand-copy">
            <strong>{{ $settings->site_name }}</strong>
            <small>Invest across real businesses</small>
          </span>
        </a>
        <p>Plans, balances and transaction records live in one account, with a clear record of every movement.</p>
      </div>
      <div class="footer-column">
        <strong>Platform</strong>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('investment') }}">Plans</a>
        <a href="{{ route('faq') }}">Questions</a>
        <a href="{{ route('contact') }}">Contact</a>
      </div>
      <div class="footer-column">
        <strong>Account</strong>
        @auth
          <a href="{{ url('/dashboard') }}">Dashboard</a>
        @else
          <a href="{{ route('register') }}">Open an account</a>
          <a href="{{ route('login') }}">Sign in</a>
        @endauth
        <a href="{{ route('terms') }}">Terms</a>
        <a href="{{ route('privacy') }}">Privacy</a>
      </div>
      <div class="footer-column">
        <strong>Contact</strong>
        <a href="mailto:{{ $settings->contact_email }}">{{ $settings->contact_email }}</a>
        @if ($settings->address_o)
          <span>{{ $settings->address_o }}</span>
        @endif
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; {{ date('Y') }} {{ $settings->site_name }}. All rights reserved.</span>
      <span>Investing carries risk. Returns are not guaranteed.</span>
    </div>
  </footer>

  @if ($settings->tawk_to)
    {!! $settings->tawk_to !!}
  @endif

  @section('scripts')
    <script>
      // Keep the fixed-header offset exact when the brand, nav or text size
      // changes the header height (mobile menu, zoom, wrapping logo).
      (function () {
        var header = document.querySelector('.site-header');
        if (!header) return;
        function measure() {
          document.documentElement.style.setProperty('--header-h', header.offsetHeight + 'px');
        }
        measure();
        window.addEventListener('resize', measure);
        window.addEventListener('load', measure);
        if (document.fonts && document.fonts.ready) {
          document.fonts.ready.then(measure);
        }
      })();

      (function () {
        var root = document.documentElement;
        var buttons = document.querySelectorAll('[data-theme-toggle]');
        function sync() {
          var dark = root.dataset.theme === 'dark';
          buttons.forEach(function (b) {
            b.setAttribute('aria-pressed', dark ? 'true' : 'false');
            var label = b.querySelector('[data-theme-label]');
            if (label) label.textContent = dark ? 'Light mode' : 'Dark mode';
          });
        }
        buttons.forEach(function (b) {
          b.addEventListener('click', function () {
            var next = root.dataset.theme === 'dark' ? 'light' : 'dark';
            root.dataset.theme = next;
            try { localStorage.setItem('gg-theme', next); } catch (e) {}
            sync();
          });
        });
        sync();
      })();
    </script>
  @show
</body>
</html>
