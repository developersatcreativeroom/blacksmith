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
                        <li><a href="{{ route('events.index') }}">News</a></li>
                        <li class="active" aria-current="page">Trade Events</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!--page-title-area end-->


<!-- Trade Events Section -->
<section class="trade-events-area pt-140 pb-120 pt-lg-100 pb-lg-80">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-7 col-lg-8">

                <div class="section__title text-center mb-70">

                    <h2 class="section__title__one mb-25">
                        Connecting Industries Through Global Trade Events
                    </h2>

                    <p>
                        Explore our participation in exhibitions, industrial expos and international trade fairs showcasing innovation, technology and manufacturing excellence.
                    </p>

                </div>

            </div>

        </div>

        <div class="row">

            @forelse($blogs as $blog)

                <div class="col-lg-6 mb-40">

                    <div class="trade-event-card">

                        <div class="trade-event-thumb">

                            <a href="{{ route('events.details', $blog->slug) }}">

                                <img
                                    src="{{ \App\Helper::fileUrl($blog->image) }}"
                                    alt="{{ $blog->title }}">

                            </a>

                        </div>

                        <div class="trade-event-content">

                                <div class="event-meta">
    <!--<span><strong>Date:</strong>-->
    <!--    {{ \Carbon\Carbon::parse($blog->event_start_date)->format('d M Y') }}-->
    <!--    @if($blog->event_end_date)-->
    <!--        - {{ \Carbon\Carbon::parse($blog->event_end_date)->format('d M Y') }}-->
    <!--    @endif-->
    <!--</span>-->

    <!--<span class="mx-3">|</span>-->

    <span><strong>Venue:</strong> {{ $blog->venue }}</span>

    <span class="mx-3">|</span>

    <span>
        <strong>Location:</strong>
        {{ collect([$blog->city, $blog->state, $blog->country])->filter()->implode(', ') }}
    </span>


                            </div>

                            <h3>

                                <a href="{{ route('events.details', $blog->slug) }}">

                                    {{ $blog->title }}

                                </a>

                            </h3>

                            <p>

                                {{ \Illuminate\Support\Str::limit(strip_tags($blog->short_description),150) }}

                            </p>

                            <a href="{{ route('events.details', $blog->slug) }}" class="event-btn">

                                Explore Event

                                <i class="bi bi-arrow-right"></i>

                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="alert alert-info text-center">

                        No trade events found.

                    </div>

                </div>

            @endforelse

        </div>

        @if($blogs->hasPages())
            <div class="row">
                <div class="col-12 mt-30">
                    {{ $blogs->links() }}
                </div>
            </div>
        @endif

    </div>

</section>
<!-- Trade Events Section End -->


<!-- Event Highlight Section -->
<!--<section class="event-highlight-area pb-120 pb-lg-80">-->

<!--    <div class="container">-->

<!--        <div class="event-highlight-box">-->

<!--            <div class="row align-items-center">-->

<!--                <div class="col-lg-7">-->

<!--                    <div class="event-highlight-content">-->

<!--                        <span class="sub-title">-->
<!--                            Upcoming Exhibition-->
<!--                        </span>-->

<!--                        <h2>-->
<!--                            Meet Us At The Next Global Manufacturing Expo-->
<!--                        </h2>-->

<!--                        <p>-->
<!--                            Join us to experience our latest industrial technologies, innovative machinery solutions and expert engineering services at one of the world's leading manufacturing exhibitions.-->
<!--                        </p>-->

<!--                        <a href="{{ route('enquiries.index') }}" class="ht_btn hover-bg">-->
<!--                            Book Meeting-->
<!--                        </a>-->

<!--                    </div>-->

<!--                </div>-->

<!--                <div class="col-lg-5">-->

<!--                    <div class="event-highlight-image">-->

<!--                        <img-->
<!--                            src="{{ asset('assets/frontend/img/team/team-8d.jpg') }}"-->
<!--                            alt="Upcoming Trade Event">-->

<!--                    </div>-->

<!--                </div>-->

<!--            </div>-->

<!--        </div>-->

<!--    </div>-->

<!--</section>-->
<!-- Event Highlight Section End -->

@include('frontend.partials.cta')

@endsection