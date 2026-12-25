<!DOCTYPE html>
<html class="no-js" lang="en">

@include('frontend.partials.head')


<body>
	<div class="main-page-wrapper">

		<div id="preloader">
			<div class="preloader">
				<span></span>
				<span></span>
			</div>
		</div>
		<!-- preloader end  -->
		<!-- offcanvas start -->
<div class="offcanvas offcanvas-top theme-bg" tabindex="-1" id="offcanvasTop">

    <div class="offcanvas-header">
        <a data-bs-dismiss="offcanvas" aria-label="Close">
            <i class="fas fa-times search-close" id="search-close"></i>
        </a>
    </div>

    <div class="offcanvas-body">

        <div class="search-wrap">

            <form action="{{ route('products.filter') }}" method="POST">

                @csrf

                <input type="search"
                       name="search"
                       class="main-search-input"
                       placeholder="Search Your Keyword..."
                       value="{{ request('search') }}"
                       required>

                <button type="submit" class="search-btn">
                    <i class="fas fa-search"></i>
                </button>

            </form>

        </div>

    </div>

</div>
<!-- offcanvas end -->


{{-- cart start --}}
@include('frontend.partials.cart')

{{-- cart emd --}}

		<!-- header-area start -->
		@include('frontend.partials.header')
		<!-- header-area end -->

		<!-- slide-bar start -->
		@include('frontend.partials.aside')
		<div class="body-overlay"></div>
		<!-- slide-bar end -->

		<main>
			@yield('content')
		</main>


		<!--footer-area start-->
		@include('frontend.partials.footer')
		<!--footer-area end-->

		@include('frontend.partials.catalogue-modal')

        </div>

        {{-- Tidio chat widget commented out
        <script src="//code.tidio.co/hovby0i2wlpqbj9oahekofij82krkvs2.js" async></script>
        --}}

         <!--Start of Tawk.to Script-->
    <!--Start of Tawk.to Script-->
{{-- <script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/6a96c11119d20834439c50e3/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script> --}}
<!--End of Tawk.to Script-->
    <!--End of Tawk.to Script-->

	

	<!-- JS here -->
@include('frontend.partials.foot')
@stack('scripts')



</body>



</html>
