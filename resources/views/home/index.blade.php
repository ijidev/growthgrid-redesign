@php
    if ($settings->redirect_url != null or !empty($settings->redirect_url)) {
        header("Location: $settings->redirect_url", true, 301);
        exit();
    }

    // Only publish referral levels that are configured in settings.
    $referralLevels = array_filter([
        1 => $settings->referral_commission,
        2 => $settings->referral_commission1,
        3 => $settings->referral_commission2,
        4 => $settings->referral_commission3,
        5 => $settings->referral_commission4,
        6 => $settings->referral_commission5,
    ], function ($value) {
        return $value !== null && $value !== '';
    });
@endphp

@extends('layouts.site')

@section('title', ' — Invest across real businesses')

@section('content')

  <section class="hero container">
    <div class="hero-content">
      <p class="eyebrow">Invest across real businesses</p>
      <h1>Put your money to work across six industries</h1>
      <p class="lead">One account, one dashboard, a portfolio spread across oil and gas, real estate, farming, mining, crypto and NFTs.</p>
      <div class="hero-actions">
        @auth
          <a class="btn large" href="{{ url('/dashboard') }}">Go to dashboard</a>
        @else
          <a class="btn large" href="{{ route('register') }}">Open an account</a>
          <a class="btn large ghost" href="{{ route('login') }}">Sign in</a>
        @endauth
      </div>
      <div class="trust-row">
        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> Multi-sector allocation</span>
        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> Transparent records</span>
        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> Withdraw from your dashboard</span>
        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> No paperwork</span>
      </div>
    </div>

    <div class="hero-visual">
      <div class="hero-card">
        <p class="hero-panel-label">Allocation board · sample</p>
        <dl class="allocation">
          <div class="allocation-row"><dt>Oil &amp; gas</dt><dd>transport + industry</dd></div>
          <div class="allocation-row"><dt>Real estate</dt><dd>property + land</dd></div>
          <div class="allocation-row"><dt>Agro farming</dt><dd>food production</dd></div>
          <div class="allocation-row"><dt>Mining</dt><dd>gemstones + metals</dd></div>
          <div class="allocation-row"><dt>Crypto trading</dt><dd>digital assets</dd></div>
          <div class="allocation-row"><dt>NFT</dt><dd>tokenised assets</dd></div>
        </dl>
        <div class="hero-stat-grid">
          <div class="hero-stat"><strong>{{ number_format($total_users) }}</strong><span>Accounts opened</span></div>
          <div class="hero-stat"><strong>{{ $plans->count() }}</strong><span>Plans published</span></div>
        </div>
        <p class="hero-note">Figures from this platform. Illustrative sectors only; your allocation depends on the plan you choose.</p>
      </div>
    </div>
  </section>

  <div class="sector-strip" aria-label="Sectors available">
    <div class="container sector-strip-inner">
      <span class="sector-strip-label">Sectors</span>
      <span class="sector-chip">Oil &amp; gas</span>
      <span class="sector-chip">Real estate</span>
      <span class="sector-chip">Agro farming</span>
      <span class="sector-chip">Mining</span>
      <span class="sector-chip">Crypto trading</span>
      <span class="sector-chip">NFT</span>
    </div>
  </div>

  <section class="section" id="sectors">
    <div class="container">
      <div class="section-head">
        <div>
          <p class="eyebrow">Six sectors</p>
          <h2>One portfolio, spread across real industries</h2>
        </div>
        <p>Each sector is managed by the platform. You choose a plan; the allocation is handled for you.</p>
      </div>

      <div class="grid three">
        <article class="card feature-card">
          <span class="feature-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3c3 3.5 6 6.5 6 10a6 6 0 0 1-12 0c0-3.5 3-6.5 6-10Z"/></svg></span>
          <span class="fig">01</span>
          <h3>Oil &amp; gas</h3>
          <p>Vital for meeting global energy demands, powering transport and industry.</p>
        </article>
        <article class="card feature-card">
          <span class="feature-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 11 12 4l8 7"/><path d="M6 10v9h12v-9"/><path d="M10 19v-5h4v5"/></svg></span>
          <span class="fig">02</span>
          <h3>Real estate</h3>
          <p>A tangible path to wealth, with property serving as both home and asset.</p>
        </article>
        <article class="card feature-card">
          <span class="feature-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 20c4-3 7-6 7-10a7 7 0 0 0-14 0c0 4 3 7 7 10Z"/><path d="M12 8v8"/><path d="m9 11 3-3 3 3"/></svg></span>
          <span class="fig">03</span>
          <h3>Agro farming</h3>
          <p>Supports food production and supplies fresh produce to communities.</p>
        </article>
        <article class="card feature-card">
          <span class="feature-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m12 3 7 5-3 12H8L5 8l7-5Z"/><path d="M5 8h14"/><path d="m12 3 3 5-3 12-3-12 3-5Z"/></svg></span>
          <span class="fig">04</span>
          <h3>Mining</h3>
          <p>Demand for gemstones is rising as the world moves toward net-zero emissions.</p>
        </article>
        <article class="card feature-card">
          <span class="feature-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 19V9"/><path d="M10 19V5"/><path d="M16 19v-7"/><path d="M22 19H2"/></svg></span>
          <span class="fig">05</span>
          <h3>Crypto trading</h3>
          <p>A digital currency exchange for trading crypto against other assets.</p>
        </article>
        <article class="card feature-card">
          <span class="feature-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="m4 7.5 8 4.5 8-4.5"/><path d="M12 12v9"/></svg></span>
          <span class="fig">06</span>
          <h3>NFT</h3>
          <p>A financial security of digital data stored on a blockchain ledger.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="section section--tint" id="how">
    <div class="container">
      <div class="section-head">
        <div>
          <p class="eyebrow">How it works</p>
          <h2>Three steps to start</h2>
        </div>
        <p>No paperwork and no phone calls. The whole flow runs inside the account.</p>
      </div>
      <div class="grid three">
        <article class="card step-card">
          <span class="step-number" aria-hidden="true">1</span>
          <h3>Register</h3>
          <p>Fill in your details in the secure online form and confirm your email.</p>
        </article>
        <article class="card step-card">
          <span class="step-number" aria-hidden="true">2</span>
          <h3>Deposit</h3>
          <p>Sign in and fund the account using the deposit method shown in your dashboard.</p>
        </article>
        <article class="card step-card">
          <span class="step-number" aria-hidden="true">3</span>
          <h3>Choose a plan</h3>
          <p>Pick a plan and follow your balance, active investments and history from one place.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="section" id="referral">
    <div class="container referral-grid">
      <div class="referral-copy">
        <p class="eyebrow">Referral programme</p>
        <h2>Invite someone. Share the upside.</h2>
        <p>Every account gets a referral link on day one. When someone you invite starts investing, the commission is credited to your balance.</p>
        <div class="hero-actions">
          @auth
            <a class="btn" href="{{ route('referuser') }}">Get your link</a>
          @else
            <a class="btn" href="{{ route('register') }}">Get your link</a>
          @endauth
        </div>
      </div>
      <div class="card levels-card">
        <h3>Commission levels</h3>
        @if (count($referralLevels))
          <dl class="levels">
            @foreach ($referralLevels as $level => $rate)
              <div class="level-row">
                <dt>Level {{ $level }}</dt>
                <dd>{{ $rate }}%</dd>
              </div>
            @endforeach
          </dl>
          <p class="levels-note">
            Rates are read from the platform settings and shown in your account.
          </p>
        @else
          <p class="levels-note">Referral commissions are not configured right now.</p>
        @endif
      </div>
    </div>
  </section>

  <section class="section section--tint" id="questions">
    <div class="container">
      <div class="section-head">
        <div>
          <p class="eyebrow">Questions</p>
          <h2>Straight answers before you start</h2>
        </div>
        <p>What people ask most before opening an account.</p>
      </div>
      <div class="faq">
        @if ($faqs->count())
          @foreach ($faqs->take(6) as $faq)
            <details>
              <summary>{{ $faq->question }}</summary>
              <p>{{ $faq->answer }}</p>
            </details>
          @endforeach
          @if ($faqs->count() > 6)
            <p class="levels-note">
              <a href="{{ route('faq') }}">Read all {{ $faqs->count() }} questions</a>
            </p>
          @endif
        @else
          <div class="empty-state">
            <strong>No public questions are published yet.</strong>
            <p>
              Ask the team directly on the <a href="{{ route('contact') }}">contact page</a> or read
              <a href="{{ route('about') }}">how the platform works</a>.
            </p>
          </div>
        @endif
      </div>
    </div>
  </section>

  <section class="section" id="start">
    <div class="container">
      <div class="cta-band">
        <p class="eyebrow">Get started</p>
        <h2>Open your {{ $settings->site_name }} account</h2>
        <p>Bring your portfolio, referrals and records into one clear view — and keep every movement in the same place.</p>
        <div class="hero-actions">
          @auth
            <a class="btn large" href="{{ url('/dashboard') }}">Go to dashboard</a>
          @else
            <a class="btn large" href="{{ route('register') }}">Open an account</a>
            <a class="btn large ghost" href="{{ route('login') }}">Sign in</a>
          @endauth
        </div>
        <p class="small" style="color:rgba(255,255,255,.7);margin:0">Investing carries risk. Returns are not guaranteed.</p>
      </div>
    </div>
  </section>

@endsection
