@php

    use Illuminate\Support\Facades\Auth;

    $userId = Auth::guard('web')->id();

    $categoryOrder = [
        'Lock Down Jaw Vices',
        'Precision Modular Vices',
        '5 axis Machine Vices & Accessories',
        'Multigrip Machine Vices & Clamps',
        'Hi Grip Machine Vices',
        'Hydraulic Machine Vices',
        'Milling Machine Vices & Tables',
        'Precision Grinding Vices & Accessories',
        'Drill Press Vices',
        'Clamping & Accessories',
        'Bench Vices',
    ];

    $categoryOrderPlaceholders = implode(',', array_fill(0, count($categoryOrder), '?'));

    $categories = \App\Models\ProductCategory::where('is_active', 1)
        ->orderByRaw("FIELD(name, {$categoryOrderPlaceholders}) = 0", $categoryOrder)
        ->orderByRaw("FIELD(name, {$categoryOrderPlaceholders})", $categoryOrder)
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
                <div class="col-lg-2 col-sm-4 col-6 d-none d-lg-inline-block">
                    <div class="logo-area">
                        <a class="front" href="{{ route('home.index') }}"><img
                                src="{{ asset('assets/backend/img/nicon-logo.png') }}" alt="Header-logo"></a>
                    </div>
                </div>
                <div class="col-lg-10 col-md-12 custom-border px-lg-0">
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
                        <div class="col-xl-3 d-none d-xl-inline-block text-lg-end">
                            <div class="social_media">
                                <a href="{{ config('constants.social-links.facebook') }}">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                {{-- <a href="#">
                                    <i class="fab fa-linkedin-in"></i>
                                </a> --}}
                                <a href="{{ config('constants.social-links.youtube') }}">
                                    <i class="fab fa-youtube"></i>
                                </a>
                                <a href="{{ config('constants.social-links.instagram') }}">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-xl-8 col-lg-10 col-md-12">
                            <div class="main-menu d-none d-lg-block ps-xl-4 ps-lg-2">
                                <nav id="mobile-menu">
                                <ul class="menu-list ps-0">

                                    <!-- Home -->
                                    <li>
                                        <a href="{{ route('home.index') }}">
                                            Home
                                        </a>
                                    </li>

                                    <!-- Company -->
                                    <li>

                                        <a href="{{ route('about.index') }}">
                                            Company
                                        </a>

                                        <ul class="sub-menu">

                                            <li>
                                                <a href="{{ route('about.index') }}">
                                                    Overview
                                                </a>
                                            </li>

                                            <li>
                                                <a href="{{ route('careers.index') }}">
                                                    Careers
                                                </a>
                                            </li>

                                            <li>
                                                <a href="{{ route('gallery.index') }}">
                                                    Gallery
                                                </a>
                                            </li>

                                            <li>
                                                <a href="{{ route('videos.index') }}">
                                                    Videos
                                                </a>
                                            </li>

                                        </ul>

                                    </li>

                                    <!-- E-Catalog -->
                                    <li>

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

                                    </li>

                                    <!-- Products -->
                                    <li>

                                        <a href="{{ route('products.index') }}">
                                            Products
                                        </a>

                                        <ul class="sub-menu">

                                            @foreach ($categories as $category)
                                                <li>
                                                    <a
                                                        href="{{ route('products.index', ['category_uuid' => $category->slug]) }}">
                                                        {{ $category->name }}
                                                    </a>
                                                </li>
                                            @endforeach

                                        </ul>

                                    </li>

                                    <!-- News -->
                                    <li>

                                        <a href="{{ route('blogs.index') }}">
                                            News
                                        </a>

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

                                    </li>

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
                        <div class="col-6 d-lg-none d-md-inline-block">
                            <div class="logo-area">
                                <a class="front" href="{{ route('home.index') }}"><img
                                        src="{{ asset('assets/backend/img/nicon-logo.png') }}" alt="Header-logo"></a>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-2 col-6">
                            <div class="right-nav mb-0 d-flex align-items-center justify-content-end ms-5">
                                <div class="search-area me-4">

                                    <a class="search_input" href="javascript:void(0);" data-bs-toggle="offcanvas"
                                        data-bs-target="#offcanvasTop" aria-controls="offcanvasTop">

                                        <img src="{{ asset('assets/frontend/img/icon/search.svg') }}" alt="Search">

                                    </a>

                                </div>

                                <div class="cart__menu d-flex align-items-center">

                                    <!-- Cart -->
                                    <a class="shopping-cart me-3" href="javascript:void(0)">
                                        <i class="bi bi-bag"></i>
                                        <span class="badge">{{ $cartCount ?? 0 }}</span>
                                    </a>

                                    <!-- User Menu -->
                                    <div class="dropdown">

                                        <a href="javascript:void(0)" class="user-menu" data-bs-toggle="dropdown"
                                            aria-expanded="false">

                                            <i class="bi bi-person-circle"></i>

                                        </a>

                                        <ul class="dropdown-menu dropdown-menu-end">

                                            @auth

                                                {{-- <li>
                                                    <a class="dropdown-item" href="#">

                                                        <i class="bi bi-person me-2"></i>
                                                        My Profile

                                                    </a>
                                                </li> --}}

                                                {{-- <li>
                                                    <a class="dropdown-item" href="#">

                                                        <i class="bi bi-grid me-2"></i>
                                                        My Account

                                                    </a>
                                                </li> --}}

                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>

                                                <li>

                                                    <form action="{{ route('auth.logout') }}" method="POST">

                                                        @csrf
                                                        <input type="hidden" name="redirect_url"
                                                            value="{{ url()->current() }}">

                                                        <button type="submit" class="dropdown-item">

                                                            <i class="bi bi-box-arrow-right me-2"></i>
                                                            Logout

                                                        </button>

                                                    </form>

                                                </li>
                                            @else
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('auth.login.index', [
                                                            'redirect' => url()->current(),
                                                        ]) }}">

                                                        <i class="bi bi-box-arrow-in-right me-2"></i>
                                                        Login

                                                    </a>
                                                </li>

                                                <li>
                                                    <a class="dropdown-item" href="{{ route('auth.register.index') }}">

                                                        <i class="bi bi-person-plus me-2"></i>
                                                        Register

                                                    </a>
                                                </li>

                                            @endauth

                                        </ul>

                                    </div>

                                </div>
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
