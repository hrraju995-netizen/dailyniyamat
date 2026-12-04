@extends('layouts.app')
@if(\App\Models\Setting::get('tab_title'))
@section('title', \App\Models\Setting::get('tab_title'))
@endif

@section('content')

{{-- ============================================================
     1. SPLIT HERO — Left: slider carousel, Right: static banner
     ============================================================ --}}
@if($sliders->count() || $banner)
@php
  $heroContainerWidth     = \App\Models\Setting::get('hero_container_width', 'boxed');
  $heroContainerMaxWidth  = \App\Models\Setting::get('hero_container_max_width', '1280px');
  $heroSliderHeightPc     = (int) \App\Models\Setting::get('hero_slider_height_pc', 400);
  $heroBannerHeightPc     = (int) \App\Models\Setting::get('hero_banner_height_pc', 400);
  $heroSplitRatioPc       = \App\Models\Setting::get('hero_split_ratio_pc', '1.85fr 1fr');
  $heroSplitRatioCustom   = \App\Models\Setting::get('hero_split_ratio_custom', '');
  if ($heroSplitRatioPc === 'custom' && !empty($heroSplitRatioCustom)) {
      $heroSplitRatioPc = $heroSplitRatioCustom;
  }
  $heroSliderFit          = \App\Models\Setting::get('hero_slider_fit', 'cover');
  $heroBannerFit          = \App\Models\Setting::get('hero_banner_fit', 'cover');
  $heroBorderRadius       = (int) \App\Models\Setting::get('hero_border_radius', 14);
  $heroBannerShowPc       = (bool) \App\Models\Setting::get('hero_banner_show_pc', true);

  $heroSliderHeightMobile = (int) \App\Models\Setting::get('hero_slider_height_mobile', 220);
  $heroSliderWidthMobile  = \App\Models\Setting::get('hero_slider_width_mobile', '100%');
  $heroBannerHeightMobile = (int) \App\Models\Setting::get('hero_banner_height_mobile', 180);
  $heroBannerWidthMobile  = \App\Models\Setting::get('hero_banner_width_mobile', '100%');
  $heroBannerShowMobile   = (bool) \App\Models\Setting::get('hero_banner_show_mobile', true);
