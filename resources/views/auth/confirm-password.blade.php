@extends('layouts.auth')

@section('title', 'Confirm password')

@section('content')
<div class="auth-page">
  @include('auth.partials.panel', [
    'panelTitle' => 'One quick check',
    'panelText' => 'This area changes account security, so confirm your password before continuing.',
    'panelPoints' => [
      'Confirmation lasts for this session',
      'Your data is not changed by this step',
      'You can close the page to cancel',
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
      <h1>Confirm your password</h1>
      <p class="sub">Enter your current password to continue.</p>

      @if ($errors->any())
        <div class="alert alert-danger" role="alert">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="field">
          <label for="password">Password <span class="req">*</span></label>
          <div class="wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="8" cy="15" r="4"/><path d="m11 12 8-8"/><path d="m17 4 3 3"/></svg>
            <input type="password" id="password" name="password" placeholder="Current password" autocomplete="current-password" required autofocus>
          </div>
        </div>

        <button class="btn" type="submit">Confirm and continue</button>

        <p class="auth-switch"><a class="link-strong" href="{{ route('login') }}">Back to sign in</a></p>
      </form>
    </div>

    <p class="auth-foot">&copy; {{ date('Y') }} {{ $settings->site_name }}. All rights reserved.</p>
  </main>
</div>
@endsection
