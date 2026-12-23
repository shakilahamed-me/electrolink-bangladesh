@extends('website.layouts.master')
@section('title', 'Gallery | ' . (!empty($siteInfo?->name) ? $siteInfo->name : 'Electrolink Bangladesh'))
@section('description', 'Explore the photo gallery of Unique Prime Engineering Solutions showcasing engineering, testing equipment, calibration tools, and solutions.')
@section('keyword', 'Engineering Gallery, Testing Equipment Photos, Calibration Gallery, Unique Prime Gallery')
@section('image', $siteInfo->logo ?? '')
@section('url', url()->current())
@section('canonical', url()->current())


@section('content')
    <main><!--====== Start Page Banner ======-->
        @if($banner && $banner->banner)
        <section class="page-banner bg_cover" style="background-image: url('{{ asset($banner->banner) }}');">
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
        @endif
        <!--====== End Page Banner ======-->
        <!--====== Start Gallery Grid Section ======-->
        <section class="gallery-grid-sec">
            <div class="container">
                @if($gallerylist->count() > 0)
                    <div class="gallery-grid">
                        @foreach ($gallerylist as $gallery)
                            <div class="gallery-image-wrap">
                                <a href="{{ asset($gallery->image) }}" class="img-popup" data-fancybox="gallery">
                                    <img src="{{ asset($gallery->image) }}" alt="{{ $gallery->name ?? 'Gallery Image' }}" loading="lazy">
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="gl-empty">
                        <i class="far fa-images"></i>
                        <h3>No Gallery Items Found</h3>
                        <p>Gallery photos will appear here once added from the dashboard.</p>
                    </div>
                @endif
            </div>
        </section><!--====== End Gallery Grid Section ======-->

    </main>
@endsection

@push('schema')
    <script type="application/ld+json">
{
  "@@context": "https://schema.org",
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
        if ($.fn.magnificPopup) {
            $('.img-popup').magnificPopup({
                type: 'image',
                gallery: {
                    enabled: true
                },
                image: {
                    titleSrc: function() {
                        return '';
                    }
                }
            });
        }
    });
</script>
@endpush
