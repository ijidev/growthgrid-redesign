@php
    if ($settings->redirect_url != null or !empty($settings->redirect_url)) {
        header("Location: $settings->redirect_url", true, 301);
        exit();
    }
    $activePlans = $plans->where('type', 'Main');
@endphp

@extends('layouts.site')

@section('title', ' — Plans')

@section('content')
  <section class="page-hero">
    <div class="container">
      <p class="eyebrow">Plans</p>
      <h1>Choose how much to invest and for how long</h1>
      <p class="lead">
        Every plan below is read from the platform database. The amount, stated return and term are
        shown before you commit, and nothing is allocated until you choose a plan in your dashboard.
      </p>
    </div>
  </section>

  <section class="page-body">
    <div class="container">
      @if ($activePlans->count())
        <div class="plan-grid">
          @foreach ($activePlans as $plan)
            @include('home.partials.plan-card', ['plan' => $plan])
          @endforeach
        </div>
      @elseif ($plans->count())
        <div class="plan-grid">
          @foreach ($plans as $plan)
            @include('home.partials.plan-card', ['plan' => $plan])
          @endforeach
        </div>
      @else
        <div class="empty-state">
          <strong>No plans are published right now.</strong>
          Check back later or <a href="{{ route('contact') }}">contact the team</a> for the current
          offering.
        </div>
      @endif

      <div class="grid two" style="margin-top:2rem">
        <article class="card">
          <h3>Before you choose</h3>
          <p class="muted">
            Fund the account first using the deposit method shown in your dashboard. A plan starts
            only after the deposit is recorded and you confirm the plan.
          </p>
        </article>
        <article class="card">
          <h3>What to expect</h3>
          <p class="muted">
            Deposits and withdrawals are settled manually today, so requests appear in your history
            before they are completed. Stated returns are not a guarantee of future performance.
          </p>
        </article>
      </div>
    </div>
  </section>
@endsection
