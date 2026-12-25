@extends('frontend.layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/home-premium.css') }}?v=20261223f" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/about-premium.css') }}?v=20261218" />
@endpush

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

    @php
        $img = fn ($path) => asset('assets/frontend/img/' . $path);
        $sectors = [
            ['icon' => 'fa-mountain', 'name' => 'Mining and Resources'],
            ['icon' => 'fa-oil-can', 'name' => 'Oil and Gas'],
            ['icon' => 'fa-truck-moving', 'name' => 'Transport and Heavy Equipment'],
            ['icon' => 'fa-tractor', 'name' => 'Agriculture'],
            ['icon' => 'fa-industry', 'name' => 'Manufacturing and Industrial Processing'],
            ['icon' => 'fa-hard-hat', 'name' => 'Construction and Infrastructure'],
        ];
    @endphp

    <div class="bk-home bk-aboutpg">

        <!-- Intro -->
        <section class="bk-section bk-about">
            <span class="bk-watermark" aria-hidden="true">ENGINEERED</span>
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6" data-aos="fade-right" data-aos-duration="900">
                        <div class="bk-collage">
                            <div class="bk-collage__main">
                                <img src="{{ $img('case/case-3a.jpg') }}" alt="Blacksmith Engineering welding and fabrication" loading="lazy">
                            </div>
                            <div class="bk-collage__sub">
                                <img src="{{ $img('case/project-9d.jpg') }}" alt="Steel fabrication materials" loading="lazy">
                            </div>
                            <span class="bk-collage__dots" aria-hidden="true"></span>
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-left" data-aos-duration="900">
                        <h2 class="bk-heading bk-ab-intro__title">Engineering Excellence. Manufacturing Expertise. <span>Complete Industrial Solutions.</span></h2>
                        <p class="bk-lead bk-ab-intro__lead">At Blacksmith Engineering, we believe great manufacturing begins with great engineering. We are an engineering-led metal fabrication and industrial solutions company, bringing together engineering design, structural analysis, advanced manufacturing and practical fabrication expertise to deliver solutions that meet the demanding requirements of modern industry.</p>
                        <p class="bk-ab-text">Established with a commitment to engineering excellence, quality workmanship and customer-focused delivery, Blacksmith brings a comprehensive approach to industrial engineering and fabrication. Our capabilities extend from initial concepts and detailed engineering design through to precision manufacturing, fabrication, inspection and final delivery. By integrating engineering knowledge with practical manufacturing capabilities, we transform ideas, technical requirements and complex challenges into functional, reliable and purpose-built solutions.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Engineering at Our Core -->
        <section class="bk-section bk-ab-core">
            <div class="container">
                <div class="row align-items-center g-5 flex-lg-row-reverse">
                    <div class="col-lg-6" data-aos="fade-left" data-aos-duration="900">
                        <div class="bk-ab-media">
                            <img src="{{ $img('service/service-14d.jpg') }}" alt="Engineering design and simulation" loading="lazy">
                            <span class="bk-ab-media__icon"><i class="fal fa-drafting-compass"></i></span>
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-right" data-aos-duration="900">
                        <span class="bk-ab-num">01</span>
                        <h2 class="bk-heading">Engineering at <span>Our Core</span></h2>
                        <p class="bk-ab-text">Engineering is fundamental to everything we do. We go beyond conventional drafting and fabrication by incorporating detailed 3D modelling, structural analysis and engineering simulation into our design approach. Using advanced engineering software and finite element analysis (FEA), we assess structural behaviour under defined loading conditions, evaluate design performance and develop solutions suited to their intended applications.</p>
                        <p class="bk-ab-text">Whether developing a new product, engineering a heavy-duty transport frame, designing lifting equipment or recreating an obsolete component through reverse engineering, we approach every project with careful consideration of functionality, structural integrity, safety and long-term performance.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Manufacturing & Fabrication -->
        <section class="bk-section bk-section--dark bk-ab-mfg">
            <div class="bk-process__bg" style="background-image: url('{{ $img('video/video-bg-2b.jpg') }}');"></div>
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-5">
                        <span class="bk-ab-num bk-ab-num--light">02</span>
                        <h2 class="bk-heading bk-heading--light">Comprehensive Manufacturing &amp; <span>Fabrication Capabilities</span></h2>
                    </div>
                    <div class="col-lg-7">
                        <div class="bk-ab-glass" data-aos="fade-up" data-aos-duration="900">
                            <div class="bk-ab-glass__item">
                                <span class="bk-ab-glass__icon"><i class="fal fa-layer-group"></i></span>
                                <p>Our manufacturing capabilities encompass a broad range of sheet metal and structural fabrication requirements, working primarily with carbon steel, stainless steel and aluminium.</p>
                            </div>
                            <div class="bk-ab-glass__item">
                                <span class="bk-ab-glass__icon"><i class="fal fa-cogs"></i></span>
                                <p>From CNC laser cutting and precision metal forming to welding, structural fabrication and complete equipment manufacturing, we bring multiple manufacturing capabilities together to deliver integrated solutions. Our product portfolio extends across industrial transport frames, lifting equipment, access systems, storage solutions, workshop equipment, custom machinery components and specialised fabricated assemblies.</p>
                            </div>
                            <div class="bk-ab-glass__item">
                                <span class="bk-ab-glass__icon"><i class="fal fa-tools"></i></span>
                                <p>We also provide customised engineering and manufacturing solutions for applications where standard products or conventional approaches are not sufficient.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sectors -->
        {{-- Sectors commented out to shorten the about page
        <section class="bk-section bk-ab-sectors">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-9">
                        <span class="bk-ab-num">03</span>
                        <h2 class="bk-heading mx-auto">Serving Diverse <span>Industrial Sectors</span></h2>
                        <p class="bk-lead">We understand that every industry presents different engineering challenges, operational demands and performance expectations. Our solutions are developed to support a diverse range of sectors, including:</p>
                    </div>
                </div>
                <ul class="bk-ab-sectors__grid">
                    @foreach ($sectors as $sector)
                        <li class="bk-ab-sector" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                            <span class="bk-icon-tile"><i class="fal {{ $sector['icon'] }}"></i></span>
                            <span>{{ $sector['name'] }}</span>
                        </li>
                    @endforeach
                </ul>
                <p class="bk-ab-sectors__note">Regardless of the industry or application, our focus remains on understanding the client's requirements and delivering solutions that are practical, technically sound and fit for purpose.</p>
            </div>
        </section>
        --}}

        <!-- Quality -->
        {{-- Quality commented out to shorten the about page
        <section class="bk-section bk-ab-quality">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6" data-aos="fade-right" data-aos-duration="900">
                        <div class="bk-ab-media">
                            <img src="{{ $img('service/service-12c.jpg') }}" alt="Quality inspection" loading="lazy">
                            <span class="bk-ab-media__icon"><i class="fal fa-clipboard-check"></i></span>
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-left" data-aos-duration="900">
                        <span class="bk-ab-num">04</span>
                        <h2 class="bk-heading">Quality Without <span>Compromise</span></h2>
                        <p class="bk-ab-highlight">At Blacksmith, quality is not simply a final inspection activity; it is an integral part of our entire engineering and manufacturing process.</p>
                        <p class="bk-ab-text">From material selection and engineering design through to fabrication, welding, inspection and final verification, we maintain a strong focus on workmanship, dimensional accuracy and compliance with applicable standards and project specifications.</p>
                        <p class="bk-ab-text">Every completed product undergoes appropriate quality checks against defined client requirements and acceptance criteria before being approved for dispatch. We believe that the quality of our work should be evident not only in the finished product but throughout the process that brings it to life.</p>
                    </div>
                </div>
            </div>
        </section>
        --}}

        <!-- One Partner -->
        <section class="bk-section bk-ab-partner">
            <div class="container">
                <div class="bk-ab-partner__box">
                    <div class="row g-0">
                        <div class="col-lg-5 order-lg-2">
                            <div class="bk-ab-partner__media" style="background-image: url('{{ $img('service/service-10c.jpg') }}');">
                                <span class="bk-ab-partner__icon"><i class="fal fa-handshake"></i></span>
                            </div>
                        </div>
                        <div class="col-lg-7 order-lg-1">
                            <div class="bk-ab-partner__body">
                                <span class="bk-ab-num">03</span>
                                <h2 class="bk-heading">One Partner. <span>Complete Project Responsibility.</span></h2>
                                <p class="bk-ab-text">We recognise the challenges clients face when coordinating multiple suppliers for engineering, manufacturing and fabrication requirements. Our integrated business model brings these capabilities together, providing clients with a coordinated solution from initial enquiry and engineering development through to manufacturing, quality assurance and final delivery.</p>
                                <p class="bk-ab-text">Whether it involves a single precision-engineered component, a customised industrial product or a complete fabrication project, we approach every requirement with the same commitment to engineering integrity, manufacturing quality and dependable delivery.</p>
                                <p class="bk-ab-highlight mb-0">At Blacksmith Engineering, we do more than manufacture products. We engineer solutions, solve practical industrial challenges and build lasting value through the work we deliver.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Tagline -->
        {{-- Tagline commented out to shorten the about page
        <section class="bk-statement bk-ab-tagline" style="background-image: url('{{ $img('case/project-15d.jpg') }}');">
            <div class="container">
                <div class="bk-statement__inner" data-aos="zoom-in" data-aos-duration="900">
                    <h2>BLACKSMITH ENGINEERING — <span>ENGINEERED WITH PURPOSE.</span> BUILT WITH PRECISION. DELIVERED WITH CONFIDENCE.</h2>
                </div>
            </div>
        </section>
        --}}

    </div>

    
    <!-- testimonial__area start -->
    {{-- Testimonials commented out to shorten the about page
     <section class="testimonial__area">
        <div class="testimonial__section__wrapper2 pb-80 pb-lg-60 pt-80">
            <img class="shapes__1" src="{{ asset('assets/frontend/img/shape/faq-line-5a.svg') }}" alt="Shape">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-5 col-lg-6">
                        <div class="section__title text-center mb-50">
                            <h4 class="sub__title__one mb-20">Testimonials</h4>
                            <h2 class="section__title__one">What Our Customers Say About Blacksmith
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
        <p class="testmonial__desc">“The fabricated frames were built exactly to our drawings. Welding quality and finish exceeded our expectations.”</p>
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
                <h5 class="author__designation text-body">Project Engineer</h5>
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
        <p class="testmonial__desc">“Their engineering team reviewed our design before fabrication and suggested practical improvements. A genuinely engineering-led partner.”</p>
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
        <p class="testmonial__desc">“They reverse engineered an obsolete component from a sample part and delivered drawings and a replacement that fitted first time.”</p>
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
        <p class="testmonial__desc">“We&#x27;ve been using their equipment daily for months without any issues. Highly durable and perfect for heavy-duty site work.”</p>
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
                <h5 class="author__designation text-body">Operations Supervisor</h5>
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
        <p class="testmonial__desc">“Laser-cut and bent parts arrived accurate and consistent across the whole batch. The overall workmanship is truly impressive.”</p>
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
        <p class="testmonial__desc">“Reliable products backed by professional support. Delivery was on time and installation on site was straightforward.”</p>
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
        <p class="testmonial__desc">“One supplier for design, cutting, bending and welding made our project far simpler to manage.”</p>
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
                <h5 class="author__designation text-body">Design Engineer</h5>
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
        <p class="testmonial__desc">“Their 3D modelling and structural analysis gave us confidence in the design before a single part was cut.”</p>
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
        <p class="testmonial__desc">“Every fabricated assembly we&#x27;ve ordered has performed exactly as specified. Durable construction and outstanding engineering.”</p>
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
                <h5 class="author__designation text-body">Site Supervisor</h5>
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
        <p class="testmonial__desc">“Even complex fabricated assemblies were delivered with excellent dimensional accuracy and clean welds.”</p>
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
        <p class="testmonial__desc">“Clear communication, sound engineering and on-time delivery. Inspection reports were provided with the job.”</p>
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
                <h5 class="author__designation text-body">Workshop Owner</h5>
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
                <h5 class="author__designation text-body">Senior Mechanical Engineer</h5>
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
        <p class="testmonial__desc">“The custom storage racks are solid, well finished and built to suit our space. Highly recommended.”</p>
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
        <p class="testmonial__desc">“We&#x27;ve integrated several of their fabricated skids and frames into our operations, and the performance has been outstanding.”</p>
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
        <p class="testmonial__desc">“Quality workmanship at a fair price. Our workshop equipment was fabricated to a very high standard.”</p>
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
                <h5 class="author__designation text-body">Fabrication Workshop Manager</h5>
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
        <p class="testmonial__desc">“Outstanding workmanship, precision, and long-term durability. One of the best investments we&#x27;ve made for our facility.”</p>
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
    --}}
    <!-- testimonial__area end -->

    <!-- cta__area start -->
    @include('frontend.partials.cta')
    <!-- cta__area end -->
@endsection
