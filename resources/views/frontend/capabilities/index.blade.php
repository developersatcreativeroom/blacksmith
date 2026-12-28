@extends('frontend.layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/home-premium.css') }}?v=20261223f" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/about-premium.css') }}?v=20261218" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/products-premium.css') }}?v=20261223b" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/capabilities-premium.css') }}?v=20261228c" />
@endpush

@push('scripts')
    <script src="{{ asset('assets/frontend/js/capabilities.js') }}?v=20261228"></script>
@endpush

@section('content')
    <!-- Page Title Area Start -->
    <section class="page-title-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-wrapper text-center">
                        <h1 class="page-title">Capabilities</h1>

                        <ul class="breadcrumb justify-content-center">
                            <li><a href="{{ route('home.index') }}">Home</a></li>
                            <li class="active" aria-current="page">Capabilities</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--page-title-area end-->

    @php
        $img = fn ($path) => asset('assets/frontend/img/' . $path);
        $capabilities = config('capabilities');
    @endphp

    <div class="bk-home bk-aboutpg bk-prodpg bk-cappg">

        <!-- Capability navigation -->
        <section class="bk-section bk-cap-nav">
            <div class="container">
                <div class="bk-cap-nav__grid">
                    @foreach ($capabilities as $capability)
                        <a href="#{{ $capability['id'] }}" class="bk-cap-nav__item" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
                            <span class="bk-cap-nav__icon"><i class="fal {{ $capability['icon'] }}"></i></span>
                            <span class="bk-cap-nav__num">{{ sprintf('%02d', $loop->iteration) }}</span>
                            <span class="bk-cap-nav__title">{{ $capability['nav'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        @foreach ($capabilities as $capability)
            @php $isEven = $loop->iteration % 2 === 0; @endphp

            <section id="{{ $capability['id'] }}" class="bk-section bk-cap {{ $isEven ? 'bk-cap--alt' : '' }}">
                <div class="container">
                    <div class="row g-5 {{ $isEven ? 'flex-lg-row-reverse' : '' }}">
                        <div class="col-lg-5" data-aos="{{ $isEven ? 'fade-left' : 'fade-right' }}" data-aos-duration="900">
                            <div class="bk-pr-line__aside">
                                <div class="bk-ab-media bk-gallery swiper" role="region" aria-label="{{ $capability['nav'] }} photos">
                                    <div class="swiper-wrapper">
                                        @foreach ($capability['gallery'] as $path => $description)
                                            <div class="swiper-slide">
                                                <img src="{{ $img($path) }}" alt="{{ $description }}" width="750" height="494" loading="lazy">
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="bk-gallery__controls" hidden>
                                        <button type="button" data-prev aria-label="Previous photo"><i class="bi bi-chevron-left"></i></button>
                                        <button type="button" data-toggle aria-label="Pause slideshow"><i class="bi bi-pause-fill"></i></button>
                                        <button type="button" data-next aria-label="Next photo"><i class="bi bi-chevron-right"></i></button>
                                    </div>
                                </div>
                                <div class="bk-pr-cta">
                                    <a href="#quote" class="bk-btn bk-btn--primary" data-product="{{ $capability['nav'] }}">
                                        Request a Quote <i class="bi bi-arrow-right"></i>
                                    </a>
                                    <a href="{{ config('constants.social-links.contact') }}" class="bk-pr-cta__call">
                                        <i class="fal fa-phone-alt"></i> {{ config('constants.address.contact2') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7" data-aos="{{ $isEven ? 'fade-right' : 'fade-left' }}" data-aos-duration="900">
                            <span class="bk-ab-num">{{ sprintf('%02d', $loop->iteration) }}</span>
                            <h2 class="bk-cap__title">{{ $capability['title'] }}</h2>
                            @if (!empty($capability['subtitle']))
                                <p class="bk-cap__subtitle">{{ $capability['subtitle'] }}</p>
                            @endif

                            {{-- <p class="bk-cap__summary">{{ $capability['summary'] }}</p> --}}

                            {{-- First half of the original paragraphs --}}
                            <div class="bk-pr-content bk-cap__text">
                                @foreach (array_slice($capability['paragraphs'], 0, (int) ceil(count($capability['paragraphs']) / 2)) as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>

                            @if (!empty($capability['points']))
                                <ul class="bk-cap__points">
                                    @foreach ($capability['points'] as $point)
                                        <li><i class="fal fa-check-circle"></i> <span>{{ $point }}</span></li>
                                    @endforeach
                                </ul>
                            @endif

                            {{-- Long content commented out to shorten the page
                            @if (!empty($capability['bullets']))
                                <ul class="bk-cap__bullets">
                                    @foreach ($capability['bullets'] as $bullet)
                                        <li><i class="fal fa-check-circle"></i> <span>{{ $bullet }}</span></li>
                                    @endforeach
                                </ul>
                            @endif

                            <div class="bk-pr-content">
                                @foreach ($capability['paragraphs'] as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>
                            --}}

                            @if (!empty($capability['ndt']))
                                <div class="bk-cap-ndt">
                                    <h3 class="bk-cap-ndt__title"><i class="fal fa-search"></i> {{ $capability['ndt']['title'] }}</h3>
                                    <p class="bk-cap-ndt__intro">{{ $capability['ndt']['intro'] }}</p>
                                    <div class="bk-cap-ndt__grid">
                                        @foreach ($capability['ndt']['methods'] as $method)
                                            <div class="bk-cap-ndt__item">
                                                <span class="bk-cap-ndt__code">{{ $method['code'] }}</span>
                                                <h4>{{ $method['name'] }}:</h4>
                                                <p>{{ $method['text'] }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                    {{-- NDT paragraphs commented out to shorten the page
                                    <div class="bk-pr-content">
                                        @foreach ($capability['ndt']['paragraphs'] as $paragraph)
                                            <p>{{ $paragraph }}</p>
                                        @endforeach
                                    </div>
                                    --}}
                                </div>
                            @endif

                            {{-- Tagline commented out to shorten the page

                            @if (!empty($capability['tagline']))
                                <div class="bk-pr-content">
                                    <blockquote>
                                        @foreach ((array) $capability['tagline'] as $line)
                                            <p>{{ $line }}</p>
                                        @endforeach
                                    </blockquote>
                                </div>
                            @endif
                            --}}
                        </div>
                    </div>

                    @if (!empty($capability['advantage']))
                        <div class="bk-cap-advantage">
                            <h3>{{ $capability['advantage']['title'] }}</h3>
                            <strong>{{ $capability['advantage']['emphasis'] }}</strong>
                            <p>{{ $capability['advantage']['text'] }}</p>
                        </div>
                    @endif

                    {{-- Extra pillar photos commented out to keep one photo per section
                    @if (!empty($capability['pillars']))
                        <div class="bk-cap-pillars">
                            @foreach ($capability['pillars'] as $pillar)
                                <div class="bk-cap-pillar" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                                    <span class="bk-cap-pillar__img" style="background-image: url('{{ $img($pillar['image']) }}');"></span>
                                    <span class="bk-cap-pillar__icon"><i class="fal {{ $pillar['icon'] }}"></i></span>
                                    <h3 class="bk-cap-pillar__title">{{ $pillar['name'] }}</h3>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    --}}
                </div>
            </section>
        @endforeach

        @include('frontend.partials.bk-product-quote')

    </div>

    <!-- cta__area start -->
    @include('frontend.partials.cta')
    <!-- cta__area end -->
@endsection
