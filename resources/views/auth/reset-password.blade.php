@extends('layouts.auth')

@section('title', 'Set a new password')

@section('content')
<div class="auth-page">
  @include('auth.partials.panel', [
    'panelTitle' => 'Choose a new password',
    'panelText' => 'Pick a password you do not use anywhere else. You will use it the next time you sign in.',
    'panelPoints' => [
      'At least eight characters',
      'Mix letters, numbers and symbols',
      'Never share it with anyone',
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

      <h1>Set a new password</h1>
      <p class="sub">Confirm the email on the account and choose a new password.</p>

      @if ($errors->any())
        <div class="alert alert-danger" role="alert">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ request()->route('token') }}">

        <div class="field">
          <label for="email">Email address <span class="req">*</span></label>
          <div class="wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            <input type="email" id="email" name="email" value="{{ $email ?? old('email') }}" placeholder="name@example.com" autocomplete="email" required>
          </div>
        </div>

        <div class="field">
          <label for="password">New password <span class="req">*</span></label>
          <div class="wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="8" cy="15" r="4"/><path d="m11 12 8-8"/><path d="m17 4 3 3"/></svg>
            <input type="password" id="password" name="password" placeholder="New password" autocomplete="new-password" required autofocus>
          </div>
        </div>

        <div class="field">
          <label for="password_confirmation">Confirm password <span class="req">*</span></label>
          <div class="wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="8" cy="15" r="4"/><path d="m11 12 8-8"/><path d="m17 4 3 3"/></svg>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Repeat the password" autocomplete="new-password" required>
          </div>
        </div>

        <button class="btn" type="submit">Save new password</button>

        <p class="auth-switch">Back to <a class="link-strong" href="{{ route('login') }}">sign in</a></p>
      </form>
    </div>

    <p class="auth-foot">&copy; {{ date('Y') }} {{ $settings->site_name }}. All rights reserved.</p>
  </main>
</div>
@endsection
