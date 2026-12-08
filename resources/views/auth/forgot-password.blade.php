@extends('layouts.auth')

@section('title', 'Forgot password')

@section('content')
<div class="auth-page">
  @include('auth.partials.panel', [
    'panelTitle' => 'Get back into your account',
    'panelText' => 'Enter the email address on the account and we will send a secure link to set a new password.',
    'panelPoints' => [
      'The link is single-use and time limited',
      'Your balance and history stay untouched',
      'Support is one message away',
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
      @if ($settings->logo)
        <img class="brand-logo" src="{{ asset('storage/app/public/' . $settings->logo) }}" alt="">
      @endif

      <h1>Reset your password</h1>
      <p class="sub">We will email a reset link to the address on your account.</p>

      @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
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

      <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="field">
          <label for="email">Email address <span class="req">*</span></label>
          <div class="wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" autocomplete="email" required autofocus>
          </div>
          @if ($errors->has('email'))
            <span class="err">{{ $errors->first('email') }}</span>
          @endif
        </div>

        <button class="btn" type="submit">Email reset link</button>

        <p class="auth-switch">Remembered it? <a class="link-strong" href="{{ route('login') }}">Sign in</a></p>
      </form>
    </div>

    <p class="auth-foot">&copy; {{ date('Y') }} {{ $settings->site_name }}. All rights reserved.</p>
  </main>
</div>
@endsection
