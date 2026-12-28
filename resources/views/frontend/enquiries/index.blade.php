@extends('frontend.layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/home-premium.css') }}?v=20261223f" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/contact-premium.css') }}?v=20261223d" />
@endpush

@section('content')
    @php
        $img = fn ($path) => asset('assets/frontend/img/' . $path);
        $email = config('constants.address.email');
        $phones = [config('constants.address.contact3'), config('constants.address.contact2')];
        $telLink = fn ($number) => 'tel:+' . preg_replace('/\D/', '', $number);
        $address = trim(config('constants.address.add1'));
        $mapUrl = config('constants.social-links.address');
        $mapEmbed = 'https://maps.google.com/maps?q=' . rawurlencode($address . ', Australia') . '&z=15&output=embed';
        $whatsapp = 'https://wa.me/' . preg_replace('/\D/', '', config('constants.address.contact2')) . '?text=' . rawurlencode('Hello Blacksmith, I would like a quote for fabrication work.');
    @endphp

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

    <div class="bk-home bk-contactpg">

        <!-- Contact intro & cards -->
        <section class="bk-cnt-intro">
            <div class="container">
                <div class="bk-cnt-intro__head text-center">
                    <span class="bk-eyebrow bk-eyebrow--center">Get In Touch</span>
                    <h2 class="bk-heading">Let's build something <span>that lasts.</span></h2>
                    <p>Share your drawing, sample or idea. Our engineering team will review your requirement and get back to you with the right solution and a clear quotation.</p>
                </div>

                <div class="row g-4">
                    <div class="col-xl-4 col-md-6">
                        <div class="bk-cnt-card">
                            <span class="bk-cnt-card__icon"><i class="fal fa-phone-alt"></i></span>
                            <small>Call Us</small>
                            @foreach ($phones as $phone)
                                <a href="{{ $telLink($phone) }}" class="bk-cnt-card__value">{{ $phone }}</a>
                            @endforeach
                            <span class="bk-cnt-card__note">Mon – Sat, {{ config('constants.address.office-time') }}</span>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="bk-cnt-card">
                            <span class="bk-cnt-card__icon"><i class="fal fa-envelope"></i></span>
                            <small>Email Us</small>
                            <a href="mailto:{{ $email }}" class="bk-cnt-card__value">{{ $email }}</a>
                            <a href="mailto:{{ config('constants.address.secondary_email') }}" class="bk-cnt-card__value">{{ config('constants.address.secondary_email') }}</a>
                            <span class="bk-cnt-card__note">Drawings &amp; RFQs welcome</span>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <div class="bk-cnt-card">
                            <span class="bk-cnt-card__icon"><i class="fal fa-map-marker-alt"></i></span>
                            <small>Visit Our Works</small>
                            <a href="{{ $mapUrl }}" target="_blank" rel="noopener" class="bk-cnt-card__value bk-cnt-card__value--sm">{{ $address }}, {{ config('constants.address.add2') }}</a>
                        </div>
                    </div>
                    {{-- WhatsApp card commented out
                    <div class="col-xl-3 col-md-6">
                        <div class="bk-cnt-card bk-cnt-card--dark">
                            <span class="bk-cnt-card__icon"><i class="bi bi-whatsapp"></i></span>
                            <small>Quick Response</small>
                            <span class="bk-cnt-card__value">Chat on WhatsApp</span>
                            <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="bk-btn bk-btn--primary">Start Chat <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                    --}}
                </div>
            </div>
        </section>

        <!-- Enquiry form -->
        <section class="bk-cnt-form-sec">
            <div class="container">
                <div class="bk-quote-box">
                    <div class="row g-0">
                        <div class="col-lg-5">
                            <div class="bk-quote-box__info" style="--bk-bg: url('{{ $img('case/case-3a.jpg') }}');">
                                <span class="bk-eyebrow bk-eyebrow--light">Send Us A Message</span>
                                <h2 class="bk-heading bk-heading--light">Tell us about your <span>project.</span></h2>
                                <p>From a single custom part to complete production runs, we engineer, fabricate, inspect and deliver.</p>

                                <ol class="bk-cnt-steps">
                                    <li><span>01</span><div><strong>Share your requirement</strong>Drawing, sample, photo or idea.</div></li>
                                    <li><span>02</span><div><strong>Engineering review</strong>Design, material &amp; process advice.</div></li>
                                    <li><span>03</span><div><strong>Clear quotation</strong>Transparent pricing and timelines.</div></li>
                                </ol>

                                <ul class="bk-checks">
                                    <li><i class="bi bi-check2"></i> Free, no-obligation quotation</li>
                                    <li><i class="bi bi-check2"></i> Your details stay private</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <form class="bk-form" action="{{ route('enquiries.submit') }}" method="POST" id="enquiryForm"
                                novalidate>

                                @csrf

                                <div class="bk-form__head">
                                    <div>
                                        <h3 class="bk-form__title">Send Us Message</h3>
                                        <p class="bk-form__sub">Fields marked * are required</p>
                                    </div>
                                    {{-- <span class="bk-form__badge"><i class="bi bi-clock-history"></i> Reply within 1 business day</span> --}}
                                </div>
                                @include('frontend.partials.bk-quote-promise')

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="bk-field">
                                            <span>Full Name *</span>
                                            <input type="text" name="name" placeholder="Enter Full Name" required>
                                        </label>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="bk-field">
                                            <span>Email Address *</span>
                                            <input type="email" name="email" placeholder="Enter Email Address" required>
                                        </label>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="bk-field">
                                            <span>Phone Number *</span>
                                            <input type="text" name="phone" placeholder="Enter Phone Number" maxlength="10"
                                                inputmode="numeric" required>
                                        </label>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="bk-field">
                                            <span>Company Name</span>
                                            <input type="text" name="company_name" placeholder="Enter Company Name">
                                        </label>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="bk-field">
                                            <span>Subject *</span>
                                            <input type="text" name="subject" placeholder="Enter Subject" required>
                                        </label>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="bk-field">
                                            <span>Question *</span>
                                            <textarea name="message" rows="5" placeholder="Write Your Questions" required></textarea>
                                        </label>
                                    </div>
                                    @include('frontend.partials.captcha')
                                </div>
                                <button type="submit" id="submitBtn" class="bk-btn bk-btn--primary bk-btn--lg bk-btn--block">
                                    Send Message <i class="bi bi-arrow-right"></i>
                                </button>
                                <p class="bk-form__note"><i class="bi bi-shield-lock"></i> We never share your information. No spam, ever.</p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Map -->
        <section class="bk-cnt-map">
            <iframe src="{{ $mapEmbed }}" title="Blacksmith Engineering location" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            <div class="container">
                <div class="bk-cnt-map__card">
                    <span class="bk-cnt-card__icon"><i class="fal fa-industry"></i></span>
                    <h3>Blacksmith Engineering</h3>
                    <p>{{ $address }}, {{ config('constants.address.add2') }}</p>
                    <ul>
                        <li><i class="fal fa-clock"></i> Mon – Sat, {{ config('constants.address.office-time') }}</li>
                        <li><i class="fal fa-phone-alt"></i> <a href="{{ $telLink($phones[0]) }}">{{ $phones[0] }}</a></li>
                    </ul>
                    <a href="{{ $mapUrl }}" target="_blank" rel="noopener" class="bk-btn bk-btn--dark">Get Directions <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </section>

    </div>

    {{-- CTA replaced by the map section on this page
    @include('frontend.partials.cta')
    --}}

