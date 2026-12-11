@inject('content', 'App\Http\Controllers\FrontController')

@php
  // Only reference media that actually exists on disk, so a missing upload
  // does not render a broken image or log a 404 on every page view.
  $hasLogo = $settings->logo && file_exists(storage_path('app/public/' . $settings->logo));
  $hasFavicon = $settings->favicon && file_exists(storage_path('app/public/' . $settings->favicon));
@endphp

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="color-scheme" content="light dark">
  <title>{{ $settings->site_name }}@yield('title')</title>
  <meta name="description" content="{{ $settings->description }}">
  @if ($hasFavicon)
  <link rel="icon" href="/storage/app/public/{{ $settings->favicon }}" type="image/png">
  @endif

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Use relative paths for better deployment compatibility -->
  <link rel="stylesheet" href="/temp/custom/site/tokens.css">
  <link rel="stylesheet" href="/temp/custom/site/base.css">
  <!-- Swiper's own stylesheet: without it the slides stack vertically and the
       hero carousel never renders a slide. Was only loading the JS before. -->
  <link rel="stylesheet" href="/temp/custom/site/swiper.css">
  <link rel="stylesheet" href="/temp/custom/site/styles.css">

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

    // Hide Google Translate inline gadget so only the custom selector is visible
    (function () {
      var observer = new MutationObserver(function (mutations, obs) {
        var g = document.querySelector('.goog-te-gadget');
        if (g) { g.style.display = 'none'; }
      });
      observer.observe(document.documentElement, { childList: true, subtree: true });
    })();
  </script>
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>

  <header class="site-header">
    <div class="guest-top">
      <a class="brand" href="{{ route('home') }}" aria-label="{{ $settings->site_name }} home">
        @if ($hasLogo)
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

      @if ($settings->google_translate == 'on')
        <label class="gg-lang notranslate">
          <span class="visually-hidden">Translate this site</span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/></svg>
          <select data-gg-lang aria-label="Translate this site">
            <option value="en">English</option>
          </select>
        </label>
      @endif

      <details class="guest-mobile-menu">
        <summary aria-label="Open menu">Menu</summary>
        <nav aria-label="Mobile">
          <a href="{{ route('home') }}#how">How it works</a>
          <a href="{{ route('home') }}#referral">Referral</a>
          <a href="{{ route('faq') }}">Questions</a>
          <div class="guest-mobile-foot">
            @auth
              <a class="btn" href="{{ url('/dashboard') }}">Dashboard</a>
            @else
              <div class="guest-mobile-auth">
                <a class="btn ghost" href="{{ route('login') }}">Sign in</a>
                <a class="btn" href="{{ route('register') }}">Open an account</a>
              </div>
            @endauth
            <button class="theme-toggle theme-toggle--icon" type="button" data-theme-toggle aria-pressed="false" aria-label="Switch to light mode">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>
            </button>
          </div>
        </nav>
      </details>
    </div>
  </header>

  <div id="google_translate_element" class="gg-translate-mount" aria-hidden="true"></div>

  <main id="main">
    @yield('content')
  </main>

  <footer class="site-footer">
    <div class="footer-grid">
      <div class="footer-brand">
        <a class="brand" href="{{ route('home') }}">
          @if ($hasLogo)
            <img class="brand-logo" src="{{ asset('storage/app/public/' . $settings->logo) }}" alt="">
          @else
            <span class="mark" aria-hidden="true">{{ mb_substr($settings->site_name ?? 'G', 0, 1) }}</span>
          @endif
          <span class="brand-copy">
            <strong>{{ $settings->site_name }}</strong>
            <small>Invest across real businesses</small>
          </span>
        </a>
        <p>Balances and transaction records live in one account, with a clear record of every movement.</p>
      </div>
      <div class="footer-column">
        <strong>Platform</strong>
        <a href="{{ route('about') }}">About</a>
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

  {{-- Page-specific scripts first. Using @yield (not @section) here means a
       page that defines its own "scripts" section adds to the layout instead
       of replacing the theme toggle, menu and translate wiring below. --}}
  @yield('scripts')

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
            if (label) {
              label.textContent = dark ? 'Light mode' : 'Dark mode';
            } else {
              b.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
            }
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

      // Google Translate, restored from the old front page. The visible
      // selector is ours; it drives the hidden Google combo so the header
      // stays clean. Language options come from Google, so codes always match.
      (function () {
        var mount = document.getElementById('google_translate_element');
        var select = document.querySelector('[data-gg-lang]');
        if (!mount || !select) return;

        function combo() {
          return mount.querySelector('select.goog-te-combo');
        }

        function currentLang() {
          var match = document.cookie.match(/(?:^|;\s*)googtrans=([^;]+)/);
          if (!match) return 'en';
          var parts = decodeURIComponent(match[1]).split('/');
          return parts[2] || 'en';
        }

        function fillFromCombo(c) {
          if (select.dataset.filled === '1') return;
          var seen = {};
          // English is in the markup because Google's combo leaves out the
          // page language; only add the rest from Google.
          Array.prototype.forEach.call(select.options, function (o) {
            if (o.value) seen[o.value] = true;
          });
          Array.prototype.forEach.call(c.options, function (opt) {
            if (!opt.value || seen[opt.value]) return;
            seen[opt.value] = true;
            var o = document.createElement('option');
            o.value = opt.value;
            o.textContent = opt.text;
            select.appendChild(o);
          });
          var lang = currentLang();
          select.value = Array.prototype.some.call(select.options, function (o) {
            return o.value === lang;
          }) ? lang : 'en';
          select.dataset.filled = '1';
        }

        function apply(code) {
          var c = combo();
          if (!c) return;
          if (code === 'en') {
            // Google remembers the choice in a cookie; clear it and reload so
            // the page returns to its original language.
            try {
              document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/';
              document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/; domain=' + location.hostname;
            } catch (e) {}
            location.reload();
            return;
          }
          c.value = code;
          c.dispatchEvent(new Event('change'));
        }

        select.addEventListener('change', function () {
          apply(select.value);
        });

        // Google injects the combo asynchronously and may add the options in a
        // later mutation, so only stop watching once real options exist.
        function tryFill() {
          var c = combo();
          if (!c) return false;
          var hasOptions = Array.prototype.some.call(c.options, function (o) {
            return !!o.value;
          });
          if (!hasOptions) return false;
          fillFromCombo(c);
          return select.options.length > 0;
        }
        if (!tryFill()) {
          var observer = new MutationObserver(function () {
            if (tryFill()) observer.disconnect();
          });
          observer.observe(mount, { childList: true, subtree: true });
          setTimeout(function () {
            observer.disconnect();
          }, 30000);
        }
      })();
    </script>

    @if ($settings->google_translate == 'on')
      <script>
        function googleTranslateElementInit() {
          new google.translate.TranslateElement({ pageLanguage: 'en' }, 'google_translate_element');
        }
      </script>
      <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    @endif
</body>
</html>
