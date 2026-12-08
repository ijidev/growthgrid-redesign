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

  <!-- Banner/Slider Section -->
  <section class="banner-section">
    <div class="banner-slider swiper" aria-label="Hero slider">
      <div class="swiper-wrapper">
        <!-- Slide 1 -->
        <div class="swiper-slide" style="background-image: url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?q=80&w=1920&auto=format&fit=crop');">
          <div class="container">
            <div class="banner-content">
              <span class="subtitle">Reliable Accounting</span>
              <h1>Transforming Ideas into <span>Financial</span> Success</h1>
              <p>Through the utilization of these attributes, our investment platform is designed to enable you to increase your income and realize your financial goals.</p>
              <div class="banner-buttons">
                <a class="btn primary" href="{{ route('register') }}">Get Started <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
              </div>
            </div>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="swiper-slide" style="background-image: url('https://images.unsplash.com/photo-1559526324-593bc073d938?q=80&w=1920&auto=format&fit=crop');">
          <div class="container">
            <div class="banner-content">
              <span class="subtitle">Strategic Solutions</span>
              <h1>Plan Smart <span>Flourish</span> Today Succeed</h1>
              <p>Plan strategically, take decisive action today, and flourish with sustainable growth and long-term investment success.</p>
              <div class="banner-buttons">
                <a class="btn primary" href="{{ route('register') }}">Get Started <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
              </div>
            </div>
          </div>
        </div>

        <!-- Slide 3 -->
        <div class="swiper-slide" style="background-image: url('https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=1920&auto=format&fit=crop');">
          <div class="container">
            <div class="banner-content">
              <span class="subtitle">Focused on Goals</span>
              <h1>Where your financial <span>dreams</span> become Reality</h1>
              <p>Our pledge to quality and reliability is evident in every facet of our operations. With a seasoned team at the helm, we consistently achieve performance that stands out.</p>
              <div class="banner-buttons">
                <a class="btn primary" href="{{ route('register') }}">Register <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
                <a class="btn ghost" href="{{ route('login') }}">Login <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="swiper-pagination"></div>
    </div>

    <!-- TradingView Widget Banner -->
    <div class="trading-widget-banner">
      <iframe src="https://widget.coinlib.io/widget?type=horizontal_v2&theme=light&pref_coin_id=1505&invert_hover=" width="100%" height="62" scrolling="auto" marginwidth="0" marginheight="0" frameborder="0" border="0" style="border:0;margin:0;padding:0;"></iframe>
    </div>
  </section>

  <!-- Services/Solutions Section -->
  <section class="services-section section-padding">
    <div class="container">
      <div class="section-header text-center">
        <span class="subtitle">Our Solutions</span>
        <h2>Expert Solutions</h2>
      </div>

      <div class="grid four">
        <article class="card service-card">
          <div class="service-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2c3 3.5 6 6.5 6 10a6 6 0 0 1-12 0c0-3.5 3-6.5 6-10Z"/></svg>
          </div>
          <h3>Investment Strategy</h3>
          <p>We create tailored investment plans to maximize returns while minimizing risk our experts analyze the goals.</p>
        </article>

        <article class="card service-card">
          <div class="service-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 11 12 4l8 7"/><path d="M6 10v9h12v-9"/><path d="M10 19v-5h4v5"/></svg>
          </div>
          <h3>Investment Planning</h3>
          <p>We help you develop tailored investment strategies to meet your financial goals with minimized risk.</p>
        </article>

        <article class="card service-card">
          <div class="service-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 20c4-3 7-6 7-10a7 7 0 0 0-14 0c0 4 3 7 7 10Z"/><path d="M12 8v8"/><path d="m9 11 3-3 3 3"/></svg>
          </div>
          <h3>Portfolio Management</h3>
          <p>Our experts manage diverse portfolios, ensuring balanced growth across industries like Real Estate, Oil &amp; Gas, and Agriculture.</p>
        </article>

        <article class="card service-card">
          <div class="service-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m12 3 7 5-3 12H8L5 8l7-5Z"/><path d="M5 8h14"/><path d="m12 3 3 5-3 12-3-12 3-5Z"/></svg>
          </div>
          <h3>Risk Assessment</h3>
          <p>We evaluate and mitigate investment risks to ensure your capital is protected while maximizing returns.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section class="about-section section-padding">
    <div class="container">
      <div class="row al-center">
        <div class="col-lg-6">
          <div class="about-image">
            <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?q=80&w=800&auto=format&fit=crop" alt="Building Lasting Change in Industry">
          </div>
        </div>
        <div class="col-lg-6">
          <div class="about-content">
            <span class="subtitle">About Our Company</span>
            <h2>Building Lasting Change in Industry</h2>
            <p>We're dedicated to maximizing investors' capital. Our seasoned team employs a strategic approach, prioritizing robust, risk-adjusted returns. We deploy a meticulous investment strategy across sectors, targeting superior returns and tapping into reliable income from stock markets.</p>

            <div class="about-features">
              <div class="row">
                <div class="col-sm-6">
                  <ul>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> Customized Advice</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> Prompt Solution Delivery</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> Trusted Expertise</li>
                  </ul>
                </div>
                <div class="col-sm-6">
                  <ul>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> 24/7 Customer Support</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> Personalized Knowledge</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg> On-Demand Assistance</li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="about-buttons">
              <a class="btn primary" href="aerofexglobalcert.jpeg" target="_blank">Certificate <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
              <a class="btn ghost" href="aerofexglobal.pdf" target="_blank">Company PDF <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
              <a class="btn ghost" href="#">Validate Wallet <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Portfolio/Crypto Live Prices Section -->
  <section class="portfolio-section section-padding">
    <div class="container">
      <div class="row">
        <div class="col-lg-5">
          <div class="portfolio-left">
            <span class="subtitle">CRYPTOCURRENCY LIVE PRICE</span>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="portfolio-right">
            <div class="tradingview-widget">
              <iframe src="https://widget.coinlib.io/widget?type=full_v2&theme=light&cnt=6&pref_coin_id=1505&graph=yes" width="100%" height="433" scrolling="auto" marginwidth="0" marginheight="0" frameborder="0" border="0" style="border:0;margin:0;padding:0;"></iframe>
              <div class="widget-footer">
                <a href="https://coinlib.io" target="_blank">Cryptocurrency Prices</a> by Coinlib
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Text Slider/Marquee Section -->
  <section class="text-slider-section">
    <div class="text-slider">
      <div class="slider-track">
        <ul class="slider-list">
          <li><a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2c3 3.5 6 6.5 6 10a6 6 0 0 1-12 0c0-3.5 3-6.5 6-10Z"/></svg> Tax Reform Guidance</a></li>
          <li><a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2c3 3.5 6 6.5 6 10a6 6 0 0 1-12 0c0-3.5 3-6.5 6-10Z"/></svg> Accounting Tools</a></li>
          <li><a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2c3 3.5 6 6.5 6 10a6 6 0 0 1-12 0c0-3.5 3-6.5 6-10Z"/></svg> Customized Tax</a></li>
          <li><a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2c3 3.5 6 6.5 6 10a6 6 0 0 1-12 0c0-3.5 3-6.5 6-10Z"/></svg> Customer Relationships</a></li>
          <li><a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2c3 3.5 6 6.5 6 10a6 6 0 0 1-12 0c0-3.5 3-6.5 6-10Z"/></svg> Financial Optimization</a></li>
        </ul>
        <ul class="slider-list">
          <li><a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2c3 3.5 6 6.5 6 10a6 6 0 0 1-12 0c0-3.5 3-6.5 6-10Z"/></svg> Tax Reform Guidance</a></li>
          <li><a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2c3 3.5 6 6.5 6 10a6 6 0 0 1-12 0c0-3.5 3-6.5 6-10Z"/></svg> Accounting Tools</a></li>
          <li><a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2c3 3.5 6 6.5 6 10a6 6 0 0 1-12 0c0-3.5 3-6.5 6-10Z"/></svg> Customized Tax</a></li>
          <li><a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2c3 3.5 6 6.5 6 10a6 6 0 0 1-12 0c0-3.5 3-6.5 6-10Z"/></svg> Customer Relationships</a></li>
          <li><a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2c3 3.5 6 6.5 6 10a6 6 0 0 1-12 0c0-3.5 3-6.5 6-10Z"/></svg> Financial Optimization</a></li>
        </ul>
        <ul class="slider-list">
          <li><a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2c3 3.5 6 6.5 6 10a6 6 0 0 1-12 0c0-3.5 3-6.5 6-10Z"/></svg> Tax Reform Guidance</a></li>
          <li><a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2c3 3.5 6 6.5 6 10a6 6 0 0 1-12 0c0-3.5 3-6.5 6-10Z"/></svg> Accounting Tools</a></li>
          <li><a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2c3 3.5 6 6.5 6 10a6 6 0 0 1-12 0c0-3.5 3-6.5 6-10Z"/></svg> Customized Tax</a></li>
          <li><a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2c3 3.5 6 6.5 6 10a6 6 0 0 1-12 0c0-3.5 3-6.5 6-10Z"/></svg> Customer Relationships</a></li>
          <li><a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2c3 3.5 6 6.5 6 10a6 6 0 0 1-12 0c0-3.5 3-6.5 6-10Z"/></svg> Financial Optimization</a></li>
        </ul>
      </div>
    </div>
  </section>

  <!-- Benefits/Loan Section -->
  <section class="benefits-section section-padding">
    <div class="container">
      <div class="row al-center">
        <div class="col-lg-6">
          <div class="benefits-image">
            <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?q=80&w=800&auto=format&fit=crop" alt="Loan Grant Benefits">
          </div>
        </div>
        <div class="col-lg-6">
          <div class="benefits-content">
            <span class="subtitle">LOAN GRANT</span>
            <h2>LOAN OFFER WITH BENEFIT FUND TRADE</h2>
            <p>We offer our investors access to high-growth In terms of Loan offer from the company, Benefit Fund Trade grants this offer from two(2) ways "The Semi-Annual Offer" and "The Annual Offer".</p>
            <p>You are only eligible to apply for loan from the company only when you must have been an active investor with at least three(3) active referrals under your name, and this ten referred must have invested respectively in accordance with the company.</p>
            <p>You should also note that, while paying back your loan Installmental Payments are not allowed!!!... this condition is applied both in Semi-Annual Offer and Annual Offer.</p>

            <div class="benefits-buttons">
              <a class="btn primary" href="mailto:support@aerofexglobal.com">Contact Support <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Services Grid Section (Oil & Gas, Mining, NFT, etc.) -->
  <section class="services-grid-section section-padding">
    <div class="container">
      <div class="section-header text-center">
        <span class="subtitle">Services</span>
        <h2>Our Services</h2>
      </div>

      <div class="grid three">
        <article class="card service-grid-card">
          <div class="service-grid-image">
            <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?q=80&w=400&auto=format&fit=crop" alt="Oil & Gas">
          </div>
          <div class="service-grid-content">
            <span class="service-number">01</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2c3 3.5 6 6.5 6 10a6 6 0 0 1-12 0c0-3.5 3-6.5 6-10Z"/></svg>
            <h3><a href="#">OIL &amp; GAS</a></h3>
            <p>The oil and gas industry is vital for meeting global energy demands, powering transportation and industry.</p>
            <a class="btn-link" href="{{ route('register') }}">Get Started <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
          </div>
        </article>

        <article class="card service-grid-card">
          <div class="service-grid-image">
            <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=400&auto=format&fit=crop" alt="Real Estate">
          </div>
          <div class="service-grid-content">
            <span class="service-number">02</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 11 12 4l8 7"/></svg>
            <h3><a href="#">REAL ESTATE</a></h3>
            <p>A tangible path to wealth, with property serving as both home and asset.</p>
            <a class="btn-link" href="{{ route('register') }}">Get Started <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
          </div>
        </article>

        <article class="card service-grid-card">
          <div class="service-grid-image">
            <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=400&auto=format&fit=crop" alt="Agro Farming">
          </div>
          <div class="service-grid-content">
            <span class="service-number">03</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 20c4-3 7-6 7-10a7 7 0 0 0-14 0c0 4 3 7 7 10Z"/></svg>
            <h3><a href="#">AGRO FARMING</a></h3>
            <p>Supports food production and supplies fresh produce to communities.</p>
            <a class="btn-link" href="{{ route('register') }}">Get Started <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
          </div>
        </article>

        <article class="card service-grid-card">
          <div class="service-grid-image">
            <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=400&auto=format&fit=crop" alt="Mining">
          </div>
          <div class="service-grid-content">
            <span class="service-number">04</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m12 3 7 5-3 12H8L5 8l7-5Z"/></svg>
            <h3><a href="#">MINING</a></h3>
            <p>The world's demand for gemstones is poised to increase significantly as we move towards achieving global net-zero emissions by 2050.</p>
            <a class="btn-link" href="{{ route('register') }}">Get Started <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
          </div>
        </article>

        <article class="card service-grid-card">
          <div class="service-grid-image">
            <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=400&auto=format&fit=crop" alt="Crypto Trading">
          </div>
          <div class="service-grid-content">
            <span class="service-number">05</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 19V9"/></svg>
            <h3><a href="#">CRYPTO TRADING</a></h3>
            <p>A digital currency exchange for trading crypto against other assets.</p>
            <a class="btn-link" href="{{ route('register') }}">Get Started <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
          </div>
        </article>

        <article class="card service-grid-card">
          <div class="service-grid-image">
            <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=400&auto=format&fit=crop" alt="NFT">
          </div>
          <div class="service-grid-content">
            <span class="service-number">06</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/></svg>
            <h3><a href="#">NFT</a></h3>
            <p>A non-fungible token (NFT) is a financial security consisting of digital data stored in a blockchain, a form of distributed ledger.</p>
            <a class="btn-link" href="{{ route('register') }}">Get Started <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Team Section -->
  <section class="team-section section-padding">
    <div class="container">
      <div class="section-header text-center">
        <span class="subtitle">Team Member</span>
        <h2>Meet Our Experts</h2>
      </div>

      <div class="team-slider swiper">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <article class="card team-card">
              <div class="team-image">
                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=400&auto=format&fit=crop" alt="Sarah Johnson">
              </div>
              <div class="team-content">
                <h4>Sarah Johnson</h4>
                <span>Marketing Officer</span>
              </div>
            </article>
          </div>
          <div class="swiper-slide">
            <article class="card team-card">
              <div class="team-image">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=400&auto=format&fit=crop" alt="Michael Brown">
              </div>
              <div class="team-content">
                <h4>Michael Brown</h4>
                <span>CEO &amp; Founder</span>
              </div>
            </article>
          </div>
          <div class="swiper-slide">
            <article class="card team-card">
              <div class="team-image">
                <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?q=80&w=400&auto=format&fit=crop" alt="Leslie Alexander">
              </div>
              <div class="team-content">
                <h4>Leslie Alexander</h4>
                <span>Head of Operations</span>
              </div>
            </article>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Benefits/Advantages Section -->
  <section class="advantages-section section-padding">
    <div class="container">
      <div class="row al-center">
        <div class="col-lg-6">
          <div class="advantages-image">
            <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?q=80&w=800&auto=format&fit=crop" alt="Our Advantages">
          </div>
        </div>
        <div class="col-lg-6">
          <div class="advantages-content">
            <span class="subtitle">Our Advantages</span>
            <h2>BEING FINANCIAL SECURED IS YOUR RIGHT, NOT A PRIVILEGE</h2>
            <p>We provide our client with an opportunity to invest money into mining farms located all round the world to obtain quite a big income later, which can be done even without client's direct participation.</p>

            <div class="advantages-counters">
              <div class="row">
                <div class="col-sm-6">
                  <h1><span class="counter">189</span>+</h1>
                  <p>Industry Experts</p>
                </div>
                <div class="col-sm-6">
                  <h1><span class="counter">100</span>%</h1>
                  <p>Transparency</p>
                </div>
              </div>
            </div>

            <div class="advantages-buttons">
              <a class="btn primary" href="{{ route('register') }}">Start Your Journey <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Work Process Section -->
  <section class="process-section section-padding">
    <div class="container">
      <div class="section-header text-center">
        <span class="subtitle">Work Process</span>
        <h2>We Simplify Complex Processes for You</h2>
      </div>

      <div class="process-list">
        <article class="process-item">
          <span class="process-number">01</span>
          <div class="process-content">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2c3 3.5 6 6.5 6 10a6 6 0 0 1-12 0c0-3.5 3-6.5 6-10Z"/></svg>
            <h3>Register</h3>
            <p>Fill in your personal details in our secure online application.</p>
          </div>
        </article>

        <article class="process-item">
          <span class="process-number">02</span>
          <div class="process-content">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 11 12 4l8 7"/></svg>
            <h3>Deposit</h3>
            <p>After signing up, login to Account and deposit funds. Fund your account via Cryptocurrency.</p>
          </div>
        </article>

        <article class="process-item">
          <span class="process-number">03</span>
          <div class="process-content">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 20c4-3 7-6 7-10a7 7 0 0 0-14 0c0 4 3 7 7 10Z"/></svg>
            <h3>Invest and Earn</h3>
            <p>Choose a suitable plan and invest.</p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Video Section -->
  <section class="video-section" style="background-image: url('https://images.unsplash.com/photo-1533478784933-5fdbddc8ea7c?q=80&w=1920&auto=format&fit=crop');">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 text-center">
          <div class="video-wrapper">
            <a class="video-popup" href="https://aerofexglobal.org/aerofexglobal.mp4" data-fancybox>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polygon points="5 3 19 12 5 21"/></svg>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="cta-section">
    <div class="container">
      <div class="cta-content text-center">
        <h2>Stay Connected — We're Ready!</h2>
        <div class="cta-buttons">
          <a class="btn primary" href="{{ route('register') }}">Start Today <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
        </div>
      </div>
    </div>
  </section>

