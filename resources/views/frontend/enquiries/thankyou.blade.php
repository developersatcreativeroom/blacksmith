@extends('frontend.layouts.app')

@section('content')

<section class="page-title-area">
    <div class="container">
        <div class="text-center">

            <h1 class="page-title">
                Thank You
            </h1>

            <ul class="breadcrumb justify-content-center">

                <li>
                    <a href="{{ route('home.index') }}">
                        Home
                    </a>
                </li>

                <li class="active">
                    Thank You
                </li>

            </ul>

        </div>
    </div>
</section>

<div class="checkout__section pt-120 pb-120">

    <div class="container">

        <div class="thank-you-wrapper">

            <div class="thank-you-header text-center mb-5">

                <div class="success-icon">

                    <i class="fas fa-check-circle"></i>

                </div>

                <h2 class="mt-4">

                    Enquiry Submitted Successfully

                </h2>

                <p>

                    Thank you for your enquiry. Our team will contact you shortly.

                </p>

            </div>

            {{-- Enquiry Details --}}

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-white">

                    <h4 class="mb-0">

                        Enquiry Information

                    </h4>

                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-6">

                            <table class="table table-bordered">

                                <tbody>
                                    <tr>

                                        <th>
                                            Name
                                        </th>

                                        <td>
                                            {{ $enquiry->name }}
                                        </td>

                                    </tr>

                                    <tr>

                                        <th>
                                            Email
                                        </th>

                                        <td>
                                            {{ $enquiry->email }}
                                        </td>

                                    </tr>

                                    <tr>

                                        <th>
                                            Phone
                                        </th>

                                        <td>
                                            {{ $enquiry->phone }}
                                        </td>

                                    </tr>

                                    <tr>

                                        <th width="180">
                                            Street Address
                                        </th>

                                        <td>
                                            {{ $enquiry->street_address }}
                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                        </div>

                        <div class="col-md-6">

                            <table class="table table-bordered">

                                <tbody>

                                    <tr>

                                        <th width="180">
                                            City
                                        </th>

                                        <td>
                                            {{ $enquiry->city }}
                                        </td>

                                    </tr>

                                    <tr>

                                        <th>
                                            State
                                        </th>

                                        <td>
                                            {{ $enquiry->state }}
                                        </td>

                                    </tr>

                                    <tr>

                                        <th>
                                            Country
                                        </th>

                                        <td>
                                            {{ $enquiry->country }}
                                        </td>

                                    </tr>

                                    <tr>

                                        <th>
                                            Zip Code
                                        </th>

                                        <td>
                                            {{ $enquiry->zip_code }}
                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Product Details --}}

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white">

                    <h4 class="mb-0">

                        Requested Products

                    </h4>

                </div>

                <div class="card-body">

                    @if($enquiry->products->count())

                        <div class="table-responsive">

                            <table class="table table-bordered align-middle">

                                <thead>

                                    <tr>

                                        <th width="80">
                                            #
                                        </th>

                                        <th width="140">
                                            Image
                                        </th>

                                        <th>
                                            Product Name
                                        </th>

                                        <th width="120">
                                            Quantity
                                        </th>

                                    </tr>

                                </thead>

                                <tbody>

                                    @foreach($enquiry->products as $key => $item)

                                        <tr>

                                            <td>
                                                {{ $key + 1 }}
                                            </td>

                                            <td>

                                                @if($item->product && $item->product->image)

                                                    <img
                                                        src="{{ \App\Helper::fileUrl($item->product->image) }}"
                                                        alt="{{ $item->product->name }}"
                                                        class="img-fluid rounded"
                                                        style="width:100px;height:100px;object-fit:cover;">

                                                @endif

                                            </td>

                                            <td>

                                                {{ $item->product->name ?? 'N/A' }}

                                            </td>

                                            <td>

                                                {{ $item->quantity }}

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="alert alert-info mb-0">

                            No products found.

                        </div>

                    @endif

                </div>

            </div>

            <div class="text-center mt-5">

                <a href="{{ route('home.index') }}"
                    class="theme_btn">

                    <i class="fas fa-home me-2"></i>

                    Back To Home

                </a>

                <a href="{{ route('products.index') }}"
                    class="theme_btn ms-3">

                    <i class="fas fa-shopping-bag me-2"></i>

                    Continue Shopping

                </a>

            </div>

        </div>

    </div>

</div>

@endsection

@push('styles')

<style>

.thank-you-wrapper{
    max-width:1200px;
    margin:auto;
}

.success-icon{
    font-size:90px;
    color:#28a745;
}

.thank-you-header h2{
    font-weight:700;
}

.table th{
    background:#f8f9fa;
}

.theme_btn{
    display:inline-block;
    padding:12px 30px;
    border-radius:5px;
    text-decoration:none;
}

@media(max-width:767px){

    .theme_btn{
        display:block;
        margin:10px 0 !important;
    }

}

</style>

@endpush