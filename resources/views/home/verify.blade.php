@extends('layouts.site')

@section('title', ' — Verify')

@section('content')
  <section class="page-body">
    <div class="container">
      <div class="card verify-card">
        <p class="eyebrow">Before you register</p>
        <h1 style="font-size:1.7rem">Confirm you are human</h1>
        <p class="muted">
          Enter the code shown below to continue to the registration form. This keeps automated
          sign-ups off the platform.
        </p>

        @if (session('success'))
          <div class="notice is-error" role="alert">{{ session('success') }}</div>
        @endif

        <span class="verify-code" aria-label="Verification code">{{ $captcha }}</span>

        <form method="POST" action="{{ route('codeverify') }}">
          @csrf
          <div class="form-field">
            <label for="verify-code">Enter the code</label>
            <input id="verify-code" name="code" type="text" inputmode="numeric" pattern="[0-9]*"
              autocomplete="one-time-code" placeholder="000000" required autofocus>
          </div>
          <button class="btn large" type="submit" style="width:100%">Verify and continue</button>
        </form>

        <p class="plan-note" style="margin-top:1rem;text-align:center">
          Wrong code? Reload this page for a new one, or
          <a href="{{ route('login') }}">sign in</a> if you already have an account.
        </p>
      </div>
    </div>
  </section>
@endsection
