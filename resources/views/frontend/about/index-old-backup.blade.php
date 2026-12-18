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
        <div class="about__section__wrapper2 pt-100  pt-lg-20 pb-lg-40 pb-md-20">
            <img class="about__shape__1" src="{{ asset('assets/frontend/img/shape/about-line-2a.svg') }}" alt="About Shape">
            <div class="container">
                <div class="row align-items-center">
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

                                <p><em>Precision. Integrity. Innovation. Since 1979.</em></p>
                                <p>Blacksmith are specialized workholding solutions engineered specifically to meet the high-rigidity and high-clamping-force demands of modern CNC milling and machining operations. Since our inception in 1979, we have transitioned from a local pioneer into a global contender, combining decades of artisanal expertise with state-of-the-art CNC technology. Our commitment is simple: to provide the global manufacturing industry with Precision Vices that offer "full value for money" through unmatched durability and micron-level accuracy.</p>
 




                                {{-- <h4 class="sub__title__one mb-0">1. Executive Summary</h4> --}}
                                {{-- <p>Y.H. Tools Manufacturers Pvt . Ltd., formerly known as Nicon Precision Vices, is a premier Indian engineering company specializing in the design, development, and manufacture of high-precision vices and work holding solutions. Since our inception in 1979, we have transitioned from a local pioneer into a global contender, combining decades of artisanal expertise with state-of-the-art CNC technology. Our commitment is simple: to provide the global manufacturing industry with Precision Vices that offer "full value for money" through unmatched durability and micron-level accuracy.
                                </p> --}}

                                <p>Y H Tools Manufacturers Pvt Ltd.is a premier Indian engineering company specializing in the
design, development, and manufacture of high-precision vices and work holding solutions under
brand name Nicon Precision Vices.</p>

