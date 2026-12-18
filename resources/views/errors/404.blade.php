@extends('frontend.layouts.app')
@section('content')
   <!-- =========================
     404 ERROR PAGE START
========================= -->
<section class="error__page black-bg position-relative d-flex align-items-center justify-content-center overflow-hidden"
    style="min-height: 100vh;">

    <!-- Background Shapes -->
    <div class="position-absolute top-0 start-0 w-100 h-100">
        <div class="error-shape shape-1"></div>
        <div class="error-shape shape-2"></div>
        <div class="error-shape shape-3"></div>
    </div>

    <div class="container position-relative z-1">
        <div class="row justify-content-center">
            <div class="col-xl-7 col-lg-9">
                <div class="error__content text-center">

                    <!-- 404 Number -->
                    <h1 class="error__title">404</h1>

                    <!-- Subtitle -->
                    <h2 class="error__subtitle mb-20">
                        Oops! Page Not Found
                    </h2>

                    <!-- Description -->
                    <p class="error__text mb-45">
                        The page you are looking for might have been removed,
                        had its name changed, or is temporarily unavailable.
                    </p>

                    <!-- Buttons -->
                    <div class="d-flex flex-wrap align-items-center justify-content-center gap-3">

                        <a href="{{ url('/') }}" class="ht_btn">
                            <span>
                                Back To Home
                                <img src="{{ asset('assets/img/icon/arrow1.svg') }}" alt="">
                            </span>
                        </a>

                        <a href="{{ url()->previous() }}" class="error-btn-secondary">
                            Go Back
                        </a>

                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

			
@endsection