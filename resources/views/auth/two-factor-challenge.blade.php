@extends('layouts.auth')

@section('title', 'Two-factor authentication')

@section('content')
<div class="auth-page">
  @include('auth.partials.panel', [
    'panelTitle' => 'Second step, same account',
    'panelText' => 'Enter the code from your authenticator app, or use one of the recovery codes saved when you enabled two-factor authentication.',
    'panelPoints' => [
      'Codes change every few seconds',
      'Recovery codes work once each',
      'Contact support if you lose both',
    ],
  ])

  <main class="auth-side">
    <div class="auth-toolbar">
      <button class="theme-toggle" type="button" data-theme-toggle aria-pressed="false">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>
        <span data-theme-label>Dark mode</span>
      </button>
    </div>

    <div class="auth-card">
      <h1>Two-factor authentication</h1>
      <p class="sub">Confirm the code from your authenticator app.</p>

      @if ($errors->any())
        <div class="alert alert-danger" role="alert">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('two-factor.login') }}">
        @csrf

        <div class="field">
          <label for="code">Authentication code</label>
          <div class="wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3 4 7v5c0 5 3.5 8 8 9 4.5-1 8-4 8-9V7l-8-4Z"/><path d="m9 12 2 2 4-4"/></svg>
            <input id="code" type="text" inputmode="numeric" name="code" placeholder="000000" autocomplete="one-time-code" autofocus>
          </div>
        </div>

        <details class="recovery">
          <summary>Use a recovery code instead</summary>
          <div class="field">
            <label for="recovery_code">Recovery code</label>
            <div class="wrap">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 9h8M8 13h8M8 17h4"/></svg>
              <input id="recovery_code" type="text" name="recovery_code" placeholder="Recovery code" autocomplete="one-time-code">
            </div>
          </div>
        </details>

        <button class="btn" type="submit">Verify and continue</button>

        <p class="auth-switch"><a class="link-strong" href="{{ route('login') }}">Back to sign in</a></p>
      </form>
    </div>

    <p class="auth-foot">&copy; {{ date('Y') }} {{ $settings->site_name }}. All rights reserved.</p>
  </main>
</div>
@endsection
