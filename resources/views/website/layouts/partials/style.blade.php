<link rel="preconnect" href="https://www.googletagmanager.com">
<link rel="preconnect" href="https://www.google-analytics.com">
<!--====== Flaticon css ======-->
<link rel="stylesheet" href="{{ asset('frontend/fonts/flaticon/flaticon_agricko.css') }}" media="print" onload="this.media='all'">
<!--====== FontAwesome css ======-->
<link rel="stylesheet" href="{{ asset('frontend/fonts/fontawesome/css/all.min.css') }}" media="print" onload="this.media='all'">
<!--====== Bootstrap css ======-->
<link rel="stylesheet" href="{{ asset('frontend/css/plugins/bootstrap.min.css') }}">
<!--====== Slick-popup css ======-->
<link rel="stylesheet" href="{{ asset('frontend/css/plugins/slick.css') }}" media="print" onload="this.media='all'">
<!--====== Magnific-popup css ======-->
<link rel="stylesheet" href="{{ asset('frontend/css/plugins/magnific-popup.css') }}" media="print" onload="this.media='all'">
<!--====== Nice Select CSS ======-->
<link rel="stylesheet" href="{{ asset('frontend/css/plugins/nice-select.css') }}" media="print" onload="this.media='all'">
<!--====== AOS Animation ======-->
<link rel="stylesheet" href="{{ asset('frontend/css/plugins/aos.css') }}" media="print" onload="this.media='all'">
<link rel="stylesheet" href="{{ asset('frontend/css/pages/home-two.css') }}" media="print" onload="this.media='all'">
@if (!request()->routeIs('home'))
    <link rel="stylesheet" href="{{ asset('frontend/css/pages/innerpage.css') }}">
@endif
<!--====== Spacing CSS  ======-->
<link rel="stylesheet" href="{{ asset('frontend/css/spacings.css?v=3') }}">
<!--====== Common Style css ======-->
<link rel="stylesheet" href="{{ asset('frontend/css/common-style.css?v=3') }}">
<!--====== Style css ======-->
@if (request()->routeIs('home'))
<link rel="stylesheet" href="{{ asset('frontend/css/pages/home-one.css?v=3') }}">
@endif
@if (!request()->routeIs('home'))
    <link rel="stylesheet" href="{{ asset('frontend/css/pages/innerpage.css?v=3') }}">
@endif
<link rel="stylesheet" href="{{ asset('frontend/css/custom.css') }}?v={{ filemtime(public_path('frontend/css/custom.css')) }}">
@include('partials.global_font')

<link href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet" media="print" onload="this.media='all'" />
