@php
    if ($settings->redirect_url != null or !empty($settings->redirect_url)) {
        header("Location: $settings->redirect_url", true, 301);
        exit();
    }
    $currency = $settings->currency ?: '$';
@endphp

@extends('layouts.site')

@section('title', ' — Terms')

@section('content')
  <section class="page-hero">
    <div class="container">
      <p class="eyebrow">Legal</p>
      <h1>Terms of service</h1>
      <p class="lead">
        The plan terms below are read directly from the plans published on
        {{ $settings->site_name }}. The policy text is the version currently stored by the platform.
      </p>
    </div>
  </section>

  <section class="page-body">
    <div class="container split-layout">
      <div class="prose">
        <h2>Plan terms</h2>
        @if ($mplans->count())
          <table class="data-table">
            <thead>
              <tr>
                <th>Plan</th>
                <th>Minimum</th>
                <th>Return</th>
                <th>Term</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($mplans as $plan)
                <tr>
                  <td><strong>{{ $plan->name }}</strong></td>
                  <td>
                    {{ $currency }}{{ number_format((float) ($plan->min_price ?: $plan->price)) }}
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
          <p>
            A plan starts only after the deposit is recorded and the plan is chosen in the
            dashboard. Stated returns describe the plan configuration; they are not a guarantee of
            future performance.
          </p>
        @else
          <div class="empty-state">
            <strong>No plans are published right now.</strong>
            Plan terms will appear here once a plan is added.
          </div>
        @endif

        <h2>Published policy</h2>
        @if ($terms && $terms->description)
          {!! $terms->description !!}
        @else
          <div class="empty-state">
            <strong>No policy text has been published yet.</strong>
            Contact <a href="mailto:{{ $settings->contact_email }}">{{ $settings->contact_email }}</a>
            for the current terms.
          </div>
        @endif
      </div>

      <aside class="rail">
        <div class="card fact-card">
          <h3>Questions about these terms</h3>
          <dl class="fact-list">
            <div>
              <dt>Email</dt>
              <dd>{{ $settings->contact_email }}</dd>
            </div>
            @if ($settings->address_o)
              <div>
                <dt>Address</dt>
                <dd>{{ $settings->address_o }}</dd>
              </div>
            @endif
            <div>
              <dt>Privacy policy</dt>
              <dd><a href="{{ route('privacy') }}">Read</a></dd>
            </div>
          </dl>
        </div>
      </aside>
    </div>
  </section>
@endsection
