@extends('frontend.layouts.app')
@section('content')
    

    <!-- theme__main__banner start -->
    <div class="swiper hero__slider__three">
        <div class="swiper-wrapper">

            <!-- Slide 1 -->
            <div class="swiper-slide">
                <section class="main__slider__section2 pt-80 pb-205 pt-md-200 pb-md-105"
                    data-background="{{ asset('assets/frontend/img/hero/hero-main-1a.jpg') }}">

                    <div class="circular__box">
                        <img class="circular__text" src="{{ asset('assets/frontend/img/hero/circular-text.png') }}"
                            alt="Circular Text">

                        <img class="circular__img" src="{{ asset('assets/frontend/img/hero/steel-parts.png') }}" alt="Icon">
                    </div>

                    <div class="blur__box"></div>

                    <div class="container">
                        <div class="row align-items-center justify-content-center">
                            <div class="col-lg-10">
                                <div class="theme__content text-center mt-185">
                                    <h2 class="main__title mb-60">
                                        Finest Range of Precision Vices in India
                                    </h2>

                                    <a href="{{ route('products.index') }}" class="ht_btn ht_btn2">
                                        <span>
                                            Explore Now
                                            <i class="explore-arrow" aria-hidden="true"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                   
                    <img class="shapes shapes__1" src="{{ asset('assets/frontend/img/shape/hero-half-circle-1c.svg') }}"
                        alt="Shape One">
                </section>
            </div>

            <!-- Slide 2 -->
            <div class="swiper-slide">
                <section class="main__slider__section2 pt-80 pb-205 pt-md-200 pb-md-105"
                    data-background="{{ asset('assets/frontend/img/hero/hero-main-2a.jpg') }}">

                    <div class="circular__box">
                        <img class="circular__text" src="{{ asset('assets/frontend/img/hero/circular-text.png') }}"
                            alt="Circular Text">

                        <img class="circular__img" src="{{ asset('assets/frontend/img/hero/steel-parts.png') }}" alt="Icon">
                    </div>

                    <div class="blur__box"></div>

                    <div class="container">
                        <div class="row align-items-center justify-content-center">
                            <div class="col-lg-10">
                                <div class="theme__content text-center mt-185">
                                    <h2 class="main__title mb-60">
                                        Finest Range of Precision Vices in India
                                    </h2>

                                    <a href="{{ route('products.index') }}" class="ht_btn ht_btn2">
                                        <span>
                                            Explore Now
                                            <i class="explore-arrow" aria-hidden="true"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                   

                    <img class="shapes shapes__1" src="{{ asset('assets/frontend/img/shape/hero-half-circle-1c.svg') }}"
                        alt="Shape One">
                </section>
            </div>

            <!-- Slide 3 -->
            <div class="swiper-slide">
                <section class="main__slider__section2 pt-80 pb-205 pt-md-200 pb-md-105"
                    data-background="{{ asset('assets/frontend/img/hero/hero-main-3a.jpg') }}">

                    <div class="circular__box">
                        <img class="circular__text" src="{{ asset('assets/frontend/img/hero/circular-text.png') }}"
                            alt="Circular Text">

                        <img class="circular__img" src="{{ asset('assets/frontend/img/hero/steel-parts.png') }}"
                            alt="Icon">
                    </div>

                    <div class="blur__box"></div>

                    <div class="container">
                        <div class="row align-items-center justify-content-center">
                            <div class="col-lg-10">
                                <div class="theme__content text-center mt-185">
                                    <h2 class="main__title mb-60">
                                        Finest Range of Precision Vices in India
                                    </h2>

                                    <a href="{{ route('products.index') }}" class="ht_btn ht_btn2">
                                        <span>
                                            Explore Now
                                            <i class="explore-arrow" aria-hidden="true"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                   

                  

                    <img class="shapes shapes__1" src="{{ asset('assets/frontend/img/shape/hero-half-circle-1c.svg') }}"
                        alt="Shape One">
                </section>
            </div>
           
          

        </div>

        <!-- Swiper Scrollbar -->
        <div class="swiper-scrollbar"></div>

        <!-- Swiper Pagination -->
        <div class="swiper-pagination"></div>

        <!-- Swiper Navigation -->
        <div class="swiper-button-prev">
            <i class="bi bi-chevron-left"></i>
        </div>

        <div class="swiper-button-next">
            <i class="bi bi-chevron-right"></i>
        </div>
    </div>
    <!-- theme__main__banner end -->


    <!-- about__area start -->
    <section class="about__area">
        <div class="grey-bg about__section__wrapper pt-180 pb-70 pt-lg-120 pb-lg-30">
            <div data-text="About" class="big-style-text">About</div>
            <img class="about__shape__1" src="{{ asset('assets/frontend/img/shape/about-line-2a.svg') }}"
                alt="About Shape">
            <img class="about__shape__2" src="{{ asset('assets/frontend/img/shape/about-line-3a.svg') }}"
                alt="About Shape">
            <div class="container">
                <div class="row align-items-center mb-20">
                    <div class="col-lg-9 pe-lg-0">
                        <div class="section__title text-lg-start text-center mb-30">
                            <h4 class="sub__title__one mb-0">About us</h4>
                            <div class="snake-line mb-15">
                                <img src="{{ asset('assets/frontend/img/shape/snake.png') }}" alt="line">
                            </div>
                            <h2 class="section__title__one">Blacksmith are specialized workholding solutions engineered specifically to meet the high-rigidity and high-clamping-force demands of modern CNC milling and machining operations.</h2>
                        </div>
                    </div>
                    <div class="col-lg-3 d-flex justify-content-center justify-content-lg-end">
                        <div class="about__circular__box mb-30">
                            <img src="{{ asset('assets/frontend/img/about/circular-text.png') }}" alt="Circular Text">
                            <span>A+</span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="single__box mb-30">
                            <div class="icon mb-35">
                                <img class="front-icon" src="{{ asset('assets/frontend/img/icon/icon-1a.png') }}"
                                    alt="Icon">
                                <img class="back-icon" src="{{ asset('assets/frontend/img/icon/icon-1w.jpg') }}"
                                    alt="Icon">
                            </div>
                            <h3 class="single__box__title"><a href="#">WORKHOLDING SOLUTIONS</a></h3>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="single__box mb-30">
                            <div class="icon mb-35">
                                <img class="front-icon" src="{{ asset('assets/frontend/img/icon/icon-2a.png') }}"
                                    alt="Icon">
                                <img class="back-icon" src="{{ asset('assets/frontend/img/icon/icon-2w.jpg') }}"
                                    alt="Icon">
                            </div>
                            <h3 class="single__box__title"><a href="#">CNC EQUIPPED UNIT</a></h3>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="single__box mb-30">
                            <div class="icon mb-35">
                                <img class="front-icon" src="{{ asset('assets/frontend/img/icon/icon-3a.png') }}"
                                    alt="Icon">
                                <img class="back-icon" src="{{ asset('assets/frontend/img/icon/icon-3w.jpg') }}"
                                    alt="Icon">
                            </div>
                            <h3 class="single__box__title"><a href="#">SERVING ALL INDUSTRIES</a></h3>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="single__box mb-30">
                            <div class="icon mb-35">
                                <img class="front-icon" src="{{ asset('assets/frontend/img/icon/icon-4a.png') }}"
                                    alt="Icon">
                                <img class="back-icon" src="{{ asset('assets/frontend/img/icon/icon-4w.jpg') }}"
                                    alt="Icon">
                            </div>
                            <h3 class="single__box__title"><a href="#">SKILLED WORKFORCE</a></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about__area end -->

    <!-- services__area start -->
    <section class="services__area pt-180 pb-45 pt-lg-60 pb-lg-40">

        <div class="big-style-text">Products</div>

        <div class="container">

            <!-- Section Title -->
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="section__title text-center mb-50">

                        <h4 class="sub__title__one mb-0">
                            Our Categories
                        </h4>

                        <div class="snake-line mb-15">
                            <img src="{{ asset('assets/frontend/img/shape/snake.png') }}" alt="line">
                        </div>

                        <h2 class="section__title__one">
                            Discover our product<span> categories</span>
                        </h2>

                    </div>
                </div>
            </div>

            <!-- Categories Slider -->
            <div class="row">
                <div class="col-lg-12">

                    <div class="swiper nicon-cat-slider pb-60">

                        <div class="swiper-wrapper">

                            @foreach ($categories as $category)
                                <div class="swiper-slide py-2">

                                    @include('frontend.partials.category-card', ['category' => $category])

                                </div>
                            @endforeach

                        </div>

                        <!-- Slider Navigation -->
                        <div class="swiper-button-prev">
                            <i class="bi bi-chevron-left"></i>
                        </div>

                        <div class="swiper-button-next">
                            <i class="bi bi-chevron-right"></i>
                        </div>

                        <!-- Pagination -->
                        <div class="swiper-pagination"></div>

                    </div>

                </div>
            </div>

        </div>
    </section>
    <!-- services__area end -->
    <!-- chose__us__area start -->
    <section class="chose__us__area pt-120 pt-lg-60 pb-85 pb-lg-30">
        <div class="chose__section__wrapper">
            <div class="big-style-text">Why</div>

            <div class="chose__video__content"
                data-background="{{ asset('assets/frontend/img/chose/chose-video-bg-1.png') }}">
                <div class="video__wrapper">
                    <a class="popup-video mb-30"
                        href="https://www.youtube.com/watch?v=9qUZ_94T0z0">
                        <i class="bi bi-play-fill"></i>
                    </a>
                </div>
            </div>

            <div class="container">
                <div class="row">
                    <div class="col-lg-6"></div>

                    <div class="col-lg-6">
                        <div class="chose__text__wrapper ps-xl-5 ms-xl-4 mb-30 pt-50">

                            {{-- <h4 class="sub__title__one mb-0"></h4> --}}

                            {{-- <div class="snake-line mb-15">
                            <img src="{{ asset('assets/frontend/img/shape/snake.png') }}" alt="line">
                        </div> --}}

                            <h2 class="section__title__one mb-40">
                                What’s Behind Our Values
                            </h2>

                            <!-- VALUES LIST -->
                            <div class="values-wrapper">

                                <div class="value-item">
                                    <h4>
                                        <i class="bi bi-arrow-right"></i>
                                        Security
                                    </h4>
                                    <p>
                                        With NICON you always get “The Original” for sure.
                                        High-quality and attractively priced.
                                    </p>
                                </div>

                                <div class="value-item">
                                    <h4>
                                        <i class="bi bi-arrow-right"></i>
                                        Proximity
                                    </h4>
                                    <p>
                                        Our manufacturing processes are at the highest level.
                                        With our partners we work at eye level.
                                    </p>
                                </div>

                                <div class="value-item">
                                    <h4>
                                        <i class="bi bi-arrow-right"></i>
                                        Sustainability
                                    </h4>
                                    <p>
                                        We are in the black with green electricity.
                                        Thinking ahead sustainably.
                                    </p>
                                </div>



                                <div class="value-item">
                                    <h4>
                                        <i class="bi bi-arrow-right"></i>
                                        Innovation
                                    </h4>
                                    <p>
                                        Four decades of expertise, successful patents
                                        and our trusted brand speak for themselves.
                                    </p>
                                </div>

                            </div>

                            <div class="mt-50">
                                <a href="{{ route('about.index') }}" class="ht_btn hover-bg">
                                    <span>
                                        Explore More
                                        <img src="{{ asset('assets/frontend/img/icon/arrow1.svg') }}" alt="">
                                    </span>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- chose__us__area end -->

    <!-- faq__area start -->
    <section class="faq__area">
        <div class="grey-bg faq__section__wrapper pt-140 pb-90 pt-lg-60 pb-lg-30">
            <div class="big-style-text">FAQ</div>
            <img class="shapes__1" src="{{ asset('assets/frontend/img/shape/faq-line-4a.svg') }}" alt="Shape">
            <img class="shapes__2" src="{{ asset('assets/frontend/img/shape/faq-line-5a.svg') }}" alt="Shape">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="faq__que__list mb-30 pe-xl-5 me-xl-4">
                            <div class="section__title mb-50">
                                <h4 class="sub__title__one mb-0">FAQ</h4>
                                <div class="snake-line mb-15">
                                    <img src="{{ asset('assets/frontend/img/shape/snake.png') }}" alt="line">
                                </div>
                                <h2 class="section__title__one">Frequently Ask Questions</h2>
                            </div>
                            <div class="accordion accordion-one mb-60" id="accordionExample">
                                <div class="accordion-item mb-20">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne">
                                            Q. What about companies outside India?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show"
                                        aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>We serve customers globally and welcome inquiries from international
                                                companies. Our team supports export orders and provides assistance
                                                throughout the process.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item mb-20">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                            aria-controls="collapseTwo">
                                            Q. How do you collect payment for an order?
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse"
                                        aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>We accept payments through secure and mutually agreed methods such as bank
                                                transfers and other approved payment options.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item mb-20">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                            aria-expanded="false" aria-controls="collapseThree">
                                            Q. Can I change the billing and delivery address?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse"
                                        aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>Yes, address changes can be requested before the order is processed or
                                                dispatched. Please contact our team as soon as possible or email us at
                                                <a href="mailto:info@blacksmith.local">info@blacksmith.local</a>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('enquiries.index') }} " class="ht_btn hover-bg"><span>Contact Us <img
                                        src="{{ asset('assets/frontend/img/icon/arrow1.svg') }}"
                                        alt=""></span></a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="faq__img__wrapper mb-30">
                            <div class="counter__wrapper">
                                <h5>Over</h5>
                                <h3>47 <span>+</span></h3>
                                <h5>Years Services</h5>
                            </div>
                            <img class="faq__img__main w-100" src="{{ asset('assets/frontend/img/faq/faq-img-1a.jpg') }}"
                                alt="Faq">
                            <img class="faq__thumb1 d-none d-lg-inline-block"
                                src="{{ asset('assets/frontend/img/faq/faq-img-2a.jpg') }}" alt="Faq">
                            <img class="faq__thumb2 d-none d-lg-inline-block"
                                src="{{ asset('assets/frontend/img/faq/faq-img-3a.jpg') }}" alt="Faq">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- faq__area end -->

    <!-- blog__area start -->
    @if ($blogs->isNotEmpty())
        <section class="blog__area pt-180 pt-md-60 pb-170 pb-lg-60">
            <div class="big-style-text">Blogs</div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-7">
                        <div class="section__title text-center mb-50">
                            <h4 class="sub__title__one mb-0">Latest News</h4>
                            <div class="snake-line mb-15">
                                <img src="{{ asset('assets/frontend/img/shape/snake.png') }}" alt="line">
                            </div>
                            <h2 class="section__title__one">Our Recent Articles</h2>
                        </div>
                    </div>
                </div>
                <div class="row align-items-center justify-content-center">

                    @foreach ($blogs as $blog)
                        <div class="col-lg-4 col-md-6">
                            <div class="blog__one mb-30">
                                <div class="blog__thumb mb-25">
                                    <a href="{{ route('blogs.details', ['uuid' => $blog->uuid]) }}"><img class="w-100"
                                            src="{{ \App\Helper::fileUrl($blog->image) }}" alt="{{ $blog->title }}"></a>
                                </div>
                                <div class="blog__meta mb-25">
                                    <a href="{{ route('blogs.details', ['uuid' => $blog->uuid]) }}">{{ $blog->category->name }}
                                        ~ </a>
                                    <a class="date-text"
                                        href="{{ route('blogs.details', ['uuid' => $blog->uuid]) }}">{{ \Carbon\Carbon::parse($blog->post_date)->format('d M Y') }}</a>
                                </div>
                                <h3 class="blog__title"><a
                                        href="{{ route('blogs.details', ['uuid' => $blog->uuid]) }}">{{ $blog->title }}</a>
                                </h3>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="more__btn__box text-center mt-30">
                    <a href="{{ route('blogs.index') }}" class="ht_btn hover-bg"><span>See More <img
                                src="{{ asset('assets/frontend/img/icon/arrow1.svg') }}" alt=""></span></a>
                </div>

            </div>
        </section>
    @endif
    <!-- blog__area end -->

    <!-- testimonial__area start -->
    <section class="testimonial__area">
        <div class="testimonial__section__wrapper2 pb-80 pb-lg-60 pt-80">
            <img class="shapes__1" src="{{ asset('assets/frontend/img/shape/faq-line-5a.svg') }}" alt="Shape">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-5 col-lg-6">
                        <div class="section__title text-center mb-50">
                            <h4 class="sub__title__one mb-20">Testimonials</h4>
                            <h2 class="section__title__one">What Our Customers Say About Nicon
                            </h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="swiper testimonial__slider__two">
                            <!--<div class="swiper-wrapper">-->
                            <!--    <div class="swiper-slide pb-45">-->
                            <!--        <div class="testimonial__wrapper__two">-->
                            <!--            <div class="author d-flex align-items-center mb-30">-->
                            <!--                <div class="author__img mr-20">-->
                            <!--                    <img src="{{ asset('assets/frontend/img/testimonial/author-1a.jpg') }}"-->
                            <!--                        alt="Author">-->
                            <!--                </div>-->
                            <!--                <div class="auhtor__content mt-10">-->
                            <!--                    <h3 class="author__name">Ralph Edwards</h3>-->
                            <!--                    <h5 class="author__designation text-body">Civil Engineer</h5>-->
                            <!--                </div>-->
                            <!--            </div>-->
                            <!--            <div class="rating mb-20">-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-half"></i></a>-->
                            <!--                <span class="rating__number">4.5</span>-->
                            <!--            </div>-->
                            <!--            <p class="testmonial__desc">“Once we settled on a strategy, the-->
                            <!--                team went to work-->
                            <!--                implementing. The website they created for stunning.”</p>-->
                            <!--            <div class="quote__icon">-->
                            <!--                <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}"-->
                            <!--                    alt="Icon">-->
                            <!--            </div>-->
                            <!--        </div>-->
                            <!--    </div>-->
                            <!--    <div class="swiper-slide pb-45">-->
                            <!--        <div class="testimonial__wrapper__two">-->
                            <!--            <div class="author d-flex align-items-center mb-30">-->
                            <!--                <div class="author__img mr-20">-->
                            <!--                    <img src="{{ asset('assets/frontend/img/testimonial/author-4b.jpg') }}"-->
                            <!--                        alt="Author">-->
                            <!--                </div>-->
                            <!--                <div class="auhtor__content mt-10">-->
                            <!--                    <h3 class="author__name">Bessie Cooper</h3>-->
                            <!--                    <h5 class="author__designation text-body">Construction Manager-->
                            <!--                    </h5>-->
                            <!--                </div>-->
                            <!--            </div>-->
                            <!--            <div class="rating mb-20">-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <span class="rating__number">5</span>-->
                            <!--            </div>-->
                            <!--            <p class="testmonial__desc">“Once we settled on a strategy, the-->
                            <!--                team went to work-->
                            <!--                implementing. The website they created for stunning.”</p>-->
                            <!--            <div class="quote__icon">-->
                            <!--                <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}"-->
                            <!--                    alt="Icon">-->
                            <!--            </div>-->
                            <!--        </div>-->
                            <!--    </div>-->
                            <!--    <div class="swiper-slide pb-45">-->
                            <!--        <div class="testimonial__wrapper__two">-->
                            <!--            <div class="author d-flex align-items-center mb-30">-->
                            <!--                <div class="author__img mr-20">-->
                            <!--                    <img src="{{ asset('assets/frontend/img/testimonial/author-2a.jpg') }}"-->
                            <!--                        alt="Author">-->
                            <!--                </div>-->
                            <!--                <div class="auhtor__content mt-10">-->
                            <!--                    <h3 class="author__name">Floyd Miles</h3>-->
                            <!--                    <h5 class="author__designation text-body">Project Instructor-->
                            <!--                    </h5>-->
                            <!--                </div>-->
                            <!--            </div>-->
                            <!--            <div class="rating mb-20">-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <span class="rating__number">5</span>-->
                            <!--            </div>-->
                            <!--            <p class="testmonial__desc">“Once we settled on a strategy, the-->
                            <!--                team went to work-->
                            <!--                implementing. The website they created for stunning.”</p>-->
                            <!--            <div class="quote__icon">-->
                            <!--                <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}"-->
                            <!--                    alt="Icon">-->
                            <!--            </div>-->
                            <!--        </div>-->
                            <!--    </div>-->
                            <!--    <div class="swiper-slide pb-45">-->
                            <!--        <div class="testimonial__wrapper__two">-->
                            <!--            <div class="author d-flex align-items-center mb-30">-->
                            <!--                <div class="author__img mr-20">-->
                            <!--                    <img src="{{ asset('assets/frontend/img/testimonial/author-3b.jpg') }}"-->
                            <!--                        alt="Author">-->
                            <!--                </div>-->
                            <!--                <div class="auhtor__content mt-10">-->
                            <!--                    <h3 class="author__name">Wade Barren</h3>-->
                            <!--                    <h5 class="author__designation text-body">CEO,Hamina-Themes</h5>-->
                            <!--                </div>-->
                            <!--            </div>-->
                            <!--            <div class="rating mb-20">-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <span class="rating__number">5</span>-->
                            <!--            </div>-->
                            <!--            <p class="testmonial__desc">“Once we settled on a strategy, the-->
                            <!--                team went to work-->
                            <!--                implementing. The website they created for stunning.”</p>-->
                            <!--            <div class="quote__icon">-->
                            <!--                <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}"-->
                            <!--                    alt="Icon">-->
                            <!--            </div>-->
                            <!--        </div>-->
                            <!--    </div>-->
                            <!--    <div class="swiper-slide pb-45">-->
                            <!--        <div class="testimonial__wrapper__two">-->
                            <!--            <div class="author d-flex align-items-center mb-30">-->
                            <!--                <div class="author__img mr-20">-->
                            <!--                    <img src="{{ asset('assets/frontend/img/testimonial/author-1a.jpg') }}"-->
                            <!--                        alt="Author">-->
                            <!--                </div>-->
                            <!--                <div class="auhtor__content mt-10">-->
                            <!--                    <h3 class="author__name">Annette Black</h3>-->
                            <!--                    <h5 class="author__designation text-body">Marketing Coordinator-->
                            <!--                    </h5>-->
                            <!--                </div>-->
                            <!--            </div>-->
                            <!--            <div class="rating mb-20">-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <span class="rating__number">5</span>-->
                            <!--            </div>-->
                            <!--            <p class="testmonial__desc">“Once we settled on a strategy, the-->
                            <!--                team went to work-->
                            <!--                implementing. The website they created for stunning.”</p>-->
                            <!--            <div class="quote__icon">-->
                            <!--                <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}"-->
                            <!--                    alt="Icon">-->
                            <!--            </div>-->
                            <!--        </div>-->
                            <!--    </div>-->
                            <!--    <div class="swiper-slide pb-45">-->
                            <!--        <div class="testimonial__wrapper__two">-->
                            <!--            <div class="author d-flex align-items-center mb-30">-->
                            <!--                <div class="author__img mr-20">-->
                            <!--                    <img src="{{ asset('assets/frontend/img/testimonial/author-5c.jpg') }}"-->
                            <!--                        alt="Author">-->
                            <!--                </div>-->
                            <!--                <div class="auhtor__content mt-10">-->
                            <!--                    <h3 class="author__name">Hasan Mahmud</h3>-->
                            <!--                    <h5 class="author__designation text-body">WP Developer</h5>-->
                            <!--                </div>-->
                            <!--            </div>-->
                            <!--            <div class="rating mb-20">-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star"></i></a>-->
                            <!--                <span class="rating__number">4</span>-->
                            <!--            </div>-->
                            <!--            <p class="testmonial__desc">“Once we settled on a strategy, the-->
                            <!--                team went to work-->
                            <!--                implementing. The website they created for stunning.”</p>-->
                            <!--            <div class="quote__icon">-->
                            <!--                <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}"-->
                            <!--                    alt="Icon">-->
                            <!--            </div>-->
                            <!--        </div>-->
                            <!--    </div>-->
                            <!--    <div class="swiper-slide pb-45">-->
                            <!--        <div class="testimonial__wrapper__two">-->
                            <!--            <div class="author d-flex align-items-center mb-30">-->
                            <!--                <div class="author__img mr-20">-->
                            <!--                    <img src="{{ asset('assets/frontend/img/testimonial/author-6c.jpg') }}"-->
                            <!--                        alt="Author">-->
                            <!--                </div>-->
                            <!--                <div class="auhtor__content mt-10">-->
                            <!--                    <h3 class="author__name">Ralph Edwards</h3>-->
                            <!--                    <h5 class="author__designation text-body">Civil Engineer</h5>-->
                            <!--                </div>-->
                            <!--            </div>-->
                            <!--            <div class="rating mb-20">-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-half"></i></a>-->
                            <!--                <span class="rating__number">4.5</span>-->
                            <!--            </div>-->
                            <!--            <p class="testmonial__desc">“Once we settled on a strategy, the-->
                            <!--                team went to work-->
                            <!--                implementing. The website they created for stunning.”</p>-->
                            <!--            <div class="quote__icon">-->
                            <!--                <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}"-->
                            <!--                    alt="Icon">-->
                            <!--            </div>-->
                            <!--        </div>-->
                            <!--    </div>-->
                            <!--    <div class="swiper-slide pb-45">-->
                            <!--        <div class="testimonial__wrapper__two">-->
                            <!--            <div class="author d-flex align-items-center mb-30">-->
                            <!--                <div class="author__img mr-20">-->
                            <!--                    <img src="{{ asset('assets/frontend/img/testimonial/author-4b.jpg') }}"-->
                            <!--                        alt="Author">-->
                            <!--                </div>-->
                            <!--                <div class="auhtor__content mt-10">-->
                            <!--                    <h3 class="author__name">Bessie Cooper</h3>-->
                            <!--                    <h5 class="author__designation text-body">Construction Manager-->
                            <!--                    </h5>-->
                            <!--                </div>-->
                            <!--            </div>-->
                            <!--            <div class="rating mb-20">-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <a href="#"><i class="bi bi-star-fill"></i></a>-->
                            <!--                <span class="rating__number">5</span>-->
                            <!--            </div>-->
                            <!--            <p class="testmonial__desc">“Once we settled on a strategy, the-->
                            <!--                team went to work-->
                            <!--                implementing. The website they created for stunning.”</p>-->
                            <!--            <div class="quote__icon">-->
                            <!--                <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}"-->
                            <!--                    alt="Icon">-->
                            <!--            </div>-->
                            <!--        </div>-->
                            <!--    </div>-->
                            <!--</div>-->
                            <div class="swiper-wrapper">
