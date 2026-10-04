@extends('website.layouts.master')
@section('description', 'Unique Prime Engineering Solutions')
@section('title', 'Tools')
@section('content')

    <section class="container">
        <div class="dashboard px-0">
            <!-- this is dashboard topbar -->
            @include('customers.layouts.header')
            <!-- this is dashboard main -->
            <div class="dashboard_main_widget">
                <div class="row">
                    <!-- this is dashboard sidebar menu -->
                    <div class="col-lg-3">
                        @include('customers.layouts.sidemenu')
                    </div>
                    <!-- this is dashboard main content -->
                    <div class="col-lg-9">

                        @yield('customer_content')

                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection
