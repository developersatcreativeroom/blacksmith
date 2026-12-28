@extends('frontend.layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/home-premium.css') }}?v=20261223f" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/about-premium.css') }}?v=20261218" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/products-premium.css') }}?v=20261228gallery" />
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
                        <h1 class="page-title bk-pd-pagetitle">{{ $category->name ?? 'Products' }}</h1>

                        <ul class="breadcrumb justify-content-center">
                            <li><a href="{{ route('home.index') }}">Home</a></li>
                            @if (!empty($category))
                                <li><a href="{{ route('products.index') }}">Products</a></li>
                                <li class="active" aria-current="page">{{ $category->name }}</li>
                            @else
                                <li class="active" aria-current="page">Products</li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--page-title-area end-->

    @php
        $phoneDisplay = config('constants.address.contact2');
        $phoneLink = config('constants.social-links.contact');
        $productIcons = config('constants.PRODUCT_ICONS', []);
        $productCategories = $productCategories ?? collect();
        $isSearch = !empty($search);
        $splitTitle = function ($name) {
            $words = preg_split('/\s+/', trim($name));
            $highlightCount = (int) ceil(count($words) / 2);

            return [
                implode(' ', array_slice($words, 0, count($words) - $highlightCount)),
                implode(' ', array_slice($words, -$highlightCount)),
            ];
        };
    @endphp

    <div class="bk-home bk-aboutpg bk-prodpg">

        @if ($isSearch)
            <!-- Search results -->
            <section class="bk-section bk-pr-grid-sec">
                <div class="container">
                    <div class="text-center mb-5">
                        <span class="bk-eyebrow bk-eyebrow--center">Search Results</span>
                        <h2 class="bk-heading mx-auto">Results for <span>"{{ $search }}"</span></h2>
                    </div>
                    <div class="bk-pr-grid">
                        @foreach ($products as $item)
                            @include('frontend.partials.bk-product-card', ['item' => $item, 'showCategory' => true, 'hideImage' => true])
                        @endforeach
                    </div>
                    @if ($products->hasPages())
                        <div class="page-navigation mt-5">
                            {{ $products->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </section>
        @elseif ($productCategories->isEmpty())
            <section class="bk-section bk-pr-empty">
                <div class="container text-center">
                    <span class="bk-icon-tile"><i class="fal fa-box-open"></i></span>
                    <h4>No Products Found</h4>
                    <a href="{{ route('products.index') }}" class="bk-btn bk-btn--primary mt-3">View All Products <i class="bi bi-arrow-right"></i></a>
                </div>
            </section>
        @else
            @if (empty($category) && $productCategories->count() > 1)
                <!-- Category navigation -->
                <section class="bk-section bk-pr-range">
                    <div class="container">
                        <div class="text-center">
                            <span class="bk-eyebrow bk-eyebrow--center">Product Range</span>
                        </div>
                        <div class="bk-pr-range__grid">
                            @foreach ($productCategories as $productCategory)
                                <a href="#{{ $productCategory->slug }}" class="bk-pr-tile bk-pr-tile--noimg" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                                    {{-- Tile photo commented out to keep photos to a minimum
                                    <span class="bk-pr-tile__img" style="background-image: url('{{ \App\Helper::fileUrl($productCategory->image) }}');"></span>
                                    --}}
                                    <span class="bk-pr-tile__body">
                                        <span class="bk-pr-tile__num">{{ sprintf('%02d', $loop->iteration) }}</span>
                                        <span class="bk-pr-tile__icon"><i class="fal {{ $productIcons[$productCategory->slug] ?? 'fa-cogs' }}"></i></span>
                                        <span class="bk-pr-tile__title">{{ $productCategory->name }}</span>
                                        {{-- Product count hidden on category cards
                                        <span class="bk-pr-tile__more">{{ $productCategory->products->count() }} {{ Str::plural('Product', $productCategory->products->count()) }} <i class="fal fa-arrow-down"></i></span>
                                        --}}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            <!-- Categories with their products -->
            @foreach ($productCategories as $productCategory)
                @php
                    $isEven = $loop->iteration % 2 === 0;
                    [$titleStart, $titleEnd] = $splitTitle($productCategory->name);
                    $categoryUrl = route('products.index', ['category_uuid' => $productCategory->slug]);
                    $gallery = config('product_galleries.' . $productCategory->slug, []);
                @endphp
                <section id="{{ $productCategory->slug }}" class="bk-section bk-pr-line {{ $isEven ? 'bk-pr-line--alt' : '' }}">
                    <div class="container">
                        <div class="row g-5 {{ $isEven ? 'flex-lg-row-reverse' : '' }}">
                            <div class="col-lg-5" data-aos="{{ $isEven ? 'fade-left' : 'fade-right' }}" data-aos-duration="900">
                                <div class="bk-pr-line__aside">
                                    <div class="bk-ab-media bk-gallery swiper" role="region" aria-label="{{ $productCategory->name }} photos">
                                        <div class="swiper-wrapper">
                                            @forelse ($gallery as $prefix => $captions)
                                                @foreach ($captions as $index => $caption)
                                                    <div class="swiper-slide">
                                                        <img src="{{ asset('assets/frontend/img/products/gallery/' . $prefix . '-' . ($index + 1) . '.jpg') }}" alt="{{ $caption }}" width="752" height="496" loading="lazy">
                                                    </div>
                                                @endforeach
                                            @empty
                                                <div class="swiper-slide"><img src="{{ \App\Helper::fileUrl($productCategory->image) }}" alt="{{ $productCategory->name }}" loading="lazy"></div>
                                            @endforelse
                                        </div>
                                        @if ($gallery)
                                            <div class="bk-gallery__controls" hidden>
                                                <button type="button" data-prev aria-label="Previous photo"><i class="bi bi-chevron-left"></i></button>
                                                <button type="button" data-toggle aria-label="Pause slideshow"><i class="bi bi-pause-fill"></i></button>
                                                <button type="button" data-next aria-label="Next photo"><i class="bi bi-chevron-right"></i></button>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="bk-pr-cta">
                                        <a href="#{{ $productCategory->slug }}-products" class="bk-btn bk-btn--primary">
                                            {{-- View {{ $productCategory->products->count() }} {{ Str::plural('Product', $productCategory->products->count()) }} --}}
                                            View Products <i class="bi bi-arrow-down"></i>
                                        </a>
                                        <a href="{{ $phoneLink }}" class="bk-pr-cta__call">
                                            <i class="fal fa-phone-alt"></i> {{ $phoneDisplay }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-7" data-aos="{{ $isEven ? 'fade-right' : 'fade-left' }}" data-aos-duration="900">
                                @if (empty($category))
                                    <span class="bk-ab-num">{{ sprintf('%02d', $loop->iteration) }}</span>
                                @endif
                                <h2 class="bk-heading">
                                    @if (empty($category))
                                        <a href="{{ $categoryUrl }}">{{ $titleStart }} <span>{{ $titleEnd }}</span></a>
                                    @else
                                        {{ $titleStart }} <span>{{ $titleEnd }}</span>
                                    @endif
                                </h2>
                                @php
                                    // Show only the first two paragraphs of the description
                                    preg_match_all('#<p\b[^>]*>.*?</p>#s', preg_replace('#<blockquote\b.*?</blockquote>#s', '', (string) $productCategory->description), $descParas);
                                    $shortDescription = $descParas[0] ? implode('', array_slice($descParas[0], 0, 2)) : $productCategory->description;
                                @endphp
                                <div class="bk-pr-content">
                                    {{-- {!! $productCategory->description !!} --}}
                                    {!! $shortDescription !!}
                                </div>
                            </div>
                        </div>

                        <div id="{{ $productCategory->slug }}-products" class="bk-pr-products">
                            <div class="bk-pr-products__head">
                                <span class="bk-eyebrow">Products in this range</span>
                                <h3>{{ $productCategory->name }}</h3>
                            </div>
                            <div class="bk-pr-grid">
                                @foreach ($productCategory->products as $item)
                                    <div data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 80 }}">
                                        @include('frontend.partials.bk-product-card', ['item' => $item, 'hideImage' => true])
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </section>
            @endforeach
        @endif

        @if (!$isSearch && empty($category))
            <section id="custom-engineering-fabrication-solutions" class="bk-section bk-custom-solutions">
                <div class="container">
                    <span class="bk-eyebrow">Bespoke products and customised manufacturing</span>
                    <h2 class="bk-heading">Custom Engineering &amp; <span>Fabrication Solutions</span></h2>
                    <p class="bk-custom-solutions__lead">Your Requirements. Our Engineering. Your Custom Solution.</p>
                    <div class="bk-custom-solutions__copy bk-pr-content">
                        <p>At Blacksmith Engineering, we specialise in developing and manufacturing custom-engineered products and fabrication solutions tailored to individual client requirements. We understand that not every application can be addressed with standard products or off-the-shelf solutions. That's why we offer the flexibility to design, modify and manufacture products around your specific needs.</p>
                        <p>Whether you have an initial concept, a hand-drawn sketch, an existing product requiring modifications or a standard design that needs to be adapted for a particular application, our team can turn your requirements into a practical, engineered solution.</p>
                        <p>Our approach begins with understanding your application and developing a design that meets its functional and technical requirements. Using advanced 3D CAD modelling and engineering simulation capabilities, we can develop detailed engineering models and drawings, assess structural performance under defined loading conditions and refine designs before manufacturing begins.</p>
                        <p>From completely new product development and bespoke equipment design to modifications of existing products and components, we bring engineering and manufacturing together under one roof.</p>
                        <p>With in-house fabrication capabilities encompassing CNC laser cutting, precision press brake bending, welding, sheet metal and structural fabrication, we can take your project from initial concept through engineering development and manufacturing to final inspection and delivery.</p>
                    </div>
                    <p class="bk-custom-solutions__closing">No standard solution? No problem. We engineer it, customise it and manufacture it to meet your requirements.</p>
                </div>
            </section>
        @endif

        @if ($isSearch ? $products->isNotEmpty() : $productCategories->isNotEmpty())
            @include('frontend.partials.bk-product-quote')
        @endif

    </div>

    <!-- cta__area start -->
    @include('frontend.partials.cta')
    <!-- cta__area end -->
@endsection