<div class="swiper-slide pb-45">
    <div class="testimonial__wrapper__two">
        <div class="author d-flex align-items-center mb-30">
            <div class="author__img mr-20">
                <img src="{{ asset('assets/frontend/img/testimonial/author-1a.jpg') }}" alt="Author">
            </div>
            <div class="auhtor__content mt-10">
                <h3 class="author__name">Michael Carter</h3>
                <h5 class="author__designation text-body">Production Manager</h5>
            </div>
        </div>
        <div class="rating mb-20">
            <a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>

            <span class="rating__number">5.0</span>
        </div>
        <p class="testmonial__desc">“The machining accuracy and build quality exceeded our expectations. The vice performs flawlessly even during long production shifts.”</p>
        <div class="quote__icon">
            <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}" alt="Icon">
        </div>
    </div>
</div>
<div class="swiper-slide pb-45">
    <div class="testimonial__wrapper__two">
        <div class="author d-flex align-items-center mb-30">
            <div class="author__img mr-20">
                <img src="{{ asset('assets/frontend/img/testimonial/author-4b.jpg') }}" alt="Author">
            </div>
            <div class="auhtor__content mt-10">
                <h3 class="author__name">Daniel Brooks</h3>
                <h5 class="author__designation text-body">CNC Programmer</h5>
            </div>
        </div>
        <div class="rating mb-20">
            <a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>

            <span class="rating__number">5.0</span>
        </div>
        <p class="testmonial__desc">“Excellent clamping force with consistent repeatability. Our setup time has reduced significantly after switching to these machine vices.”</p>
        <div class="quote__icon">
            <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}" alt="Icon">
        </div>
    </div>
