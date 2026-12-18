@extends('frontend.layouts.app')

@section('content')
    <!-- Page Title Area Start -->
    <section class="page-title-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-wrapper text-center">
                        <h1 class="page-title">Videos</h1>

                        <ul class="breadcrumb justify-content-center">
                            <li><a href="{{ route('home.index') }}">Home</a></li>
                            <li><a href="{{ route('about.index') }}">Company</a></li>
                            <li class="active" aria-current="page">Videos</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--page-title-area end-->




    <!-- video gallery section start -->
    <section class="video-gallery-area pt-140 pb-120 pt-lg-100 pb-lg-80">

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-lg-6">

                    <div class="section__title text-center mb-60">

                        <h2 class="section__title__one mb-25">
                            Experience Innovation Through Motion
                        </h2>

                        {{-- <p>
                            Watch our machines, projects, and industrial excellence in action.
                        </p> --}}

                    </div>

                </div>

            </div>


          

            @php

                // Nicon videos commented out
                $videos = [
                    // [
                    // 'youtube_id' => 'HZUSG5UQ6bw',
                    // 'title' => 'Blacksmith @ Tagma Die & Mould 2026, Mumbai, India.',
                    // ],

                    // [
                    // 'youtube_id' => '5vYHnP4Mw_U',
                    // 'title' => 'Nicon Precision Modular Vice',
                    // ],

                    // [
                    // 'youtube_id' => '5GVHo-1cl94',
                    // 'title' => 'Nicon 5 Axis Vises',
                    // ],

                    // [
                    // 'youtube_id' => '9qUZ_94T0z0',
                    // 'title' => 'Blacksmith @ IMTEX 2025',
                    // ],

                    // [
                    // 'youtube_id' => 'wqxqYfxIaZM',
                    // 'title' => 'Nicon Precision Vices @ Amtex 2026,Greater Noida,India',
                    // ],

                    // [
                    // 'youtube_id' => 'Wjs0iYK7h28',
                    // 'title' => 'Nicon Hydraulic Machine Vice',
                    // ],
                ];

            @endphp


            <div class="row g-4">

                @foreach ($videos as $item)
                    <div class="col-lg-4 col-md-6">

                        <div class="video-card">

                            <div class="video-thumb">
                                <iframe width="100%" height="250"
                                    src="https://www.youtube.com/embed/{{ $item['youtube_id'] }}"
                                    title="{{ $item['title'] }}" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen>
                                </iframe>
                            </div>

                            <div class="video-content">

                                <h4>
                                    {{ $item['title'] }}
                                </h4>

                            </div>

                        </div>

                    </div>
                @endforeach

            </div>

        </div>

    </section>
    <!-- video gallery section end -->


    @include('frontend.partials.cta')
@endsection
