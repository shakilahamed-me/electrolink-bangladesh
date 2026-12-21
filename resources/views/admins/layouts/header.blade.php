<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width,initial-scale=1.0,user-scalable=0,minimal-ui">
<title>{{ $siteInfo->name ?? config('app.name') }} | @yield('title')</title>

<link rel="apple-touch-icon" href="{{ $siteInfo->favicon ?? '' }}">
<link rel="shortcut icon" type="image/x-icon" href="{{ $siteInfo->favicon ?? '' }}">

<!-- BEGIN: Vendor CSS-->
<link rel="stylesheet" type="text/css" href="{{ asset('backends/app-assets/vendors/css/vendors.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('backends/app-assets/vendors/css/extensions/toastr.min.css') }}">
<!-- END: Vendor CSS-->

<!-- BEGIN: Theme CSS-->
<link rel="stylesheet" type="text/css" href="{{ asset('backends/app-assets/css/bootstrap.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('backends/app-assets/css/bootstrap-extended.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('backends/app-assets/css/components.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('backends/app-assets/css/themes/bordered-layout.css') }}">

<!-- BEGIN: Page CSS-->
<link rel="stylesheet" type="text/css" href="{{ asset('backends/app-assets/css/core/menu/menu-types/vertical-menu.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('backends/app-assets/css/plugins/extensions/ext-component-toastr.css') }}">
<!-- END: Page CSS-->

<!-- BEGIN: Custom CSS-->
<link rel="stylesheet" type="text/css" href="{{ asset('backends/assets/css/custom.css') }}?v={{ file_exists(public_path('backends/assets/css/custom.css')) ? filemtime(public_path('backends/assets/css/custom.css')) : '1' }}">
<link rel="stylesheet" type="text/css" href="{{ asset('backends/app-assets/vendors/css/forms/select/select2.min.css') }}">
<!-- END: Custom CSS-->
@include('partials.global_font')

<script>
    window.paceOptions = {
        ajax: false,
        document: false,
        eventLag: false,
        restartOnPushState: false,
        restartOnRequestAfter: false
    };
</script>
<meta name="admin-css-start">
@stack('css')
<meta name="admin-css-end">