</div>
<div class="swiper-slide pb-45">
    <div class="testimonial__wrapper__two">
        <div class="author d-flex align-items-center mb-30">
            <div class="author__img mr-20">
                <img src="{{ asset('assets/frontend/img/testimonial/author-2a.jpg') }}" alt="Author">
            </div>
            <div class="auhtor__content mt-10">
                <h3 class="author__name">Steven Mitchell</h3>
                <h5 class="author__designation text-body">Manufacturing Engineer</h5>
            </div>
        </div>
        <div class="rating mb-20">
            <a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>

            <span class="rating__number">5.0</span>
        </div>
        <p class="testmonial__desc">“Outstanding product quality and precision. The machining results are far more consistent than our previous tooling.”</p>
        <div class="quote__icon">
            <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}" alt="Icon">
        </div>
    </div>
</div>
<div class="swiper-slide pb-45">
    <div class="testimonial__wrapper__two">
        <div class="author d-flex align-items-center mb-30">
            <div class="author__img mr-20">
                <img src="{{ asset('assets/frontend/img/testimonial/author-3b.jpg') }}" alt="Author">
            </div>
            <div class="auhtor__content mt-10">
                <h3 class="author__name">Robert Hughes</h3>
                <h5 class="author__designation text-body">Plant Manager</h5>
            </div>
        </div>
        <div class="rating mb-20">
            <a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>

            <span class="rating__number">5.0</span>
        </div>
        <p class="testmonial__desc">“We&#x27;ve been using these products daily for months without any issues. Highly durable and perfect for heavy-duty machining.”</p>
        <div class="quote__icon">
            <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}" alt="Icon">
        </div>
    </div>
