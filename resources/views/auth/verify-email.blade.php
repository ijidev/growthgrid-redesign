@extends('layouts.auth')

@section('title', 'Verify your email')

@section('content')
<div class="auth-page">
  @include('auth.partials.panel', [
    'panelTitle' => 'Confirm your email address',
    'panelText' => 'We sent a verification link to the address on your account. Open it to unlock deposits, withdrawals and account changes.',
    'panelPoints' => [
      'The link is tied to your account',
      'Check spam if it has not arrived',
      'You can request a new link below',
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
      <h1>Verify your email</h1>
      <p class="sub">
        Before continuing, confirm the email address on your account using the link we sent.
        If it did not arrive, request another one.
      </p>

      @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
      @endif
      @if (session('message'))
        <div class="alert alert-info" role="status">{{ session('message') }}</div>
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

      <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button class="btn" type="submit">Resend verification link</button>
      </form>

      <div class="auth-links">
        <a class="link-strong" href="{{ url('/dashboard') }}">Go to dashboard</a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="link-button" type="submit">Sign out</button>
        </form>
      </div>
    </div>

    <p class="auth-foot">&copy; {{ date('Y') }} {{ $settings->site_name }}. All rights reserved.</p>
  </main>
</div>
@endsection
