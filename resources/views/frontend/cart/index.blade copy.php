@extends('frontend.layouts.app')
@section('content')

 <!-- Page Title Area Start -->
<section class="page-title-area">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="page-title-wrapper text-center">
                    <h1 class="page-title">Cart</h1>

                    <ul class="breadcrumb justify-content-center">
                        <li><a href="{{ route('home.index') }}">Home</a></li>
                        <li><a href="{{ route('products.index') }}">Products</a></li>
                                <li class="active" aria-current="page">Cart Item</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
    <!--page-title-area end-->
   
    <div class="cart__section pt-180 pb-180 pt-lg-120 pb-lg-120">
				<div class="container">
					<div class="row">
						<div class="col-xl-6">
							<form action="#" class="cart-list-form">
								<div class="table-responsive">
									<table class="table">
										<thead>
											<tr>
												<th colspan="2">Product</th>
												<th>QTY</th>
												<th>&nbsp;</th>
											</tr>
										</thead>
										<tbody>

    @forelse($cartItems as $item)

        <tr>

            <td class="product-thumbnails">

                <a
                    href="{{ route('products.details', $item->product->uuid) }}"
                    class="product-img">

                    <img
                        src="{{ url('public/' . $item->product->image) }}"
                        alt="{{ $item->product->name }}">

                </a>

            </td>

            <td class="product-info">

                <a
                    href="{{ route('products.details', $item->product->uuid) }}"
                    class="product-name">

                    {{ $item->product->name }}

                </a>

                <div class="serial">
                    Product ID : #{{ $item->product->id }}
                </div>

                <div class="mt-2">

                    <strong>
                        ₹{{ number_format($item->unit_price, 2) }}
                    </strong>

                </div>

            </td>

            <td class="quantity">

                <ul class="order-box style-none">

                    <li>

                        <button
                            type="button"
                            class="btn value-decrease">

                            -

                        </button>

                    </li>

                    <li>

                        <input
                            type="number"
                            min="1"
                            value="{{ $item->quantity }}"
                            class="product-value val">

                    </li>

                    <li>

                        <button
                            type="button"
                            class="btn value-increase">

                            +

                        </button>

                    </li>

                </ul>

            </td>

            <td>

                <a
                    href="#"
                    class="remove-product">

                    <i class="fal fa-times"></i>

                </a>

            </td>

        </tr>

    @empty

        <tr>

            <td colspan="4">

                <div class="text-center py-5">

                    <i
                        class="fal fa-shopping-cart"
                        style="font-size:80px;color:#002d5b;">
                    </i>

                    <h4 class="mt-4">
                        Your Cart Is Empty
                    </h4>

                    <p>
                        Add products to your cart to continue.
                    </p>

                    <a
                        href="{{ route('products.index') }}"
                        class="ht_btn">

                        Continue Shopping

                    </a>

                </div>

            </td>

        </tr>

    @endforelse

</tbody>
									</table>
								</div> <!-- /.table-responsive -->

								<div class="cart-footer">
									 <!-- /.coupon-section -->
								</div> <!-- /.cart-footer -->
							</form>
						</div>
						<div class="col-xl-6">
							<div class="contact-form-one">
                    <h3 class="section__title__one mb-50">Send Us Message</h3>
                    <form class="widget-form" action="{{ route('enquiries.submit')}}"  method="POST" id="enquirForm">

                        @csrf
                        <div class="row">
                            <!-- User ID Hidden Field -->
                            <input type="hidden" name="user_id" value="{{ auth()->id() ?? '' }}">
                            <!-- Name -->
                            <div class="col-md-6">
                                <label class="label">Full Name</label>
                                <input type="text" name="name" placeholder="Enter Full Name" required>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label class="label">Email Address</label>
                                <input type="email" name="email" placeholder="Enter Email Address" required>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6">
                                <label class="label">Phone Number</label>
                                <input type="text" name="phone" placeholder="Enter Phone Number">
                            </div>

                            <!-- Company Name -->
                            <div class="col-md-6">
                                <label class="label">Company Name</label>
                                <input type="text" name="company_name" placeholder="Enter Company Name">
                            </div>

                            <!-- Subject -->
                            <div class="col-md-6">
                                <label class="label">Subject</label>
                                <input type="text" name="subject" placeholder="Enter Subject" required>
                            </div>

                            <!-- Product Select -->
                            <div class="col-md-6">
                                <label class="label">Product</label>

                               
                            </div>

                            <!-- Message -->
                            <div class="col-md-12 mb-25">
                                <label class="label">Message</label>
                                <textarea name="message" rows="6" placeholder="Write Your Message" required></textarea>
                            </div>

                            <!-- Submit Button -->
                            <div class="col-12">
                                <button type="submit" class="ht_btn hover-bg border-0">
                                    Send Message
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
						</div>
					</div>
				</div> <!-- /.container -->
			</div>

             <!-- cta__area start -->
    @include('frontend.partials.cta')
    <!-- cta__area end -->

   
@endsection