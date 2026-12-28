@php
    $categories = \App\Models\ProductCategory::where('is_active', 1)->limit(5)->get();
@endphp

<footer class="footer-area">
    <div class="footer-bg-two pt-95 pb-50" data-background="{{ asset('assets/frontend/img/footer/footer-bg-1a.jpg') }}">
        <img class="shapes__1" src="{{ asset('assets/frontend/img/shape/star-3a.svg') }}" alt="">
        <img class="shapes__2" src="{{ asset('assets/frontend/img/shape/line-7a.svg') }}" alt="">
        <div class="blur__shape"></div>
        <div class="container pt-200 pt-lg-10">
            <div class="row mb-25">
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    <div class="footer__widget mb-30 px-xxl-3">
                        <a href="{{ route('home.index') }}"><img src="{{ asset('assets/frontend/img/logo/blacksmith.svg') }}#light"
                                alt="Blacksmith Engineering and Fabrication Pty Ltd"></a>
                        <p class="footer__description mt-40">An engineering-led metal fabrication and industrial solutions company, delivering engineering design, precision manufacturing, fabrication, inspection and final delivery. </p>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    <div class="footer__widget mb-30">
                        <h3>Quick Links</h3>
                        <ul class="fot-list">
                            <li>
                                <a href="{{ route('home.index') }}">Home</a>
                            </li>
                            <li>
                                <a href="{{ route('about.index') }}">About</a>
                            </li>
                            <li>
                                <a href="{{ route('capabilities.index') }}">Capabilities</a>
                            </li>
                            <li>
                                <a href="{{ route('products.index') }}">Products</a>
                            </li>
                            {{-- <li>
                                <a href="{{ route('catalogues.index')}}">E-Catalogue</a>
                            </li> --}}
                            {{-- News link commented out
                            <li>
                                <a href="{{ route('blogs.index') }}">News</a>
                            </li>
                            --}}
                            <li>
                                <a href="{{ route('enquiries.index') }}">Contact</a>
                            </li>
                           {{-- <li>
                                                <a href="{{ route('catalogues.download') }}">
                                                    Download Catalogue
                                                </a>
                                            </li> --}}
                        </ul>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    <div class="footer__widget mb-30">
                        <h3>Products</h3>
                        <ul class="fot-list">
                            @foreach ($categories as $category)
                                <li>
                                    <a href="{{ route('products.index', ['category_uuid' => $category->slug]) }}">
                                        {{ $category->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="col-xxl-3 col-lg-4 col-md-6">
                    <div class="footer__widget mb-30">
                        <div class="footer__contact">
                            <h3>Contact Us</h3>
                            {{-- <h4 class="phone__nimber mb-25">{{ config('constants.address.contact1') }}</h4> --}}
                            {{-- One number per line so a number never breaks mid-way --}}
                            <h4 class="phone__nimber mb-25">
                                @foreach (array_filter(array_map('trim', explode(',', (string) config('constants.address.contact1')))) as $phone)
                                    <span class="d-block text-nowrap">{{ $phone }}</span>
                                @endforeach
                            </h4>
                            <p class="mb-0"><a href="{{ config('constants.social-links.address') }}">
                        <i class="fal fa-address-book"></i>
                    {{ config('constants.address.add1')  }}</a>
                            </p>
                            {{-- <p class="mb-35">{{ config('constants.address.add2') }}</p> --}}
                            {{-- Footer social icons commented out
                            <div class="social_media">
                                @if (config('constants.social-links.facebook'))
                                <a href="{{ config('constants.social-links.facebook') }}">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                @endif
                                @if (config('constants.social-links.instagram'))
                                <a href="{{ config('constants.social-links.instagram') }}">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                @endif
                            --}}
                                {{-- <a href="#">
                                    <i class="fab fa-linkedin-in"></i>
                                </a> --}}
                            {{--
                                @if (config('constants.social-links.youtube'))
                                <a href="{{ config('constants.social-links.youtube') }}">
                                    <i class="fab fa-youtube"></i>
                                </a>
                                @endif
                            </div>
                            --}}
                        </div>
                    </div>
                </div>
              
            </div>
        </div>
        <div class="container copyright__border">
            <div class="copyright__area pt-75">
                <div class="row align-items-center">
                    <div class="col-lg-12 text-center ">
                        <div class="copyright__text mb-30">
                            <p>
                                Copyrights © 2026 BLACKSMITH ENGINEERING. All rights reserved. <a
                                    class="fw-bold" href="https://www.creativeroom.in/">Creative Room Inc.</a></p>

                        </div>
                    </div>
                    
                </div>
            </div>



        </div>
    </div>


</footer>
