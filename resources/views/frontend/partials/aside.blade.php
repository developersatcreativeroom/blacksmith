<aside class="slide-bar">
    <div class="close-mobile-menu">
        <a href="javascript:void(0);">
            <i class="fas fa-times"></i>
        </a>
    </div>
    <!-- offset-sidebar start -->
    <div class="offset-sidebar">
        <div class="offset-widget offset-logo mb-30">
            <a href="{{ route('home.index') }}">
                <img src="{{ asset('assets/frontend/img/logo/blacksmith.svg') }}#light" width="230" style="max-width: 100%; height: auto;" alt="Blacksmith Engineering and Fabrication Pty Ltd">
            </a>
        </div>
        <div class="mobile-menu"></div>
        <div class="offset-widget mb-40">
            <div class="info-widget">
                <h4 class="offset-title mb-20">About Us</h4>
                <p class="mb-30">
                    At Blacksmith Engineering, we believe great manufacturing begins with great engineering. We are an engineering-led metal fabrication and industrial solutions company, bringing together engineering design, structural analysis, advanced manufacturing and practical fabrication expertise to deliver solutions that meet the demanding requirements of modern industry.
                </p>
                <p>
                    <a class="sub_title_one" href="{{ route('about.index') }}">

                        Read More <i class="fal fa-arrow-right"></i></a>
                </p>

            </div>
        </div>
        <div class="offset-widget mb-30 pr-10">
            <div class="info-widget info-widget2">
                <h4 class="offset-title mb-20">Contact Info</h4>
                <p>
                    <a href="{{ config('constants.social-links.address') }}">
                        <i class="fal fa-address-book"></i>
                        {{ config('constants.address.add1') . config('constants.address.add2') }}</a>
                </p>
                <p>
                    <a href="{{ config('constants.social-links.contact') }}">
                        <i class="fal fa-phone"></i>
                        {{ config('constants.address.contact2') }}
                    </a>
                </p>
                <p>
                    <a href="{{ config('constants.social-links.contact') }}">
                        <i class="fal fa-phone"></i>
                        {{ config('constants.address.contact3') }}
                    </a>
                </p>
                <p class="bk-sidebar-email">
                    <a href="{{ config('constants.social-links.email') }}">
                        <i class="fal fa-envelope-open"></i>
                        <span>{{ config('constants.address.email') }}</span>
                    </a>
                </p>
                <p class="bk-sidebar-email">
                    <a href="mailto:{{ config('constants.address.secondary_email') }}">
                        <i class="fal fa-envelope-open"></i>
                        <span>{{ config('constants.address.secondary_email') }}</span>
                    </a>
                </p>
            </div>
        </div>
        <!-- <div class="login-btn text-center">
     <a class="theme_btn w-100" href="login.html">Login</a>
    </div> -->
    </div>
    <!-- offset-sidebar end -->

</aside>
