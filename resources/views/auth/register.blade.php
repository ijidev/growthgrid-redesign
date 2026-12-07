@extends('layouts.auth')

@section('title', 'Create an account')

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
      <h2>Open your account</h2>
      <p>A couple of minutes now, and your portfolio, referrals and records sit in one place from day one.</p>
      <ul class="auth-points">
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          A separate account for each currency you need
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          A referral link from day one
        </li>
        <li>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
          Every movement recorded with a receipt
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

      <h1>Create an account</h1>
      <p class="sub">Fill in your details to get started.</p>

      @if (Session::has('status'))
        <div class="alert alert-danger" role="alert">{{ session('status') }}</div>
      @endif

      <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="field-row">
          <div class="field">
            <label for="username">Username <span class="req">*</span></label>
            <div class="wrap">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/></svg>
              <input type="text" id="username" name="username" placeholder="Unique username" required>
            </div>
            @if ($errors->has('username'))
              <span class="err">{{ $errors->first('username') }}</span>
            @endif
          </div>

          <div class="field">
            <label for="name">Full name <span class="req">*</span></label>
            <div class="wrap">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/></svg>
              <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Full name" required>
            </div>
            @if ($errors->has('name'))
              <span class="err">{{ $errors->first('name') }}</span>
            @endif
          </div>
        </div>

        <div class="field-row">
          <div class="field">
            <label for="email">Email address <span class="req">*</span></label>
            <div class="wrap">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
              <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" required>
            </div>
            @if ($errors->has('email'))
              <span class="err">{{ $errors->first('email') }}</span>
            @endif
          </div>

          <div class="field">
            <label for="phone">Phone number <span class="req">*</span></label>
            <div class="wrap">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 3h4l2 5-3 2a12 12 0 0 0 6 6l2-3 5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2Z"/></svg>
              <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Phone number" required>
            </div>
            @if ($errors->has('phone'))
              <span class="err">{{ $errors->first('phone') }}</span>
            @endif
          </div>
        </div>

        <div class="field-row">
          <div class="field">
            <label for="password">Password <span class="req">*</span></label>
            <div class="wrap">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="8" cy="15" r="4"/><path d="m11 12 8-8"/><path d="m17 4 3 3"/></svg>
              <input type="password" id="password" name="password" placeholder="Password" required>
            </div>
            @if ($errors->has('password'))
              <span class="err">{{ $errors->first('password') }}</span>
            @endif
          </div>

          <div class="field">
            <label for="password_confirmation">Confirm password <span class="req">*</span></label>
            <div class="wrap">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="8" cy="15" r="4"/><path d="m11 12 8-8"/><path d="m17 4 3 3"/></svg>
              <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm password" required>
            </div>
          </div>
        </div>

        <div class="field-row">
          <div class="field">
            <label for="country">Country <span class="req">*</span></label>
            <div class="wrap">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 21s7-6.3 7-11a7 7 0 1 0-14 0c0 4.7 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
              <select id="country" name="country" required>
                <option value="" selected disabled>Choose country</option>
                @include('auth.countries')
              </select>
            </div>
            @if ($errors->has('country'))
              <span class="err">{{ $errors->first('country') }}</span>
            @endif
          </div>

          <div class="field">
            <label for="ref_by">Referral ID</label>
            <div class="wrap">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.5 3-5.5 6.5-5.5s6.5 2 6.5 5.5"/><path d="M17 8h5"/><path d="m19.5 5.5 2.5 2.5-2.5 2.5"/></svg>
              <input type="text" id="ref_by" name="ref_by"
                value="{{ session('ref_by') }}"
                placeholder="Optional referral id"
                {{ Session::has('ref_by') ? 'readonly' : '' }}>
            </div>
          </div>
        </div>

        @if ($settings->captcha == 'true')
          <div class="field">
            <label>Captcha <span class="req">*</span></label>
            <div class="{{ $errors->has('g-recaptcha-response') ? 'has-error' : '' }}">
              {!! NoCaptcha::display() !!}
              @if ($errors->has('g-recaptcha-response'))
                <span class="err">{{ $errors->first('g-recaptcha-response') }}</span>
              @endif
            </div>
          </div>
        @endif

        @if ($terms->useterms == 'yes')
          <div class="form-row-between" style="justify-content:flex-start;margin-bottom:1.25rem">
            <label class="check" for="terms">
              <input type="checkbox" id="terms" required>
              I accept the <a class="link-strong" href="{{ route('privacy') }}">Terms and Privacy Policy</a>
            </label>
          </div>
        @endif

        <button class="btn" type="submit">Create account</button>

        @if ($settings->enable_social_login == 'yes')
          <div class="or">Or</div>
          <a class="btn btn-google" href="{{ route('social.redirect', ['social' => 'google']) }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.5h6.5a5.6 5.6 0 0 1-2.4 3.7v3h3.9c2.3-2.1 3.5-5.2 3.5-8.9Z"/><path fill="#34A853" d="M12 24c3.2 0 5.9-1.1 7.9-2.9l-3.9-3c-1.1.7-2.4 1.2-4 1.2-3.1 0-5.7-2.1-6.6-4.9H1.4v3.1A12 12 0 0 0 12 24Z"/><path fill="#FBBC05" d="M5.4 14.4a7.2 7.2 0 0 1 0-4.6V6.7H1.4a12 12 0 0 0 0 10.6l4-2.9Z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.5 1.8l3.4-3.4A12 12 0 0 0 1.4 6.7l4 3.1C6.3 6.9 8.9 4.8 12 4.8Z"/></svg>
            Sign up with Google
          </a>
        @endif

        <p class="auth-switch">Already have an account? <a class="link-strong" href="{{ route('login') }}">Sign in</a></p>
      </form>
    </div>

    <p class="auth-foot">&copy; {{ date('Y') }} {{ $settings->site_name }}. All rights reserved.</p>
  </main>

</div>
@endsection