@endphp
<style>
  .home-hero .wrap {
    @if($heroContainerWidth === 'full')
    max-width: 100% !important;
    padding-left: 16px !important;
    padding-right: 16px !important;
    @elseif($heroContainerWidth === 'wide')
    max-width: 1440px !important;
    @elseif($heroContainerWidth === 'extra_wide')
    max-width: 1600px !important;
    @elseif($heroContainerWidth === 'custom' && !empty($heroContainerMaxWidth))
    max-width: {{ $heroContainerMaxWidth }} !important;
    @endif
  }

  .hero-split {
    display: grid !important;
    grid-template-columns: {{ $heroSplitRatioPc }} !important;
    gap: 16px;
    align-items: stretch;
  }
  .hero-split.hero-full,
  .hero-split:has(> :only-child) {
    grid-template-columns: 1fr !important;
  }
  @if(!$heroBannerShowPc)
  @media (min-width: 861px) {
    .hero-split {
      grid-template-columns: 1fr !important;
    }
    .hero-banner-right {
      display: none !important;
    }
  }
  @endif

  .hero-slider,
  .hero-banner-right {
    border-radius: {{ $heroBorderRadius }}px !important;
  }

  /* Desktop Slider & Slide Dimensions */
  .hero-slider,
  .hero-slide {
    height: {{ $heroSliderHeightPc }}px !important;
    max-height: {{ $heroSliderHeightPc }}px !important;
  }
  .hero-slide img,
  .hero-split.hero-full .hero-slide img,
  .hero-split:has(> :only-child) .hero-slide img {
    height: 100% !important;
    max-height: {{ $heroSliderHeightPc }}px !important;
    object-fit: {{ $heroSliderFit }} !important;
    aspect-ratio: auto !important;
  }

  /* Desktop Banner Dimensions */
  .hero-banner-right {
    height: {{ $heroBannerHeightPc }}px !important;
    max-height: {{ $heroBannerHeightPc }}px !important;
  }
  .hero-banner-right img {
    height: 100% !important;
    max-height: {{ $heroBannerHeightPc }}px !important;
    object-fit: {{ $heroBannerFit }} !important;
  }

  /* Mobile / Phone Dimensions (<= 860px) */
  @media (max-width: 860px) {
    .hero-split {
      grid-template-columns: 1fr !important;
      gap: 14px;
    }
    .hero-slider {
      width: {{ $heroSliderWidthMobile }} !important;
      max-width: 100% !important;
      margin: 0 auto !important;
      height: {{ $heroSliderHeightMobile }}px !important;
      max-height: {{ $heroSliderHeightMobile }}px !important;
    }
    .hero-slide,
    .hero-slide img,
    .hero-split.hero-full .hero-slide,
    .hero-split.hero-full .hero-slide img,
    .hero-split:has(> :only-child) .hero-slide,
    .hero-split:has(> :only-child) .hero-slide img {
      height: {{ $heroSliderHeightMobile }}px !important;
      max-height: {{ $heroSliderHeightMobile }}px !important;
      aspect-ratio: auto !important;
    }
    .hero-banner-right {
      @if(!$heroBannerShowMobile || !$heroBannerShowPc)
      display: none !important;
      @else
      display: block !important;
      width: {{ $heroBannerWidthMobile }} !important;
      max-width: 100% !important;
      margin: 0 auto !important;
      height: {{ $heroBannerHeightMobile }}px !important;
      max-height: {{ $heroBannerHeightMobile }}px !important;
      @endif
    }
    .hero-banner-right img {
      height: 100% !important;
      max-height: {{ $heroBannerHeightMobile }}px !important;
      object-fit: {{ $heroBannerFit }} !important;
    }
  }
  /* Professional compact slider button */
  .hero-slide-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: var(--green, #2e7d32);
    color: #ffffff !important;
    font-size: 13.5px;
    font-weight: 600;
    padding: 8px 18px;
    border-radius: 999px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.22);
    transition: all .2s cubic-bezier(0.16, 1, 0.3, 1);
    white-space: nowrap;
    border: 1px solid rgba(255,255,255,0.25);
    letter-spacing: .01em;
  }
  .hero-slide-btn:hover {
    background: var(--green-deep, #1b4332);
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.3);
  }
  .hero-slide:hover .hero-slide-btn svg {
    transform: translateX(3px);
  }
  .hero-slide-btn svg {
    transition: transform .18s ease;
  }

  /* Responsive styles for slider overlay & button */
  @media (max-width: 640px) {
    .hero-slide-overlay {
      padding: 14px 16px !important;
    }
    .hero-slide-overlay h2 {
      font-size: 16px !important;
      line-height: 1.25 !important;
      margin: 0 0 3px !important;
    }
    .hero-slide-overlay p {
      font-size: 11.5px !important;
      line-height: 1.35 !important;
      margin: 0 0 8px !important;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      max-width: 90%;
    }
    .hero-slide-btn {
      font-size: 11.5px !important;
      padding: 5px 13px !important;
      gap: 5px !important;
    }
    .hero-slide-btn svg {
      width: 12px !important;
      height: 12px !important;
    }
    .hero-arrow {
      width: 28px !important;
      height: 28px !important;
      background: rgba(255,255,255,0.85) !important;
    }
    .hero-arrow svg {
      width: 16px !important;
      height: 16px !important;
    }
  }
