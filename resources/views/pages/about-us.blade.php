@extends('layouts.app')

@section('title', 'About Us | Zoogol')
@section('meta_description', 'Zoogol is an Earnings Platform that makes your everyday shopping count. Explore our mission, vision, three divisions, and everyday spending categories.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/about-us.css') }}">
@endpush

@section('content')
<div class="zg-about">

  <!-- ========== 1. HERO ========== -->
  <section class="zg-hero">
    <img class="zg-hero__bg" src="{{ asset('images/about-us/hero-bg.jpg') }}" alt="" aria-hidden="true">

    <div class="zg-hero__content">
      <h1 class="zg-hero__title">
        Making every store experience more <span class="zg-text-brand">rewarding.</span>
      </h1>
      <p class="zg-lead zg-hero__text">
        Zoogol is an Earnings Platform that make your everyday shopping count. Explore exciting offers,
        enjoy cashback and turn the way you shop into an opportunity to earn more.
      </p>
      <a href="{{ config('services.zoogol.register_url') }}" class="zg-btn zg-btn--lg">
        Start earning with Zoogol
        <svg class="zg-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M4.17 10h11.66M10 4.17 15.83 10 10 15.83"/></svg>
      </a>
    </div>
  </section>


  <!-- ========== 2. MISSION & VISION + VIDEO ========== -->
  <section class="zg-section">
    <div class="zg-container">

      <header class="zg-section-head zg-section-head--center">
        <p class="zg-eyebrow">Mission &amp; Vision</p>
        <h2 class="zg-display">The purpose behind everything we do.</h2>
        <p class="zg-lead">Get to know what we believe in, what we stand for and what we're building together.</p>
      </header>

      <div class="zg-mission">
        <img class="zg-mission__image" src="{{ asset('images/about-us/mission-woman.jpg') }}" alt="Smiling woman showing the Zoogol app on her phone" loading="lazy">

        <div class="zg-mission__cards">
          <article class="zg-mv-card">
            <div class="zg-mv-card__top">
              <div class="zg-mv-card__label">
                <span class="zg-mv-card__icon">
                  <!-- target icon -->
                  <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                </span>
                <span class="zg-eyebrow">Our mission</span>
              </div>
              <span class="zg-mv-card__num">01</span>
            </div>
            <div>
              <h3 class="zg-mv-card__title">Making Every Purchase More Valuable.</h3>
              <p class="zg-mv-card__text">To make shopping more rewarding by connecting people with brands, local stores and meaningful opportunities to save and earn.</p>
            </div>
          </article>

          <article class="zg-mv-card zg-mv-card--warm">
            <div class="zg-mv-card__top">
              <div class="zg-mv-card__label">
                <span class="zg-mv-card__icon">
                  <!-- eye icon -->
                  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21.54 11.05c.3.42.46.63.46.95s-.15.53-.46.95C20.18 14.87 16.69 19 12 19s-8.18-4.13-9.54-6.05C2.15 12.53 2 12.32 2 12s.15-.53.46-.95C3.82 9.13 7.31 5 12 5s8.18 4.13 9.54 6.05Z"/><circle cx="12" cy="12" r="3"/></svg>
                </span>
                <span class="zg-eyebrow">Our vision</span>
              </div>
              <span class="zg-mv-card__num">02</span>
            </div>
            <div>
              <h3 class="zg-mv-card__title">A Future Where Every Purchase Creates Opportunity.</h3>
              <p class="zg-mv-card__text">We envision a growing community of shoppers, brands and local businesses thriving together through smarter and more rewarding connections.</p>
            </div>
          </article>
        </div>
      </div>

      <!-- Video player. Add your video inside <video>, e.g. <source src="/videos/about.mp4" type="video/mp4"> -->
      <div class="zg-video" data-video>
        <video class="zg-video__media" poster="{{ asset('images/about-us/video-poster.jpg') }}" preload="metadata" playsinline>
        </video>

        <button type="button" class="zg-video__big-play" data-video-toggle aria-label="Play video">
          <span class="zg-video__big-play-inner">
            <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M15.9 10.68c-.3 1.07-1.73 1.83-4.6 3.35-2.76 1.47-4.15 2.2-5.26 1.9a2.8 2.8 0 0 1-1.22-.67C4 14.49 4 13 4 10s0-4.49.82-5.26c.34-.32.76-.55 1.22-.68 1.11-.3 2.5.44 5.27 1.91 2.86 1.52 4.29 2.28 4.6 3.35.12.45.12.91 0 1.36Z"/></svg>
          </span>
        </button>

        <div class="zg-video__bar">
          <div class="zg-video__controls">
            <div class="zg-video__controls-left">
              <button type="button" class="zg-video__btn" data-video-toggle aria-label="Play / pause">
                <svg class="zg-video__icon-play" viewBox="0 0 16 16" aria-hidden="true"><path d="M3.33 3.33a1.33 1.33 0 0 1 2-1.15l8 4.67a1.33 1.33 0 0 1 0 2.3l-8 4.67a1.33 1.33 0 0 1-2-1.15V3.33Z"/></svg>
                <svg class="zg-video__icon-pause" viewBox="0 0 16 16" aria-hidden="true"><path d="M5 3v10M11 3v10"/></svg>
              </button>
              <button type="button" class="zg-video__btn" data-video-mute aria-label="Mute / unmute">
                <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M10.67 6a3.33 3.33 0 0 1 0 4M12.9 12.24a6 6 0 0 0 0-8.48M7.33 3.13a.47.47 0 0 0-.8-.33L4.27 5.06a.94.94 0 0 1-.66.27H2a.67.67 0 0 0-.67.67v4c0 .37.3.67.67.67h1.61c.25 0 .49.1.66.27l2.26 2.26a.47.47 0 0 0 .8-.33V3.13Z"/></svg>
              </button>
            </div>
            <button type="button" class="zg-video__btn" data-video-fullscreen aria-label="Fullscreen">
              <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M5.33 2h-2C2.6 2 2 2.6 2 3.33v2M14 5.33v-2C14 2.6 13.4 2 12.67 2h-2M2 10.67v2C2 13.4 2.6 14 3.33 14h2M10.67 14h2c.73 0 1.33-.6 1.33-1.33v-2"/></svg>
            </button>
          </div>

          <div class="zg-video__track" data-video-track>
            <div class="zg-video__progress" data-video-progress></div>
          </div>
          <div class="zg-video__time">
            <span data-video-current>0:00</span>
            <span data-video-duration>0:00</span>
          </div>
        </div>
      </div>

    </div>
  </section>


  <!-- ========== 3. THREE DIVISIONS (hover accordion) ========== -->
  <section class="zg-section zg-section--dark">
    <div class="zg-container">

      <header class="zg-section-head zg-section-head--split">
        <div>
          <p class="zg-eyebrow">Three divisions</p>
          <h2 class="zg-display">Pick how you want to earn.</h2>
        </div>
        <p class="zg-lead">Three divisions, one platform. Hover a panel to explore.</p>
      </header>

      <div class="zg-divisions" data-divisions>
        <!-- Add "is-active" to the panel that should be open by default -->
        <article class="zg-division is-active" tabindex="0">
          <img class="zg-division__img" src="{{ asset('images/about-us/division-eoe.jpg') }}" alt="" loading="lazy" style="object-position: 61% center;">
          <span class="zg-division__num">1</span>
          <div class="zg-division__body">
            <h3 class="zg-division__title">EOE</h3>
            <p class="zg-division__desc">Make everyday purchases through Zoogol and earn extra cashback plus Moneyback.</p>
            <div class="zg-division__more">
              <div class="zg-division__more-inner">
                <ul class="zg-chips">
                  <li>Cashback</li>
                  <li>Moneyback</li>
                  <li>Income</li>
                </ul>
                <a href="{{ route('how-zoogol-works') }}" class="zg-btn">
                  Explore EOE
                  <svg class="zg-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M4.17 10h11.66M10 4.17 15.83 10 10 15.83"/></svg>
                </a>
              </div>
            </div>
          </div>
        </article>

        <article class="zg-division" tabindex="0">
          <img class="zg-division__img" src="{{ asset('images/about-us/division-earnflix.jpg') }}" alt="" loading="lazy">
          <span class="zg-division__num">2</span>
          <div class="zg-division__body">
            <h3 class="zg-division__title">Earnflix</h3>
            <p class="zg-division__desc">Work from home, work from phone</p>
            <div class="zg-division__more">
              <div class="zg-division__more-inner">
                <a href="{{ route('refer-and-earn') }}" class="zg-btn">
                  Explore Earnflix
                  <svg class="zg-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M4.17 10h11.66M10 4.17 15.83 10 10 15.83"/></svg>
                </a>
              </div>
            </div>
          </div>
        </article>

        <article class="zg-division" tabindex="0">
          <img class="zg-division__img" src="{{ asset('images/about-us/division-small-smart-start.jpg') }}" alt="" loading="lazy">
          <span class="zg-division__num">3</span>
          <div class="zg-division__body">
            <h3 class="zg-division__title">Small Smart Start</h3>
            <p class="zg-division__desc">Start your own business</p>
            <div class="zg-division__more">
              <div class="zg-division__more-inner">
                <a href="{{ config('services.zoogol.register_url') }}" class="zg-btn">
                  Explore Small Smart Start
                  <svg class="zg-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M4.17 10h11.66M10 4.17 15.83 10 10 15.83"/></svg>
                </a>
              </div>
            </div>
          </div>
        </article>
      </div>

    </div>
  </section>


  <!-- ========== 4. EVERYDAY SPENDING (category mosaic) ========== -->
  <section class="zg-section">
    <div class="zg-container">

      <header class="zg-section-head zg-section-head--split">
        <div>
          <p class="zg-eyebrow">Everyday spending</p>
          <h2 class="zg-display zg-display--wide">Ten parts of everyday life, one place to earn.</h2>
        </div>
        <p class="zg-lead">From online shopping at leading websites to travel, insurance and bill payments: spend where you already do, through Zoogol.</p>
      </header>

      <div class="zg-mosaic">
        <!-- Row 1 -->
        <div class="zg-mosaic__row zg-mosaic__row--1">
          <a href="{{ route('home') }}#categories" class="zg-tile"><img src="{{ asset('images/about-us/cat-online-shopping.jpg') }}" alt="" loading="lazy" style="object-position: center 35%;"><span class="zg-tile__label">Online shopping</span><span class="zg-tile__arrow"><svg class="zg-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M4.17 10h11.66M10 4.17 15.83 10 10 15.83"/></svg></span></a>
          <a href="{{ route('home') }}#categories" class="zg-tile"><img src="{{ asset('images/about-us/cat-travel.jpg') }}" alt="" loading="lazy" style="object-position: center 90%;"><span class="zg-tile__label">Travel</span><span class="zg-tile__arrow"><svg class="zg-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M4.17 10h11.66M10 4.17 15.83 10 10 15.83"/></svg></span></a>
          <a href="{{ route('home') }}#categories" class="zg-tile"><img src="{{ asset('images/about-us/cat-grocery.jpg') }}" alt="" loading="lazy"><span class="zg-tile__label">Grocery</span><span class="zg-tile__arrow"><svg class="zg-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M4.17 10h11.66M10 4.17 15.83 10 10 15.83"/></svg></span></a>
        </div>
        <!-- Row 2 -->
        <div class="zg-mosaic__row zg-mosaic__row--2">
          <a href="{{ route('home') }}#categories" class="zg-tile"><img src="{{ asset('images/about-us/cat-insurance.jpg') }}" alt="" loading="lazy"><span class="zg-tile__label">Insurance</span><span class="zg-tile__arrow"><svg class="zg-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M4.17 10h11.66M10 4.17 15.83 10 10 15.83"/></svg></span></a>
          <a href="{{ route('home') }}#categories" class="zg-tile"><img src="{{ asset('images/about-us/cat-bills.jpg') }}" alt="" loading="lazy"><span class="zg-tile__label">Bills &amp; recharges</span><span class="zg-tile__arrow"><svg class="zg-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M4.17 10h11.66M10 4.17 15.83 10 10 15.83"/></svg></span></a>
          <a href="{{ route('home') }}#categories" class="zg-tile"><img src="{{ asset('images/about-us/cat-fitness.jpg') }}" alt="" loading="lazy"><span class="zg-tile__label">Fitness</span><span class="zg-tile__arrow"><svg class="zg-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M4.17 10h11.66M10 4.17 15.83 10 10 15.83"/></svg></span></a>
          <a href="{{ route('home') }}#categories" class="zg-tile"><img src="{{ asset('images/about-us/cat-education.jpg') }}" alt="" loading="lazy"><span class="zg-tile__label">Education</span><span class="zg-tile__arrow"><svg class="zg-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M4.17 10h11.66M10 4.17 15.83 10 10 15.83"/></svg></span></a>
        </div>
        <!-- Row 3 -->
        <div class="zg-mosaic__row zg-mosaic__row--3">
          <a href="{{ route('home') }}#categories" class="zg-tile"><img src="{{ asset('images/about-us/cat-electronics.jpg') }}" alt="" loading="lazy"><span class="zg-tile__label">Electronics</span><span class="zg-tile__arrow"><svg class="zg-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M4.17 10h11.66M10 4.17 15.83 10 10 15.83"/></svg></span></a>
          <a href="{{ route('home') }}#categories" class="zg-tile"><img src="{{ asset('images/about-us/cat-health.jpg') }}" alt="" loading="lazy"><span class="zg-tile__label">Health</span><span class="zg-tile__arrow"><svg class="zg-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M4.17 10h11.66M10 4.17 15.83 10 10 15.83"/></svg></span></a>
          <a href="{{ route('home') }}#categories" class="zg-tile"><img src="{{ asset('images/about-us/cat-salon.jpg') }}" alt="" loading="lazy" style="object-position: center 32%;"><span class="zg-tile__label">Salon</span><span class="zg-tile__arrow"><svg class="zg-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M4.17 10h11.66M10 4.17 15.83 10 10 15.83"/></svg></span></a>
        </div>
      </div>

    </div>
  </section>

</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/about-us.js') }}" defer></script>
@endpush
