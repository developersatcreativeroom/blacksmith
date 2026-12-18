@extends('frontend.layouts.app')
@section('content')

  <!-- Page Title Area Start -->
<section class="page-title-area">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="page-title-wrapper text-center">
                    <h1 class="page-title">Blog</h1>

                    <ul class="breadcrumb justify-content-center">
                        <li><a href="{{ route('home.index') }}">Home</a></li>
                                <li><a href="#">News</a></li>
                                <li class="active" aria-current="page">Blog</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
    <!--page-title-area end-->

    <!-- blog__area start -->
    <section class="blog__area pt-180 pt-lg-120 pb-170 pb-lg-120">
        <div class="container">
            <div class="section__title text-center mb-50">
                <h2 class="section__title__one">Our Recent Articles</h2>
            </div>
            <div class="row align-items-center justify-content-center">
                @foreach ($blogs as $item)
                    <div class="col-lg-4 col-md-6">

                        <div class="blog__one mb-30">

                            <div class="blog__thumb">

                                <a href="{{ route('blogs.details', ['uuid' => $item->uuid]) }}">

                                    <img class="w-100" src="{{ \App\Helper::fileUrl($item->image) }}" alt="{{ $item->title }}">

                                </a>

                            </div>

                            <div class="blog__content__one">

                                <div class="blog__meta mb-15">

                                    <a href="{{ route('blogs.details', ['uuid' => $item->uuid]) }}">
                                        {{ $item->author ?? 'Admin' }}
                                    </a>

                                    <a class="date-text" href="{{ route('blogs.details', ['uuid' => $item->uuid]) }}">
                                        {{ \Carbon\Carbon::parse($item->post_date)->format('d M Y') }}
                                    </a>

                                </div>

                                <h3 class="blog__title__three">

                                    <a href="{{ route('blogs.details', ['uuid' => $item->uuid]) }}">

                                        {{ $item->title }}

                                    </a>

                                </h3>

                                @if ($item->short_description)
                                    <p>

                                        {!! \Illuminate\Support\Str::limit($item->short_description, 100) !!}

                                    </p>
                                @endif

                            </div>

                        </div>

                    </div>
                @endforeach
            </div>
            {{-- <div class="more__btn__box text-center mt-30">
                <a href="#" class="ht_btn hover-bg"><span>See More <img
                            src="{{ asset('assets/frontend/img/icon/arrow1.svg') }}" alt=""></span></a>
            </div> --}}
        </div>
    </section>
    <!-- blog__area end -->

    <!-- cta__area start -->
    @include('frontend.partials.cta')
    <!-- cta__area end -->
@endsection