</style>
<div class="home-hero">
  <div class="wrap">
    <div class="hero-split {{ (!$banner || !$sliders->count()) ? 'hero-full' : '' }}">

      {{-- LEFT: Slider carousel --}}
      @if($sliders->count())
      <div class="hero-slider"
           x-data="{
             slide: 0,
             total: {{ $sliders->count() }},
             auto: null,
             startAuto() {
               this.auto = setInterval(() => { this.slide = (this.slide + 1) % this.total }, 5000);
             },
             goto(i) {
               this.slide = i;
               clearInterval(this.auto);
               this.startAuto();
             }
           }"
           x-init="startAuto()"
           @mouseenter="clearInterval(auto)"
           @mouseleave="startAuto()">

        <div class="hero-slider-track" :style="`transform:translateX(-${slide * 100}%)`">
          @foreach($sliders as $s)
            <div class="hero-slide">
              <a href="{{ $s->button_url ?: route('shop') }}" style="display:block;width:100%;height:100%;">
                <img src="{{ asset('storage/' . $s->image) }}" alt="{{ $s->title }}">
                @if($s->title || $s->button_text)
                <div class="hero-slide-overlay">
                  @if($s->title)<h2>{{ $s->title }}</h2>@endif
                  @if($s->subtitle)<p>{{ $s->subtitle }}</p>@endif
                  @if($s->button_text)
                    <span class="hero-slide-btn">
                      {{ $s->button_text }}
                      <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </span>
                  @endif
                </div>
                @endif
              </a>
            </div>
          @endforeach
        </div>

        @if($sliders->count() > 1)
          <button class="hero-arrow hero-arrow-l" @click="goto((slide - 1 + total) % total)" aria-label="Previous">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
          </button>
          <button class="hero-arrow hero-arrow-r" @click="goto((slide + 1) % total)" aria-label="Next">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>
          </button>
          <div class="hero-dots-inside">
            @foreach($sliders as $i => $s)
              <i :class="slide === {{ $i }} ? 'on' : ''" @click="goto({{ $i }})"></i>
            @endforeach
          </div>
        @endif
      </div>
      @endif

      {{-- RIGHT: Static banner (from Banners, position=hero) --}}
      @if($banner)
      <a class="hero-banner-right" href="{{ $banner->href ?: route('shop') }}">
        <img src="{{ asset('storage/' . $banner->image) }}" alt="{{ $banner->title }}">
        @if($banner->title || $banner->cta)
        <div class="hero-banner-overlay">
          @if($banner->title)<h2>{{ $banner->title }}</h2>@endif
          @if($banner->subtitle)<p>{{ $banner->subtitle }}</p>@endif
          @if($banner->cta)
            <span class="btn btn-honey">{{ $banner->cta }}</span>
          @endif
        </div>
        @endif
      </a>
      @endif

    </div>

  </div>
</div>
@endif

{{-- ============================================================
     1B. QUICK TRUST & VALUE HIGHLIGHTS STRIP
     ============================================================ --}}
<div class="dn-trust-bar">
  <div class="wrap">
    <div class="dn-trust-grid">
      <div class="dn-trust-cell">
        <span class="dn-trust-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>
        </span>
        <div>
          <b>100% Pure &amp; Fresh</b>
          <span>Handpicked authentic quality</span>
        </div>
      </div>
      <div class="dn-trust-cell">
        <span class="dn-trust-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13" rx="2"/><path d="M16 8h4l3 4v4h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
        </span>
        <div>
          <b>Fast Home Delivery</b>
          <span>Free over ৳{{ number_format((int) \App\Models\Setting::get('free_shipping_min', 1500)) }}</span>
        </div>
      </div>
      <div class="dn-trust-cell">
        <span class="dn-trust-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
        </span>
        <div>
          <b>Cash on Delivery</b>
          <span>Check &amp; pay at your doorstep</span>
        </div>
      </div>
      <div class="dn-trust-cell">
        <span class="dn-trust-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
        </span>
        <div>
          <b>Easy 7-Day Replacement</b>
          <span>100% satisfaction guarantee</span>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ============================================================
     2. FEATURED CATEGORIES (slider)
     ============================================================ --}}