</div>
<div class="swiper-slide pb-45">
    <div class="testimonial__wrapper__two">
        <div class="author d-flex align-items-center mb-30">
            <div class="author__img mr-20">
                <img src="{{ asset('assets/frontend/img/testimonial/author-1a.jpg') }}" alt="Author">
            </div>
            <div class="auhtor__content mt-10">
                <h3 class="author__name">James Wilson</h3>
                <h5 class="author__designation text-body">Tool Room Supervisor</h5>
            </div>
        </div>
        <div class="rating mb-20">
            <a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>

            <span class="rating__number">5.0</span>
        </div>
        <p class="testmonial__desc">“Excellent finish, smooth operation, and very accurate alignment. The overall workmanship is truly impressive.”</p>
        <div class="quote__icon">
            <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}" alt="Icon">
        </div>
    </div>
</div>
<div class="swiper-slide pb-45">
    <div class="testimonial__wrapper__two">
        <div class="author d-flex align-items-center mb-30">
            <div class="author__img mr-20">
                <img src="{{ asset('assets/frontend/img/testimonial/author-5c.jpg') }}" alt="Author">
            </div>
            <div class="auhtor__content mt-10">
                <h3 class="author__name">Richard Evans</h3>
                <h5 class="author__designation text-body">Mechanical Engineer</h5>
            </div>
        </div>
        <div class="rating mb-20">
            <a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-half"></i></a>

            <span class="rating__number">4.8</span>
        </div>
        <p class="testmonial__desc">“Reliable products backed by professional customer support. Delivery was on time and installation was straightforward.”</p>
        <div class="quote__icon">
            <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}" alt="Icon">
        </div>
    </div>
