@extends('frontend.layouts.app')
@section('content')

    <!-- Page Title Area Start -->
    <section class="page-title-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-wrapper text-center">
                        <h1 class="page-title">Sitemap</h1>

                        <ul class="breadcrumb justify-content-center">
                            <li><a href="{{ route('home.index') }}">Home</a></li>
                            <li class="active" aria-current="page">Sitemap</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--page-title-area end-->

    <div class="contact__section pt-180 pb-140 pt-lg-120 pb-lg-120">
        <div class="container">

            @forelse ($groups as $title => $links)

                <div class="row mb-50">
                    <div class="col-12">
                        <h3 class="section__title__one mb-25">{{ $title }}</h3>

                        @if (count($links))

                            <ul class="list-unstyled row">
                                @foreach ($links as $link)
                                    <li class="col-md-4 mb-10">
                                        <a href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                                    </li>
                                @endforeach
                            </ul>

                        @else

                            <p class="text-muted">No entries found.</p>

                        @endif
                    </div>
                </div>

            @empty

                <p class="text-center text-muted">No pages found.</p>

            @endforelse

        </div>
    </div>

@endsection
