@extends('frontend.layouts.app')

@section('content')

 <!-- Page Title Area Start -->
<section class="page-title-area">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="page-title-wrapper text-center">
                    <h1 class="page-title">Careers</h1>

                    <ul class="breadcrumb justify-content-center">
                        <li><a href="{{ route('home.index') }}">Home</a></li>
                                <li><a href="{{ route('about.index') }}">Company</a></li>
                                <li class="active" aria-current="page">Careers</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
    <!--page-title-area end-->



<!-- careers section start -->
<div class="contact__section pt-120 pb-120">
    <div class="container">

        <div class="row mb-50">
            <div class="col-lg-12 text-center">
                <h2 class="section__title__one">
                    We Are Hiring
                </h2>
                <p>
                    Explore exciting career opportunities and become part of our growing team.
                </p>
            </div>
        </div>

        <div class="career-accordion">

            @php

                $jobs = [
                    [
                        'id' => 1,
                        'title' => 'Laravel Developer',
                        'location' => 'Mohali',
                        'experience' => '1-3 Years',
                        'description' => 'Strong knowledge of Laravel, MySQL, APIs, and frontend basics.'
                    ],
                    [
                        'id' => 2,
                        'title' => 'SEO Executive',
                        'location' => 'Mohali',
                        'experience' => '1-2 Years',
                        'description' => 'Experience with on-page SEO, off-page SEO, and keyword research.'
                    ],
                    [
                        'id' => 3,
                        'title' => 'Graphic Designer',
                        'location' => 'Mohali',
                        'experience' => '1-4 Years',
                        'description' => 'Expertise in Photoshop, Illustrator, social media creatives and branding.'
                    ]
                ];

            @endphp

            @foreach($jobs as $job)

            <div class="career-box mb-25 border p-4 rounded">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h4 class="mb-1">
                            {{ $job['title'] }}
                        </h4>

                        <p class="mb-0">
                            <strong>Location:</strong> {{ $job['location'] }}
                            |
                            <strong>Experience:</strong> {{ $job['experience'] }}
                        </p>
                    </div>

                    <button
                        class="ht_btn hover-bg border-0 toggle-job"
                        data-target="#job-details-{{ $job['id'] }}">
                        View Details
                    </button>

                </div>

                <div
                    id="job-details-{{ $job['id'] }}"
                    class="job-details mt-4"
                    style="display:none;">

                    <p>
                        {{ $job['description'] }}
                    </p>

                    <button
                        class="ht_btn hover-bg border-0 apply-btn"
                        data-job="{{ $job['title'] }}">
                        Apply Now
                    </button>

                </div>

            </div>

            @endforeach

        </div>


		 <div class="row mt-80" id="applyFormSection" style="display:none;">
            <div class="col-lg-12">
                <div class="contact-form-one">
                    <h3 class="section__title__one mb-50">Send Us Message</h3>
                    <form class="widget-form" action="{{ route('enquiries.submit')}}"  method="POST" id="enquirForm">

                        @csrf
                        <div class="row">
                            <!-- User ID Hidden Field -->
                            <input type="hidden" name="user_id" value="{{ auth()->id() ?? '' }}">
                            @include('frontend.partials.captcha')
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
    </div>
</div>
<!-- careers section end -->

@include('frontend.partials.cta')

@endsection


@push('scripts')

<script>

$(document).ready(function () {

    $('.toggle-job').on('click', function () {

        let target = $(this).data('target');

        $('.job-details').not(target).slideUp();

        $(target).slideToggle();

    });


    $('.apply-btn').on('click', function () {

        let jobTitle = $(this).data('job');

        $('#job_position').val(jobTitle);

        $('#applyFormSection').slideDown();

        $('html, body').animate({
            scrollTop: $("#applyFormSection").offset().top - 100
        }, 500);

    });


    $('#careerForm').validate({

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
            resume: {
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
                required: "Please enter your email"
            },
            phone: {
                required: "Please enter phone number"
            },
            resume: {
                required: "Please upload resume"
            },
            message: {
                required: "Please enter message"
            }
        }

    });


});

</script>

@endpush