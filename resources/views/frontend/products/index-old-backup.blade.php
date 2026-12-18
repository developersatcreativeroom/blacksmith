@extends('frontend.layouts.app')

@section('content')
    <!-- Page Title Area Start -->
    <section class="page-title-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-wrapper text-center">
                        <h1 class="page-title">Products</h1>

                        <ul class="breadcrumb justify-content-center">
                            <li><a href="{{ route('home.index') }}">Home</a></li>
                            <li class="active" aria-current="page">Products</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--page-title-area end-->




    <!--products-section start-->
    <section class="products-section pt-180 pb-165 pt-lg-120 pb-lg-105">

        <div class="container">

            <div class="row gx-4 gx-xxl-5 align-items-center">

                <div class="col-sm-6 text-center text-sm-start mb-40">

                    <p class="show-product-count text-heding fw-medium">

                        Showing {{ $products->firstItem() ?? 0 }}
                        - {{ $products->lastItem() ?? 0 }}
                        of {{ $products->total() }} Results

                    </p>

                </div>

            </div>


            <div class="row g-4">

                @forelse ($products as $item)
                    <div class="col-xl-3 col-lg-4 col-md-6 col-6">

                        @include('frontend.partials.product-card', ['item' => $item])

                    </div>

                @empty

                    <div class="col-12 text-center">

                        <h4>No Products Found</h4>

                    </div>
                @endforelse

            </div>


            @if ($products->hasPages())
                <div class="row">

                    <div class="col-lg-12 mt-15">

                        <div class="page-navigation">

                            {{ $products->links('pagination::bootstrap-5') }}

                        </div>

                    </div>

                </div>
            @endif

        </div>

    </section>
    <!--products-section end-->


    <!-- cta__area start -->
    @include('frontend.partials.cta')
    <!-- cta__area end -->
@endsection
