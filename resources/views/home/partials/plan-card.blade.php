@php
    $currency = $settings->currency ?: '$';
    $minPrice = $plan->min_price !== null && $plan->min_price !== '' ? $plan->min_price : $plan->price;
    $maxPrice = $plan->max_price;
    $hasRate = $plan->increment_amount !== null && $plan->increment_amount !== '';
    $rate = $hasRate
        ? $plan->increment_amount . ($plan->increment_type === 'Percentage' ? '%' : ' ' . $currency)
        : null;
@endphp

<article class="card plan-card">
    <span class="plan-tag">{{ $plan->type ?: 'Plan' }}</span>
    <h3>{{ $plan->name }}</h3>

    @if ($minPrice !== null && $minPrice !== '')
        <p class="plan-price">
            {{ $currency }}{{ number_format((float) $minPrice) }}
            @if ($maxPrice !== null && $maxPrice !== '' && (float) $maxPrice > (float) $minPrice)
                <small>to {{ $currency }}{{ number_format((float) $maxPrice) }}</small>
            @endif
        </p>
    @endif

    <dl class="plan-meta">
        @if ($rate)
            <div>
                <dt>Return</dt>
                <dd>{{ $rate }} {{ strtolower($plan->increment_interval ?: 'daily') }}</dd>
            </div>
        @endif
        @if ($plan->expiration)
            <div>
                <dt>Term</dt>
                <dd>{{ $plan->expiration }}</dd>
            </div>
        @endif
        @if ($plan->minr || $plan->maxr)
            <div>
                <dt>Rate range</dt>
                <dd>
                    {{ $plan->minr ?: '—' }}@if ($plan->maxr && $plan->maxr !== $plan->minr)&ndash;{{ $plan->maxr }}@endif%
                </dd>
            </div>
        @endif
    </dl>

    <a class="btn" href="{{ auth()->check() ? url('/dashboard') : route('register') }}">
        {{ auth()->check() ? 'Open dashboard' : 'Choose this plan' }}
    </a>
</article>
