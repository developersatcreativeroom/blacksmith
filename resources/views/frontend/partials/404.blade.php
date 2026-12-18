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

<!-- =========================
     404 ERROR PAGE END
========================= -->

<style>
/* =========================
   404 PAGE CSS
========================= */

.error__page {
    background: #0b0b0b;
    position: relative;
}

.error__title {
    font-size: 220px;
    line-height: 1;
    font-weight: 800;
    color: #fff;
    margin-bottom: 10px;
    text-shadow: 0 0 30px rgba(145, 59, 255, 0.4);
    animation: float 3s ease-in-out infinite;
}

.error__subtitle {
    color: #fff;
    font-size: 42px;
    font-weight: 700;
}

.error__text {
    color: rgba(255,255,255,0.7);
    font-size: 18px;
    max-width: 650px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.8;
}

.error-btn-secondary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 60px;
    padding: 0 35px;
    border: 1px solid rgba(255,255,255,0.15);
    color: #fff;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(10px);
}

.error-btn-secondary:hover {
    background: #913BFF;
    border-color: #913BFF;
    color: #fff;
}

.error-shape {
    position: absolute;
    border-radius: 50%;
    filter: blur(100px);
    opacity: 0.35;
}

.shape-1 {
    width: 350px;
    height: 350px;
    background: #913BFF;
    top: -80px;
    left: -100px;
}

.shape-2 {
    width: 300px;
    height: 300px;
    background: #ff6600;
    bottom: -80px;
    right: -80px;
}

.shape-3 {
    width: 200px;
    height: 200px;
    background: #ff7b00;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

@keyframes float {
    0% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-12px);
    }
    100% {
        transform: translateY(0px);
    }
}

/* Responsive */
@media (max-width: 991px) {

    .error__title {
        font-size: 160px;
    }

    .error__subtitle {
        font-size: 34px;
    }
}

@media (max-width: 767px) {

    .error__title {
        font-size: 110px;
    }

    .error__subtitle {
        font-size: 28px;
    }

    .error__text {
        font-size: 16px;
    }

    .ht_btn,
    .error-btn-secondary {
        width: 100%;
    }
}
</style>
			
@endsection