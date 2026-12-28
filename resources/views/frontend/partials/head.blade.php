<head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="google-site-verification" content="iab0HgvNHcsqY6kDnolXw9uRaZoKaEiZfFRPQrHO-9o" />

    @include('frontend.partials.organization-schema')
    @include('frontend.partials.breadcrumb-schema')

    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() {
            window.dataLayer.push(arguments);
        }
        gtag('js', new Date());
        window.dataLayer.push({ 'gtm.start': Date.now(), event: 'gtm.js' });
    </script>
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-NFG4BB3N"></script>
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-MGGZMVDM"></script>

    <meta name="description"
        content="Blacksmith Engineering is an engineering-led metal fabrication and industrial solutions company offering engineering design, CNC laser cutting, press brake bending, welding and complete fabrication.">
    <meta name="robots" content="{{ config('constants.site_index') ? 'index, follow' : 'noindex, nofollow' }}">

    <title>Metal Fabrication & Engineering Solutions | Blacksmith Engineering</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:site_name" content="Blacksmith Engineering">
    <meta property="og:url" content="">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Blacksmith Engineering | Engineered Metal Fabrication Solutions">
    <meta property="og:image" content="{{ asset('assets/frontend/images/assets/ogg.jpg') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111111">
    <meta name="msapplication-navbutton-color" content="#111111">
    <meta name="apple-mobile-web-app-status-bar-style" content="#111111">
    <link rel="shortcut icon" type="image/x-icon"
        href="{{ asset('assets/frontend/img/favicon.png') }}" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/fonts/bootstrap-icons/font-css.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/animate.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/swiper-bundle.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/nice-select.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/magnific-popup.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/metisMenu.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/aos.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/spacing.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/main.css') }}?v=20261228emails" />

    <script type="text/javascript">
    (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
    })(window, document, "clarity", "script", "y02hrz7dw1");
</script>
    @stack('styles')
</head>