</div>
<div class="swiper-slide pb-45">
    <div class="testimonial__wrapper__two">
        <div class="author d-flex align-items-center mb-30">
            <div class="author__img mr-20">
                <img src="{{ asset('assets/frontend/img/testimonial/author-6c.jpg') }}" alt="Author">
            </div>
            <div class="auhtor__content mt-10">
                <h3 class="author__name">Anthony Foster</h3>
                <h5 class="author__designation text-body">Production Head</h5>
            </div>
        </div>
        <div class="rating mb-20">
            <a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>

            <span class="rating__number">5.0</span>
        </div>
        <p class="testmonial__desc">“These vices have improved our machining productivity considerably. Strong clamping and exceptional repeat accuracy.”</p>
        <div class="quote__icon">
            <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}" alt="Icon">
        </div>
    </div>
</div>
<div class="swiper-slide pb-45">
    <div class="testimonial__wrapper__two">
        <div class="author d-flex align-items-center mb-30">
            <div class="author__img mr-20">
                <img src="{{ asset('assets/frontend/img/testimonial/author-4b.jpg') }}" alt="Author">
            </div>
            <div class="auhtor__content mt-10">
                <h3 class="author__name">Kevin Anderson</h3>
                <h5 class="author__designation text-body">Workshop Owner</h5>
            </div>
        </div>
        <div class="rating mb-20">
            <a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>

            <span class="rating__number">5.0</span>
        </div>
        <p class="testmonial__desc">“The quality easily matches premium international brands while offering excellent value. Highly recommended.”</p>
        <div class="quote__icon">
            <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}" alt="Icon">
        </div>
    </div>
