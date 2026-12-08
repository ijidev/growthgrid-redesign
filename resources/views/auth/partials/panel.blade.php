<aside class="auth-panel">
  <a class="brand" href="{{ route('home') }}" aria-label="{{ $settings->site_name }} home">
    @if ($settings->logo)
      <img class="brand-logo" src="{{ asset('storage/app/public/' . $settings->logo) }}" alt="">
    @else
      <span class="mark" aria-hidden="true">{{ mb_substr($settings->site_name ?? 'G', 0, 1) }}</span>
    @endif
    <span>{{ $settings->site_name }}</span>
  </a>

  <div class="auth-panel-copy">
    <h2>{{ $panelTitle }}</h2>
    <p>{{ $panelText }}</p>
    @if (!empty($panelPoints))
      <ul class="auth-points">
        @foreach ($panelPoints as $point)
          <li>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
            {{ $point }}
          </li>
        @endforeach
      </ul>
    @endif
  </div>

  <p class="auth-panel-foot">Investing carries risk. Returns are not guaranteed.</p>
</aside>
