<head>
    <meta charset="utf-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0"
    />

    <title>@yield('title', 'Blacksmith | Dashboard')</title>
    <meta name="description" content="" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <!-- Favicon -->
    <link
        rel="icon"
        type="image/x-icon"
        href="{{ asset('assets/backend/img/favicon/favicon.ico') }}"
    />

    <!-- Google Fonts (Preconnect + Load) -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap"
    />

    <!-- Base Styles (Critical – NO lazy loading) -->
    <link rel="stylesheet" href="{{ asset('assets/backend/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/backend/vendor/fonts/iconify-icons.css') }}" />

    <!-- Theme & Layout -->
    <link rel="stylesheet" href="{{ asset('assets/backend/css/demo.css') }}" />

    <!-- Vendor Styles -->
    <link rel="stylesheet" href="{{ asset('assets/backend/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/backend/vendor/libs/apex-charts/apex-charts.css') }}" />

    <!-- Auth Pages Only -->
    @if (request()->routeIs('admin.login.index','admin.forgot.index'))
        <link
            rel="stylesheet"
            href="{{ asset('assets/backend/vendor/css/pages/page-auth.css') }}"
        />
    @endif

    <!-- Custom Inline Overrides -->
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Public Sans', sans-serif;
            background-color: #f5f5f9;
        }

        .layout-wrapper {
            display: flex;
            min-height: 100vh;
            overflow: hidden;
        }
    </style>
</head>
