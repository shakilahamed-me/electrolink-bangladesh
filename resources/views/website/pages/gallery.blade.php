@extends('website.layouts.master')
@section('title', 'Gallery | Unique Prime Engineering Solutions')
@section('description', 'Explore the photo gallery of Unique Prime Engineering Solutions showcasing engineering, testing equipment, calibration tools, and solutions.')
@section('keyword', 'Engineering Gallery, Testing Equipment Photos, Calibration Gallery, Unique Prime Gallery')
@section('image', asset('frontend/images/innerpage/bg/page-banner.jpg'))
@section('url', url()->current())
@section('canonical', url()->current())


@section('content')
    <main><!--====== Start Page Banner ======-->
         <section class="page-banner bg_cover"
            style="background-image: url({{ $banner && $banner->banner ? asset($banner->banner) : asset('frontend/images/innerpage/bg/page-banner.jpg') }});">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1>{{ $banner->title ?? 'Gallery' }}</h1>
                            <ul>
                                <li>
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li>{{ $banner->title ?? 'Gallery' }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Page Banner ======-->
        <!--====== Start Gallery Grid Section ======-->
        <section class="gallery-grid-sec pt-100 pb-100">
            <div class="container">
                <div class="row">
                    @foreach ( $gallerylist as $gallery)
                    <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                        <div class="gallery-image-wrap" data-aos="fade-up" data-aos-duration="{{ 1000 + $loop->index * 200 }}" style="overflow: hidden;">
                            <a href="{{ asset($gallery->image) }}" class="img-popup" data-fancybox="gallery" title="{{ $gallery->name }}">
                                <img src="{{ asset($gallery->image) }}" alt="{{ $gallery->name }}" style="width: 100%; height: 300px; object-fit: cover; transition: transform 0.3s; display: block;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section><!--====== End Gallery Grid Section ======-->

    </main>
@endsection

@push('schema')
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ImageGallery",
  "name": "Project Gallery - Unique Prime Engineering Solutions",
  "description": "A visual showcase of engineering, testing, calibration, and power solutions by Unique Prime Engineering Solutions in Bangladesh.",
  "url": "{{ url()->current() }}",
  "publisher": {
    "@type": "Organization",
    "name": "{{ $siteInfo->name ?? 'Unique Prime Engineering Solutions' }}",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ $siteInfo->logo ?? asset('frontend/images/default.png') }}"
    }
  }
}
</script>
@endpush

@push('js')
<script>
    $(document).ready(function() {
        if($.fn.magnificPopup) {
            $('.img-popup').magnificPopup({
                type: 'image',
                gallery: {
                    enabled: true
                }
            });
        }
    });
</script>
@endpush