@endsection

@section('scripts')
  <!-- Swiper JS -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script>
    // Hero Banner Slider
    const bannerSlider = new Swiper('.banner-slider', {
      loop: true,
      effect: 'fade',
      fadeEffect: { crossFade: true },
      cssMode: true,
      slidesPerView: 1,
      autoplay: { delay: 5000, disableOnInteraction: false },
      pagination: { el: '.swiper-pagination', clickable: true },
      speed: 800,
    });

    // Team Slider
    const teamSlider = new Swiper('.team-slider', {
      loop: true,
      slidesPerView: 1,
      spaceBetween: 30,
      autoplay: { delay: 4000, disableOnInteraction: false },
      breakpoints: {
        640: { slidesPerView: 2 },
        1024: { slidesPerView: 3 },
      },
    });

    // Text Slider (Marquee)
    const sliderTrack = document.querySelector('.slider-track');
    if (sliderTrack) {
      const lists = sliderTrack.querySelectorAll('.slider-list');
      let position = 0;
      const speed = 0.5;

      function animate() {
        position -= speed;
        if (Math.abs(position) >= sliderTrack.scrollWidth / 3) {
          position = 0;
        }
        sliderTrack.style.transform = `translateX(${position}px)`;
        requestAnimationFrame(animate);
      }
      animate();
    }

    // Counter Animation
    const counters = document.querySelectorAll('.counter');
    const observerOptions = { threshold: 0.5 };
    const counterObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const counter = entry.target;
          const target = parseInt(counter.textContent);
          let current = 0;
          const increment = target / 50;
          const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
              counter.textContent = target;
              clearInterval(timer);
            } else {
              counter.textContent = Math.floor(current);
            }
          }, 30);
          counterObserver.unobserve(counter);
        }
      });
    }, observerOptions);
    counters.forEach(c => counterObserver.observe(c));
  </script>
@endsection