</div>
<div class="swiper-slide pb-45">
    <div class="testimonial__wrapper__two">
        <div class="author d-flex align-items-center mb-30">
            <div class="author__img mr-20">
                <img src="{{ asset('assets/frontend/img/testimonial/author-2a.jpg') }}" alt="Author">
            </div>
            <div class="auhtor__content mt-10">
                <h3 class="author__name">Christopher Lewis</h3>
                <h5 class="author__designation text-body">Tooling Engineer</h5>
            </div>
        </div>
        <div class="rating mb-20">
            <a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-half"></i></a>

            <span class="rating__number">4.7</span>
        </div>
        <p class="testmonial__desc">“Excellent machining precision with minimal maintenance. Our operators appreciate the smooth and reliable operation.”</p>
        <div class="quote__icon">
            <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}" alt="Icon">
        </div>
    </div>
</div>
<div class="swiper-slide pb-45">
    <div class="testimonial__wrapper__two">
        <div class="author d-flex align-items-center mb-30">
            <div class="author__img mr-20">
                <img src="{{ asset('assets/frontend/img/testimonial/author-3b.jpg') }}" alt="Author">
            </div>
            <div class="auhtor__content mt-10">
                <h3 class="author__name">Andrew Parker</h3>
                <h5 class="author__designation text-body">Factory Manager</h5>
            </div>
        </div>
        <div class="rating mb-20">
            <a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>

            <span class="rating__number">5.0</span>
        </div>
        <p class="testmonial__desc">“Every product we&#x27;ve purchased has performed exactly as promised. Durable construction and outstanding engineering.”</p>
        <div class="quote__icon">
            <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}" alt="Icon">
        </div>
    </div>
