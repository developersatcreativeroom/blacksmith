@extends('frontend.layouts.app')

@section('content')

 <!-- Page Title Area Start -->
<section class="page-title-area">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="page-title-wrapper text-center">
                    <h1 class="page-title">Gallery</h1>

                    <ul class="breadcrumb justify-content-center">
                        <li><a href="{{ route('home.index') }}">Home</a></li>
                        <li><a href="{{ route('about.index') }}">Company</a></li>
                                <li class="active" aria-current="page">Gallery</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
    <!--page-title-area end-->

  


    <!-- gallery section start -->
    <section class="gallery-area pt-140 pb-120 pt-lg-100 pb-lg-80">

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="section__title text-center mb-60">
                        <h2 class="section__title__one mb-25">Explore Our Journey Through Powerful Visuals</h2>
                    </div>
                </div>
            </div>
            <div class="row g-3">

                @php

                 // Nicon gallery images commented out
                 $galleryImages = [
                        // '1.jpg',
                        // '1.png',
                        // '2.png',
                        // '3.png',
                        // '4.png',
                        // '5.png',
                        // '6.png',
                        // '7.png',
                        // '8.png',
                        // '9.jpg',
                        // '10.jpg',
                        
                    ];

                @endphp


                @foreach ($galleryImages as $image)
                    <div class="col-lg-6 col-md-6 col-sm-4 col-6">

                        <div class="gallery-item">

                            <a href="{{ asset('assets/galleries/' . $image) }}" class="gallery-popup">

                                <img src="{{ asset('assets/galleries/' . $image) }}" alt="Gallery Image">

                            </a>

                        </div>

                    </div>
                @endforeach

            </div>

        </div>

    </section>
    <!-- gallery section end -->


    @include('frontend.partials.cta')
@endsection
@push('scripts')
<script>
$(document).ready(function () {

    $('.gallery-popup').magnificPopup({
        type: 'image',
        gallery: {
            enabled: true
        },
        closeBtnInside: false,
        removalDelay: 200,
        mainClass: 'mfp-fade'
    });

});
</script>
@endpush



