@extends('website.layouts.master')
@section('title', 'Products | ' . ($siteInfo->name ?? 'Electrolink Bangladesh'))
@section('description', 'Explore our wide range of products at ' . ($siteInfo->name ?? 'Electrolink Bangladesh') . '.')
@section('keyword', 'Test products, Electrical Tools, Civil tools, Mechanical equipment')
@section('image', $siteInfo->logo ?? '')
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')
    <main>
        <!--====== Start Page Banner ======-->
        @if($banner && $banner->banner)
        <section class="page-banner bg_cover" style="background-image: url('{{ asset($banner->banner) }}');">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1>{{ $banner->title ?? 'Our Products' }}</h1>
                            <ul>
                                <li>
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li>{{ $banner->title ?? 'Our Products' }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif
        <!--====== End Page Banner ======-->

        <section class="pc-section">
            <div class="container">
                @if($categoryList->count() > 0)
                    <div class="row g-4" id="load-more-container">
                        @foreach ($categoryList as $index => $category)
                            @include('website.partials.product_category_card', ['category' => $category, 'index' => $index])
                        @endforeach
                    </div>

                    @if(count($categoryList) > 12)
                        <div class="row modern-load-more-container mt-30">
                            <div class="col-lg-12 text-center">
                                <button id="load-more-btn" class="modern-load-more-btn">
                                    Load More <i class="fas fa-arrow-down"></i>
                                </button>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="gl-empty">
                        <i class="far fa-box-open"></i>
                        <h3>No Product Categories Found</h3>
                        <p>Categories with active products will appear here.</p>
                    </div>
                @endif
            </div>
        </section>

        @if(isset($brands) && $brands->count() > 0)
        <!--====== Start Brands Section ======-->
        <section class="home-partners-sec">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="home-partners-header text-center">
                            <span class="home-partners-eyebrow">Our Brands</span>
                            <h2 class="home-partners-title">Explore Top Quality Brands</h2>
                        </div>
                    </div>
                </div>
                <div class="home-partners-grid">
                    @foreach($brands as $brand)
                        <a href="{{ route('brand.details', $brand->slug) }}" class="home-partner-card" title="{{ $brand->name }}">
                            <img src="{{ asset($brand->logo) }}" alt="{{ $brand->name }}" loading="lazy">
                        </a>
                    @endforeach
                </div>
                <div class="text-center mt-4 pt-2">
                    <a href="{{ route('brands') }}" class="home-portfolio-btn">
                        <span>Explore Brands</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>
        <!--====== End Brands Section ======-->
        @endif
    </main>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loadMoreBtn = document.getElementById('load-more-btn');
            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function() {
                    const hiddenItems = Array.from(document.querySelectorAll('.load-more-item')).filter(item => item.style.display === 'none');
                    const nextBatch = hiddenItems.slice(0, 12);

                    nextBatch.forEach(item => {
                        item.style.display = '';
                    });

                    if (hiddenItems.length <= 12) {
                        this.parentElement.parentElement.style.display = 'none';
                    }
                });
            }
        });
    </script>
@endpush

@push('schema')
    <script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "Products",
  "description": "Explore our wide range of products at {{ $siteInfo->name ?? 'Electrolink Bangladesh' }}.",
  "url": "{{ url()->current() }}",
  "isPartOf": {
    "@type": "WebSite",
    "name": "{{ $siteInfo->name ?? 'Electrolink Bangladesh' }}",
    "url": "{{ url('/') }}"
  },
  "mainEntity": {
    "@type": "ItemList",
    "itemListOrder": "https://schema.org/ItemListOrderAscending",
    "numberOfItems": {{ $categoryList->count() }},
    "itemListElement": [
      @foreach ($categoryList as $index => $category)
      {
        "@type": "ListItem",
        "position": {{ $index + 1 }},
        "url": "{{ url($category->slug) }}",
        "name": "{{ $category->name }}"
      }@if(!$loop->last),@endif
      @endforeach
    ]
  }
}
</script>
@endpush
