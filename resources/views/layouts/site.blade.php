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

  @php
    // Cache-buster: the live host serves these files with a one-week max-age,
    // so without a versioned URL a returning browser keeps the old stylesheet
    // and the new markup renders unstyled (full-width cards, etc.).
    $assetVersion = function ($file) {
        foreach ([base_path('temp/custom/site/' . $file), public_path('temp/custom/site/' . $file)] as $path) {
            if (file_exists($path)) {
                return filemtime($path);
            }
        }
        return '1';
    };
  @endphp

  <!-- Use relative paths for better deployment compatibility -->
  <link rel="stylesheet" href="/temp/custom/site/tokens.css?v={{ $assetVersion('tokens.css') }}">
  <link rel="stylesheet" href="/temp/custom/site/base.css?v={{ $assetVersion('base.css') }}">
  <!-- Swiper's own stylesheet: without it the slides stack vertically and the
       hero carousel never renders a slide. Was only loading the JS before. -->
  <link rel="stylesheet" href="/temp/custom/site/swiper.css?v={{ $assetVersion('swiper.css') }}">
  <link rel="stylesheet" href="/temp/custom/site/styles.css?v={{ $assetVersion('styles.css') }}">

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
          @if ($settings->google_translate == 'on')
            <div class="guest-mobile-lang notranslate">
              <span>Language</span>
              <label class="gg-lang">
                <span class="visually-hidden">Translate this site</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/></svg>
                <select data-gg-lang aria-label="Translate this site">
                  <option value="en">English</option>
                </select>
              </label>
            </div>
          @endif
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
        <a href="{{ route('contact') }}">Send a message</a>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; {{ date('Y') }} {{ $settings->site_name }}. All rights reserved.</span>
      <span>Investing carries risk. Returns are not guaranteed.</span>
    </div>
  </footer>

  {{-- Recent payout notices: quiet social proof, cycling through anonymised
       names and amounts. Shown only after the page has settled. --}}
  <aside class="payout-toast" data-payout-toast hidden aria-live="polite">
    <span class="payout-toast__icon" aria-hidden="true">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6 9 17l-5-5"/></svg>
    </span>
    <div class="payout-toast__body">
      <p class="payout-toast__title" data-payout-name>Daniel R.</p>
      <p class="payout-toast__line">withdrew <strong data-payout-amount>$2,480.00</strong></p>
      <p class="payout-toast__meta"><span data-payout-method>Bitcoin</span> &middot; <span data-payout-time>just now</span></p>
    </div>
    <button class="payout-toast__close" type="button" data-payout-close aria-label="Dismiss notification">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
    </button>
  </aside>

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

      // Google Translate, restored from the old front page. Our selectors drive
      // the hidden Google combo so the header stays clean. There is one in the
      // header and one inside the mobile menu; they stay in sync because they
      // share the same option list and the same change handler.
      (function () {
        var mount = document.getElementById('google_translate_element');
        var selects = Array.prototype.slice.call(document.querySelectorAll('[data-gg-lang]'));
        if (!mount || !selects.length) return;

        function combo() {
          return mount.querySelector('select.goog-te-combo');
        }

        function currentLang() {
          var match = document.cookie.match(/(?:^|;\s*)googtrans=([^;]+)/);
          if (!match) return 'en';
          var parts = decodeURIComponent(match[1]).split('/');
          return parts[2] || 'en';
        }

        function setValue(lang) {
          selects.forEach(function (s) {
            s.value = Array.prototype.some.call(s.options, function (o) {
              return o.value === lang;
            }) ? lang : 'en';
          });
        }

        function fillFromCombo(c) {
          if (selects[0].dataset.filled === '1') return;
          var seen = {};
          // English is in the markup because Google's combo leaves out the
          // page language; only add the rest from Google.
          Array.prototype.forEach.call(selects[0].options, function (o) {
            if (o.value) seen[o.value] = true;
          });
          Array.prototype.forEach.call(c.options, function (opt) {
            if (!opt.value || seen[opt.value]) return;
            seen[opt.value] = true;
            selects.forEach(function (s) {
              var o = document.createElement('option');
              o.value = opt.value;
              o.textContent = opt.text;
              s.appendChild(o);
            });
          });
          setValue(currentLang());
          selects.forEach(function (s) {
            s.dataset.filled = '1';
          });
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

        selects.forEach(function (s) {
          s.addEventListener('change', function () {
            setValue(s.value);
            apply(s.value);
          });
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
          return selects[0].options.length > 0;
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

    <script>
      // Rotating payout notifications. Everything is generated in the browser
      // so every visit shows a different, harmless recent-activity card.
      (function () {
        var toast = document.querySelector('[data-payout-toast]');
        if (!toast) return;

        var nameEl = toast.querySelector('[data-payout-name]');
        var amountEl = toast.querySelector('[data-payout-amount]');
        var methodEl = toast.querySelector('[data-payout-method]');
        var timeEl = toast.querySelector('[data-payout-time]');
        var closeEl = toast.querySelector('[data-payout-close]');

        var people = [
          ['Daniel R.', 'Texas, US'], ['Sarah M.', 'London, UK'], ['Ahmed K.', 'Dubai, UAE'],
          ['Grace O.', 'Lagos, NG'], ['Lucas P.', 'Sao Paulo, BR'], ['Emily T.', 'Toronto, CA'],
          ['Noah W.', 'Sydney, AU'], ['Priya S.', 'Mumbai, IN'], ['Marco B.', 'Milan, IT'],
          ['Sophie L.', 'Paris, FR'], ['James A.', 'Cape Town, ZA'], ['Nadia H.', 'Berlin, DE'],
          ['Omar F.', 'Doha, QA'], ['Chloe D.', 'Auckland, NZ'], ['Ryan C.', 'Dublin, IE'],
          ['Aisha B.', 'Abu Dhabi, AE'], ['Ethan G.', 'Chicago, US'], ['Mia J.', 'Madrid, ES'],
          ['Tunde A.', 'Accra, GH'], ['Elena V.', 'Athens, GR'], ['Hannah K.', 'Oslo, NO'],
          ['Diego M.', 'Mexico City, MX'], ['Yuki T.', 'Tokyo, JP'], ['Sam R.', 'Manchester, UK']
        ];
        var methods = ['Bitcoin', 'Ethereum', 'USDT (TRC-20)', 'Bank transfer'];
        var times = ['just now', '2 minutes ago', '4 minutes ago', '7 minutes ago', '12 minutes ago'];

        var dismissed = false;
        var hideTimer = null;
        var loopTimer = null;

        function pick(list) {
          return list[Math.floor(Math.random() * list.length)];
        }

        function amount() {
          var value = (Math.floor(Math.random() * 180) * 25) + 250 + (Math.random() < 0.5 ? 0.5 : 0);
          return '$' + value.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
          });
        }

        function fill() {
          var person = pick(people);
          nameEl.textContent = person[0];
          nameEl.title = person[1];
          amountEl.textContent = amount();
          methodEl.textContent = pick(methods);
          timeEl.textContent = pick(times);
        }

        function show() {
          if (dismissed) return;
          if (document.hidden) {
            // Don't burn a notification while the tab is in the background.
            schedule();
            return;
          }
          fill();
          toast.hidden = false;
          requestAnimationFrame(function () {
            toast.classList.add('is-visible');
          });
          hideTimer = setTimeout(hide, 7200);
        }

        function hide() {
          clearTimeout(hideTimer);
          toast.classList.remove('is-visible');
          setTimeout(function () {
            if (!toast.classList.contains('is-visible')) toast.hidden = true;
          }, 400);
          schedule();
        }

        function schedule() {
          clearTimeout(loopTimer);
          if (dismissed) return;
          loopTimer = setTimeout(show, 15000 + Math.random() * 12000);
        }

        if (closeEl) {
          closeEl.addEventListener('click', function () {
            dismissed = true;
            clearTimeout(hideTimer);
            clearTimeout(loopTimer);
            toast.classList.remove('is-visible');
            setTimeout(function () { toast.hidden = true; }, 300);
          });
        }

        setTimeout(show, 6500);
      })();
    </script>
</body>
</html>
