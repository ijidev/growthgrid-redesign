@extends('layouts.auth')

@section('title', 'Choose a username')

@section('content')
<div class="auth-page">
  @include('auth.partials.panel', [
    'panelTitle' => 'Finish setting up your account',
    'panelText' => 'Choose the username other members will see. You can use your name or a handle.',
    'panelPoints' => [
      'Usernames are unique',
      'You can sign in with your email',
      'Your details stay private',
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
      <h1>Choose a username</h1>
      <p class="sub">This is the name shown on your account and referral link.</p>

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

      <form method="POST" action="{{ url('addusername') }}">
        @csrf

        <div class="field">
          <label for="username">Username <span class="req">*</span></label>
          <div class="wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/></svg>
            <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Your username" autocomplete="username" required autofocus>
          </div>
          @if ($errors->has('username'))
            <span class="err">{{ $errors->first('username') }}</span>
          @endif
        </div>

        <button class="btn" type="submit">Save username</button>
      </form>
    </div>

    <p class="auth-foot">&copy; {{ date('Y') }} {{ $settings->site_name }}. All rights reserved.</p>
  </main>
</div>
@endsection
