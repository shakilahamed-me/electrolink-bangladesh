@extends('website.layouts.master')
@section('title', $industry->meta_title ?? $industry->title)
@section('description', $industry->meta_description ?? $industry->title)
@section('keyword', $industry->title)
@section('image', asset($industry->image))
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')

<main>
    <!--====== Start Page Banner ======-->
    <section class="page-banner bg_cover"
        style="background-image: url({{ asset('frontend/images/innerpage/bg/page-banner.jpg') }});">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="page-content text-center">
                        <h1>{{ $industry->title }}</h1>
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Industries</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Page Banner ======-->

    <!--====== Start Industry Details Section ======-->
    <section class="service-details-sec pt-80 pb-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10">
                    <!--==== Service Details Wrapper ===-->
                    <div class="service-details-wrapper">
                        <div class="service-item" data-aos="fade-up" data-aos-duration="1000">
                            <div class="thumbnail">
                                <img src="{{ industryImage($industry->image) }}" alt="{{ $industry->title }}">
                            </div>
                            <div class="service-content">
                                <h3 class="title">{{ $industry->title }}</h3>

                                {!! $industry->description !!}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-10">
                    <!--===  Sidebar Widget Area  ===-->
                    <div class="sidebar-widget-area">
                        <!--===  Sidebar Widget  ===-->
                        <div class="sidebar-widget sidebar-categories-widget mb-30" data-aos="fade-up"
                            data-aos-duration="800">
                            <h4 class="widget-title">All Industries</h4>
                            <div class="widget-content">
                                <ul id="sidebar-load-more-container">
                                    @foreach ($industriesList as $index => $industryItem)
                                        <li class="sidebar-load-more-item" @if($index >= 5) style="display: none;" @endif>
                                            <a href="{{ url($industryItem->slug) }}">{{ $industryItem->title }}<i class="far fa-long-arrow-right"></i></a>
                                        </li>
                                    @endforeach
                                </ul>
                                @if(count($industriesList) > 5)
                                    <div class="text-center mt-20 sidebar-load-more-container">
                                        <button id="sidebar-load-more-btn" class="modern-load-more-btn" style="padding: 8px 20px; font-size: 14px;">
                                            Load More <i class="fas fa-arrow-down"></i>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Industry Details Section ======-->
</main>
@endsection

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Load More Logic for Sidebar
        const sidebarLoadMoreBtn = document.getElementById('sidebar-load-more-btn');
        if(sidebarLoadMoreBtn) {
            sidebarLoadMoreBtn.addEventListener('click', function() {
                const hiddenItems = document.querySelectorAll('.sidebar-load-more-item[style*="display: none"]');
                hiddenItems.forEach(item => {
                    item.style.display = 'list-item'; 
                });
                this.parentElement.style.display = 'none'; // Hide the load more button row
            });
        }
    });
</script>
@endpush

@push('schema')
<script type="application/ld+json">
{
    "@context": "http://schema.org",
    "@type": "Article",
    "headline": "{{ $industry->title }}",
    "description": "{{ $industry->meta_description ?? $industry->title }}",
    "image": "{{ asset($industry->image) }}",
    "url": "{{ url()->current() }}",
    "datePublished": "{{ $industry->created_at }}",
    "publisher": {
        "@type": "Organization",
        "name": "Unique Prime Engineering Solutions"
    }
}
</script>
@endpush
