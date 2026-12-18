@extends('frontend.layouts.app')
@section('content')

<!-- Page Title Area Start -->
    <section class="page-title-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-wrapper text-center">
                        <h1 class="page-title">Trade Events</h1>

                        <ul class="breadcrumb justify-content-center">
                            <li><a href="{{ route('home.index') }}">Home</a></li>
                            <li><a href="{{ route('blogs.index') }}">Trade Events</a></li>
                            {{-- <li><a
                                    href="{{ route('blogs.index', ['category_uuid' => $event->category->uuid]) }}">{{ $event->category->name }}</a>
                            </li> --}}
                            <li class="active" aria-current="page">{{ $event->title }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--page-title-area end-->


  

   
    <section class="blog__details__area pt-180 pt-lg-120 pb-170 pb-lg-110">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="blog__details__wrapper">
                        <h2 class="blog__title__big mb-10">{{ $event->title }}</h2>
                        <div class="blog__meta mb-25">
                            <a class="text-theme" href="#">{{ $event->title }} </a>
                            <a class="date-text text-body" href="#">
                                / {{ \Carbon\Carbon::parse($event->post_date)->format('d M Y') }}
                            </a>
                          
                        </div>
                        <img class="w-100 mb-30" src="{{ \App\Helper::fileUrl($event->image) }}" alt="Blog">
                        <figure class="author-blockquote mb-50">
    <figcaption class="blockquote-footer event-meta">
    <span><strong>Date:</strong>
        {{ \Carbon\Carbon::parse($event->event_start_date)->format('d M Y') }}
        @if($event->event_end_date)
            - {{ \Carbon\Carbon::parse($event->event_end_date)->format('d M Y') }}
        @endif
    </span>

    <span class="mx-3">|</span>

    <span><strong>Venue:</strong> {{ $event->venue }}</span>

    <span class="mx-3">|</span>

    <span>
        <strong>Location:</strong>
        {{ collect([$event->city, $event->state, $event->country])->filter()->implode(', ') }}
    </span>
</figcaption>

    <blockquote class="blockquote">
        <p>{!! $event->description !!}</p>
        <!--<img src="{{ asset('assets/frontend/img/icon/quotation-2c.svg') }}" alt="">-->
    </blockquote>
</figure>
                        
                    </div>
                </div>
        <!--        
        </div>
        </div>
    </section>
    <!-- blog__details__area end -->

    <!-- cta__area start -->
    @include('frontend.partials.cta')
    <!-- cta__area end -->
@endsection
