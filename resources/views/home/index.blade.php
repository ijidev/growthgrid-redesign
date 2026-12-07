@php
    if ($settings->redirect_url != null or !empty($settings->redirect_url)) {
        header("Location: $settings->redirect_url", true, 301);
        exit();
    }
@endphp

@extends('layouts.site')

@section('title', ' — Invest across real businesses')

@section('content')

  <section class="hero">
    <div class="container hero-grid">
      <div>
        <h1>Put your money to work <em>across six industries</em></h1>
        <p class="lead">One account, one dashboard, a portfolio spread across six industries.</p>
        <div class="hero-actions">
          @auth
            <a class="btn btn--signal" href="{{ url('/dashboard') }}">Go to dashboard</a>
          @else
            <a class="btn btn--signal" href="{{ route('register') }}">Open an account</a>
            <a class="btn btn--outline" href="{{ route('login') }}">Log in</a>
          @endauth
        </div>
        <p class="hero-note">Plans and returns are set by the platform and shown inside your account. Nothing on this page is a promise of profit.</p>
      </div>

      <div class="board" role="group" aria-label="Where capital is allocated">
        <div class="board-head">
          <h2>Allocation board</h2>
          <span>sample</span>
        </div>
        <dl>
          <div class="board-row"><dt>Oil &amp; gas</dt><dd>transport + industry</dd></div>
          <div class="board-row"><dt>Real estate</dt><dd>property + land</dd></div>
          <div class="board-row"><dt>Agro farming</dt><dd>food production</dd></div>
          <div class="board-row"><dt>Mining</dt><dd>gemstones + metals</dd></div>
          <div class="board-row"><dt>Crypto trading</dt><dd>digital assets</dd></div>
          <div class="board-row"><dt>NFT</dt><dd>tokenised assets</dd></div>
        </dl>
        <p class="board-foot">Illustrative only. Your allocation depends on the plan you choose.</p>
      </div>
    </div>
  </section>

  <section class="section" id="sectors">
    <div class="container">
      <div class="section-head">
        <h2>Six sectors, one portfolio</h2>
        <p>Each sector is managed by the platform. You choose a plan; the allocation is handled for you.</p>
      </div>
      <div class="bento">
        <article class="bento-item">
          <span class="fig">01</span>
          <h3>Oil &amp; gas</h3>
          <p>Vital for meeting global energy demands, powering transport and industry.</p>
        </article>
        <article class="bento-item">
          <span class="fig">02</span>
          <h3>Real estate</h3>
          <p>A tangible path to wealth, with property serving as both home and asset.</p>
        </article>
        <article class="bento-item">
          <span class="fig">03</span>
          <h3>Agro farming</h3>
          <p>Supports food production and supplies fresh produce to communities.</p>
        </article>
        <article class="bento-item">
          <span class="fig">04</span>
          <h3>Mining</h3>
          <p>Demand for gemstones is rising as the world moves toward net-zero emissions.</p>
        </article>
        <article class="bento-item">
          <span class="fig">05</span>
          <h3>Crypto trading</h3>
          <p>A digital currency exchange for trading crypto against other assets.</p>
        </article>
        <article class="bento-item">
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
        <h2>Three steps to start</h2>
        <p>No paperwork and no phone calls. The whole flow runs in the account.</p>
      </div>
      <div class="steps">
        <div class="step">
          <h3>Register</h3>
          <p>Fill in your details in the secure online form.</p>
        </div>
        <div class="step">
          <h3>Deposit</h3>
          <p>Sign in and fund the account by cryptocurrency.</p>
        </div>
        <div class="step">
          <h3>Invest and earn</h3>
          <p>Choose a plan and track returns in the dashboard.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="referral">
    <div class="container split">
      <div>
        <h2>Referral programme</h2>
        <p>Every account gets a referral link on day one. When someone you invite starts investing, the commission is credited to your balance.</p>
        @auth
          <a class="btn btn--outline" href="{{ route('referuser') }}">Get your link</a>
        @else
          <a class="btn btn--outline" href="{{ route('register') }}">Get your link</a>
        @endauth
      </div>
      <dl class="levels">
        <div><dt>Level one</dt><dd>{{ $settings->referral_commission }}%</dd></div>
        <div><dt>Level two</dt><dd>{{ $settings->referral_commission1 }}%</dd></div>
        <div><dt>Level three</dt><dd>{{ $settings->referral_commission2 }}%</dd></div>
        <div><dt>Level four</dt><dd>{{ $settings->referral_commission3 }}%</dd></div>
      </dl>
    </div>
  </section>

  <section class="section section--ink" id="questions">
    <div class="container">
      <div class="section-head">
        <h2>Questions</h2>
        <p>Straight answers to what people ask before they open an account.</p>
      </div>
      <div class="qa">
        @forelse ($faqs->take(6) as $faq)
          <details>
            <summary>{{ $faq->question }}</summary>
            <p>{{ $faq->answer }}</p>
          </details>
        @empty
          <details>
            <summary>How do I start?</summary>
            <p>Register, deposit by cryptocurrency, then choose a plan. The dashboard shows your balance, active investments and transaction history.</p>
          </details>
          <details>
            <summary>How are returns paid?</summary>
            <p>Each plan states its term and payout. The platform credits returns to your account balance, and you can withdraw from the dashboard.</p>
          </details>
          <details>
            <summary>Who can open an account?</summary>
            <p>Anyone who has reached the age of majority in their country of residence.</p>
          </details>
        @endforelse
      </div>
    </div>
  </section>

  <section class="band">
    <div class="container">
      <div class="band-inner">
        <div>
          <h2>Ready when you are</h2>
          <p>Open an account and the dashboard takes it from there.</p>
        </div>
        @auth
          <a class="btn btn--ink" href="{{ url('/dashboard') }}">Go to dashboard</a>
        @else
          <a class="btn btn--ink" href="{{ route('register') }}">Open an account</a>
        @endauth
      </div>
    </div>
  </section>

@endsection