@if(($showFeaturedCats ?? true) && !empty($categories))
<div class="rail">
  <div class="wrap">
    <x-center-title title="Featured Categories" />
    <div class="fcat-slider"
         x-data="{
           track: null,
           timer: null,
           init() {
             this.track = this.$refs.track;
             this.startAuto();
           },
           scrollBy(dir) {
             const gap = 12;
             const card = this.track.querySelector('.fcat');
             if (!card) return;
             const dist = (card.offsetWidth + gap);
             this.track.scrollBy({ left: dir * dist, behavior: 'smooth' });
           },
           startAuto() {
             this.timer = setInterval(() => {
               if ((this.track.scrollLeft + this.track.clientWidth) >= (this.track.scrollWidth - 4)) {
                 this.track.scrollTo({ left: 0, behavior: 'smooth' });
               } else {
                 this.scrollBy(1);
               }
             }, 3000);
           },
           stopAuto() { clearInterval(this.timer); },
           resetAuto() { this.stopAuto(); this.startAuto(); },
           get canLeft()  { return this.track && this.track.scrollLeft > 0 },
           get canRight() { return this.track && (this.track.scrollLeft + this.track.clientWidth) < (this.track.scrollWidth - 4) }
         }"
         @mouseenter="stopAuto()" @mouseleave="startAuto()"
         @touchstart.passive="stopAuto()" @touchend.passive="startAuto()"
         @scroll.passive="$el.scrollLeft"
    >
      <button type="button" class="fcat-arrow fcat-arrow-l" @click="scrollBy(-1); resetAuto()" x-show="canLeft" x-transition.opacity aria-label="Scroll left">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
      </button>
      <div class="fcat-track" :class="!(canLeft || canRight) ? 'is-centered' : ''" x-ref="track" @scroll.passive="$dispatch('scroll')">
        @foreach($categories as $c)
          <x-category-tile :category="$c" />
        @endforeach
      </div>
      <button type="button" class="fcat-arrow fcat-arrow-r" @click="scrollBy(1); resetAuto()" x-show="canRight" x-transition.opacity aria-label="Scroll right">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
      </button>
    </div>
  </div>
</div>
@endif

{{-- ============================================================
     3. TOP SELLING PRODUCTS
     ============================================================ --}}
@if(($showTopSelling ?? true) && !empty($topSelling))
<div class="rail">
  <div class="wrap">
    <x-center-title :title="$topSellingTitle ?? 'Top Selling Products'" />
    <div class="top-grid">
      @foreach($topSelling as $p)
        <x-top-card :product="$p" />
      @endforeach
    </div>
  </div>
</div>
@endif

{{-- ============================================================
     4. OUR BRANDS
     ============================================================ --}}
@if(($showBrands ?? true) && !empty($brands))
<div class="rail">
  <div class="wrap">
    <x-rail-head title="Our Brands" :viewAll="route('shop')" />
    <div class="brands-row">
      @foreach($brands as $b)
        <x-brand-card :name="$b" />
      @endforeach
    </div>
  </div>
</div>
@endif

{{-- ============================================================
     5. DYNAMIC CATEGORY RAILS (Configured from Admin Dashboard)
     ============================================================ --}}
@if(!empty($categoryRails))
  @foreach($categoryRails as $index => $rail)
    @if(!empty($rail['products']))
    <div class="rail">
      <div class="wrap">
        <x-rail-head :title="$rail['title']" :viewAll="$rail['viewAllUrl']" />
        <x-product-slider :products="$rail['products']" />
      </div>
    </div>
    @endif

    {{-- Insert Combo Deals strip after 2nd category rail (or 1st if only 1) --}}
    @if(($showCombos ?? true) && !empty($combos) && ($index === 1 || (count($categoryRails) === 1 && $index === 0)))
      <div class="rail">
        <div class="wrap">
          <div class="combo-band">
            <div class="combo-band-head">
              <span class="cb-ico">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/>
                </svg>
              </span>
              <h2>Exclusive Combo Deals</h2>
              <a class="view-all" href="{{ route('combos.index') }}">
                View All Combos
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M5 12h14M13 6l6 6-6 6"/>
                </svg>
              </a>
            </div>
            <div class="combo-strip">
              @foreach($combos as $c)
                <x-combo-card :combo="$c" />
              @endforeach
            </div>
          </div>
        </div>
      </div>
    @endif
  @endforeach
@endif

