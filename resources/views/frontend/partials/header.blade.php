@php

    use Illuminate\Support\Facades\Auth;

    $userId = Auth::guard('web')->id();



    $categories = \App\Models\ProductCategory::where('is_active', 1)
        ->orderBy('id')
        ->with(['products' => fn ($query) => $query->active()->orderBy('id')])
        ->get();

    $blog_categories = \App\Models\BlogCategory::where('is_active', 1)->get();

    if (Auth::guard('web')->check()) {
        $cartCount = \App\Models\Cart::where('user_id', $userId)->sum('quantity');
    } else {
        $cartCount = collect(session('cart', []))->sum('quantity');
    }

@endphp

<!-- header-area start -->
<header class="theme-main-menu theme-menu-one white-bg">
    <div class="main-header-area">
        <div class="container header-custom-container">
            <div class="row align-items-center">
                <div class="col header-brand">
                    <div class="logo-area">
                        <a class="front" href="{{ route('home.index') }}"><img
                                src="{{ asset('assets/frontend/img/logo/blacksmith.svg') }}"
                                alt="Blacksmith Engineering and Fabrication Pty Ltd" width="220" height="40" style="height: auto;"></a>
                    </div>
                </div>
                <div class="col-auto header-navigation">
                    {{--
                    <div class="row align-items-center top__header__info pt-10 pb-10">
                        <div class="col-xl-9 col-lg-12">
                            <ul
                                class="ps-lg-5 list-none header-info d-flex align-items-center justify-content-xl-start justify-content-lg-end justify-content-center">
                                <li>
                                    <div class="header-info-box">
                                        <div class="icon">
                                            <img src="{{ asset('assets/frontend/img/icon/phone.png') }}" alt="Phone">
                                        </div>
                                        <div class="text-content">
                                            <a href="{{ config('constants.social-links.contact') }}">
                                                <span>Call</span>
                                                <h6>{{ config('constants.address.contact2') }}</h6>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                                <li class="d-none d-lg-inline-block">
                                    <div class="header-info-box">
                                        <div class="icon">
                                            <img src="{{ asset('assets/frontend/img/icon/location.png') }}"
                                                alt="Phone">
                                        </div>
                                        <div class="text-content">
                                            <a href="{{ config('constants.social-links.address') }}">
                                                <span>Address</span>
                                                <h6>{{ config('constants.address.add2') }}</h6>
                                            </a>
                                        </div>
                                    </div>
                                </li>

                                <li class="d-none d-lg-inline-block">
                                    <div class="header-info-box">
                                        <div class="icon">
                                            <img src="{{ asset('assets/frontend/img/icon/clock.png') }}" alt="clock">
                                        </div>
                                        <div class="text-content">
                                            <span>Time</span>
                                            <h6>{{ config('constants.address.office-time') }}</h6>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    --}}
                    <div class="d-flex align-items-center justify-content-end justify-content-lg-between header-navigation-row">
                        <div class="d-none d-lg-block">
                            <div class="main-menu">
                                <nav id="mobile-menu">
                                <ul class="menu-list ps-0">

                                    <!-- Home -->
                                    <li>
                                        <a href="{{ route('home.index') }}">
                                            Home
                                        </a>
                                    </li>

                                    <!-- About -->
                                    <li class="bk-no-dropdown">
                                        <a href="{{ route('about.index') }}">
                                            About
                                        </a>

                                        {{-- Company dropdown commented out
                                        <ul class="sub-menu">

                                            <li>
                                                <a href="{{ route('about.index') }}">
                                                    Overview
                                                </a>
                                            </li>

                                            <!--<li>-->
                                            <!--    <a href="{{ route('careers.index') }}">-->
                                            <!--        Careers-->
                                            <!--    </a>-->
                                            <!--</li>-->
                                        --}}

                                            {{-- <li>
                                                <a href="{{ route('gallery.index') }}">
                                                    Gallery
                                                </a>
                                            </li> --}}

                                            {{-- <li>
                                                <a href="{{ route('videos.index') }}">
                                                    Videos
                                                </a>
                                            </li> --}}

                                        {{-- </ul> --}}
                                    </li>

                                    <!-- Capabilities -->
                                    <li>

                                        <a href="{{ route('capabilities.index') }}">
                                            Capabilities
                                        </a>

                                        <ul class="sub-menu">

                                            @foreach (config('capabilities') as $menuCapability)
                                                <li>
                                                    <a href="{{ route('capabilities.index') }}#{{ $menuCapability['id'] }}">
                                                        {{ $menuCapability['nav'] }}
                                                    </a>
                                                </li>
                                            @endforeach

                                        </ul>

                                    </li>

                                    <!-- E-Catalog -->
                                    {{-- <li>

                                        <a href="#" data-bs-toggle="modal" data-bs-target="#catalogueModal">
                                            E-Catalogue
                                        </a>

                                        <ul class="sub-menu">

                                            <li>
                                                <a href="{{ route('catalogue-library.index') }}">
                                                    Download Catalogue
                                                </a>
                                            </li>

                                        </ul>

                                    </li> --}}

                                    <!-- Products -->
                                    <li>

                                        <a href="{{ route('products.index') }}">
                                            Products
                                        </a>

                                        <ul class="sub-menu bk-products-menu">

                                            @foreach ($categories as $category)
                                                <li>
                                                    <a
                                                        href="{{ route('products.index', ['category_uuid' => $category->slug]) }}">
                                                        {{ $category->name }}
                                                        @if ($category->products->isNotEmpty())
                                                            <i class="fal fa-angle-right sub-menu-arrow"></i>
                                                        @endif
                                                    </a>
                                                    @if ($category->products->isNotEmpty())
                                                        <ul class="sub-menu">
                                                            @foreach ($category->products as $menuProduct)
                                                                <li>
                                                                    <a href="{{ route('products.index', ['category_uuid' => $category->slug]) }}#{{ $menuProduct->slug }}">
                                                                        {{ $menuProduct->name }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @endif
                                                </li>
                                            @endforeach
                                            <li class="bk-menu-cta">
                                                <a href="{{ route('products.index') }}">
                                                    View All Products <i class="fal fa-long-arrow-right"></i>
                                                </a>
                                            </li>

                                        </ul>

                                    </li>

                                    <!-- News -->
                                    {{-- News menu commented out
                                    <li class="bk-no-dropdown">
                                        <a href="{{ route('blogs.index') }}">
                                            News
                                        </a>
                                    --}}

                                        {{-- News dropdown commented out
                                        <ul class="sub-menu">

                                            <li>
                                                <a href="{{ route('blogs.index') }}">
                                                    Blogs
                                                </a>
                                            </li>

                                            <li>
                                                <a href="{{ route('events.index') }}">
                                                    Trade Events
                                                </a>
                                            </li>

                                        </ul>
                                        --}}
                                    {{-- </li> --}}

                                    <!-- Contact -->
                                    <li>
                                        <a href="{{ route('enquiries.index') }}">
                                            Contact
                                        </a>
                                    </li>

                                </ul>
                                </nav>
                            </div>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="right-nav header-actions mb-0 d-flex align-items-center justify-content-end">
                                <div class="search-area">

                                    <a class="search_input" href="javascript:void(0);" data-bs-toggle="offcanvas"
                                        data-bs-target="#offcanvasTop" aria-controls="offcanvasTop">

                                        <img src="{{ asset('assets/frontend/img/icon/search.svg') }}" alt="Search">

                                    </a>

                                </div>

                                {{-- Header social icons commented out
                                <div class="social_media header-social d-flex align-items-center">
                                    @if (config('constants.social-links.facebook'))
                                    <a href="{{ config('constants.social-links.facebook') }}" aria-label="Facebook">
                                        <i class="fab fa-facebook-f" aria-hidden="true"></i>
                                    </a>
                                    @endif
                                    @if (config('constants.social-links.youtube'))
                                    <a href="{{ config('constants.social-links.youtube') }}" aria-label="YouTube">
                                        <i class="fab fa-youtube" aria-hidden="true"></i>
                                    </a>
                                    @endif
                                    @if (config('constants.social-links.instagram'))
                                    <a href="{{ config('constants.social-links.instagram') }}" aria-label="Instagram">
                                        <i class="fab fa-instagram" aria-hidden="true"></i>
                                    </a>
                                    @endif
                                </div>
                                --}}
                                <div class="hamburger-menu">
                                    <a class="round-menu" href="javascript:void(0);">
                                        <i class="far fa-bars"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /.theme-main-menu -->
</header>
<!-- header-area end -->
