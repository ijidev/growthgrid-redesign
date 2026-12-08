@php
    if ($settings->redirect_url != null or !empty($settings->redirect_url)) {
        header("Location: $settings->redirect_url", true, 301);
        exit();
    }

    // Only publish referral levels that are actually configured in settings.
    $levels = array_filter([
        1 => $settings->referral_commission,
        2 => $settings->referral_commission1,
        3 => $settings->referral_commission2,
        4 => $settings->referral_commission3,
        5 => $settings->referral_commission4,
        6 => $settings->referral_commission5,
    ], function ($value) {
        return $value !== null && $value !== '';
    });

    $currency = $settings->currency ?: '$';
@endphp

@extends('layouts.site')

@section('title', ' — About')

@section('content')
  <section class="page-hero">
    <div class="container">
      <p class="eyebrow">About</p>
      <h1>One account for every investment you hold</h1>
      <p class="lead">
        {{ $settings->site_name }} brings plans, balances, referrals and transaction records into a
        single account so you can see what you own and what has moved.
      </p>
    </div>
  </section>

  <section class="page-body">
    <div class="container split-layout">
      <div class="prose">
        <h2>What the platform does</h2>
        <p>
          Investors open an account, fund it using the method shown in the dashboard, and choose a
          plan. The platform manages the plan and records every credit, debit and referral
          commission against the account.
        </p>
        <p>
          Plans currently published on {{ $settings->site_name }} are listed below with the amount
          required, the stated return and the term. Nothing is allocated until you choose a plan.
        </p>

        <h2>How an account works</h2>
        <ol>
          <li>Register with your email address and confirm the account.</li>
          <li>Complete any identity checks the platform requires before funding.</li>
          <li>Fund the account using the deposit method shown in your dashboard.</li>
          <li>Choose a plan. The plan term and rate are shown before you confirm.</li>
          <li>Follow balances, referrals and history from the dashboard, and request withdrawals there.</li>
        </ol>
        <p>
          Deposits and withdrawals are currently settled manually by the platform team, so a request
          is recorded first and completed after the payment is confirmed. The dashboard always shows
          the recorded state of a request.
        </p>

        <h2>Plans currently offered</h2>
        <div class="plan-grid">
          @forelse ($plans as $plan)
            @include('home.partials.plan-card', ['plan' => $plan])
          @empty
            <div class="empty-state">
              <strong>No plans are published right now.</strong>
              Check back later or contact the team for the current offering.
            </div>
          @endforelse
        </div>

        <h2>Referral programme</h2>
        @if (count($levels))
          <p>
            Accounts receive a referral link. When an invited account starts investing, the
            commission configured for that level is credited to the referrer's balance. The current
            levels are {{ implode('%, ', $levels) }}% across {{ count($levels) }}
            {{ count($levels) === 1 ? 'level' : 'levels' }}.
          </p>
        @else
          <p>Referral commissions are not configured on this platform right now.</p>
        @endif

        <h2>Contact</h2>
        <p>
          Questions about an account, a plan or a payment can be sent to
          <a href="mailto:{{ $settings->contact_email }}">{{ $settings->contact_email }}</a>
          or through the <a href="{{ route('contact') }}">contact page</a>.
        </p>
      </div>

      <aside class="rail">
        <div class="card fact-card">
          <h3>Platform at a glance</h3>
          <dl class="fact-list">
            <div>
              <dt>Registered accounts</dt>
              <dd>{{ number_format($total_users) }}</dd>
            </div>
            <div>
              <dt>Plans published</dt>
              <dd>{{ $plans->count() }}</dd>
            </div>
            <div>
              <dt>Referral levels</dt>
              <dd>{{ count($levels) }}</dd>
            </div>
            <div>
              <dt>Processed deposits</dt>
              <dd>{{ $currency }}{{ number_format((float) $total_deposits, 2) }}</dd>
            </div>
            <div>
              <dt>Processed withdrawals</dt>
              <dd>{{ $currency }}{{ number_format((float) $total_withdrawals, 2) }}</dd>
            </div>
            <div>
              <dt>Deposit method</dt>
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
        </div>

        <div class="card fact-card">
          <h3>Registered details</h3>
          <dl class="fact-list">
            @if ($settings->address_o)
              <div>
                <dt>Address</dt>
                <dd>{{ $settings->address_o }}</dd>
              </div>
            @endif
            <div>
              <dt>Email</dt>
              <dd>{{ $settings->contact_email }}</dd>
            </div>
            @if ($settings->whatsapp)
              <div>
                <dt>WhatsApp</dt>
                <dd>{{ $settings->whatsapp }}</dd>
              </div>
            @endif
            @if ($settings->site_address)
              <div>
                <dt>Website</dt>
                <dd>{{ $settings->site_address }}</dd>
              </div>
            @endif
          </dl>
        </div>
      </aside>
    </div>
  </section>
@endsection
