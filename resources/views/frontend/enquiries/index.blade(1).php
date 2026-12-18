@extends('frontend.layouts.app')
@section('content')

    <!-- Page Title Area Start -->
    <section class="page-title-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-wrapper text-center">
                        <h1 class="page-title">Contact</h1>

                        <ul class="breadcrumb justify-content-center">
                            <li><a href="{{ route('home.index') }}">Home</a></li>
                            <li class="active" aria-current="page">Contact Us</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--page-title-area end-->


    <!--contact__section start-->
    <div class="contact__section pt-180 pb-140 pt-lg-120 pb-lg-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <a href="{{ config('constants.social-links.contact') }}">
                        <div class="contact__info__wrapper me-xxl-4 pe-xxl-5 mb-45">
                            <div class="single__info__box">
                                <div class="icon">
                                    <i class="bi bi-telephone"></i>
                                </div>
                                <span>{{ config('constants.address.contact1') }}</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4">
                    <a href="{{ config('constants.social-links.address') }}">
                        <div class="contact__info__wrapper me-xxl-4 pe-xxl-5 mb-45">
                            <div class="single__info__box">
                                <div class="icon">
                                    <i class="bi bi-geo-alt"></i>
                                </div>
                                <span>{{ config('constants.address.add1') }}{{ config('constants.address.add2') }}</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4">
                    <a href="{{ config('constants.social-links.email') }}">
                        <div class="contact__info__wrapper me-xxl-4 pe-xxl-5 mb-45">
                            <div class="single__info__box">
                                <div class="icon">
                                    <i class="bi bi-envelope"></i>
                                </div>
                                <span>{{ config('constants.address.email') }}</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="contact-form-one">
                        <h3 class="section__title__one mb-50">Send Us Message</h3>

                        <form class="widget-form" action="{{ route('enquiries.submit') }}" method="POST" id="enquiryForm"
                            novalidate>

                            @csrf

                            <input type="hidden" name="user_id" value="{{ auth()->id() ?? '' }}">

                            <div class="row">

                                <div class="col-md-6">
                                    <label class="label">Full Name</label>
                                    <input type="text" name="name" placeholder="Enter Full Name" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="label">Email Address</label>
                                    <input type="email" name="email" placeholder="Enter Email Address" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="label">Phone Number</label>
                                    <input type="text" name="phone" placeholder="Enter Phone Number">
                                </div>

                                <div class="col-md-6">
                                    <label class="label">Company Name</label>
                                    <input type="text" name="company_name" placeholder="Enter Company Name">
                                </div>

                                <div class="col-md-6">
                                    <label class="label">Subject</label>
                                    <input type="text" name="subject" placeholder="Enter Subject" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="label">Product</label>

                                    @if (!empty($product))
                                        <input type="text" name="product_name" value="{{ $product->name }}" readonly>
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    @else
                                        <select name="product_id" class="custom-select" required>
                                            <option value="">Select Product</option>

                                            @foreach ($products as $item)
                                                <option value="{{ $item->id }}">
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @endif
                                </div>

                                <div class="col-md-12 mb-25">
                                    <label class="label">Message</label>
                                    <textarea name="message" rows="6" placeholder="Write Your Message" required></textarea>
                                </div>

                                <div class="col-12">
                                    <button type="submit" id="submitBtn" class="ht_btn hover-bg border-0">
                                        Send Message
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!--contact__section end-->

 <!-- cta__area start -->
    @include('frontend.partials.cta')
    <!-- cta__area end -->

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {

            $('#enquiryForm').validate({

                rules: {
                    name: {
                        required: true
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    phone: {
                        required: true
                    },
                    subject: {
                        required: true
                    },
                    message: {
                        required: true
                    }
                },

                messages: {
                    name: {
                        required: "Please enter your name"
                    },
                    email: {
                        required: "Please enter your email",
                        email: "Please enter a valid email"
                    },
                    phone: {
                        required: "Please enter your phone number"
                    },
                    subject: {
                        required: "Please enter subject"
                    },
                    message: {
                        required: "Please enter your message"
                    }
                },

                submitHandler: function(form) {

                    $('#submitBtn').prop('disabled', true);

                    $.ajax({
                        url: "{{ route('enquiries.submit') }}",
                        type: "POST",
                        data: $(form).serialize(),

                        success: function(response) {

                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                confirmButtonColor: '#3085d6'
                            });

                            form.reset();

                            $('#submitBtn').prop('disabled', false);
                        },

                        error: function(xhr) {

                            $('#submitBtn').prop('disabled', false);

                            if (xhr.status === 422 && xhr.responseJSON.errors) {

                                let errorMessage = '';

                                $.each(xhr.responseJSON.errors, function(key, value) {
                                    errorMessage += value[0] + '<br>';
                                });

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Validation Error',
                                    html: errorMessage
                                });

                            } else {

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: xhr.responseJSON?.message ??
                                        'Something went wrong. Please try again.'
                                });

                            }
                        }
                    });

                    return false;
                }

            });

        });
    </script>
@endpush
