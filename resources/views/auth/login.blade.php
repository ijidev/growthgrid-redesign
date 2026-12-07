@extends('layouts.auth')

@section('title', 'Sign in')

@section('content')
<div class="auth-page">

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
      <h2>Welcome back</h2>
      <p>Sign in to follow your balance, your active investments and every movement across your portfolio.</p>
      <ul class="auth-points">
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          One account across six sectors
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          A clear record of every movement
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          Withdraw from the same dashboard
        </li>
      </ul>
    </div>

    <p class="auth-panel-foot">Investing carries risk. Returns are not guaranteed.</p>
  </aside>

  <main class="auth-side">
    <div class="auth-toolbar">
      <button class="theme-toggle" type="button" data-theme-toggle aria-pressed="false">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>
        <span data-theme-label>Dark mode</span>
      </button>
    </div>

    <div class="auth-card">
      @if ($settings->logo)
        <img class="brand-logo" src="{{ asset('storage/app/public/' . $settings->logo) }}" alt="">
      @endif

      <h1>Sign in</h1>
      <p class="sub">Use the details you registered with.</p>

      @if (Session::has('status'))
        <div class="alert alert-danger" role="alert">{{ session('status') }}</div>
      @endif
      @if ($errors->any())
        <div class="alert alert-danger" role="alert">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="field">
          <label for="email">Email address <span class="req">*</span></label>
          <div class="wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" required autofocus>
          </div>
        </div>

        <div class="field">
          <label for="password">Password <span class="req">*</span></label>
          <div class="wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="8" cy="15" r="4"/><path d="m11 12 8-8"/><path d="m17 4 3 3"/></svg>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
          </div>
        </div>

        <div class="form-row-between">
          <label class="check" for="remember">
            <input type="checkbox" id="remember" name="remember">
            Remember me
          </label>
          <a class="link-strong" href="{{ route('password.request') }}">Forgot password?</a>
        </div>

        <button class="btn" type="submit">Sign in</button>

        @if ($settings->enable_social_login == 'yes')
          <div class="or">Or</div>
          <a class="btn btn-google" href="{{ route('social.redirect', ['social' => 'google']) }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.5h6.5a5.6 5.6 0 0 1-2.4 3.7v3h3.9c2.3-2.1 3.5-5.2 3.5-8.9Z"/><path fill="#34A853" d="M12 24c3.2 0 5.9-1.1 7.9-2.9l-3.9-3c-1.1.7-2.4 1.2-4 1.2-3.1 0-5.7-2.1-6.6-4.9H1.4v3.1A12 12 0 0 0 12 24Z"/><path fill="#FBBC05" d="M5.4 14.4a7.2 7.2 0 0 1 0-4.6V6.7H1.4a12 12 0 0 0 0 10.6l4-2.9Z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.5 1.8l3.4-3.4A12 12 0 0 0 1.4 6.7l4 3.1C6.3 6.9 8.9 4.8 12 4.8Z"/></svg>
            Sign in with Google
          </a>
        @endif

        <p class="auth-switch">Don't have an account? <a class="link-strong" href="{{ route('register') }}">Create one</a></p>
      </form>
    </div>

    <p class="auth-foot">&copy; {{ date('Y') }} {{ $settings->site_name }}. All rights reserved.</p>
  </main>

</div>
@endsection