@endsection

@push('scripts')
    <script>
        $(document).ready(function() {

            $('input[name="phone"]').on('input', function() {
                this.value = this.value.replace(/\D/g, '').slice(0, 10);
            });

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
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 10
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
                        required: "Please enter your phone number",
                        digits: "Phone number must contain digits only",
                        minlength: "Phone number must be 10 digits",
                        maxlength: "Phone number must be 10 digits"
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
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 5000,
                                timerProgressBar: true,
                                icon: 'success',
                                title: response.message
                            });

                            form.reset();

                            grecaptcha.reset();

                            $('#submitBtn').prop('disabled', false);
                        },

                        error: function(xhr) {

                            $('#submitBtn').prop('disabled', false);

                            // A token can be verified only once
                            grecaptcha.reset();

                            if (xhr.status === 422 && xhr.responseJSON.errors) {

                                let errorMessage = '';

                                $.each(xhr.responseJSON.errors, function(key, value) {
                                    errorMessage += value[0] + '<br>';
                                });

                                Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    showConfirmButton: false,
                                    timer: 5000,
                                    timerProgressBar: true,
                                    icon: 'error',
                                    html: errorMessage
                                });

                            } else {

                                Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    showConfirmButton: false,
                                    timer: 5000,
                                    timerProgressBar: true,
                                    icon: 'error',
                                    title: xhr.responseJSON?.message ??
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
