@extends('website.layouts.master')
@section('title', $productInfo->name ?? 'Product')
@section('description', !empty($productInfo->short_description) ? \Illuminate\Support\Str::limit(strip_tags($productInfo->short_description), 160) : 'Discover ' . ($productInfo->name ?? 'our product') . ' for advanced electrical testing and calibration.')
@section('keyword', $productInfo->meta_key ?? ($productInfo->name ?? 'Product') . ', electrical testing, engineering equipment')
@section('image', productImage($productInfo->thumbnail))
@section('url', url()->current())
@section('canonical', url()->current())

@push('style')

<script type="application/ld+json">
{
  "@@context": "https://schema.org",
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

    <main class="pd-page-wrap">

        <!--====== Start Main Product Showcase ======-->
        <section class="pd-main-sec">
            <div class="container">
                <div class="row g-4 align-items-start">
                    <div class="col-lg-5">
                        <div class="pd-image-box">
                            <img src="{{ productImage($productInfo->thumbnail) }}" alt="{{ $productInfo->name }}" loading="lazy">
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="pd-info-col">
                            @if(!empty($productInfo->category) || !empty($productInfo->subCategory) || !empty($productInfo->brand))
                                <div class="pd-meta-pills">
                                    @if(!empty($productInfo->category))
                                        <span class="pd-pill">Category: <strong>{{ $productInfo->category->name }}</strong></span>
                                    @endif
                                    @if(!empty($productInfo->subCategory))
                                        <span class="pd-pill">Subcategory: <strong>{{ $productInfo->subCategory->name }}</strong></span>
                                    @endif
                                    @if(!empty($productInfo->brand))
                                        <span class="pd-pill pd-pill--brand">Brand: <strong>{{ $productInfo->brand->name }}</strong></span>
                                    @endif
                                </div>
                            @endif

                            <h1 class="pd-title">{{ $productInfo->name }}</h1>

                            @if($productInfo->short_description)
                                <div class="pd-short-desc cms-content">
                                    {!! $productInfo->short_description !!}
                                </div>
                            @endif

                            @php
                                $waRaw = !empty($siteInfo->whatsapp_number) ? $siteInfo->whatsapp_number : ($siteInfo->phone ?? '');
                                $waDigits = preg_replace('/\D+/', '', $waRaw);
                                if (str_starts_with($waDigits, '0') && strlen($waDigits) === 11) {
                                    $waDigits = '88' . $waDigits;
                                }
                                $waMessage = urlencode("Hi, I'm interested in {$productInfo->name}. Can you provide the price and details?");
                            @endphp
                            <div class="pd-actions-row">
                                @if(!empty($waDigits))
                                    <a href="https://wa.me/{{ $waDigits }}?text={{ $waMessage }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="pd-btn-whatsapp">
                                        <i class="fab fa-whatsapp"></i>
                                        <span>Get Special Price on WhatsApp</span>
                                    </a>
                                @else
                                    <a href="{{ route('contactUs') }}" class="pd-btn-whatsapp">
                                        <i class="fas fa-envelope"></i>
                                        <span>Request Special Price</span>
                                    </a>
                                @endif

                                @if(!empty($siteInfo->phone))
                                    <a href="tel:{{ $siteInfo->phone }}" class="pd-btn-call">
                                        <i class="fas fa-phone-alt"></i>
                                        <span>Call: {{ $siteInfo->phone }}</span>
                                    </a>
                                @endif
                            </div>

                            @php
                                $pdTabs = collect([
                                    ['id' => 'desc', 'label' => 'Description', 'items' => $productInfo->descriptions],
                                    ['id' => 'spec', 'label' => 'Specifications', 'items' => $productInfo->specifications],
                                    ['id' => 'feat', 'label' => 'Features', 'items' => $productInfo->features],
                                ])->filter(fn($t) => $t['items'] && $t['items']->count() > 0)->values();
                            @endphp

                            @if($pdTabs->count() > 0)
                                <div class="pd-tabs-wrap">
                                    <div class="pd-tab-nav" role="tablist">
                                        @foreach($pdTabs as $idx => $tab)
                                            <button type="button"
                                                    class="pd-tab-btn {{ $idx === 0 ? 'active' : '' }}"
                                                    data-pd-tab="pd-panel-{{ $tab['id'] }}">
                                                {{ $tab['label'] }}
                                            </button>
                                        @endforeach
                                    </div>
                                    <div class="pd-tab-panels">
                                        @foreach($pdTabs as $idx => $tab)
                                            <div id="pd-panel-{{ $tab['id'] }}" class="pd-tab-panel {{ $idx === 0 ? 'active' : '' }}">
                                                <div class="pd-tab-content cms-content">
                                                    @foreach($tab['items'] as $segment)
                                                        <div>{!! $segment->details_segment !!}</div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Main Product Showcase ======-->

        <!--====== Start Related Product Section ======-->
        @if($productInfo->relatedProducts->count() > 0)
        <section class="pd-related-sec">
            <div class="container">
                <div class="pd-related-head">
                    <div>
                        <span class="pd-related-eyebrow">Related Equipment</span>
                        <h2 class="pd-related-title">Recommended Industrial Products</h2>
                        <a href="{{ route('products') }}" class="pd-related-all">
                            <span>View All</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="row g-3">
                    @foreach ($productInfo->relatedProducts as $product)
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 d-flex align-items-stretch">
                        <div class="pd-rel-card w-100">
                            <div class="pd-rel-img">
                                <a href="{{ url($product->slug) }}">
                                    <img src="{{ productImage($product->thumbnail) }}" alt="{{ $product->name }}">
                                </a>
                            </div>
                            <div class="pd-rel-body">
                                <h3 class="pd-rel-name">
                                    <a href="{{ url($product->slug) }}">{{ $product->name }}</a>
                                </h3>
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var tabBtns = document.querySelectorAll('.pd-tab-btn');
            var tabPanels = document.querySelectorAll('.pd-tab-panel');
            tabBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var target = btn.getAttribute('data-pd-tab');
                    tabBtns.forEach(function (b) { b.classList.remove('active'); });
                    tabPanels.forEach(function (p) { p.classList.remove('active'); });
                    btn.classList.add('active');
                    var panel = document.getElementById(target);
                    if (panel) panel.classList.add('active');
                });
            });
        });
    </script>

@endsection