</div>
<div class="swiper-slide pb-45">
    <div class="testimonial__wrapper__two">
        <div class="author d-flex align-items-center mb-30">
            <div class="author__img mr-20">
                <img src="{{ asset('assets/frontend/img/testimonial/author-1a.jpg') }}" alt="Author">
            </div>
            <div class="auhtor__content mt-10">
                <h3 class="author__name">Matthew Collins</h3>
                <h5 class="author__designation text-body">CNC Operator</h5>
            </div>
        </div>
        <div class="rating mb-20">
            <a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>

            <span class="rating__number">5.0</span>
        </div>
        <p class="testmonial__desc">“The holding power is exceptional. Even complex components remain perfectly secure throughout machining.”</p>
        <div class="quote__icon">
            <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}" alt="Icon">
        </div>
    </div>
</div>
<div class="swiper-slide pb-45">
    <div class="testimonial__wrapper__two">
        <div class="author d-flex align-items-center mb-30">
            <div class="author__img mr-20">
                <img src="{{ asset('assets/frontend/img/testimonial/author-4b.jpg') }}" alt="Author">
            </div>
            <div class="auhtor__content mt-10">
                <h3 class="author__name">David Robinson</h3>
                <h5 class="author__designation text-body">Quality Control Manager</h5>
            </div>
        </div>
        <div class="rating mb-20">
            <a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>

            <span class="rating__number">5.0</span>
        </div>
        <p class="testmonial__desc">“Consistent precision and outstanding build quality have helped us improve our overall machining accuracy.”</p>
        <div class="quote__icon">
            <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}" alt="Icon">
        </div>
    </div>
</div>
<div class="swiper-slide pb-45">
    <div class="testimonial__wrapper__two">
        <div class="author d-flex align-items-center mb-30">
            <div class="author__img mr-20">
                <img src="{{ asset('assets/frontend/img/testimonial/author-2a.jpg') }}" alt="Author">
            </div>
            <div class="auhtor__content mt-10">
                <h3 class="author__name">Brian Turner</h3>
                <h5 class="author__designation text-body">Machine Shop Owner</h5>
            </div>
        </div>
        <div class="rating mb-20">
            <a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-half"></i></a>

            <span class="rating__number">4.8</span>
        </div>
        <p class="testmonial__desc">“Professional service combined with premium-quality products. We will definitely continue purchasing from them.”</p>
        <div class="quote__icon">
            <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}" alt="Icon">
        </div>
    </div>
</div>
<div class="swiper-slide pb-45">
    <div class="testimonial__wrapper__two">
        <div class="author d-flex align-items-center mb-30">
            <div class="author__img mr-20">
                <img src="{{ asset('assets/frontend/img/testimonial/author-3b.jpg') }}" alt="Author">
            </div>
            <div class="auhtor__content mt-10">
                <h3 class="author__name">Jonathan Reed</h3>
                <h5 class="author__designation text-body">Industrial Consultant</h5>
            </div>
        </div>
        <div class="rating mb-20">
            <a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>

            <span class="rating__number">5.0</span>
        </div>
        <p class="testmonial__desc">“Excellent engineering standards and dependable performance. These products are ideal for demanding industrial applications.”</p>
        <div class="quote__icon">
            <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}" alt="Icon">
        </div>
    </div>
