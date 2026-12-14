<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<!-- BEGIN: Head-->

<head>
    @include('admins.layouts.header')
</head>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body class="vertical-layout vertical-menu-modern navbar-floating footer-static menu-expanded" data-open="click"
    data-menu="vertical-menu-modern" data-col="">

    <!-- BEGIN: Header-->
    @include('admins.layouts.navbar')
    <!-- END: Header-->

    <!-- BEGIN: Main Menu-->
    @include('admins.layouts.sidemenu')
    <!-- END: Main Menu-->

    <!-- BEGIN: Content-->
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-fluid p-0" id="admin-content-wrapper">
            @yield('content')
        </div>
    </div>

    <div class="modal fade" id="common_modal" tabindex="-1" aria-hidden="true"></div>

    @include('admins.layouts.footer')

    <script>
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    </script>
</body>
<!-- END: Body-->

</html>
