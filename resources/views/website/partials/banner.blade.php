{{-- Dynamic Page Banner Partial --}}
<!--====== Start Page Banner ======-->
<section class="page-banner bg_cover"
    style="background-image: url({{ $pageBanner['banner'] ?? asset('frontend/images/innerpage/bg/page-banner.jpg') }});">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Page Content -->
                <div class="page-content text-center">
                    <h1>{{ $pageBanner['title'] ?? getBreadcrumbTitle() }}</h1>
                    <ul>
                        <li>
                            <a href="{{ route('home') }}">
                                <i class="far fa-home"></i> Home
                            </a>
                        </li>
                        <li>
                            {{ $pageBanner['title'] ?? getBreadcrumbTitle() }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!--====== End Page Banner ======-->
