@extends('website.layouts.master')
@section('title', 'Gallery | Regenerative Agrotech Limited')
@section('description', 'Explore the photo gallery of Regenerative Agrotech Limited showcasing regenerative farming,
    livestock development, silage production, renewable energy use, and sustainable agricultural activities in Bangladesh.')
@section('keyword', 'Regenerative Agrotech Gallery, Sustainable Agriculture Photos, Agro Project Gallery Bangladesh,
    Livestock Farming Images, Silage Production Gallery, Green Agriculture')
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
        <!--====== Start Blog Section ======-->
        <section class="blog-grid-sec pt-130 pb-190">
            <div class="container">
                <div class="row">
                    @foreach ( $gallerylist as $gallery)
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <!--=== Agricko Post Item ===-->
                        <div class="agricko-post-item mb-40" data-aos="fade-up" data-aos-duration="{{ 1000 + $loop->index * 200 }}">
                            <div class="post-thumbnail">
                                <img src="{{ asset($gallery->image) }}" alt="{{ $gallery->name }}">
                            </div>

                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section><!--====== End Blog Section ======-->

    </main>
@endsection

@push('schema')
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ImageGallery",
  "name": "Project Gallery - Regenerative Agrotech Limited",
  "description": "A visual showcase of regenerative farming, livestock development, silage production, renewable energy integration, and sustainable agricultural activities by Regenerative Agrotech Limited in Bangladesh.",
  "url": "{{ url()->current() }}",
  "publisher": {
    "@type": "Organization",
    "name": "{{ $siteInfo->name ?? 'Regenerative Agrotech Limited' }}",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ $siteInfo->logo ?? asset('frontend/images/default.png') }}"
    }
  }
}
</script>
@endpush
