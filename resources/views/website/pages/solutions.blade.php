@extends('website.layouts.master')
@section('title', 'Solutions | Unique Prime Engineering solutions')
@section('description', 'Explore Unique Prime Engineering solutions offer in  Bangladesh the advanced electrical testing calibration and maintenance services ensuring safety accuracy and reliable performance across industries.')
@section('keyword', 'testing calibration, advanced electrical solutions, ensuring safety, Engineering Projects')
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
        <!--====== End Page Banner ======-->
        <section class="agricko-service-sec pt-80 pb-100">
            <div class="container">
                <div class="row justify-content-center" id="load-more-container">
                    @foreach ($categoryList as $index => $category)
                        <div class="col-xl-4 col-md-6 col-sm-12 load-more-item" @if($index >= 9) style="display: none;" @endif>
                            <!--=== Agricko Service Item ===-->
                            <div class="agricko-service-item mb-40" data-aos="fade-up" data-aos-duration="1000">
                                <div class="modern-card">
                                    <div class="thumbnail-wrap">
                                        <a href="{{ url($category->slug) }}">
                                            <img src="{{ $category->image ? asset($category->image) : asset('frontend/images/no-image.jpg') }}" alt="{{ $category->name }}">
                                        </a>
                                    </div>
                                    <div class="card-content">
                                        <h3 class="card-title"><a href="{{ url($category->slug) }}">{{ $category->name }}</a></h3>
                                        <a href="{{ url($category->slug) }}" class="view-more-btn">View More <i class="far fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if(count($categoryList) > 9)
                    <div class="row modern-load-more-container mt-30">
                        <div class="col-lg-12 text-center">
                            <button id="load-more-btn" class="modern-load-more-btn">
                                Load More <i class="fas fa-arrow-down"></i>
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        @if(isset($faqs) && $faqs->count() > 0)
            <section class="modern-faq-section py-20 bg-light">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-12">
                            <div class="section-header text-center mb-5" data-aos="fade-up">
                                <div class="section-subtitle">
                                    <i class="fas fa-question-circle"></i> Got Questions?
                                </div>
                                <h2 class="section-main-title">Frequently Asked Questions</h2>
                                <p class="section-description">Find answers to common questions about our engineering solutions and services.</p>
                            </div>

                            <div class="faq-accordion" data-aos="fade-up" data-aos-duration="800">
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
  "@context": "https://schema.org",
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
            // Load More Logic
            const loadMoreBtn = document.getElementById('load-more-btn');
            if(loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function() {
                    const hiddenItems = document.querySelectorAll('.load-more-item[style*="display: none"]');
                    hiddenItems.forEach(item => {
                        item.style.display = 'block';
                    });
                    this.parentElement.parentElement.style.display = 'none'; // Hide the load more button row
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
