@extends('website.layouts.master')
@section('title', $productInfo->meta_title ?? $productInfo->name)
@section('description', $productInfo->meta_description ?? 'Discover ' . ($productInfo->name ?? 'our product') . ' for advanced electrical testing and calibration.')
@section('keyword', $productInfo->meta_key ?? ($productInfo->name ?? 'Product') . ', electrical testing, engineering equipment')
@section('image', productImage($productInfo->thumbnail))
@section('url', url()->current())
@section('canonical', url()->current())

@push('style')
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "Product",
  "name": "{{ $productInfo->name }}",
  "image": "{{ productImage($productInfo->thumbnail) }}",
  "description": "{{ strip_tags($productInfo->meta_description ?? $productInfo->short_description) }}",
  "brand": {
    "@type": "Brand",
    "name": "{{ $productInfo->brand->name ?? env('APP_NAME') }}"
  },
  "url": "{{ url()->current() }}"
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [{
    "@type": "ListItem",
    "position": 1,
    "name": "Home",
    "item": "{{ url('/') }}"
  },{
    "@type": "ListItem",
    "position": 2,
    "name": "Products",
    "item": "{{ route('products') }}"
  },{
    "@type": "ListItem",
    "position": 3,
    "name": "{{ $productInfo->name }}",
    "item": "{{ url()->current() }}"
  }]
}
</script>
@endpush

@section('content')

    <main>
        <!--====== Start Page Banner ======-->
        <section class="page-banner bg_cover"
            style="background-image: url({{ $productInfo->category_image ? asset($productInfo->category_image) : asset('frontend/images/innerpage/bg/page-banner.jpg') }});">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1>{{ $productInfo->name }}</h1>
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('products') }}">Products</a></li>
                                <li>{{ $productInfo->name }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Page Banner ======-->

        <!--====== Start Project Details Section ======-->
        <section class="project-details-sec pt-60 pb-60">
            <div class="container">
                <div class="project-details-wrapper">
                    <div class="project-item">
                        <div class="thumbnail mb-40" data-aos="fade-up" data-aos-duration="1000">
                            <img src="{{ productImage($productInfo->thumbnail) }}" alt="{{ $productInfo->name }}" loading="lazy">
                        </div>

                        <div class="content" data-aos="fade-up" data-aos-duration="1200">
                            <h4 class="title mb-10">{{ $productInfo->name }}</h4>
                            @if($productInfo->tagline)
                                <p class="tagline mb-20"><i>{{ $productInfo->tagline }}</i></p>
                            @endif

                            <div class="details-content">
                                @if($productInfo->short_description)
                                    <div class="short-description mb-30">
                                        {!! $productInfo->short_description !!}
                                    </div>
                                @endif

                                @if($productInfo->descriptions->count() > 0)
                                    <h5 class="mb-20">Product Overview</h5>
                                    @foreach ($productInfo->descriptions as $descriptionInfo)
                                        <div class="mb-30">
                                            {!! $descriptionInfo->details_segment !!}
                                        </div>
                                    @endforeach
                                @endif

                                @if($productInfo->specifications->count() > 0)
                                    <h5 class="mb-20">Specifications</h5>
                                    <div class="specification-content mb-30">
                                        @foreach ($productInfo->specifications as $specificationInfo)
                                            {!! $specificationInfo->details_segment !!}
                                        @endforeach
                                    </div>
                                @endif

                                @if($productInfo->features->count() > 0)
                                    <h5 class="mb-20">Features</h5>
                                    <div class="features-content mb-30">
                                        @foreach ($productInfo->features as $featureInfo)
                                            {!! $featureInfo->details_segment !!}
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Project Details Section ======-->

        <!--====== Start Contact Section ======-->
        @if($siteInfo->whatsapp_number)
        <section class="contact-section pt-60 pb-60 bg-light">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <div class="contact-box" data-aos="fade-up">
                            <h3 class="mb-20">Interested in this product?</h3>
                            <p class="mb-30">Contact us via WhatsApp for more information, pricing, or to place an order.</p>
                            <a href="https://wa.me/{{ $siteInfo->whatsapp_number }}?text=Hi, I'm interested in {{ urlencode($productInfo->name) }}. Can you provide more details?" 
                               target="_blank" 
                               class="whatsapp-contact-btn">
                                <i class="fab fa-whatsapp"></i> Contact Us on WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif
        <!--====== End Contact Section ======-->

        <!--====== Start Catalog & Document Section ======-->
        @if ($productInfo->catalog || $productInfo->manual)
        <section class="catalog-document-sec pt-60 pb-60 bg-light">
            <div class="container">
                <div class="section-title text-center mb-40" data-aos="fade-up">
                    <span class="sub-title"><i class="flaticon-leaves"></i>Downloads</span>
                    <h2>Catalog & Documents</h2>
                </div>
                <div class="row justify-content-center">
                    @if ($productInfo->catalog)
                    <div class="col-lg-4 col-md-6 mb-20">
                        <div class="document-item p-4 text-center border rounded bg-white" data-aos="fade-up" data-aos-delay="100">
                            <i class="far fa-file-pdf fa-3x mb-3 text-danger"></i>
                            <h5>Product Catalog</h5>
                            <a href="{{ asset('storage/' . $productInfo->catalog) }}" target="_blank" class="main-btn mt-3">Download PDF</a>
                        </div>
                    </div>
                    @endif

                    @if ($productInfo->manual)
                    <div class="col-lg-4 col-md-6 mb-20">
                        <div class="document-item p-4 text-center border rounded bg-white" data-aos="fade-up" data-aos-delay="200">
                            <i class="far fa-file-pdf fa-3x mb-3 text-primary"></i>
                            <h5>Instruction Manual</h5>
                            <a href="{{ asset('storage/' . $productInfo->manual) }}" target="_blank" class="main-btn mt-3">Download PDF</a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </section>
        @endif
        <!--====== End Catalog & Document Section ======-->

        <!--====== Start Related Product Section ======-->
        @if($productInfo->relatedProducts->count() > 0)
        <section class="related-product-sec pt-80 pb-100">
            <div class="container">
                <div class="section-title text-center mb-55" data-aos="fade-up">
                    <span class="sub-title"><i class="flaticon-leaves"></i>Our Gallery</span>
                    <h2>Related Products</h2>
                </div>
                <div class="row">
                    @foreach ($productInfo->relatedProducts as $product)
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <div class="agricko-service-item mb-40" data-aos="fade-up" data-aos-duration="1000">
                            <div class="modern-card">
                                <div class="thumbnail-wrap">
                                    <a href="{{ url($product->slug) }}">
                                        <img src="{{ productImage($product->thumbnail) }}" alt="{{ $product->name }}">
                                    </a>
                                </div>
                                <div class="card-content">
                                    <h4 class="card-title"><a href="{{ url($product->slug) }}">{{ $product->name }}</a></h4>
                                    <a href="{{ url($product->slug) }}" class="view-more-btn">View More <i class="far fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif
        <!--====== End Related Product Section ======-->
    </main>

@endsection


