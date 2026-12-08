@php
    if ($settings->redirect_url != null or !empty($settings->redirect_url)) {
        header("Location: $settings->redirect_url", true, 301);
        exit();
    }
@endphp

@extends('layouts.site')

@section('title', ' — Questions')

@section('content')
  <section class="page-hero">
    <div class="container">
      <p class="eyebrow">Questions</p>
      <h1>Frequently asked questions</h1>
      <p class="lead">
        Answers published for {{ $settings->site_name }}. If something is missing, send the team a
        message and the answer can be added for everyone.
      </p>
    </div>
  </section>

  <section class="page-body">
    <div class="container">
      @if ($faqs->count())
        <div class="faq">
          @foreach ($faqs as $faq)
            <details @if ($loop->first) open @endif>
              <summary>{{ $faq->question }}</summary>
              <p>{{ $faq->answer }}</p>
            </details>
          @endforeach
        </div>
      @else
        <div class="empty-state">
          <strong>No questions have been published yet.</strong>
          <p>
            The team has not added any public questions to this page. You can
            <a href="{{ route('contact') }}">send a question</a> or read
            <a href="{{ route('about') }}">how the platform works</a>.
          </p>
        </div>
      @endif
    </div>
  </section>
@endsection
