@extends('frontend.layouts.app')
@section('content')

<!-- Page Title Area Start -->
    <section class="page-title-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-wrapper text-center">
                        <h1 class="page-title">Blogs</h1>

                        <ul class="breadcrumb justify-content-center">
                            <li><a href="{{ route('home.index') }}">Home</a></li>
                            <li><a href="{{ route('blogs.index') }}">Blogs</a></li>
                            <li><a
                                    href="{{ route('blogs.index', ['category_uuid' => $blog->category->uuid]) }}">{{ $blog->category->name }}</a>
                            </li>
                            <li class="active" aria-current="page">{{ $blog->title }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--page-title-area end-->


  

    <!-- blog__details__area start -->
    <section class="blog__details__area pt-180 pt-lg-120 pb-170 pb-lg-110">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="blog__details__wrapper">
                        <h2 class="blog__title__big mb-15">{{ $blog->title }}</h2>
                        <div class="blog__meta blog__meta--details mb-30">
                            <span class="meta-item">
                                <i class="bi bi-folder2"></i>
                                <a class="text-theme"
                                    href="{{ route('blogs.index', ['category_uuid' => $blog->category->uuid ?? '']) }}">{{ $blog->category->name ?? 'General' }}</a>
                            </span>
                            <span class="meta-item date-text text-body">
                                <i class="bi bi-calendar3"></i>
                                {{ \Carbon\Carbon::parse($blog->post_date ?? $blog->created_at)->format('d M Y') }}
                            </span>
                            <span class="meta-item meta-author">
                                <i class="bi bi-person"></i>
                                By <span class="text-heding fw-semi">{{ $blog->author }}</span>
                            </span>
                        </div>
                        <img class="w-100 mb-30" src="{{ \App\Helper::fileUrl($blog->image) }}" alt="{{ $blog->title }}">

                        {{-- @if (!empty($blog->short_description))
                            <figure class="author-blockquote mb-50">
                                <figcaption class="blockquote-footer">
                                    {{ $blog->author }}
                                </figcaption>
                                <blockquote class="blockquote">
                                    <p>{!! $blog->short_description !!}</p>
                                    <img src="{{ asset('assets/frontend/img/icon/quotation-2c.svg') }}" alt="">
                                </blockquote>
                            </figure>
                        @endif --}}

                        <div class="blog__description">
                            {!! $blog->description !!}
                        </div>
                        {{-- <div class="row gx-xl-0 align-items-center grey-bg author__profile mt-55">
									<div class="col-lg-5 col-md-5">
										<div class="author-avatar">
											<img class="img-fluid" src="{{ asset('assets/frontend/img/blog/author-1c.jpg') }}" alt="Avatar">
										</div>
									</div>
									<div class="col-lg-7 col-md-7">
										<div class="author-info">
											<h3 class="author-name mb-20">Jason Momoa</h3>
											<p>Seamlessly negotiate multifunctional solutions after high-payoff
												internal or "organic" sources.</p>
										</div>
										<div class="social_media">
											<a href="#">
												<i class="fab fa-facebook-f"></i>
											</a>
											<a href="#">
												<i class="fab fa-twitter"></i>
											</a>
											<a href="#">
												<i class="fab fa-linkedin-in"></i>
											</a>
											<a href="#">
												<i class="fab fa-youtube"></i>
											</a>
										</div>
									</div>
								</div> --}}
                        {{-- <div class="comments-wrapper mt-60">
                            <h3 class="comment__title mb-50">Reply a comment</h3>
                            <ul class="comment-list list-none">
                                <li>
                                    <div class="comment-box">
                                        <div class="comment-avatar">
                                            <img src="{{ asset('assets/frontend/img/blog/thumb-1a.jpg') }}" alt="Img">
                                        </div>
                                        <div class="comment-content">
                                            <h5>Andora Bit <a href="#" class="reply"><i class="fal fa-reply"></i>
                                                    Reply</a></h5>
                                            <p class="fs-14 mb-15"><i class="far fa-calendar-alt"></i> 24th
                                                March
                                                2022</p>
                                            <p>For all the assets is hard and time-consuming technical work.
                                                And, of
                                                course, the result needs to be seamless and delightful — dare we
                                                say, even fun — to develop and maintain. Regardless of whether
                                                you’re ing up a storefront for a new merchant.</p>
                                        </div>
                                    </div>
                                </li>
                                <li class="ml-130 ml-lg-30 ml-xs-0">
                                    <div class="comment-box">
                                        <div class="comment-avatar">
                                            <img src="{{ asset('assets/frontend/img/blog/thumb-2a.jpg') }}" alt="Img">
                                        </div>
                                        <div class="comment-content">
                                            <h5>James Huq <a href="#" class="reply"><i class="fal fa-reply"></i>
                                                    Reply</a></h5>
                                            <p class="fs-14 mb-15"><i class="far fa-calendar-alt"></i> 24th
                                                March
                                                2022</p>
                                            <p>Building a customer experience that will be visited by
                                                milBuilding a
                                                customer experience that will be visited by millions, the goal
                                                for
                                                Hydrogen is to eliminate undifferentiated and gnarly technical
                                                plumbing and enable you to start fast and focus on delivering
                                                merchant value.</p>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="comment-box">
                                        <div class="comment-avatar">
                                            <img src="{{ asset('assets/frontend/img/blog/thumb-3a.jpg') }}" alt="Img">
                                        </div>
                                        <div class="comment-content">
                                            <h5>Kyle Marsh <a href="#" class="reply"><i class="fal fa-reply"></i>
                                                    Reply</a></h5>
                                            <p class="fs-14 mb-15"><i class="far fa-calendar-alt"></i> 24th
                                                March
                                                2022</p>
                                            <p>Unlocking such features and making them all work nicely together
                                                required that we work hands-on with React core team on helping
                                                define and prototype server components; Vite ecosystem on
                                                server-side streaming; Google’s Aurora team on integrating
                                                conformance.</p>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="comment-form mb-10 mt-65">
                            <h3 class="service__title__three mb-35">Leave a comment</h3>
                            <div class="contact-form-one p-0">
                                <form class="widget-form" action="#">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="label">Full Name</label>
                                            <input type="text" name="fname" placeholder="First Name">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="label">Email</label>
                                            <input type="email" name="email" placeholder="Email">
                                        </div>
                                        <div class="col-md-12 mb-25">
                                            <label class="label">Comment</label>
                                            <textarea name="message" placeholder="Write Your Message"></textarea>
                                        </div>
                                        <div class="col-12">
                                            <button class="ht_btn hover-bg border-0">Send Message</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div> --}}
                    </div>
                </div>
                
        </div>
        </div>
    </section>
    <!-- blog__details__area end -->

    <!-- cta__area start -->
    @include('frontend.partials.cta')
    <!-- cta__area end -->
@endsection
