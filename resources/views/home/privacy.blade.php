@php
    if ($settings->redirect_url != null or !empty($settings->redirect_url)) {
        header("Location: $settings->redirect_url", true, 301);
        exit();
    }
@endphp

@extends('layouts.site')

@section('title', ' — Privacy')

@section('content')
  <section class="page-hero">
    <div class="container">
      <p class="eyebrow">Legal</p>
      <h1>Privacy policy</h1>
      <p class="lead">
        How {{ $settings->site_name }} collects, uses and protects account information. This is the
        policy text currently stored by the platform.
      </p>
    </div>
  </section>

  <section class="page-body">
    <div class="container">
      <div class="prose">
        @if ($terms && $terms->description)
          {!! $terms->description !!}
        @else
          <div class="empty-state">
            <strong>No privacy policy has been published yet.</strong>
            Contact <a href="mailto:{{ $settings->contact_email }}">{{ $settings->contact_email }}</a>
            for how account data is handled.
          </div>
        @endif
      </div>
    </div>
  </section>
@endsection
