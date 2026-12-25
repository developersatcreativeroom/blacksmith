@extends('frontend.layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/home-premium.css') }}?v=20261223f" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/about-premium.css') }}?v=20261218" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/products-premium.css') }}?v=20261223b" />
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
                @endphp
                <section id="{{ $productCategory->slug }}" class="bk-section bk-pr-line {{ $isEven ? 'bk-pr-line--alt' : '' }}">
                    <div class="container">
                        <div class="row g-5 {{ $isEven ? 'flex-lg-row-reverse' : '' }}">
                            <div class="col-lg-5" data-aos="{{ $isEven ? 'fade-left' : 'fade-right' }}" data-aos-duration="900">
                                <div class="bk-pr-line__aside">
                                    <div class="bk-ab-media">
                                        <img src="{{ \App\Helper::fileUrl($productCategory->image) }}" alt="{{ $productCategory->name }}" loading="lazy">
                                        <span class="bk-ab-media__icon"><i class="fal {{ $productIcons[$productCategory->slug] ?? 'fa-cogs' }}"></i></span>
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

        @if ($isSearch ? $products->isNotEmpty() : $productCategories->isNotEmpty())
            @include('frontend.partials.bk-product-quote')
        @endif

    </div>

    <!-- cta__area start -->
    @include('frontend.partials.cta')
    <!-- cta__area end -->
@endsection
