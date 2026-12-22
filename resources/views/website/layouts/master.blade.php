<!DOCTYPE html>
<html lang="en">

<head>
    <!--====== Required meta tags ======-->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!--====== Title ======-->
    <meta name="title" content="@yield('title')">
    <meta name="description" content="@yield('description')">
    <meta name="keywords" content="@yield('keyword')">
    <meta name="author" content="{{ env('APP_NAME') }}">
    <meta name="copyright" content="Copyright © {{ date('Y') . ' ' . env('APP_NAME') }}">
    <meta name="application-name" content="{{ env('APP_NAME') }}">

    <!-- Open Graph - Facebook -->
    <meta property="og:title" content="@yield('title')">
    <meta property="og:type" content="website">
    <meta property="og:image" content="@yield('image')">
    <meta property="og:url" content="@yield('url')">
    <meta property="og:description" content="@yield('description')">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title')">
    <meta name="twitter:description" content="@yield('description')">
    <meta name="twitter:image" content="@yield('image')">

    <!-- Canonical (only one, dynamic) -->
    <link rel="canonical" href="@yield('canonical')">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>

    <meta name="robots" content="index, follow">
    <meta name="format-detection" content="telephone=no">
    <!--====== Favicon Icon ======-->
    @if(!empty($siteInfo?->favicon))
    <link rel="shortcut icon" href="{{ asset($siteInfo->favicon) }}" type="image/png">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset($siteInfo->favicon) }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset($siteInfo->favicon) }}">
    @endif
    @if(!empty($siteInfo?->logo))
    <link rel="apple-touch-icon" href="{{ asset($siteInfo->logo) }}">
    @endif
    
   <!-- Google tag (gtag.js) -->
<script defer src="https://www.googletagmanager.com/gtag/js?id=G-JQ8EB4HJPJ"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-JQ8EB4HJPJ');
</script>
    <!--====== Google Fonts ======-->
    @include('website.layouts.partials.style')
    @stack('style')
    
    <!-- Schema Markup for Local Business -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@type": "EngineeringBusiness",
      "name": "{{ env('APP_NAME') }}",
      "image": "{{ !empty($siteInfo?->logo) ? asset($siteInfo->logo) : '' }}",
      "@id": "{{ env('APP_URL') }}",
      "url": "{{ env('APP_URL') }}",
      "telephone": "{{ $siteInfo->phone ?? '' }}",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "{{ $siteInfo->address ?? '' }}",
        "addressCountry": "BD"
      }
    }
    </script>
</head>

<body>

    <!--====== Search From ======-->
    <div class="modal fade search-modal" id="search-modal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form onsubmit="return false;">
                    <div class="form-group">
                        <input type="text" class="form_control" id="globalSearch" placeholder="Search anything..."
                            onkeydown="handleGlobalSearch(event)">
                        <label><i class="fa fa-search"></i></label>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--====== Search From ======-->
    <!--====== Start Overlay ======-->
    <div class="offcanvas__overlay"></div>
    <!--======  Start Header Area  ======-->
    @include('website.layouts.partials.header')

    <!--======  End Header Area  ======-->

    @yield('content')
    <!--====== Start Footer ======-->
    @include('website.layouts.partials.footer')

    <!--====== End Footer ======-->
    <!--====== Back To Top  ======-->
    <div class="back-to-top"><i class="far fa-arrow-up"></i></div>
    <!--====== Jquery js ======-->
    @include('website.layouts.partials.script')

    @stack('schema')
    @stack('js')

    <script>
        function handleGlobalSearch(e) {
            if (e.key === 'Enter') {
                e.preventDefault();

                let q = e.target.value.trim();

                if (q.length < 2) {
                    alert('Please enter at least 2 characters');
                    return;
                }
                window.location.href = "{{ route('global.search') }}?q=" + encodeURIComponent(q);
            }
        }
    </script>
    
@if(!empty($siteInfo->whatsapp_number))
    <!-- WhatsApp Floating Button -->
<a href="https://wa.me/{{ preg_replace('/\D+/', '', $siteInfo->whatsapp_number) }}" target="_blank" rel="noopener noreferrer" class="whatsapp-float" aria-label="WhatsApp Chat">
    <i class="fab fa-whatsapp whatsapp-icon"></i>
</a>
@endif

<style>
.whatsapp-float {
    position: fixed;
    width: 45px;
    height: 45px;
    bottom: 97px;
    right: 40px;
    background-color: #25D366;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: none;
    z-index: 999;
}

.whatsapp-icon {
    color: #ffffff;
    font-size: 24px;
    line-height: 1;
}
</style>

</body>

</html>