{{-- If combos weren't rendered yet (e.g. no category rails active), render here --}}
@if(($showCombos ?? true) && !empty($combos) && empty($categoryRails))
<div class="rail">
  <div class="wrap">
    <div class="combo-band">
      <div class="combo-band-head">
        <span class="cb-ico">
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/>
          </svg>
        </span>
        <h2>Exclusive Combo Deals</h2>
        <a class="view-all" href="{{ route('combos.index') }}">
          View All Combos
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14M13 6l6 6-6 6"/>
          </svg>
        </a>
      </div>
      <div class="combo-strip">
        @foreach($combos as $c)
          <x-combo-card :combo="$c" />
        @endforeach
      </div>
    </div>
  </div>
</div>
@endif

{{-- ============================================================
     6. FULL-WIDTH MIDDLE STRIP BANNER (from Banners: position=strip)
     ============================================================ --}}
@php
  $stripBanner = $stripBanner ?? \App\Models\Banner::where('is_active', true)->where('position', 'strip')->orderBy('sort')->first();
  $showMiddleBanner = isset($showMiddleBanner) ? (bool)$showMiddleBanner : (bool)\App\Models\Setting::get('homepage_middle_banner', true);
@endphp

@if($showMiddleBanner)
<div class="rail middle-banner-rail">
  <div class="wrap">
    @if($stripBanner)
      <a href="{{ $stripBanner->href ?: 'javascript:void(0)' }}"
         class="img-band {{ empty($stripBanner->href) ? 'img-band-static' : '' }}"
         style="@if(!empty($stripBanner->image)) background-image: url('{{ asset('storage/' . $stripBanner->image) }}'); background-size: cover; background-position: center; @endif">
        @if(!empty($stripBanner->image))
          <div class="img-band-overlay"></div>
        @endif
        <div class="img-band-content">
          @if(!empty($stripBanner->title))
            <h3>{{ $stripBanner->title }}</h3>
          @endif
          @if(!empty($stripBanner->subtitle))
            <p class="img-band-sub">{{ $stripBanner->subtitle }}</p>
          @endif
          @if(!empty($stripBanner->cta))
            <span class="btn btn-honey img-band-btn">{{ $stripBanner->cta }}</span>
          @endif
        </div>
      </a>
    @else
      <div class="img-band">
        <div class="img-band-content">
          <h3>Sourced with care, delivered with trust</h3>
          <p class="img-band-sub">100% Pure, Organic & Halal Groceries Delivered Direct to Your Door</p>
        </div>
      </div>
    @endif
  </div>
</div>
@endif

{{-- ============================================================
     7. ORGANIC CERTIFIED RAIL
     ============================================================ --}}
@if(($showCertified ?? true) && !empty($certified))
<div class="rail">
  <div class="wrap">
    <x-rail-head :title="$certifiedTitle ?? 'Organic Certified'" :viewAll="route('shop')" />
    <x-product-slider :products="$certified" />
  </div>
</div>
@endif

{{-- ============================================================
     8. JUST FOR YOU
     ============================================================ --}}
@if(($showJustForYou ?? true) && !empty($justForYou))
<div class="rail">
  <div class="wrap">
    <x-rail-head :title="$justForYouTitle ?? 'Just For You'" />
    <div class="grid-5">
      @foreach($justForYou as $p)
        <x-product-card :product="$p" :buyNow="false" />
      @endforeach
    </div>
    <div class="load-more">
      <button type="button">Load More</button>
    </div>
  </div>
</div>
@endif

{{-- ============================================================
     9. TESTIMONIALS
     ============================================================ --}}
@if(($showTestimonials ?? true) && $testimonials->count())
<div class="section">
  <div class="wrap">
    <x-center-title title="What Our Customers Say" />
    <div class="grid-4" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:18px;margin-top:8px;">
      @foreach($testimonials as $t)
        <div class="tcard">
          <div class="stars">
            @for($i = 0; $i < ($t->rating ?: 5); $i++)
              <svg viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
              </svg>
            @endfor
          </div>
          <p>"{{ $t->content }}"</p>
          <div class="tcard-author">
            @if($t->avatar)
              <img src="{{ asset('storage/' . $t->avatar) }}" alt="{{ $t->name }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;">
            @else
              <span class="t-avatar">{{ mb_substr($t->name, 0, 1) }}</span>
            @endif
            <span>
              <b>{{ $t->name }}</b>
              @if($t->designation)<span>{{ $t->designation }}</span>@endif
            </span>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>
@endif

@endsection
