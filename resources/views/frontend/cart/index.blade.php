@extends('frontend.layouts.app')
@section('content')
    <!-- Page Title Area Start -->
    <section class="page-title-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-wrapper text-center">
                        <h1 class="page-title">Checkout</h1>

                        <ul class="breadcrumb justify-content-center">
                            <li><a href="{{ route('home.index') }}">Home</a></li>
                            <li><a href="{{ route('products.index') }}">Products</a></li>
                            <li class="active" aria-current="page">Checkout</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--page-title-area end-->

    <!--checkout__section end-->
    <div class="checkout__section pt-180 pt-lg-120 pb-130 pb-lg-70">
        <div class="container">

            <div class="row">
                <div class="col-lg-8">

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <h3 class="service__title__three mb-0">
                            Delivery Address
                        </h3>

                        @if ($addresses->count() < 2)
                            <button type="button" id="toggleAddressForm" class="btn-add-address">

                                <i class="fal fa-plus"></i>
                                Add Address

                            </button>
                        @endif

                    </div>

                    @if ($addresses->count())
                        <div class="row mb-5">

                            @foreach ($addresses as $address)
                                <div class="col-md-6 mb-4">

                                    <div class="address-card">

                                        <div class="address-card-header">

                                            <div class="form-check">

                                                <input type="radio" class="form-check-input" name="selected_address"
                                                    value="{{ $address->id }}" {{ $address->is_default ? 'checked' : '' }}>

                                                <label class="fw-bold">
                                                    Delivery Address
                                                </label>

                                            </div>

                                            <a href="{{ route('addresses.saveorupdate', $address->uuid) }}"
                                                class="edit-address-btn">

                                                <i class="fal fa-edit"></i>

                                            </a>

                                        </div>

                                        <h5>
                                            {{ $address->name }}
                                        </h5>

                                        <p>

                                            {{ $address->street_address }}

                                            <br>

                                            {{ $address->city }},
                                            {{ $address->state }}

                                            <br>

                                            {{ $address->country }}
                                            - {{ $address->zip_code }}

                                        </p>

                                        <div class="address-contact">

                                            <span>

                                                <i class="fal fa-phone"></i>

                                                {{ $address->phone }}

                                            </span>

                                        </div>

                                        @if ($address->email)
                                            <div class="address-contact mt-2">

                                                <span>

                                                    <i class="fal fa-envelope"></i>

                                                    {{ $address->email }}

                                                </span>

                                            </div>
                                        @endif

                                    </div>

                                </div>
                            @endforeach

                        </div>
                    @endif

                    @if ($addresses->count() < 2)
                        <div class="address-form-card" id="addressFormWrapper">

                            <div class="d-flex justify-content-between align-items-center mb-4">

                                <h4 class="mb-0">
                                    Add New Address
                                </h4>

                                <span class="address-limit">

                                    {{ $addresses->count() }}/2 Address Saved

                                </span>

                            </div>


                            <form action="{{ route('addresses.saveorupdate') }}" method="POST" id="addressForm"
                                novalidate>

                                @csrf

                                <div class="row">

                                    <div class="col-md-6 mb-3">

                                        <label>
                                            Full Name
                                        </label>

                                        <input type="text" name="name" class="single-input-wrapper"
                                            placeholder="Enter Full Name" value="{{ old('name') }}" required>

                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <label>
                                            Email Address
                                        </label>

                                        <input type="email" name="email" class="single-input-wrapper"
                                            placeholder="Enter Email Address" value="{{ old('email') }}">

                                        @error('email')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <label>
                                            Phone Number
                                        </label>

                                        <input type="text" name="phone" class="single-input-wrapper"
                                            placeholder="Enter Phone Number" value="{{ old('phone') }}"
                                            maxlength="10" inputmode="numeric" required>

                                        @error('phone')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <label>
                                            Country
                                        </label>

                                        <input type="text" name="country" value="{{ old('country', 'India') }}"
                                            class="single-input-wrapper" required>

                                        @error('country')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>

                                    <div class="col-12 mb-3">

                                        <label>
                                            Street Address
                                        </label>

                                        <textarea name="street_address" rows="4" class="single-input-wrapper" placeholder="Enter Street Address" required>{{ old('street_address') }}</textarea>

                                        @error('street_address')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>

                                    <div class="col-md-4 mb-3">

                                        <label>
                                            City
                                        </label>

                                        <input type="text" name="city" class="single-input-wrapper" placeholder="City"
                                            value="{{ old('city') }}" required>

                                        @error('city')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>

                                    <div class="col-md-4 mb-3">

                                        <label>
                                            State
                                        </label>

                                        <input type="text" name="state" class="single-input-wrapper"
                                            placeholder="State" value="{{ old('state') }}" required>

                                        @error('state')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>

                                    <div class="col-md-4 mb-3">

                                        <label>
                                            Zip Code
                                        </label>

                                        <input type="text" name="zip_code" class="single-input-wrapper"
                                            placeholder="Zip Code" value="{{ old('zip_code') }}" required>

                                        @error('zip_code')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>

                                    <div class="col-12 mb-4">

                                        <div class="form-check">

                                            <input type="checkbox" name="is_default" value="1"
                                                class="form-check-input" id="is_default"
                                                {{ old('is_default') ? 'checked' : '' }}>

                                            <label class="form-check-label" for="is_default">

                                                Set as Default Address

                                            </label>

                                        </div>

                                    </div>

                                    <div class="col-12">

                                        <button type="submit" class="checkout-process mt-30">

                                            Save Address

                                        </button>

                                    </div>

                                </div>

                            </form>
                            {{-- <form action="{{ route('addresses.saveorupdate') }}" method="POST">

                                @csrf

                                <div class="row">

                                    <div class="col-md-6 mb-3">

                                        <label>
                                            Full Name
                                        </label>

                                        <input type="text" name="name" class="single-input-wrapper"
                                            placeholder="Enter Full Name" required>

                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <label>
                                            Email Address
                                        </label>

                                        <input type="email" name="email" class="single-input-wrapper"
                                            placeholder="Enter Email Address">

                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <label>
                                            Phone Number
                                        </label>

                                        <input type="text" name="phone" class="single-input-wrapper"
                                            placeholder="Enter Phone Number" required>

                                    </div>

                                    <div class="col-md-6 mb-3">

                                        <label>
                                            Country
                                        </label>

                                        <input type="text" name="country" value="India" class="single-input-wrapper"
                                            required>

                                    </div>

                                    <div class="col-12 mb-3">

                                        <label>
                                            Street Address
                                        </label>

                                        <textarea name="street_address" rows="4" class="single-input-wrapper" placeholder="Enter Street Address" required></textarea>

                                    </div>

                                    <div class="col-md-4 mb-3">

                                        <label>
                                            City
                                        </label>

                                        <input type="text" name="city" class="single-input-wrapper" placeholder="City"
                                            required>

                                    </div>

                                    <div class="col-md-4 mb-3">

                                        <label>
                                            State
                                        </label>

                                        <input type="text" name="state" class="single-input-wrapper"
                                            placeholder="State" required>

                                    </div>

                                    <div class="col-md-4 mb-3">

                                        <label>
                                            Zip Code
                                        </label>

                                        <input type="text" name="zip_code" class="single-input-wrapper"
                                            placeholder="Zip Code" required>

                                    </div>

                                    <div class="col-12 mb-4">

                                        <div class="form-check">

                                            <input type="checkbox" name="is_default" value="1" class="form-check-input"
                                                id="is_default">

                                            <label class="form-check-label" for="is_default">

                                                Set as Default Address

                                            </label>

                                        </div>

                                    </div>

                                    <div class="col-12">

                                        <button type="submit" class="checkout-process mt-30">

                                            Save Address

                                        </button>

                                    </div>

                                </div>

                            </form> --}}

                        </div>
                    @else
                        <div class="alert alert-info">

                            You have already added the maximum limit of 2 addresses.

                        </div>
                    @endif

                </div>

                <div class="col-lg-4">

                    @if ($cartItems->count())
                        <div class="order-confirm-sheet mb-50">

                            <div class="grey-bg cart-total-section d-flex flex-column">

                                <h3 class="service__title__three">
                                    Order Information
                                </h3>

                                <div class="order-products">

                                    @foreach ($cartItems as $item)
                                        <div class="order-product-item">

                                            <div class="order-product-image">

                                                <img src="{{ \App\Helper::fileUrl($item->product->image) }}"
                                                    alt="{{ $item->product->name }}">

                                            </div>

                                            <div class="order-product-content">

                                                <h6>
                                                    {{ $item->product->name }}
                                                </h6>

                                                <div class="quantity-wrapper"
                                                    data-product-id="{{ $item->product_id ?? $item['product_id'] }}">

                                                    <button type="button" class="qty-btn decrease">
                                                        -
                                                    </button>

                                                    <input type="text" class="qty-input"
                                                        value="{{ $item->quantity ?? $item['quantity'] }}" readonly>

                                                    <button type="button" class="qty-btn increase">
                                                        +
                                                    </button>

                                                </div>

                                            </div>

                                        </div>
                                    @endforeach

                                </div>

                                <table class="cart-total-table mt-4">

                                    <tbody>

                                        <tr>

                                            <th>Total Products</th>

                                            <td>
                                                {{ $cartItems->count() }}
                                            </td>

                                        </tr>

                                        <tr>

                                            <th>Total Quantity</th>

                                            <td id="cart-total-quantity">
                                                {{ $cartItems->sum('quantity') }}
                                            </td>

                                        </tr>

                                    </tbody>

                                </table>

                                <p class="checkout-note">

                                    By proceeding, you confirm that the selected products and delivery address are correct.
                                    Your information will be used only to process your enquiry and provide product-related
                                    assistance.

                                </p>

                                <form action="{{ route('products.enquiries.submit') }}" method="POST">

                                    @csrf

                                    <div class="agreement__scetion">

                                        <input type="checkbox" id="privacy_policy" required>

                                        <label for="privacy_policy">

                                            I agree to the

                                            <a href="#" target="_blank">
                                                Privacy Policy
                                            </a>

                                            and

                                            <a href="#" target="_blank">
                                                Terms & Conditions
                                            </a>.

                                        </label>

                                    </div>

                                    <input type="hidden" name="address_id" id="address_id"
                                        value="{{ optional($addresses->where('is_default', 1)->first())->id }}">

                                    <button type="submit" class="checkout-process mt-30">

                                        Send Enquiry

                                    </button>

                                </form>

                            </div>

                        </div>
                    @else
                        <div class="alert alert-info">

                            <i class="fal fa-shopping-cart me-2"></i>

                            Your cart is empty.

                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
    <!--checkout__section end-->

    <!-- cta__area start -->
    @include('frontend.partials.cta')
    @include('frontend.partials.confirm')
    <!-- cta__area end -->