<h4 class="sub__title__one mb-15">Our History</h4>
                            <p class="mb-15">The legacy of Nicon Precision Vices is a testament to the power of vision and persistence.
                            </p>

                                {{-- <h4 class="sub__title__one mb-15">Evolution & Growth</h4>
                            <p>Through the 1990s and 2000s, Nicon Precision Vices underwent a significant transformation. As the industrial landscape shifted from manual machining to Computer Numerical Control (CNC), we did not just adapt—we led. Today, that small workshop has grown into a sophisticated manufacturing plant, serving thousands of delighted clients across India and international borders.</p> --}}

                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">

                    <div class="col-lg-12 col-md-12">
                       
                            
                            <p class="mb-15"><strong>The Founder's Vision (1979)</strong><br>
                                In 1979, the Late Mr. Harbans Singh laid the foundation of the company on what could only be described as a "microscopic scale." In an era where precision tooling in India was in its infancy, Mr. Singh recognized a critical gap in the market for reliable work-holding devices.
                           Under his strong leadership and "firm devotion," he assembled a core team of highly skilled laborers who were more than just employees; they were pioneers. Together, they mastered the art of the Vice—the fundamental heartbeat of any machining process.
                            </p>
                        
                    </div>

                    <div class="col-lg-12 col-md-12">
                         <h4 class="sub__title__one mb-15">Manufacturing Excellence & Infrastructure</h4>
                            <p class="mb-15">At Nicon Precision Vices, we believe that high-quality output is a direct result of high-quality input. We have eliminated the risks associated with outsourcing by bringing the entire manufacturing lifecycle under one roof.</p>
                            <p class="mb-10"><strong>In-House Technical Capabilities</strong><br>
                                Our facility is equipped with a powerhouse of modern machinery, enabling us to control every variable of the production process:</p>
                    </div>
                </div>
                <div class="row mt-20">
                    <div class="col-lg-4 col-md-4"> 
                        <div class="about__info__card h-100">
                           <h4 class="sub__title__one mb-15">CNC Milling & Turning</h4>
                            <p class="mb-15">Our multi-axis CNC machines allow us to produce complex geometries with repeatable precision, ensuring that every vice body and component is perfectly squared and aligned.</p>
                               
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4"> 
                        <div class="about__info__card h-100">
                           <h4 class="sub__title__one mb-15">Surface Grinding</h4>
                            <p class="mb-15">We employ high-precision grinding techniques to achieve the critical flatness and parallelism required for professional-grade work-holding.</p>
                               
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4"> 
                        <div class="about__info__card h-100">
                           <h4 class="sub__title__one mb-15">Vertical Integration</h4>
                            <p class="mb-15">Because we "control and process the quality of precision ourselves," we can guarantee that only flawless products reach the packaging stage.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about__area end -->

    <!-- philosophy__area start -->
    <section class="philosophy__area pt-100 pb-90 pt-lg-70 pb-lg-50">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section__title text-center mb-55">
                        <h4 class="sub__title__one text-theme mb-15">Product Philosophy</h4>
                        <h2 class="section__title__one mb-20">The Pillars of Quality</h2>
                        <p>The name Nicon Precision Vices is synonymous with Quality. We define quality through three specific lenses:</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="pillar__card mb-30">
                        <span class="pillar__numeral">I</span>
                        <div class="pillar__icon">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <h3 class="pillar__title">Precision & Accuracy</h3>
                        <p>In the world of CNC machining, a fraction of a microns can be the difference between a perfect part and scrap metal. Our vices are engineered to provide maximum clamping force without sacrificing alignment, ensuring your workpieces stay exactly where they belong.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="pillar__card mb-30">
                        <span class="pillar__numeral">II</span>
                        <div class="pillar__icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h3 class="pillar__title">Durability & Longevity</h3>
                        <p>We do not build Vices for the short term. By using premium raw materials and advanced heat-treatment processes, our products are famously "long-lasting." They are built to endure the harsh environments of high-speed machining.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="pillar__card mb-30">
                        <span class="pillar__numeral">III</span>
                        <div class="pillar__icon">
                            <i class="bi bi-currency-exchange"></i>
                        </div>
                        <h3 class="pillar__title">Economic Value</h3>
                        <p>We understand the "great environment of the international market" where margins are tight. Our products are competitively priced, ensuring that even the smallest workshops can access world-class Vices without overextending their capital.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- philosophy__area end -->

    <!-- rd__area start -->
    <section class="rd__area grey-bg pt-100 pb-90 pt-lg-70 pb-lg-50">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section__title text-center mb-55">
                        <h4 class="sub__title__one text-theme mb-15">Research, Development & Innovation</h4>
                        <h2 class="section__title__one mb-20">The Engine of Our Future Growth</h2>
                        <p>The market never stands still, and neither do we. Our Research & Development (R&D) Department is the engine of our future growth.</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6 mb-30">
                    <div class="rd__card mb-30">
                        <div class="rd__icon">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>
                        <h3 class="rd__title">Continuous Improvement</h3>
                        <p>We take existing, successful products and look for ways to make them lighter, stronger, or easier to use.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-30">
                    <div class="rd__card mb-30">
                        <div class="rd__icon">
                            <i class="bi bi-lightbulb"></i>
                        </div>
                        <h3 class="rd__title">New Product Development</h3>
                        <p>By monitoring global trends in the aerospace, automotive, and defence manufacturing sectors, our R&D team develops new work-holding solutions that satisfy the "different demands" of modern industry.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-30">
                    <div class="rd__card mb-30">
                        <div class="rd__icon">
                            <i class="bi bi-cpu"></i>
                        </div>
                        <h3 class="rd__title">Technological Upgradation</h3>
                        <p>We regularly upgrade our internal software and hardware to keep pace with the changing global market scenario.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- rd__area end -->

    <!-- synergy__area start -->
    <section class="synergy__area pt-100 pb-90 pt-lg-70 pb-lg-50">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="section__title text-center mb-40">
                        <h4 class="sub__title__one text-theme mb-15">Organizational Synergy</h4>
                        <h2 class="section__title__one mb-20">The "Firm Management Team"</h2>
                        <p>A company is only as strong as its internal communication. At Nicon Precision Vices, we have broken down the silos often found in manufacturing. Our departments—Administrative, Financial, Sales, R&D, and Quality—operate as a singular, synchronized unit.</p>
                    </div>

                    <blockquote class="synergy__quote">
                        <p>Our team of quality monitors keeps a strict vigil on the production process, leaving no scope for loopholes.This synergy ensures that a customer's feedback provided to the Sales team is immediately communicated to R&D for product refinement, and vetted by the Quality team before the next batch is produced.</p>
                    </blockquote>
                </div>
            </div>
        </div>
    </section>
    <!-- synergy__area end -->

    <!-- global__area start -->
    <section class="global__area grey-bg pt-100 pb-90 pt-lg-70 pb-lg-50">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section__title text-center mb-55">
                        <h4 class="sub__title__one text-theme mb-15">Global Presence & Applications</h4>
                        <h2 class="section__title__one mb-20">Industries We Serve</h2>
                        <p>Our footprint is no longer limited to the Indian subcontinent. We have successfully built long-standing relations with customers in various countries, proving that Indian engineering can compete with the best in the world.</p>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="industry__card mb-30">
                        <div class="industry__icon"><i class="bi bi-truck"></i></div>
                        <h3 class="industry__title">Automotive</h3>
                        <p>High-volume component machining.</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="industry__card mb-30">
                        <div class="industry__icon"><i class="bi bi-bullseye"></i></div>
                        <h3 class="industry__title">Aerospace</h3>
                        <p>Precision holding for sensitive alloys.</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="industry__card mb-30">
                        <div class="industry__icon"><i class="bi bi-shield-lock"></i></div>
                        <h3 class="industry__title">Defense</h3>
                        <p>Rugged tooling for specialized manufacturing.</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="industry__card mb-30">
                        <div class="industry__icon"><i class="bi bi-gear"></i></div>
                        <h3 class="industry__title">Tool & Die</h3>
                        <p>The foundational accuracy required for mold making.</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="industry__card mb-30">
                        <div class="industry__icon"><i class="bi bi-tools"></i></div>
                        <h3 class="industry__title">General Engineering</h3>
                        <p>Reliable vices for everyday fabrication.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- global__area end -->

    <!-- commitment__area start -->
     <section class="synergy__area pt-100 pb-90 pt-lg-70 pb-lg-50">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="section__title text-center mb-40">
                        <h4 class="sub__title__one text-theme mb-15">Commitment to our Partners</h4>
                        <h2 class="section__title__one mb-20">Full Value For Your Money</h2>
                        <p>To our esteemed clients, we offer a simple promise: We give full value for your money. We don't just sell you a Vices; we provide you with the stability and precision you need to grow your own business.</p>
                        {{-- <p>As we continue to grow, we remain anchored by the values of our founder, ensuring that the "firm devotion" of 1979 remains present in every CNC vice we manufacture today.</p> --}}
                    </div>

                    <blockquote class="synergy__quote">
                        <p>As we continue to grow, we remain anchored by the values of our founder, ensuring that the "firm devotion" of 1979 remains present in every CNC vice we manufacture today.</p>
                    </blockquote>                </div>
            </div>
        </div>
    </section>
    <!-- commitment__area end -->

    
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
