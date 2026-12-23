@extends('website.layouts.master')
@section('title', 'Solutions | ' . (!empty($siteInfo?->name) ? $siteInfo->name : 'Electrolink Bangladesh'))
@section('description', 'Explore Unique Prime Engineering solutions offer in  Bangladesh the advanced electrical testing calibration and maintenance services ensuring safety accuracy and reliable performance across industries.')
@section('keyword', 'testing calibration, advanced electrical solutions, ensuring safety, Engineering Projects')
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
                            <h1>{{ $banner->title ?? 'Solutions' }}</h1>
                            <ul>
                                <li>
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li>Solutions</li>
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
                            @include('website.partials.product_category_card', ['category' => $category, 'index' => $index, 'actionLabel' => 'Explore Solution', 'cardClass' => 'bl-card'])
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
                        <i class="far fa-lightbulb"></i>
                        <h3>No Solutions Found</h3>
                        <p>Solution categories will appear here once added.</p>
                    </div>
                @endif
            </div>
        </section>

        @if(isset($faqs) && $faqs->count() > 0)
            <section class="modern-faq-section py-20 bg-light">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-12">
                            <div class="section-header text-center mb-5">
                                <div class="section-subtitle">
                                    <i class="fas fa-question-circle"></i> Got Questions?
                                </div>
                                <h2 class="section-main-title">Frequently Asked Questions</h2>
                                <p class="section-description">Find answers to common questions about our engineering solutions and services.</p>
                            </div>

                            <div class="faq-accordion">
                                <div class="row">
                                    @foreach ($faqs as $index => $faq)
                                        <div class="col-lg-6 mb-3">
                                            <div class="faq-accordion-item">
                                                <div class="faq-question-wrapper">
                                                    <button class="faq-question-btn" type="button">
                                                        <span class="question-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                                        <span class="question-text">{{ $faq->question }}</span>
                                                        <span class="question-icon">
                                                            <i class="fas fa-plus"></i>
                                                        </span>
                                                    </button>
                                                </div>
                                                <div class="faq-answer-wrapper" style="display: none;">
                                                    <div class="faq-answer-content">
                                                        {!! $faq->answer !!}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

    </main>

@endsection
@push('schema')
    <script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "Solutions",
  "description": "Explore Unique Prime Engineering solutions offer in  Bangladesh the advanced electrical testing calibration and maintenance services ensuring safety accuracy and reliable performance across industries.",
  "url": "{{ url()->current() }}",
  "isPartOf": {
    "@type": "WebSite",
    "name": "Unique Prime Engineering solutions",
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

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loadMoreBtn = document.getElementById('load-more-btn');
            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function() {
                    const hiddenItems = document.querySelectorAll('.load-more-item[style*="display: none"]');
                    hiddenItems.forEach(item => {
                        item.style.display = '';
                    });
                    this.parentElement.parentElement.style.display = 'none';
                });
            }

            // FAQ Logic
            const faqItems = document.querySelectorAll('.faq-accordion-item');

            faqItems.forEach(item => {
                const questionBtn = item.querySelector('.faq-question-btn');
                const answerWrapper = item.querySelector('.faq-answer-wrapper');
                const icon = item.querySelector('.question-icon i');

                questionBtn.addEventListener('click', function() {
                    // Close all other items
                    faqItems.forEach(otherItem => {
                        if (otherItem !== item && otherItem.classList.contains('active')) {
                            otherItem.classList.remove('active');
                            otherItem.querySelector('.faq-answer-wrapper').style.display = 'none';
                            otherItem.querySelector('.question-icon i').classList.remove('fa-minus');
                            otherItem.querySelector('.question-icon i').classList.add('fa-plus');
                        }
                    });

                    // Toggle current item
                    item.classList.toggle('active');
                    
                    if (item.classList.contains('active')) {
                        answerWrapper.style.display = 'block';
                        icon.classList.remove('fa-plus');
                        icon.classList.add('fa-minus');
                    } else {
                        answerWrapper.style.display = 'none';
                        icon.classList.remove('fa-minus');
                        icon.classList.add('fa-plus');
                    }
                });
            });
        });
    </script>
@endpush