@endsection

@push('scripts')
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {

            $('input[name="phone"]').on('input', function() {
                this.value = this.value.replace(/\D/g, '').slice(0, 10);
            });

            $('#addressForm').validate({

                rules: {
                    name: {
                        required: true
                    },
                    email: {
                        email: true
                    },
                    phone: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 10
                    },
                    country: {
                        required: true
                    },
                    street_address: {
                        required: true
                    },
                    city: {
                        required: true
                    },
                    state: {
                        required: true
                    },
                    zip_code: {
                        required: true
                    }
                },

                messages: {
                    name: {
                        required: "Please enter your full name"
                    },
                    email: {
                        email: "Please enter a valid email"
                    },
                    phone: {
                        required: "Please enter your phone number",
                        digits: "Phone number must contain digits only",
                        minlength: "Phone number must be 10 digits",
                        maxlength: "Phone number must be 10 digits"
                    },
                    country: {
                        required: "Please enter country"
                    },
                    street_address: {
                        required: "Please enter street address"
                    },
                    city: {
                        required: "Please enter city"
                    },
                    state: {
                        required: "Please enter state"
                    },
                    zip_code: {
                        required: "Please enter zip code"
                    }
                }

            });

            $('#toggleAddressForm').on('click', function() {

                $('#addressFormWrapper').slideToggle(300);

                if ($(this).find('i').hasClass('fa-plus')) {

                    $(this).html(
                        '<i class="fal fa-times"></i> Hide Form'
                    );

                } else {

                    $(this).html(
                        '<i class="fal fa-plus"></i> Add Address'
                    );

                }

            });




        });

        function updateQuantityButtons(wrapper) {

            let quantity = parseInt(
                wrapper.find('.qty-input').val()
            );

            let increaseBtn = wrapper.find('.increase');

            let decreaseBtn = wrapper.find('.decrease');

            if (quantity <= 1) {

                decreaseBtn.prop('disabled', true);

            } else {

                decreaseBtn.prop('disabled', false);

            }

            if (quantity >= 5555565555555) {

                increaseBtn.prop('disabled', true);

            } else {

                increaseBtn.prop('disabled', false);

            }

        }

        $('.quantity-wrapper').each(function() {

            updateQuantityButtons($(this));

        });

        function updateCartQuantity(productId, quantity, oldQuantity) {

            $.ajax({
                url: "{{ route('cart.quantity.update') }}",
                type: "POST",
                data: {
                    product_id: productId,
                    quantity: quantity
                },
                success: function(response) {

                    let totalQty = parseInt(
                        $('#cart-total-quantity').text().trim()
                    );

                    totalQty = totalQty - oldQuantity + quantity;

                    $('#cart-total-quantity').text(totalQty);

                },
                error: function(xhr) {

                    console.log(xhr.responseJSON);

                }
            });
        }

        $(document).on('click', '.increase', function() {

            let wrapper = $(this).closest('.quantity-wrapper');
            let input = wrapper.find('.qty-input');

            let oldQuantity = parseInt(input.val());
            let newQuantity = oldQuantity + 1;

            let productId = wrapper.data('product-id');

            if (oldQuantity < 5555565555555) {

                input.val(newQuantity);

                updateCartQuantity(productId, newQuantity, oldQuantity);
            }

            updateQuantityButtons(wrapper);
        });

        $(document).on('click', '.decrease', function() {

            let wrapper = $(this).closest('.quantity-wrapper');
            let input = wrapper.find('.qty-input');

            let oldQuantity = parseInt(input.val());
            let newQuantity = oldQuantity - 1;

            let productId = wrapper.data('product-id');

            if (oldQuantity > 1) {

                input.val(newQuantity);

                updateCartQuantity(productId, newQuantity, oldQuantity);
            }

            updateQuantityButtons(wrapper);
        });


        $(document).on('change', 'input[name="selected_address"]', function() {

            let addressId = $(this).val();

            $('#address_id').val(addressId);

            $.ajax({

                url: "{{ route('addresses.set-default') }}",

                type: "POST",

                data: {
                    _token: "{{ csrf_token() }}",
                    address_id: addressId
                },

                success: function(response) {

                    console.log(response.message);

                },

                error: function(xhr) {

                    console.log(xhr.responseJSON.message);

                }

            });

        });

@if(session('success') && $enquiryDetails)

    $(window).on('load', function() {

        const enquiryModal = new bootstrap.Modal(
            document.getElementById('enquirySuccessModal'),
            {
                backdrop: 'static',
                keyboard: false
            }
        );

        enquiryModal.show();

        $('#enquiryModalOk').on('click', function() {

            enquiryModal.hide();

            const url = new URL(window.location);

            url.searchParams.delete('enquiry_uuid');

            window.history.replaceState(
                {},
                document.title,
                url.pathname
            );

        });

    });

@endif
    </script>
@endpush
