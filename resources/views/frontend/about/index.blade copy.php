@extends('frontend.layouts.app')
@section('content')
    <!-- Page Title Area Start -->
    <section class="page-title-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-wrapper text-center">
                        <h1 class="page-title">About Us</h1>

                        <ul class="breadcrumb justify-content-center">
                            <li>
                                <a href="{{ route('home.index') }}">Home</a>
                            </li>
                            <li>
                                <a href="{{ route('about.index') }}">Company</a>
                            </li>
                            <li class="active">About Us</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Page Title Area End -->

    <!-- about__area start -->
    <section class="about__area">
        <div class="about__section__wrapper2 pt-245 pb-140 pt-lg-120 pb-lg-40 pb-md-20">
            <img class="about__shape__1" src="{{ asset('assets/frontend/img/shape/about-line-2a.svg') }}" alt="About Shape">
            <div class="container">
                <div class="row align-items-center">
                    {{-- <div class="col-xl-7 col-lg-6">
                        <div class="about__img__wrapper__four mb-30">
                            <img class="main__img__5d d-none d-xl-inline-block"
                                src="{{ asset('assets/frontend/img/about/about-img-5d.jpg') }}" alt="About">
                            <img class="main__img__4b" src="{{ asset('assets/frontend/img/about/about-img-4d.jpg') }}"
                                alt="About">
                            <div class="experience__box">
                                <img class="icon" src="{{ asset('assets/frontend/img/icon/icon-9a.svg') }}"
                                    alt="Icon">
                                <span>A+</span>
                                <h3>47+ Years Of Experiences</h3>
                            </div>
                        </div>
                    </div> --}}

                    <div class="col-lg-6">
                        <div class="about__img__wrapper mb-30">
                            <div class="counter__wrapper">
                                <h5>Over</h5>
                                <h3>47 <span>+</span></h3>
                                <h5>Years Services</h5>
                            </div>
                            <img class="faq__img__main w-94" src="{{ asset('assets/frontend/img/faq/faq-img-1a.jpg') }}"
                                alt="Faq">
                            <img class="faq__thumb1 d-none d-lg-inline-block"
                                src="{{ asset('assets/frontend/img/faq/faq-img-2a.jpg') }}" alt="Faq">
                            <img class="faq__thumb2 d-none d-lg-inline-block"
                                src="{{ asset('assets/frontend/img/faq/faq-img-3a.jpg') }}" alt="Faq">
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-6">
                        <div class="about__text__wrapper ps-xl-3 mb-30">
                            <div class="section__title mb-30">
                                <h4 class="sub__title__one text-theme mb-20">About Company</h4>
                                <h2 class="section__title__one mb-25">Y.H. Tools Manufacturers Pvt. Ltd.
                                </h2>

                                <p>Our existence in the year 1979 on a very small scale employing a few skilled labour who
                                    pioneered in Vices and Engineering Tools with firm devotion and under strong leadership
                                    of our Founder Late Mr. Harbans Singh.
                                </p>
                                <p>
                                    Owing to our consistent efforts, dedication, innovation and consistent performance, we
                                    have successfully built long standing relations with our customers. We have a large and
                                    extremely satisfied client base in India, and many other countries .we are the most
                                    professional precise vice manufacturer in india.
                                </p>
                                <p>
                                    There are several CNC milling,turning and surface grinding machines in our company, so
                                    we can control and process the quality of precision by ourselves. As a result of this,
                                    only flawless products are manufactured. These products find application in a large
                                    number of industries. They are competitively priced and are highly durable and long
                                    lasting.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row align-items-center mt-30">

                    <div class="col-xl-6">
                        <div class="about__text__wrapper ps-xl-3 mb-30">
                            <div class="section__title mb-30">


                                <p>Quality is synonymous to the products offered by Y.H. Tools Manufacturers Pvt. Ltd. We
                                    give full value for the money invested by our esteemed clients. A team of quality
                                    monitors keeps a strict vigil on the production process, thereby leaving no scope for
                                    any loopholes. The departments of administrative, financial, sales, R&D and quality
                                    which are cooperate closely with each other to become a firm management team.
                                </p>
                                <h4 class="sub__title__one mb-0">guaranteed</h4>
                                <p>Nicon products are made of selected raw material.
                                    Nicon Products are guaranteed against any
                                    manufacturing defect. This warranty does not apply
                                    to goods which have been altered or misused.</p>

                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="about__text__wrapper ps-xl-3 mb-30">
                            <div class="section__title mb-30">


                                <p>In the current great environment of the international market, we keep the existing
                                    products improving. Furthermore, our R&D department develops new products in order to
                                    satisfy our customers and different demands. Upgradation of technology also forms a
                                    regular feature with the firm to keep pace with the changing market scenario.
                                </p>
                                <h4 class="sub__title__one mb-0">important</h4>

                                <p>Due to research and development programs, the
                                    design and particulars of all Products, given in this
                                    catalogue are subject to change without prior notice
                                    to anybody.</p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about__area end -->

    <!-- feature__area start -->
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
                            <h2 class="section__title__one">Nicon Vices are specialized workholding solutions engineered specifically to meet the high-rigidity and high-clamping-force demands of modern CNC milling and machining operations.</h2>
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
    <!-- feature__area end -->

    <!-- counter__area star -->
    <section class="grey-bg counter__area pt-105 pt-lg-50 pb-70 pb-lg-20">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="counter__box mb-30">
                        <h3 class="counter__number"><span class="counter">47</span></h3>
                        <p>Years of<br />Expertise</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="counter__box ps-xl-5 mb-30">
                        <h3 class="counter__number"><span class="counter">100</span>+</h3>
                        <p>Number Of<br />Products</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="counter__box ps-xl-5 mb-30">
                        <h3 class="counter__number"><span class="counter">10</span>k</h3>
                        <p>Worldwide<br />
                            Clients</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 d-md-flex justify-content-lg-end">
                    <div class="counter__box mb-30">
                        <h3 class="counter__number"><span class="counter">1</span>k</h3>
                        <p>Total Number Of<br />
                            Innovations</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- counter__area end -->

    <!-- chose__us__area start -->
    <!--<section class="chose__us__area pt-210 pt-lg-90 pt-md-55 pb-200 pb-lg-95">-->
    <!--    <div class="container">-->
    <!--        <div class="row">-->
    <!--            <div class="col-xl-5 col-lg-6 pe-xl-0">-->
    <!--                <div class="chose__text__wrapper mb-30">-->

    <!--                    <h2 class="section__title__one mb-25">What’s Behind Our Values-->
    <!--                    </h2>-->
                        <!-- VALUES LIST -->
    <!--                    <div class="values-wrapper">-->

    <!--                        <div class="value-item">-->
    <!--                            <h4>-->
    <!--                                <i class="bi bi-arrow-right"></i>-->
    <!--                                Security-->
    <!--                            </h4>-->
    <!--                            <p>-->
    <!--                                With NICON you always get “The Original” for sure.-->
    <!--                                High-quality and attractively priced.-->
    <!--                            </p>-->
    <!--                        </div>-->

    <!--                        <div class="value-item">-->
    <!--                            <h4>-->
    <!--                                <i class="bi bi-arrow-right"></i>-->
    <!--                                Proximity-->
    <!--                            </h4>-->
    <!--                            <p>-->
    <!--                                Our manufacturing processes are at the highest level.-->
    <!--                                With our partners we work at eye level.-->
    <!--                            </p>-->
    <!--                        </div>-->

    <!--                        <div class="value-item">-->
    <!--                            <h4>-->
    <!--                                <i class="bi bi-arrow-right"></i>-->
    <!--                                Sustainability-->
    <!--                            </h4>-->
    <!--                            <p>-->
    <!--                                We are in the black with green electricity.-->
    <!--                                Thinking ahead sustainably.-->
    <!--                            </p>-->
    <!--                        </div>-->



    <!--                        <div class="value-item">-->
    <!--                            <h4>-->
    <!--                                <i class="bi bi-arrow-right"></i>-->
    <!--                                Innovation-->
    <!--                            </h4>-->
    <!--                            <p>-->
    <!--                                Four decades of expertise, successful patents-->
    <!--                                and our trusted brand speak for themselves.-->
    <!--                            </p>-->
    <!--                        </div>-->

    <!--                    </div>-->
    <!--                    <div class="mt-60">-->
    <!--                        <a href="#" class="ht_btn hover-bg"><span>More Details <img-->
    <!--                                    src="{{ asset('assets/frontend/img/icon/arrow1.svg') }}"-->
    <!--                                    alt=""></span></a>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="col-xl-7 col-lg-6">-->
    <!--                <div class="chose__img__wrapper mb-30">-->
    <!--                    <img class="main__img__5d ps-xl-5 ms-xl-2"-->
    <!--                        src="{{ asset('assets/frontend/img/chose/chose-img-5d.jpg') }}" alt="Chose">-->
    <!--                    <img class="main__img__6d d-none d-md-inline-block"-->
    <!--                        src="{{ asset('assets/frontend/img/chose/chose-img-6d.jpg') }}" alt="Chose">-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
    <!-- chose__us__area end -->
     <!-- chose__us__area start -->
    <section class="chose__us__area pt-120 pt-lg-60 pb-85 pb-lg-30">
        <div class="chose__section__wrapper">
            <div class="big-style-text">Why</div>

            <div class="chose__video__content"
                data-background="{{ asset('assets/frontend/img/chose/chose-video-bg-1.png') }}">
                <div class="video__wrapper">
                    <a class="popup-video mb-30" href="https://www.youtube.com/watch?v=9qUZ_94T0z0">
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

    <!-- video__area start -->
    <!--<div class="video__area">-->
    <!--    <div class="full__video__bg video__four"-->
    <!--        data-background="{{ asset('assets/frontend/img/video/video-bg-4d.jpg') }}">-->
    <!--        <div class="video__wrapper">-->
    <!--            <img class="video__text" src="{{ asset('assets/frontend/img/video/video-text-circular.svg') }}"-->
    <!--                alt="Circular">-->
    <!--            <a class="popup-video" href="https://www.youtube.com/watch?v=P29_ILMRdtU"><i-->
    <!--                    class="bi bi-play-fill"></i></a>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
    <!-- video__area end -->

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
