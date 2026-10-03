@extends('website.layouts.master')
@section('title', $focus->meta_title ?? $focus->title)
@section('description', $focus->meta_description ??
    Str::limit(strip_tags(optional($focus->contents->first())->details_segment), 160))
@section('keyword', $focus->meta_keywords ?? 'regenerative agriculture, sustainable farming, agro services')
@section('image', asset($focus->image ?? imageNotFound()))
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
                            <h1>Our Focus</h1>
                            <ul>
                                <li>
                                    <a href="{{ route('home') }}">
                                        Home </a>
                                </li>
                                <li>
                                    {{ $focus->title }} </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--====== End Page Banner ======-->
        <!--====== Start Service Details Section ======-->
        <section class="service-details-sec pt-80 pb-100">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-8 col-lg-10">
                        <!--==== Service Details Wrapper ===-->
                        <div class="service-details-wrapper">
                            <div class="service-item" data-aos="fade-up" data-aos-duration="1000">
                                <div class="thumbnail">
                                    <img src="{{ asset($focus->image) }}" alt="{{ $focus->title }}">
                                </div>
                                <div class="service-content">
                                    <h3 class="title">{{ $focus->title }}</h3>

                                    @foreach ($focus->contents as $descriptionInfo)
                                        {!! $descriptionInfo->details_segment !!}
                                    @endforeach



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
                                <h4 class="widget-title">All Focus Area</h4>
                                <div class="widget-content">
                                    <ul>
                                        @foreach ($focuslist as $focusItem)
                                            <li><a href="{{ route('ourFocusDetails', $focusItem->slug) }}">{{ $focusItem->title }}<i
                                                        class="far fa-long-arrow-right"></i></a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section><!--====== End Service Details Section ======-->

    </main>
@endsection
@push('schema')
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "{{ $focus->title }}",
  "description": "{{ strip_tags($focus->meta_description ?? optional($focus->contents->first())->details_segment) }}",
  "image": "{{ asset($focus->image) }}",
  "url": "{{ url()->current() }}",
  "provider": {
    "@type": "Organization",
    "name": "{{ config('app.name') }}",
    "url": "{{ url('/') }}"
  }
}
</script>
@endpush