</div>
<div class="swiper-slide pb-45">
    <div class="testimonial__wrapper__two">
        <div class="author d-flex align-items-center mb-30">
            <div class="author__img mr-20">
                <img src="{{ asset('assets/frontend/img/testimonial/author-1a.jpg') }}" alt="Author">
            </div>
            <div class="auhtor__content mt-10">
                <h3 class="author__name">Mark Bennett</h3>
                <h5 class="author__designation text-body">Senior CNC Engineer</h5>
            </div>
        </div>
        <div class="rating mb-20">
            <a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>

            <span class="rating__number">5.0</span>
        </div>
        <p class="testmonial__desc">“The precision and rigidity of the vice have noticeably improved the surface finish of our machined components.”</p>
        <div class="quote__icon">
            <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}" alt="Icon">
        </div>
    </div>
</div>
<div class="swiper-slide pb-45">
    <div class="testimonial__wrapper__two">
        <div class="author d-flex align-items-center mb-30">
            <div class="author__img mr-20">
                <img src="{{ asset('assets/frontend/img/testimonial/author-5c.jpg') }}" alt="Author">
            </div>
            <div class="auhtor__content mt-10">
                <h3 class="author__name">Paul Morgan</h3>
                <h5 class="author__designation text-body">Manufacturing Supervisor</h5>
            </div>
        </div>
        <div class="rating mb-20">
            <a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-half"></i></a>

            <span class="rating__number">4.6</span>
        </div>
        <p class="testmonial__desc">“Very well-designed products with excellent durability. Customer support was responsive and knowledgeable.”</p>
        <div class="quote__icon">
            <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}" alt="Icon">
        </div>
    </div>
</div>
<div class="swiper-slide pb-45">
    <div class="testimonial__wrapper__two">
        <div class="author d-flex align-items-center mb-30">
            <div class="author__img mr-20">
                <img src="{{ asset('assets/frontend/img/testimonial/author-6c.jpg') }}" alt="Author">
            </div>
            <div class="auhtor__content mt-10">
                <h3 class="author__name">Thomas Green</h3>
                <h5 class="author__designation text-body">Operations Manager</h5>
            </div>
        </div>
        <div class="rating mb-20">
            <a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>

            <span class="rating__number">5.0</span>
        </div>
        <p class="testmonial__desc">“We&#x27;ve integrated several of these products into our production line, and the performance has been outstanding.”</p>
        <div class="quote__icon">
            <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}" alt="Icon">
        </div>
    </div>
</div>
<div class="swiper-slide pb-45">
    <div class="testimonial__wrapper__two">
        <div class="author d-flex align-items-center mb-30">
            <div class="author__img mr-20">
                <img src="{{ asset('assets/frontend/img/testimonial/author-4b.jpg') }}" alt="Author">
            </div>
            <div class="auhtor__content mt-10">
                <h3 class="author__name">Jason Cooper</h3>
                <h5 class="author__designation text-body">Production Engineer</h5>
            </div>
        </div>
        <div class="rating mb-20">
            <a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>

            <span class="rating__number">5.0</span>
        </div>
        <p class="testmonial__desc">“The machining accuracy is excellent, and setup is incredibly easy. Great value for professional workshops.”</p>
        <div class="quote__icon">
            <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}" alt="Icon">
        </div>
    </div>
</div>
<div class="swiper-slide pb-45">
    <div class="testimonial__wrapper__two">
        <div class="author d-flex align-items-center mb-30">
            <div class="author__img mr-20">
                <img src="{{ asset('assets/frontend/img/testimonial/author-2a.jpg') }}" alt="Author">
            </div>
            <div class="auhtor__content mt-10">
                <h3 class="author__name">Eric Peterson</h3>
                <h5 class="author__designation text-body">Technical Director</h5>
            </div>
        </div>
        <div class="rating mb-20">
            <a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-half"></i></a>

            <span class="rating__number">4.9</span>
        </div>
        <p class="testmonial__desc">“Premium-quality engineering products with exceptional reliability. We confidently recommend them to other manufacturers.”</p>
        <div class="quote__icon">
            <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}" alt="Icon">
        </div>
    </div>
</div>
<div class="swiper-slide pb-45">
    <div class="testimonial__wrapper__two">
        <div class="author d-flex align-items-center mb-30">
            <div class="author__img mr-20">
                <img src="{{ asset('assets/frontend/img/testimonial/author-3b.jpg') }}" alt="Author">
            </div>
            <div class="auhtor__content mt-10">
                <h3 class="author__name">Scott Harrison</h3>
                <h5 class="author__designation text-body">CNC Workshop Manager</h5>
            </div>
        </div>
        <div class="rating mb-20">
            <a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>
<a href="#"><i class="bi bi-star-fill"></i></a>

            <span class="rating__number">5.0</span>
        </div>
        <p class="testmonial__desc">“Outstanding workmanship, precision, and long-term durability. One of the best investments we&#x27;ve made for our machining facility.”</p>
        <div class="quote__icon">
            <img src="{{ asset('assets/frontend/img/icon/icon-21b.svg') }}" alt="Icon">
        </div>
    </div>
</div>
</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- testimonial__area end -->

    <!-- cta__area start -->
    @include('frontend.partials.cta')
    <!-- cta__area end -->
@endsection
