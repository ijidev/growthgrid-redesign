@php
    if ($settings->redirect_url != null or !empty($settings->redirect_url)) {
        header("Location: $settings->redirect_url", true, 301);
        exit();
    }
@endphp

@extends('layouts.site')

@section('title', ' — Contact')

@section('content')
  <section class="page-hero">
    <div class="container">
      <p class="eyebrow">Contact</p>
      <h1>Talk to the {{ $settings->site_name }} team</h1>
      <p class="lead">
        Send a message about an account, a payment or a plan. Use the details on this page to reach
        the team directly.
      </p>
    </div>
  </section>

  <section class="page-body tight">
    <div class="container contact-grid">
      <div>
        @if (session('success'))
          <div class="notice" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
          <div class="notice is-error" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
          <div class="notice is-error" role="alert">
            <span>{{ $errors->first() }}</span>
          </div>
        @endif

        <form method="POST" action="{{ route('enquiry') }}">
          @csrf
          <div class="form-field">
            <label for="contact-name">Your name</label>
            <input id="contact-name" name="name" type="text" value="{{ old('name', auth()->user()->name ?? '') }}"
              autocomplete="name" required>
          </div>
          <div class="form-field">
            <label for="contact-email">Email address</label>
            <input id="contact-email" name="email" type="email" value="{{ old('email', auth()->user()->email ?? '') }}"
              autocomplete="email" required>
            <span class="hint">Replies go to this address.</span>
          </div>
          <div class="form-field">
            <label for="contact-message">Message</label>
            <textarea id="contact-message" name="message" required
              placeholder="Tell us what you need help with.">{{ old('message') }}</textarea>
          </div>
          <button class="btn large" type="submit">Send message</button>
        </form>
      </div>

      <aside class="rail">
        <div class="card fact-card">
          <h3>Direct details</h3>
          <ul class="contact-list">
            <li>
              <strong>Email</strong>
              <a href="mailto:{{ $settings->contact_email }}">{{ $settings->contact_email }}</a>
            </li>
            @if ($settings->whatsapp)
              <li>
                <strong>WhatsApp</strong>
                <span>{{ $settings->whatsapp }}</span>
              </li>
            @endif
            @if ($settings->address_o)
              <li>
                <strong>Address</strong>
                <span>{{ $settings->address_o }}</span>
              </li>
            @endif
            @if ($settings->site_address)
              <li>
                <strong>Website</strong>
                <span>{{ $settings->site_address }}</span>
              </li>
            @endif
          </ul>
        </div>

        <div class="card fact-card">
          <h3>Before you write</h3>
          <dl class="fact-list">
            <div>
              <dt>Deposits</dt>
              <dd>{{ $settings->deposit_option ? ucfirst($settings->deposit_option) : 'Not set' }}</dd>
            </div>
            <div>
              <dt>Withdrawals</dt>
              <dd>{{ $settings->enable_with === 'true' ? 'Enabled' : 'Disabled' }}</dd>
            </div>
            <div>
              <dt>Identity checks</dt>
              <dd>{{ $settings->enable_kyc === 'yes' ? 'Required' : 'Not required' }}</dd>
            </div>
          </dl>
          <p class="plan-note" style="margin-top:0.75rem">
            Include your account email and any reference shown in your dashboard so the team can
            find the record.
          </p>
        </div>
      </aside>
    </div>
  </section>
@endsection
