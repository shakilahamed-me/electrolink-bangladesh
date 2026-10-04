@extends('website.layouts.master')
@section('title', $blogInfo->title)
@section('description', $blogInfo->meta_description ?? 'Read about ' . ($blogInfo->title ?? 'our activities') . ' at Unique Prime Engineering Solutions.')
@section('keyword', $blogInfo->meta_keywords ?? ($blogInfo->title ?? 'Blog') . ', engineering activities, testing, calibration')
@section('image', asset($blogInfo->image))
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')

    <main><!--====== Start Page Banner ======-->
        <section class="page-banner bg_cover"
            style="background-image: url({{ asset('frontend/images/innerpage/bg/page-banner.jpg') }});">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <!-- Page Content -->
                        <div class="page-content text-center">
                            <h1>{{ $blogInfo->title }}</h1>
                            <ul>
                                <li>
                                    <a href="{{ route('home') }}">
                                        Home </a>
                                </li>
                                <li>
                                     Resources</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Page Banner ======-->
        <!--====== Start Blog Details Section ======-->
        <section class="blog-details-sec pt-50 pb-150">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <!-- Blog Details Wrapper -->
                        <div class="blog-details-wrapper">
                            <!--=== Blog Post Main ===-->
                            <div class="blog-post-main mb-70">
                                <div class="blog-post-item">
                                    <div class="post-thumbnail">
                                        <img src="{{ asset($blogInfo->image) }}" alt="Post Thumbnail">
                                    </div>
                                    <div class="post-content" data-aos="fade-up" data-aos-duration="800">

                                        <h3 class="title">{{ $blogInfo->title }}</h3>
                                        @foreach ($blogInfo->contents as $content)
                                            {!! $content->details_segment !!}
                                        @endforeach

                                    </div>
                                </div>

                            </div>
                            <!--=== Comments ===-->
                        </div>
                    </div>
                    <div class="col-lg-4">

                        <!--=== Sidebar Widget ===-->
                        <div class="sidebar-widget sidebar-post-widget mb-40" data-aos="fade-up" data-aos-duration="1000">
                            <h4 class="widget-title">Recent Resources</h4>
                            <div class="widget-content">
                                <ul class="recent-post-list">
                                    @foreach ($activitesList as $activity)
                                    <li class="post-thumbnail-content">
                                        <img src="{{ asset($activity->image) }}" alt="post thumb">
                                        <div class="post-title-date">
                                            <h6><a href="{{ url($activity->slug) }}">{{ $activity->title }}</a></h6>
                                        </div>
                                    </li>
                                    @endforeach

                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            </div>
        </section><!--====== End Blog Details Section ======-->
    </main>
@endsection


@push('schema')
    <script type="application/ld+json">
{
    "@context": "http://schema.org",
    "@type": "BlogPosting",
    "headline": "{{ $blogInfo->title }}",
    "description": "{{ $blogInfo->meta_description }}",
    "image": "{{ asset($blogInfo->image) }}",
    "url": "{{ url()->current() }}",
    "datePublished": "{{ $blogInfo->created_at }}",
    "publisher": {
        "@type": "Organization",
        "name": "{{ $siteInfo->name ?? 'Unique Prime Engineering Solutions' }}",
        "logo": {
            "@type": "ImageObject",
            "url": "{{ $siteInfo->logo ?? '' }}"
        }
    }
}
</script>
@endpush
