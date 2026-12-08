@php
    if ($settings->redirect_url != null or !empty($settings->redirect_url)) {
        header("Location: $settings->redirect_url", true, 301);
        exit();
    }
    $currency = $settings->currency ?: '$';
@endphp

@extends('layouts.site')

@section('title', ' — Statistics')

@section('content')
  <section class="page-hero">
    <div class="container">
      <p class="eyebrow">Statistics</p>
      <h1>Platform totals</h1>
      <p class="lead">
        These figures are calculated from records stored in the platform database. Deposits and
        withdrawals are counted only after their status becomes processed.
      </p>
    </div>
  </section>

  <section class="page-body">
    <div class="container">
      <div class="stat-grid">
        <div class="card stat-tile">
          <strong>{{ number_format($total_users) }}</strong>
          <span>Registered accounts</span>
          <small>All accounts created on {{ $settings->site_name }}</small>
        </div>
        <div class="card stat-tile">
          <strong>{{ $currency }}{{ number_format((float) $total_deposits, 2) }}</strong>
          <span>Processed deposits</span>
          <small>Total value recorded as processed</small>
        </div>
        <div class="card stat-tile">
          <strong>{{ $currency }}{{ number_format((float) $total_withdrawals, 2) }}</strong>
          <span>Processed withdrawals</span>
          <small>Total value recorded as paid out</small>
        </div>
        <div class="card stat-tile">
          <strong>{{ $plans->count() }}</strong>
          <span>Plans available</span>
          <small>Active plan records on the platform</small>
        </div>
      </div>

      <div style="margin-top:2rem">
        <div class="section-head">
          <div>
            <p class="eyebrow">Plan figures</p>
            <h2>Published plans</h2>
          </div>
          <p>Amounts, returns and terms are read from the plan records shown to investors.</p>
        </div>
        @if ($plans->count())
          <table class="data-table">
            <thead>
              <tr>
                <th>Plan</th>
                <th>Minimum</th>
                <th>Maximum</th>
                <th>Return</th>
                <th>Term</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($plans as $plan)
                <tr>
                  <td><strong>{{ $plan->name }}</strong></td>
                  <td>{{ $currency }}{{ number_format((float) ($plan->min_price ?: $plan->price)) }}</td>
                  <td>
                    @if ($plan->max_price)
                      {{ $currency }}{{ number_format((float) $plan->max_price) }}
                    @else
                      —
                    @endif
                  </td>
                  <td>
                    @if ($plan->increment_amount)
                      {{ $plan->increment_amount }}{{ $plan->increment_type === 'Percentage' ? '%' : ' ' . $currency }}
                      {{ strtolower($plan->increment_interval ?: 'daily') }}
                    @else
                      —
                    @endif
                  </td>
                  <td>{{ $plan->expiration ?: '—' }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @else
          <div class="empty-state">
            <strong>No plans are published right now.</strong>
          </div>
        @endif
        <p class="plan-note" style="margin-top:1rem">
          Deposits and withdrawals are settled manually today. A request is only counted here after
          the team marks it processed.
        </p>
      </div>
    </div>
  </section>
@endsection
