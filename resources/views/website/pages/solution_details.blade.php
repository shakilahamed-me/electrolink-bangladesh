@extends('website.layouts.master')
@section('title', $solution->meta_title ?? $solution->title)
@section('description', $solution->meta_description ?? $solution->title)
@section('keyword', $solution->title)
@section('image', asset($solution->image))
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
                        <h1>{{ $solution->title }}</h1>
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Solutions</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Page Banner ======-->

    <!--====== Start Solution Details Section ======-->
    <section class="service-details-sec pt-80 pb-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-10">
                    <!--==== Service Details Wrapper ===-->
                    <div class="service-details-wrapper">
                        <div class="service-item" data-aos="fade-up" data-aos-duration="1000">
                            <div class="thumbnail">
                                <img src="{{ solutionImage($solution->image) }}" alt="{{ $solution->title }}">
                            </div>
                            <div class="service-content">
                                <h3 class="title">{{ $solution->title }}</h3>

                                {!! $solution->description !!}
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
                            <h3 class="widget-title">All Solutions</h3>
                            <div class="widget-content">
                                <ul id="sidebar-load-more-container">
                                    @foreach ($solutionsList as $index => $solutionItem)
                                        <li class="sidebar-load-more-item" @if($index >= 5) style="display: none;" @endif>
                                            <a href="{{ url($solutionItem->slug) }}">{{ $solutionItem->title }}<i class="far fa-long-arrow-right"></i></a>
                                        </li>
                                    @endforeach
                                </ul>
                                @if(count($solutionsList) > 5)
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
    <!--====== End Solution Details Section ======-->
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
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "{{ $solution->title }}",
  "description": "{{ $solution->meta_description ?? $solution->title }}",
  "image": "{{ asset($solution->image) }}",
  "url": "{{ url()->current() }}",
  "publisher": {
    "@type": "Organization",
    "name": "Unique Prime Engineering Solutions"
  }
}
</script>
@endpush
