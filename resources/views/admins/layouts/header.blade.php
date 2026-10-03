 <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,user-scalable=0,minimal-ui">
    {{-- <meta name="description" content="https://github.com/almamun852">
    <meta name="keywords" content="https://github.com/almamun852">
    <meta name="author" content="https://github.com/almamun852"> --}}
    <title>{{env('APP_NAME')}} | @yield('title')</title>

    <link rel="apple-touch-icon" href="{{$siteInfo->favicon??null}}">
    <link rel="shortcut icon" type="image/x-icon" href="{{$siteInfo->favicon??null}}">

    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('backends/app-assets/vendors/css/vendors.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backends/app-assets/vendors/css/extensions/toastr.min.css')}}">
    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('backends/app-assets/css/bootstrap.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backends/app-assets/css/bootstrap-extended.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backends/app-assets/css/components.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backends/app-assets/css/themes/bordered-layout.css')}}">

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('backends/app-assets/css/core/menu/menu-types/vertical-menu.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backends/app-assets/css/plugins/extensions/ext-component-toastr.css')}}">
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{asset('backends/assets/css/style.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backends/assets/css/custom.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('backends/app-assets/vendors/css/forms/select/select2.min.css')}}">
    <!-- END: Custom CSS-->

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
   @stack('css')
