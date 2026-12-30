@extends('frontend.layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/home-premium.css') }}?v=20261230a" />
@endpush

@section('content')
    @php
        $img = fn ($path) => asset('assets/frontend/img/' . $path);
        $phoneDisplay = config('constants.address.contact2');
        $phoneLink = config('constants.social-links.contact');
        $email = config('constants.address.email');
        $whatsapp = 'https://wa.me/' . preg_replace('/\D/', '', $phoneDisplay) . '?text=' . rawurlencode('Hello Blacksmith, I would like a quote for fabrication work.');

        $heroSlides = [
            [
                'image' => 'footer/footer-bg-1a.jpg',
                'eyebrow' => 'Engineering-Led Metal Fabrication',
                'title' => 'Engineered Beyond <span>Expectations.</span>',
                'text' => 'Engineering design, structural analysis, advanced manufacturing and practical fabrication expertise, brought together under one roof.',
            ],
            [
                'image' => 'service/service-bg-1b.jpg',
                'eyebrow' => 'From Concept to Completion',
                'title' => 'One Partner. <span>One</span> Integrated Process.',
                'text' => 'From initial concept and engineering design through to fabrication, inspection and final delivery.',
            ],
            [
                'image' => 'video/video-bg-2b.jpg',
                'eyebrow' => 'Carbon Steel · Stainless Steel · Aluminium',
                'title' => 'Designed to <span>Perform.</span> Built to Last.',
                'text' => 'CNC laser cutting, press brake bending, welding and complete fabrication delivered with quality in every weld.',
            ],
        ];

        $trust = [
            ['icon' => 'fa-drafting-compass', 'title' => 'Engineering-Led', 'text' => '3D modelling & FEA'],
            ['icon' => 'fa-cogs', 'title' => 'In-house Fabrication', 'text' => 'Cut, formed & welded in-house'],
            ['icon' => 'fa-clipboard-check', 'title' => 'Quality Assured', 'text' => 'Inspected before dispatch'],
            ['icon' => 'fa-headset', 'title' => 'Expert Support', 'text' => 'Talk to real engineers'],
        ];

        $features = [
            ['icon' => 'fa-drafting-compass', 'title' => 'Engineering Design', 'text' => '3D modelling, structural analysis and engineering simulation.'],
            ['icon' => 'fa-cogs', 'title' => 'Integrated Manufacturing', 'text' => 'Laser cutting, forming, welding and fabrication in-house.'],
            ['icon' => 'fa-industry', 'title' => 'Serving All Industries', 'text' => 'Mining, oil and gas, transport, agriculture and construction.'],
            ['icon' => 'fa-hard-hat', 'title' => 'Skilled Workforce', 'text' => 'Experienced engineers and fabricators who build with care.'],
        ];

        $industries = [
            ['icon' => 'fa-mountain', 'name' => 'Mining and Resources', 'text' => 'Heavy-duty fabricated equipment', 'image' => 'industries/mining.jpg'],
            ['icon' => 'fa-oil-can', 'name' => 'Oil and Gas', 'text' => 'Skids, frames and structural assemblies', 'image' => 'industries/oil-gas.jpg'],
            ['icon' => 'fa-truck-moving', 'name' => 'Transport and Heavy Equipment', 'text' => 'Engineered transport frames', 'image' => 'industries/transport.jpg'],
            ['icon' => 'fa-tractor', 'name' => 'Agriculture', 'text' => 'Durable fabricated components', 'image' => 'industries/agriculture.jpg'],
            ['icon' => 'fa-industry', 'name' => 'Manufacturing and Industrial Processing', 'text' => 'Custom equipment and assemblies', 'image' => 'industries/manufacturing.jpg'],
            ['icon' => 'fa-hard-hat', 'name' => 'Construction and Infrastructure', 'text' => 'Structural fabrication and access systems', 'image' => 'industries/construction.jpg'],
        ];

        $values = [
            ['icon' => 'fa-drafting-compass', 'title' => 'Engineering First', 'text' => 'Great manufacturing begins with great engineering. Every project starts with careful design.'],
            ['icon' => 'fa-handshake', 'title' => 'Single Point of Responsibility', 'text' => 'Engineering, fabrication and project execution together under one roof.'],
            ['icon' => 'fa-shield-check', 'title' => 'Quality Without Compromise', 'text' => 'Quality is built into every stage, from material selection to final verification.'],
            ['icon' => 'fa-clipboard-list-check', 'title' => 'Technical Compliance', 'text' => 'Work delivered to applicable standards, project specifications and acceptance criteria.'],
        ];

        $steps = [
            ['icon' => 'fa-search', 'title' => 'Share Your Requirement', 'text' => 'Send drawings, a sample part or simply tell us what you need.'],
            ['icon' => 'fa-comment-alt-lines', 'title' => 'Request a Quote', 'text' => 'Send the form or call us. Our team replies with pricing.'],
            ['icon' => 'fa-clipboard-check', 'title' => 'Engineer & Fabricate', 'text' => 'We agree specifications, then design, fabricate and inspect.'],
            ['icon' => 'fa-truck', 'title' => 'Delivered to You', 'text' => 'Inspected, protected, carefully packed and delivered on time.'],
        ];

        $faqs = [
            ['q' => 'What about companies outside India?', 'a' => 'We serve customers globally and welcome enquiries from international companies. Our team supports export orders and assists you throughout the process.'],
            ['q' => 'How do you collect payment for an order?', 'a' => 'We accept payments through secure, mutually agreed methods such as bank transfers and other approved payment options.'],
            ['q' => 'Can I change the billing and delivery address?', 'a' => 'Yes. Address changes can be requested before the order is processed or dispatched. Please contact our team as soon as possible or email us at <a href="mailto:' . e($email) . '">' . e($email) . '</a>.'],
            ['q' => 'Can you manufacture a part from a drawing or an existing sample?', 'a' => 'Yes. We work from your drawings, or use reverse engineering and 3D scanning to create accurate 3D CAD models and manufacturing drawings from an existing component.'],
        ];

        $testimonials = [
            ['Michael Carter', 'Production Manager', 'The fabricated frames were built exactly to our drawings. Welding quality and finish exceeded our expectations.'],
            ['Daniel Brooks', 'Project Engineer', 'Their engineering team reviewed our design before fabrication and suggested practical improvements. A genuinely engineering-led partner.'],
            ['Steven Mitchell', 'Maintenance Manager', 'They reverse engineered an obsolete component from a sample part and delivered drawings and a replacement that fitted first time.'],
            ['Robert Hughes', 'Plant Manager', 'Laser-cut and bent parts arrived accurate and consistent across the whole batch. Assembly on site was straightforward.'],
            ['James Wilson', 'Operations Supervisor', 'One supplier for design, cutting, bending and welding made our project far simpler to manage.'],
            ['Richard Evans', 'Mechanical Engineer', 'Clear communication, sound engineering and on-time delivery. Inspection reports were provided with the job.'],
            ['Anthony Foster', 'Site Manager', 'The custom storage racks are solid, well finished and built to suit our space. Highly recommended.'],
            ['Kevin Anderson', 'Workshop Owner', 'Quality workmanship at a fair price. Our workshop equipment was fabricated to a very high standard.'],
            ['Christopher Lewis', 'Design Engineer', 'Their 3D modelling and structural analysis gave us confidence in the design before a single part was cut.'],
            ['Andrew Parker', 'Factory Manager', 'Every fabricated assembly we have ordered has performed exactly as specified. Durable construction and outstanding engineering.'],
        ];
        $marquee = ['Engineering Design', 'Reverse Engineering & 3D Scanning', 'Metal Fabrication', 'CNC Laser Cutting', 'CNC Press Brake Bending', 'Welding & NDT', 'Quality Assurance', 'Custom Equipment'];
        $initials = fn ($name) => collect(explode(' ', $name))->map(fn ($part) => mb_substr($part, 0, 1))->implode('');
    @endphp

    <div class="bk-home">

        <!-- Hero -->
        <section class="bk-hero">
            <div class="swiper bk-hero__slider">
                <div class="swiper-wrapper">
                    @foreach ($heroSlides as $slide)
                        <div class="swiper-slide">
                            <div class="bk-hero__slide">
                                <div class="bk-hero__bg" style="background-image: url('{{ $img($slide['image']) }}');"></div>
                                <div class="bk-hero__overlay"></div>
                                <div class="container">
                                    <div class="bk-hero__content">
                                        <span class="bk-eyebrow bk-eyebrow--light">{{ $slide['eyebrow'] }}</span>
                                        @if ($loop->first)
                                            <h1 class="bk-hero__title">{!! $slide['title'] !!}</h1>
                                        @else
                                            <h2 class="bk-hero__title">{!! $slide['title'] !!}</h2>
                                        @endif
                                        <p class="bk-hero__text">{{ $slide['text'] }}</p>
                                        <div class="bk-hero__actions">
                                            <a href="#quote" class="bk-btn bk-btn--primary bk-btn--lg">
                                                Get a Free Quote <i class="bi bi-arrow-right"></i>
                                            </a>
                                            <a href="{{ route('products.index') }}" class="bk-btn bk-btn--ghost bk-btn--lg">
                                                Explore Products
                                            </a>
                                        </div>
                                        {{-- Hero rating strip commented out
                                        <div class="bk-hero__proof">
                                            <span class="bk-avatars">
                                                <span>MC</span><span>DB</span><span>SM</span><span>+</span>
                                            </span>
                                            <span>
                                                <span class="bk-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></span>
                                                <small>Rated <strong>5.0</strong> by engineers &amp; project managers</small>
                                            </span>
                                        </div>
                                        --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="bk-hero__controls container">
                    {{-- Hero slide numbers commented out
                    <div class="bk-hero__pagination"></div>
                    --}}
                    <div class="bk-hero__arrows">
                        <button type="button" class="bk-hero__prev" aria-label="Previous slide"><i class="bi bi-arrow-left"></i></button>
                        <button type="button" class="bk-hero__next" aria-label="Next slide"><i class="bi bi-arrow-right"></i></button>
                    </div>
                </div>
            </div>

            <!-- Hero visual -->
            <div class="bk-hero__visual-wrap">
                <div class="container">
                    <div class="bk-hero__visual">
                        <div class="bk-hero__photo">
                            <img src="{{ $img('case/case-3a.jpg') }}" alt="Blacksmith metal fabrication">
                        </div>
                        <div class="bk-hero__photo bk-hero__photo--sm">
                            <img src="{{ $img('service/service-6b.jpg') }}" alt="Blacksmith welding and fabrication">
                        </div>
                        <div class="bk-hero__chip bk-hero__chip--1">
                            <span class="bk-hero__chip-icon"><i class="fal fa-ruler-combined"></i></span>
                            <span><strong>Engineered Design</strong><small>3D modelling &amp; FEA</small></span>
                        </div>
                        <div class="bk-hero__chip bk-hero__chip--2">
                            <span class="bk-hero__chip-icon"><i class="fal fa-shield-check"></i></span>
                            <span><strong>Built to Last</strong><small>Inspected &amp; tested</small></span>
                        </div>
                        <svg class="bk-hero__ring" viewBox="0 0 200 200" aria-hidden="true">
                            <defs><path id="bkRing" d="M100,100 m-78,0 a78,78 0 1,1 156,0 a78,78 0 1,1 -156,0"></path></defs>
                            <text><textPath href="#bkRing" textLength="482" lengthAdjust="spacing">ENGINEERING · FABRICATION · BLACKSMITH ·</textPath></text>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Hero stats bar commented out
            <div class="bk-hero__stats">
                <div class="container">
                    <div class="bk-stats">
                        <div class="bk-stats__item">
                            <strong><span class="bk-count" data-count="7">0</span></strong>
                            <small>Core Capabilities</small>
                        </div>
                        <div class="bk-stats__item">
                            <strong><span class="bk-count" data-count="3">0</span></strong>
                            <small>Core Metals</small>
                        </div>
                        <div class="bk-stats__item">
                            <strong>CNC</strong>
                            <small>Laser Cutting &amp; Bending</small>
                        </div>
                        <div class="bk-stats__item">
                            <strong>5.0<em>★</em></strong>
                            <small>Customer Rating</small>
                        </div>
                    </div>
                </div>
            </div>
            --}}
        </section>

        <!-- Trust bar -->
        {{-- Trust bar commented out to shorten the home page
        <section class="bk-trust">
            <div class="container">
                <div class="bk-trust__grid">
                    @foreach ($trust as $item)
                        <div class="bk-trust__item" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                            <span class="bk-icon-tile"><i class="fal {{ $item['icon'] }}"></i></span>
                            <span>
                                <strong>{{ $item['title'] }}</strong>
                                <small>{{ $item['text'] }}</small>
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        --}}

        <!-- About -->
        <section class="bk-section bk-about">
            <span class="bk-watermark" aria-hidden="true">FORGED</span>
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6" data-aos="fade-right" data-aos-duration="900">
                        <div class="bk-collage">
                            <div class="bk-collage__main">
                                <img src="{{ $img('chose/chose-img-2b.jpg') }}" alt="Blacksmith engineering and fabrication" loading="lazy">
                            </div>
                            <div class="bk-collage__sub">
                                <img src="{{ $img('about/about-img-5d.jpg') }}" alt="Blacksmith fabrication process" loading="lazy">
                            </div>
                            <div class="bk-collage__badge">
                                <strong><span class="bk-count" data-count="7">0</span></strong>
                                <small>Engineering &amp;<br>Fabrication Capabilities</small>
                            </div>
                            <div class="bk-collage__chip">
                                {{-- <img src="{{ $img('about/australian-made-owned.svg') }}" alt="Australian Made and Owned" width="130" height="121"> --}}
                                <img src="{{ $img('about/australian-made.png') }}" alt="Australian Made" width="554" height="554">
                            </div>
                            <span class="bk-collage__dots" aria-hidden="true"></span>
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-left" data-aos-duration="900">
                        <span class="bk-eyebrow">About Blacksmith</span>
                        <h2 class="bk-heading">Great manufacturing begins with <span>great engineering.</span></h2>
                        <p class="bk-lead">
                            We are an engineering-led metal fabrication and industrial solutions company, bringing together
                            engineering design, structural analysis, advanced manufacturing and practical fabrication expertise.
                        </p>
                        <div class="bk-features">
                            @foreach ($features as $feature)
                                <div class="bk-feature">
                                    <span class="bk-icon-tile"><i class="fal {{ $feature['icon'] }}"></i></span>
                                    <div>
                                        <h3>{{ $feature['title'] }}</h3>
                                        <p>{{ $feature['text'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="bk-btn-row">
                            <a href="{{ route('about.index') }}" class="bk-btn bk-btn--dark">
                                Discover Our Story <i class="bi bi-arrow-right"></i>
                            </a>
                            <a href="{{ $phoneLink }}" class="bk-call">
                                <span class="bk-call__icon"><i class="fal fa-phone-alt"></i></span>
                                <span><small>Call our experts</small><strong>{{ $phoneDisplay }}</strong></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Marquee -->
        {{-- Marquee commented out to shorten the home page
        <div class="bk-marquee" aria-hidden="true">
            <div class="bk-marquee__track">
                @for ($i = 0; $i < 2; $i++)
                    @foreach ($marquee as $item)
                        <span>{{ $item }}</span><i class="fas fa-star-christmas"></i>
                    @endforeach
                @endfor
            </div>
        </div>
        --}}

        <!-- Categories -->
        @if ($categories->isNotEmpty())
            <section class="bk-section bk-section--dark bk-categories">
                <div class="container">
                    <div class="bk-section__head">
                        <div>
                            <span class="bk-eyebrow bk-eyebrow--light">Our Categories</span>
                            <h2 class="bk-heading bk-heading--light">Engineered solutions for <span>every application</span></h2>
                        </div>
                        <a href="{{ route('products.index') }}" class="bk-btn bk-btn--outline-light">
                            View All Products <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                    <div class="row g-4">
                        @foreach ($categories as $category)
                            <div class="col-lg-4 col-sm-6" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                                <a href="{{ route('products.index', ['category_uuid' => $category->slug]) }}" class="bk-cat">
                                    <span class="bk-cat__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="bk-cat__thumb">
                                        <span class="bk-cat__placeholder"><i class="fal fa-cogs"></i></span>
                                        {{-- @if ($category->image)
                                            <img src="{{ \App\Helper::fileUrl($category->image) }}" alt="{{ $category->name }}" loading="lazy"
                                                onerror="this.remove()">
                                        @endif --}}
                                        {{-- Same first photo as the Products page gallery --}}
                                        @php $catPrefix = array_key_first(config('product_galleries.' . $category->slug, [])); @endphp
                                        @if ($catPrefix)
                                            <img src="{{ $img('products/gallery/' . $catPrefix . '-1.jpg') }}" alt="{{ $category->name }}" loading="lazy" onerror="this.remove()">
                                        @elseif ($category->image)
                                            <img src="{{ \App\Helper::fileUrl($category->image) }}" alt="{{ $category->name }}" loading="lazy" onerror="this.remove()">
                                        @endif
                                    </span>
                                    <span class="bk-cat__body">
                                        <span>
                                            <span class="bk-cat__name">{{ $category->name }}</span>
                                            <span class="bk-cat__meta">View range</span>
                                        </span>
                                        <span class="bk-cat__link"><i class="bi bi-arrow-up-right"></i></span>
                                    </span>
                                </a>
                            </div>
                        @endforeach
                    </div>

                    <div class="bk-help">
                        <span class="bk-help__icon"><i class="fal fa-user-hard-hat"></i></span>
                        <p><strong>Need a custom solution?</strong> Share your requirement and our engineers will recommend the right approach.</p>
                        {{-- <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="bk-btn bk-btn--whatsapp">
                            <i class="bi bi-whatsapp"></i> Ask on WhatsApp
                        </a> --}}
                        <a href="#quote" class="bk-btn bk-btn--primary">Get a Quote <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </section>
        @endif

        <!-- Featured Products -->
        {{-- Featured Products commented out to shorten the home page
        @if ($products->isNotEmpty())
            <section class="bk-section bk-products">
                <div class="container">
                    <div class="bk-section__head">
                        <div>
                            <span class="bk-eyebrow">Our Products</span>
                            <h2 class="bk-heading">Fabricated products <span>built to perform</span></h2>
                        </div>
                        <div class="bk-arrows">
                            <button type="button" class="bk-products__prev" aria-label="Previous products"><i class="bi bi-arrow-left"></i></button>
                            <button type="button" class="bk-products__next" aria-label="Next products"><i class="bi bi-arrow-right"></i></button>
                        </div>
                    </div>

                    <div class="swiper bk-products__slider">
                        <div class="swiper-wrapper">
                            @foreach ($products as $product)
                                @php
                                    $productUrl = $product->category
                                        ? route('products.index', ['category_uuid' => $product->category->slug]) . '#' . $product->slug
                                        : route('products.index');
                                @endphp
                                <div class="swiper-slide">
                                    <div class="bk-product">
                                        <a href="{{ $productUrl }}" class="bk-product__thumb">
                                            <span class="bk-cat__placeholder"><i class="fal fa-cogs"></i></span>
                                            @if ($product->image)
                                                <img src="{{ \App\Helper::fileUrl($product->image) }}" alt="{{ $product->name }}" loading="lazy" onerror="this.remove()">
                                            @endif
                                            @if ($product->sku)
                                                <span class="bk-product__sku">{{ $product->sku }}</span>
                                            @endif
                                        </a>
                                        <div class="bk-product__body">
                                            @if ($product->category)
                                                <span class="bk-product__cat">{{ $product->category->name }}</span>
                                            @endif
                                            <a href="{{ $productUrl }}" class="bk-product__name">{{ $product->name }}</a>
                                            <div class="bk-product__actions">
                                                <a href="{{ $productUrl }}" class="bk-product__link">View Product</a>
                                                <a href="#quote" class="bk-product__quote" data-product="{{ $product->name }}{{ $product->sku ? ' (' . $product->sku . ')' : '' }}">
                                                    Get Quote <i class="bi bi-arrow-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif
        --}}

        <!-- Industries -->
        <section class="bk-section bk-industries">
            <div class="container">
                <div class="bk-section__head">
                    <div>
                        <span class="bk-eyebrow">Industries We Serve</span>
                        <h2 class="bk-heading">Solutions for demanding <span>industries</span></h2>
                    </div>
                    <p class="bk-section__aside">Every industry presents different engineering challenges. Our solutions are practical, technically sound and fit for purpose.</p>
                </div>
                <div class="bk-industries__grid">
                    @foreach ($industries as $industry)
                        <a href="{{ route('products.index') }}" class="bk-industry" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                            <img src="{{ $img($industry['image']) }}" alt="{{ $industry['name'] }}" loading="lazy">
                            <span class="bk-industry__shade"></span>
                            <span class="bk-industry__icon"><i class="fal {{ $industry['icon'] }}"></i></span>
                            <span class="bk-industry__body">
                                <strong>{{ $industry['name'] }}</strong>
                                <small>{{ $industry['text'] }}</small>
                            </span>
                            <span class="bk-industry__arrow"><i class="bi bi-arrow-up-right"></i></span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Statement band -->
        {{-- Statement band (part 1) commented out to shorten the home page
        <section class="bk-statement" style="background-image: url('{{ $img('chose/chose-video-bg-1.jpg') }}');">
            <div class="container">
                <div class="bk-statement__inner" data-aos="zoom-in" data-aos-duration="900">
                    <span class="bk-eyebrow bk-eyebrow--light bk-eyebrow--center">The Blacksmith Promise</span>
                    <h2>Engineered beyond expectations. <span>Built</span> to last.</h2>
                    <p>Every product undergoes appropriate quality checks against defined client requirements and acceptance criteria before dispatch.</p>
        --}}
                    {{-- <a class="popup-video bk-play" href="https://www.youtube.com/watch?v=9qUZ_94T0z0" aria-label="Play company video">
                        <span class="bk-play__btn"><i class="fas fa-play"></i></span>
                        <span class="bk-play__label">Watch how we build</span>
                    </a> --}}
        {{-- Statement band (part 2) commented out to shorten the home page
                    <a href="{{ route('capabilities.index') }}" class="bk-btn bk-btn--primary bk-btn--lg">Explore Our Capabilities <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </section>
        --}}

        <!-- Values -->
        {{-- Values commented out to shorten the home page
        <section class="bk-section bk-values">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-5" data-aos="fade-right" data-aos-duration="900">
                        <div class="bk-values__media">
                            <img src="{{ $img('case/case-5b.jpg') }}" alt="Skilled Blacksmith fabricator" loading="lazy">
                            <div class="bk-values__quote">
                                <i class="fas fa-quote-right"></i>
                                <p>Quality is never an accident. It is the result of intelligent effort.</p>
                                <span>The Blacksmith way</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <span class="bk-eyebrow">Why Choose Us</span>
                        <h2 class="bk-heading">What's behind our <span>values</span></h2>
                        <div class="row g-4 mt-1">
                            @foreach ($values as $value)
                                <div class="col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                                    <div class="bk-value">
                                        <div class="bk-value__top">
                                            <span class="bk-icon-tile"><i class="fal {{ $value['icon'] }}"></i></span>
                                            <span class="bk-value__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                        </div>
                                        <h3>{{ $value['title'] }}</h3>
                                        <p>{{ $value['text'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
        --}}

        <!-- Process -->
        <section class="bk-section bk-section--dark bk-process">
            <div class="bk-process__bg" style="background-image: url('{{ $img('case/project-15d.jpg') }}');"></div>
            <div class="container">
                <div class="text-center bk-section__center">
                    <span class="bk-eyebrow bk-eyebrow--light bk-eyebrow--center">How It Works</span>
                    <h2 class="bk-heading bk-heading--light mx-auto">From enquiry to delivery in <span>4 simple steps</span></h2>
                </div>
                <div class="bk-steps">
                    @foreach ($steps as $step)
                        <div class="bk-step" data-aos="fade-up" data-aos-delay="{{ $loop->index * 120 }}">
                            <span class="bk-step__num">0{{ $loop->iteration }}</span>
                            <span class="bk-step__icon"><i class="fal {{ $step['icon'] }}"></i></span>
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['text'] }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="text-center mt-5 pt-2">
                    <a href="#quote" class="bk-btn bk-btn--primary bk-btn--lg">Start With a Free Quote <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </section>

        <!-- Testimonials -->
        {{-- Testimonials commented out (no customer reviews for now)
        <section class="bk-section bk-testimonials">
            <div class="container">
                <div class="bk-section__head">
                    <div>
                        <span class="bk-eyebrow">Testimonials</span>
                        <h2 class="bk-heading">What our customers say about <span>Blacksmith</span></h2>
                    </div>
                    <div class="bk-rating">
                        <strong>5.0</strong>
                        <span>
                            <span class="bk-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></span>
                            <small>Based on {{ count($testimonials) }} customer reviews</small>
                        </span>
                    </div>
                </div>

                <div class="swiper bk-testimonials__slider">
                    <div class="swiper-wrapper">
                        @foreach ($testimonials as [$name, $role, $quote])
                            <div class="swiper-slide">
                                <figure class="bk-quote">
                                    <div class="bk-quote__top">
                                        <span class="bk-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></span>
                                        <i class="fas fa-quote-right bk-quote__mark"></i>
                                    </div>
                                    <blockquote>{{ $quote }}</blockquote>
                                    <figcaption>
                                        <span class="bk-quote__avatar">{{ $initials($name) }}</span>
                                        <span>
                                            <strong>{{ $name }} <i class="fas fa-badge-check" title="Verified customer"></i></strong>
                                            <small>{{ $role }}</small>
                                        </span>
                                    </figcaption>
                                </figure>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="bk-arrows bk-arrows--center">
                    <button type="button" class="bk-testimonials__prev" aria-label="Previous testimonial"><i class="bi bi-arrow-left"></i></button>
                    <button type="button" class="bk-testimonials__next" aria-label="Next testimonial"><i class="bi bi-arrow-right"></i></button>
                </div>
            </div>
        </section>
        --}}

        <!-- Quote form -->
        <section class="bk-section bk-quote-sec" id="quote">
            <div class="container">
                <div class="bk-quote-box">
                    <div class="row g-0">
                        <div class="col-lg-5">
                            <div class="bk-quote-box__info" style="--bk-bg: url('{{ $img('case/case-3a.jpg') }}');">
                                <span class="bk-eyebrow bk-eyebrow--light">Free Quote</span>
                                <h2 class="bk-heading bk-heading--light">Get the right solution at the <span>right price.</span></h2>
                                <p>Tell us what you need. Our team will get back to you with pricing and expert recommendations.</p>
                                <ul class="bk-checks">
                                    <li><i class="bi bi-check2"></i> Free, no-obligation quotation</li>
                                    <li><i class="bi bi-check2"></i> Engineering advice on design &amp; materials</li>
                                    <li><i class="bi bi-check2"></i> One-off &amp; production orders welcome</li>
                                    <li><i class="bi bi-check2"></i> Your details stay private</li>
                                </ul>
                                <div class="bk-quote-box__contact">
                                    <a href="{{ $phoneLink }}"><span><i class="fal fa-phone-alt"></i></span> {{ $phoneDisplay }}</a>
                                    <a href="mailto:{{ $email }}"><span><i class="fal fa-envelope"></i></span> {{ $email }}</a>
                                    {{-- <a href="{{ $whatsapp }}" target="_blank" rel="noopener"><span><i class="bi bi-whatsapp"></i></span> Chat on WhatsApp</a> --}}
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <form class="bk-form" id="bkQuoteForm" action="{{ route('enquiries.submit') }}" method="POST" novalidate>
                                @csrf
                                <div class="bk-form__head">
                                    <div>
                                        <h3 class="bk-form__title">Request your quote</h3>
                                        <p class="bk-form__sub">Takes less than a minute</p>
                                    </div>
                                    {{-- <span class="bk-form__badge"><i class="bi bi-clock-history"></i> Reply within 1 business day</span> --}}
                                </div>
                                @include('frontend.partials.bk-quote-promise')
                                <div class="row g-3">
<div class="col-md-6">
                                        <label class="bk-field">
                                            <span>Full Name *</span>
                                            <input type="text" name="name" placeholder="Enter Full Name" required maxlength="255">
                                        </label>
                                    </div>
<div class="col-md-6">
                                        <label class="bk-field">
                                            <span>Email Address *</span>
                                            <input type="email" name="email" placeholder="Enter Email Address" required maxlength="255">
                                        </label>
                                    </div>
<div class="col-md-6">
                                        <label class="bk-field">
                                            <span>Phone Number *</span>
                                            <input type="tel" name="phone" placeholder="Enter Phone Number" required maxlength="10" pattern="\d{10}" inputmode="numeric">
                                        </label>
                                    </div>
<div class="col-md-6">
                                        <label class="bk-field">
                                            <span>Company Name</span>
                                            <input type="text" name="company_name" placeholder="Enter Company Name" maxlength="255">
                                        </label>
                                    </div>
<div class="col-12">
                                        <label class="bk-field">
                                            <span>Product / Requirement *</span>
                                            <input type="text" name="subject" id="bkQuoteSubject" placeholder="e.g. Custom storage rack, laser-cut parts" required maxlength="255">
                                        </label>
                                    </div>
                                    <div class="col-12">
                                        <label class="bk-field">
                                            <span>Message *</span>
                                            <textarea name="message" rows="4" placeholder="Quantity, material, drawings, delivery location..." required></textarea>
                                        </label>
                                    </div>
                                    @include('frontend.partials.captcha')
                                </div>
                                <div class="bk-form__alert" role="alert" hidden></div>
                                <button type="submit" class="bk-btn bk-btn--primary bk-btn--lg bk-btn--block">
                                    <span class="bk-form__label">Send My Quote Request</span> <i class="bi bi-arrow-right"></i>
                                </button>
                                <p class="bk-form__note"><i class="bi bi-shield-lock"></i> We never share your information. No spam, ever.</p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ -->
        {{-- FAQ commented out to shorten the home page
        <section class="bk-section bk-faq">
            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-5">
                        <span class="bk-eyebrow">FAQ</span>
                        <h2 class="bk-heading">Frequently asked <span>questions</span></h2>
                        <p class="bk-lead">Everything you need to know about ordering, payments and delivery.</p>
                        <div class="bk-faq__media">
                            <img src="{{ $img('service/service-8c.jpg') }}" alt="Blacksmith support team" loading="lazy">
                            <div class="bk-contact-card">
                                <span class="bk-contact-card__icon"><i class="fal fa-headset"></i></span>
                                <div>
                                    <small>Still have questions?</small>
                                    <a href="{{ $phoneLink }}">{{ $phoneDisplay }}</a>
                                    <a href="mailto:{{ $email }}" class="bk-contact-card__mail">{{ $email }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="accordion bk-accordion" id="bkFaq">
                            @foreach ($faqs as $faq)
                                <div class="accordion-item">
                                    <h3 class="accordion-header" id="bkFaqHead{{ $loop->index }}">
                                        <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#bkFaqBody{{ $loop->index }}"
                                            aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="bkFaqBody{{ $loop->index }}">
                                            <span class="bk-accordion__num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                            {{ $faq['q'] }}
                                        </button>
                                    </h3>
                                    <div id="bkFaqBody{{ $loop->index }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                                        aria-labelledby="bkFaqHead{{ $loop->index }}" data-bs-parent="#bkFaq">
                                        <div class="accordion-body">{!! $faq['a'] !!}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="bk-faq__cta">
                            <span>Didn't find what you need?</span>
                            <a href="#quote" class="bk-btn bk-btn--primary">Ask Our Team <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        --}}

        <!-- Blogs -->
        {{-- Blogs commented out to shorten the home page
        @if ($blogs->isNotEmpty())
            <section class="bk-section bk-blogs">
                <div class="container">
                    <div class="bk-section__head">
                        <div>
                            <span class="bk-eyebrow">Latest News</span>
                            <h2 class="bk-heading">Our recent <span>articles</span></h2>
                        </div>
                        <a href="{{ route('blogs.index') }}" class="bk-btn bk-btn--dark">
                            View All Articles <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="row g-4">
                        @foreach ($blogs as $blog)
                            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                                <a href="{{ route('blogs.details', ['uuid' => $blog->uuid]) }}" class="bk-post">
                                    <span class="bk-post__thumb">
                                        <img src="{{ \App\Helper::fileUrl($blog->image) }}" alt="{{ $blog->title }}" loading="lazy">
                                        <span class="bk-post__date">
                                            <strong>{{ \Carbon\Carbon::parse($blog->post_date)->format('d') }}</strong>
                                            {{ \Carbon\Carbon::parse($blog->post_date)->format('M Y') }}
                                        </span>
                                    </span>
                                    <span class="bk-post__body">
                                        @if ($blog->category)
                                            <span class="bk-post__cat">{{ $blog->category->name }}</span>
                                        @endif
                                        <span class="bk-post__title">{{ $blog->title }}</span>
                                        <span class="bk-post__link">Read Article <i class="bi bi-arrow-right"></i></span>
                                    </span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
        --}}

        <!-- Floating CTAs -->
        <div class="bk-float">
            {{-- <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="bk-float__wa" aria-label="Chat on WhatsApp">
                <i class="bi bi-whatsapp"></i>
            </a> --}}
            <a href="#quote" class="bk-float__quote">
                <i class="bi bi-lightning-charge-fill"></i> Get a Quote
            </a>
        </div>

        <!-- Mobile sticky bar -->
        <div class="bk-mbar">
            <a href="{{ $phoneLink }}"><i class="bi bi-telephone"></i> Call</a>
            {{-- <a href="{{ $whatsapp }}" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i> WhatsApp</a> --}}
            <a href="#quote" class="bk-mbar__primary"><i class="bi bi-lightning-charge-fill"></i> Get Quote</a>
        </div>

    </div>

    <!-- cta__area start -->
    @include('frontend.partials.cta')
    <!-- cta__area end -->
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new Swiper('.bk-hero__slider', {
                loop: true,
                speed: 1000,
                effect: 'fade',
                fadeEffect: { crossFade: true },
                autoplay: { delay: 6000, disableOnInteraction: false },
                // Hero slide numbers commented out
                // pagination: {
                //     el: '.bk-hero__pagination',
                //     clickable: true,
                //     renderBullet: function (index, className) {
                //         return '<button type="button" class="' + className + '"><span>0' + (index + 1) + '</span></button>';
                //     }
                // },
                navigation: { nextEl: '.bk-hero__next', prevEl: '.bk-hero__prev' }
            });

            new Swiper('.bk-products__slider', {
                slidesPerView: 1.15,
                spaceBetween: 20,
                speed: 700,
                autoplay: { delay: 4000, disableOnInteraction: false, pauseOnMouseEnter: true },
                navigation: { nextEl: '.bk-products__next', prevEl: '.bk-products__prev' },
                breakpoints: {
                    576: { slidesPerView: 2, spaceBetween: 24 },
                    992: { slidesPerView: 3, spaceBetween: 28 },
                    1200: { slidesPerView: 4, spaceBetween: 28 }
                }
            });

            new Swiper('.bk-testimonials__slider', {
                slidesPerView: 1,
                spaceBetween: 24,
                loop: true,
                speed: 700,
                autoplay: { delay: 5000, disableOnInteraction: false, pauseOnMouseEnter: true },
                navigation: { nextEl: '.bk-testimonials__next', prevEl: '.bk-testimonials__prev' },
                breakpoints: {
                    768: { slidesPerView: 2 },
                    1200: { slidesPerView: 3 }
                }
            });

            // Animated counters
            var counters = document.querySelectorAll('.bk-count');
            var runCounter = function (el) {
                var target = parseInt(el.dataset.count, 10);
                var start = target > 1000 ? target - 60 : 0;
                var startTime = null;
                var step = function (time) {
                    if (!startTime) startTime = time;
                    var progress = Math.min((time - startTime) / 1600, 1);
                    el.textContent = Math.round(start + (target - start) * (1 - Math.pow(1 - progress, 3)));
                    if (progress < 1) requestAnimationFrame(step);
                };
                requestAnimationFrame(step);
            };
            if ('IntersectionObserver' in window) {
                var counterObserver = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            runCounter(entry.target);
                            counterObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.5 });
                counters.forEach(function (el) { counterObserver.observe(el); });
            } else {
                counters.forEach(function (el) { el.textContent = el.dataset.count; });
            }

            // Smooth scroll to quote form and prefill product
            var subject = document.getElementById('bkQuoteSubject');
            document.querySelectorAll('a[href="#quote"]').forEach(function (link) {
                link.addEventListener('click', function (event) {
                    event.preventDefault();
                    if (link.dataset.product && subject) subject.value = 'Quote for ' + link.dataset.product;
                    document.getElementById('quote').scrollIntoView({ behavior: 'smooth', block: 'start' });
                    setTimeout(function () {
                        var target = subject && subject.value ? subject.form.querySelector('[name="name"]') : subject;
                        if (target) target.focus({ preventScroll: true });
                    }, 700);
                });
            });

            // Floating CTAs appear after the hero
            var floatEls = document.querySelectorAll('.bk-float, .bk-mbar');
            var hero = document.querySelector('.bk-hero');
            var quoteSec = document.getElementById('quote');
            var toggleFloat = function () {
                var pastHero = hero.getBoundingClientRect().bottom < 0;
                var qRect = quoteSec.getBoundingClientRect();
                var atQuote = qRect.top < window.innerHeight && qRect.bottom > 0;
                floatEls.forEach(function (el) { el.classList.toggle('is-visible', pastHero && !atQuote); });
            };
            window.addEventListener('scroll', toggleFloat, { passive: true });
            toggleFloat();

            // AJAX quote form
            var form = document.getElementById('bkQuoteForm');
            var alertBox = form.querySelector('.bk-form__alert');
            var submitBtn = form.querySelector('button[type="submit"]');
            var label = form.querySelector('.bk-form__label');
            var showAlert = function (type, message) {
                alertBox.hidden = false;
                alertBox.className = 'bk-form__alert bk-form__alert--' + type;
                alertBox.textContent = message;
            };
            form.phone.addEventListener('input', function () {
                this.value = this.value.replace(/\D/g, '').slice(0, 10);
            });
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                if (!form.checkValidity()) {
                    form.classList.add('was-validated');
                    showAlert('error', 'Please fill in all required fields correctly.');
                    return;
                }
                if (window.grecaptcha && !grecaptcha.getResponse()) {
                    showAlert('error', 'Please verify that you are not a robot.');
                    return;
                }
                submitBtn.disabled = true;
                label.textContent = 'Sending...';
                fetch(form.action, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    body: new FormData(form)
                })
                    .then(function (response) {
                        return response.json().then(function (data) { return { ok: response.ok, data: data }; });
                    })
                    .then(function (result) {
                        if (result.ok) {
                            form.reset();
                            form.classList.remove('was-validated');
                            showAlert('success', 'Thank you! Your quote request has been sent. Our team will contact you shortly.');
                        } else {
                            var errors = result.data.errors ? Object.values(result.data.errors).flat().join(' ') : result.data.message;
                            showAlert('error', errors || 'Something went wrong. Please try again.');
                        }
                    })
                    .catch(function () {
                        showAlert('error', 'Network error. Please try again or call us directly.');
                    })
                    .finally(function () {
                        submitBtn.disabled = false;
                        label.textContent = 'Send My Quote Request';
                        if (window.grecaptcha) grecaptcha.reset();
                    });
            });
        });
    </script>
@endpush
