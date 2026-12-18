<!DOCTYPE html>
<html class="no-js" lang="en">

@include('frontend.partials.head')


<body>
	<div class="main-page-wrapper">

		<div id="preloader">
			<div class="preloader">
				<span></span>
				<span></span>
			</div>
		</div>
		<!-- preloader end  -->
		<!-- offcanvas start -->
<div class="offcanvas offcanvas-top theme-bg" tabindex="-1" id="offcanvasTop">

    <div class="offcanvas-header">
        <a data-bs-dismiss="offcanvas" aria-label="Close">
            <i class="fas fa-times search-close" id="search-close"></i>
        </a>
    </div>

    <div class="offcanvas-body">

        <div class="search-wrap">

            <form action="{{ route('products.filter') }}" method="POST">

                @csrf

                <input type="search"
                       name="search"
                       class="main-search-input"
                       placeholder="Search Your Keyword..."
                       value="{{ request('search') }}"
                       required>

                <button type="submit" class="search-btn">
                    <i class="fas fa-search"></i>
                </button>

            </form>

        </div>

    </div>

</div>
<!-- offcanvas end -->


{{-- cart start --}}
@include('frontend.partials.cart')

{{-- cart emd --}}

		<!-- header-area start -->
		@include('frontend.partials.header1')
		<!-- header-area end -->

		<!-- slide-bar start -->
		@include('frontend.partials.aside1')
		<div class="body-overlay"></div>
		<!-- slide-bar end -->

		<main>
			<div class="swiper hero__slider__three">
    <div class="swiper-wrapper">

        <!-- Slide 1 -->
        <div class="swiper-slide">
            <section class="main__slider__section2 pt-300 pb-205 pt-md-200 pb-md-105"
                data-background="{{ asset('assets/frontend/img/hero/hero-main-1a.jpg') }}">

                <div class="circular__box">
                    <img class="circular__text"
                        src="{{ asset('assets/frontend/img/hero/circular-text-3c.png') }}"
                        alt="Circular Text">

                    <img class="circular__img"
                        src="{{ asset('assets/frontend/img/hero/icon-1c.svg') }}"
                        alt="Icon">
                </div>

                <div class="blur__box"></div>

                <div class="container">
                    <div class="row align-items-center justify-content-center">
                        <div class="col-lg-10">
                            <div class="theme__content text-center mt-185">
                                <h2 class="main__title mb-60">
                                    Embracing <span>Renewable</span> Energy Solutions
                                </h2>

                                <a href="{{ url('contact') }}" class="ht_btn ht_btn2">
                                    <span>
                                        Explore Now
                                        <img src="{{ asset('assets/frontend/img/icon/arrow-black.svg') }}" alt="Arrow">
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="hero__media">
                    <div class="call__box">
                        <div class="icon mr-10">
                            <img src="{{ asset('assets/frontend/img/icon/icon-22c.svg') }}" alt="Phone">
                        </div>

                        <div class="call__content pt-10">
                            <h5 class="call__title">Call For Support</h5>
                            <h4 class="call__number">(603) 555-01239</h4>
                        </div>
                    </div>
                </div>

                <div class="social_media">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>

                <img class="shapes shapes__1"
                    src="{{ asset('assets/frontend/img/shape/hero-half-circle-1c.svg') }}"
                    alt="Shape One">
            </section>
        </div>

        <!-- Slide 2 -->
        <div class="swiper-slide">
            <section class="main__slider__section2 pt-300 pb-205 pt-md-200 pb-md-105"
                data-background="{{ asset('assets/frontend/img/hero/hero-main-2a.jpg') }}">

                <div class="circular__box">
                    <img class="circular__text"
                        src="{{ asset('assets/frontend/img/hero/circular-text-3c.png') }}"
                        alt="Circular Text">

                    <img class="circular__img"
                        src="{{ asset('assets/frontend/img/hero/icon-1c.svg') }}"
                        alt="Icon">
                </div>

                <div class="blur__box"></div>

                <div class="container">
                    <div class="row align-items-center justify-content-center">
                        <div class="col-lg-10">
                            <div class="theme__content text-center mt-185">
                                <h2 class="main__title mb-60">
                                    Embracing <span>Renewable</span> Energy Solutions
                                </h2>

                                <a href="{{ url('contact') }}" class="ht_btn ht_btn2">
                                    <span>
                                        Explore Now
                                        <img src="{{ asset('assets/frontend/img/icon/arrow-black.svg') }}" alt="Arrow">
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="hero__media">
                    <div class="call__box">
                        <div class="icon mr-10">
                            <img src="{{ asset('assets/frontend/img/icon/icon-22c.svg') }}" alt="Phone">
                        </div>

                        <div class="call__content pt-10">
                            <h5 class="call__title">Call For Support</h5>
                            <h4 class="call__number">(603) 555-01239</h4>
                        </div>
                    </div>
                </div>

                <div class="social_media">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>

                <img class="shapes shapes__1"
                    src="{{ asset('assets/frontend/img/shape/hero-half-circle-1c.svg') }}"
                    alt="Shape One">
            </section>
        </div>

        <!-- Slide 3 -->
        <div class="swiper-slide">
            <section class="main__slider__section2 pt-300 pb-205 pt-md-200 pb-md-105"
                data-background="{{ asset('assets/frontend/img/hero/hero-main-3a.jpg') }}">

                <div class="circular__box">
                    <img class="circular__text"
                        src="{{ asset('assets/frontend/img/hero/circular-text-3c.png') }}"
                        alt="Circular Text">

                    <img class="circular__img"
                        src="{{ asset('assets/frontend/img/hero/icon-1c.svg') }}"
                        alt="Icon">
                </div>

                <div class="blur__box"></div>

                <div class="container">
                    <div class="row align-items-center justify-content-center">
                        <div class="col-lg-10">
                            <div class="theme__content text-center mt-185">
                                <h2 class="main__title mb-60">
                                    Embracing <span>Renewable</span> Energy Solutions
                                </h2>

                                <a href="{{ url('contact') }}" class="ht_btn ht_btn2">
                                    <span>
                                        Explore Now
                                        <img src="{{ asset('assets/frontend/img/icon/arrow-black.svg') }}" alt="Arrow">
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="hero__media">
                    <div class="call__box">
                        <div class="icon mr-10">
                            <img src="{{ asset('assets/frontend/img/icon/icon-22c.svg') }}" alt="Phone">
                        </div>

                        <div class="call__content pt-10">
                            <h5 class="call__title">Call For Support</h5>
                            <h4 class="call__number">(603) 555-01239</h4>
                        </div>
                    </div>
                </div>

                <div class="social_media">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>

                <img class="shapes shapes__1"
                    src="{{ asset('assets/frontend/img/shape/hero-half-circle-1c.svg') }}"
                    alt="Shape One">
            </section>
        </div>
        <!-- Slide 4 -->
        <div class="swiper-slide">
            <section class="main__slider__section2 pt-300 pb-205 pt-md-200 pb-md-105"
                data-background="{{ asset('assets/frontend/img/hero/hero-main-4a.jpg') }}">

                <div class="circular__box">
                    <img class="circular__text"
                        src="{{ asset('assets/frontend/img/hero/circular-text-3c.png') }}"
                        alt="Circular Text">

                    <img class="circular__img"
                        src="{{ asset('assets/frontend/img/hero/icon-1c.svg') }}"
                        alt="Icon">
                </div>

                <div class="blur__box"></div>

                <div class="container">
                    <div class="row align-items-center justify-content-center">
                        <div class="col-lg-10">
                            <div class="theme__content text-center mt-185">
                                <h2 class="main__title mb-60">
                                    Embracing <span>Renewable</span> Energy Solutions
                                </h2>

                                <a href="{{ url('contact') }}" class="ht_btn ht_btn2">
                                    <span>
                                        Explore Now
                                        <img src="{{ asset('assets/frontend/img/icon/arrow-black.svg') }}" alt="Arrow">
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="hero__media">
                    <div class="call__box">
                        <div class="icon mr-10">
                            <img src="{{ asset('assets/frontend/img/icon/icon-22c.svg') }}" alt="Phone">
                        </div>

                        <div class="call__content pt-10">
                            <h5 class="call__title">Call For Support</h5>
                            <h4 class="call__number">(603) 555-01239</h4>
                        </div>
                    </div>
                </div>

                <div class="social_media">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>

                <img class="shapes shapes__1"
                    src="{{ asset('assets/frontend/img/shape/hero-half-circle-1c.svg') }}"
                    alt="Shape One">
            </section>
        </div>
        <!-- Slide 5 -->
        <div class="swiper-slide">
            <section class="main__slider__section2 pt-300 pb-205 pt-md-200 pb-md-105"
                data-background="{{ asset('assets/frontend/img/hero/hero-main-5a.jpg') }}">

                <div class="circular__box">
                    <img class="circular__text"
                        src="{{ asset('assets/frontend/img/hero/circular-text-3c.png') }}"
                        alt="Circular Text">

                    <img class="circular__img"
                        src="{{ asset('assets/frontend/img/hero/icon-1c.svg') }}"
                        alt="Icon">
                </div>

                <div class="blur__box"></div>

                <div class="container">
                    <div class="row align-items-center justify-content-center">
                        <div class="col-lg-10">
                            <div class="theme__content text-center mt-185">
                                <h2 class="main__title mb-60">
                                    Embracing <span>Renewable</span> Energy Solutions
                                </h2>

                                <a href="{{ url('contact') }}" class="ht_btn ht_btn2">
                                    <span>
                                        Explore Now
                                        <img src="{{ asset('assets/frontend/img/icon/arrow-black.svg') }}" alt="Arrow">
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="hero__media">
                    <div class="call__box">
                        <div class="icon mr-10">
                            <img src="{{ asset('assets/frontend/img/icon/icon-22c.svg') }}" alt="Phone">
                        </div>

                        <div class="call__content pt-10">
                            <h5 class="call__title">Call For Support</h5>
                            <h4 class="call__number">(603) 555-01239</h4>
                        </div>
                    </div>
                </div>

                <div class="social_media">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>

                <img class="shapes shapes__1"
                    src="{{ asset('assets/frontend/img/shape/hero-half-circle-1c.svg') }}"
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
                            <h2 class="section__title__one">Empowering industries with innovative solutions, we
                                revolutionize factory operations for enhanced efficiency and productivity.</h2>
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
                                <img class="back-icon" src="{{ asset('assets/frontend/img/icon/icon-1w.svg') }}"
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
                                <img class="back-icon" src="{{ asset('assets/frontend/img/icon/icon-2w.svg') }}"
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
                                <img class="back-icon" src="{{ asset('assets/frontend/img/icon/icon-3w.svg') }}"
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
                                <img class="back-icon" src="{{ asset('assets/frontend/img/icon/icon-4w.svg') }}"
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

    <!-- cta__area start -->
    @include('frontend.partials.cta')
    <!-- cta__area end -->
		</main>


		<!--footer-area start-->
		@include('frontend.partials.footer')
		<!--footer-area end-->

		@include('frontend.partials.catalogue-modal')

         <!--Start of Tawk.to Script-->
    <script type="text/javascript">
    var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
    (function(){
    var s1=document.createElement("script"),
    s0=document.getElementsByTagName("script")[0];

    s1.async=true;
    s1.src='https://tawk.to/b522c397c8ec50a61583fb5b0e31924568f20cc6';

    s1.charset='UTF-8';
    s1.setAttribute('crossorigin','*');

    s0.parentNode.insertBefore(s1,s0);
    })();
    </script>
    <!--End of Tawk.to Script-->

	</div>

	<!-- JS here -->
@include('frontend.partials.foot')
@stack('scripts')



</body>


<!-- Mirrored from factry.vercel.app/about.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 15 May 2026 10:52:07 GMT -->
</html>



