@extends('website.layouts.master')
@section('title', $categoryInfo->meta_title ?? $categoryInfo->name)
@section('description', $categoryInfo->meta_description ?? 'Explore ' . ($categoryInfo->name ?? 'our collection') . ' at Unique Prime Engineering Solutions.')
@section('keyword', $categoryInfo->meta_keywords ?? ($categoryInfo->name ?? 'Category') . ', engineering solutions, testing, calibration')
@section('image', $categoryInfo->image ? asset($categoryInfo->image) : imageNotFound())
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
    "name": "{{ $categoryInfo->name ?? 'Category' }}",
    "item": "{{ url()->current() }}"
  }]
}
</script>
@endpush

@section('content')
    <main>
        <!--====== Start Page Banner ======-->
       <section class="page-banner bg_cover"
            @if($categoryInfo->image) style="background-image: url({{ asset($categoryInfo->image) }});" @endif>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1>{{ $categoryInfo->name }}</h1>
                            <ul>
                                <li>
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li>{{ $categoryInfo->name }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Page Banner ======-->

        <section class="pc-section">
            <div class="container">
                @if($categoriesToDisplay->count() > 0)
                    <div class="row g-4" id="load-more-container">
                        @foreach ($categoriesToDisplay as $index => $category)
                            @include('website.partials.product_category_card', ['category' => $category, 'index' => $index])
                        @endforeach
                    </div>

                    @if(count($categoriesToDisplay) > 12)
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
                        <h3>No Categories Found</h3>
                        <p>No sub-categories with products are available here yet.</p>
                    </div>
                @endif
            </div>
        </section>
    </main>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Load More Logic
            const loadMoreBtn = document.getElementById('load-more-btn');
            if(loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function() {
                    const hiddenItems = Array.from(document.querySelectorAll('.load-more-item')).filter(item => item.style.display === 'none');
                    const nextBatch = hiddenItems.slice(0, 12);
                    
                    nextBatch.forEach(item => {
                        item.style.setProperty('display', 'flex', 'important');
                    });
                    
                    if (hiddenItems.length <= 12) {
                        this.parentElement.parentElement.style.display = 'none';
                    }
                });
            }
        });
    </script>
@endpush
