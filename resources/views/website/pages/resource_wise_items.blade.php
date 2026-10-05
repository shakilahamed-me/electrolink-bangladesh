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
            style="background-image: url({{ $categoryInfo->image ? asset($categoryInfo->image) : asset('frontend/images/innerpage/bg/page-banner.jpg') }});">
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

        <!--====== Start Resources Grid Section ======-->
        <section class="agricko-service-sec pt-80 pb-100">
            <div class="container">
                <div class="row justify-content-center">
                    @foreach ($items as $index => $item)
                        <div class="col-xl-4 col-md-6 col-sm-12">
                            <!--=== Agricko Post Item (styled like Service) ===-->
                            <div class="agricko-service-item mb-40" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="{{ $index * 100 }}">
                                <div class="modern-card">
                                    <div class="thumbnail-wrap">
                                        <a href="{{ url($item->slug) }}">
                                             <img src="{{ $item->image ? asset($item->image) : asset('frontend/images/no-image.jpg') }}" alt="{{ $item->title }}">
                                        </a>
                                    </div>
                                    <div class="card-content">
                                        <h3 class="card-title">
                                            <a href="{{ url($item->slug) }}">
                                                {{ $item->title }}
                                            </a>
                                        </h3>
                                        <a href="{{ url($item->slug) }}" class="view-more-btn" aria-label="Read more about {{ $item->title }}">Read More <i class="far fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @if($items->count() == 0)
                        <div class="col-12 text-center mt-5">
                            <h3>No Resources Found</h3>
                            <p>We couldn't find any resources in this category at the moment.</p>
                            <a href="{{ route('home') }}" class="theme-btn style-one mt-3">Back to Home</a>
                        </div>
                    @endif
                </div>

                @if($items->hasPages())
                    <div class="row mt-5">
                        <div class="col-12">
                            <div class="modern-pagination-wrapper">
                                {{ $items->links() }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>
        <!--====== End Resources Grid Section ======-->

        <!-- FAQ Section for Category -->
        @if($categoryInfo->faqs->count() > 0)
            <section class="modern-faq-section py-20 bg-light">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-12">
                            <div class="section-header text-center mb-5" data-aos="fade-up">
                                <div class="section-subtitle">
                                    <i class="fas fa-question-circle"></i> Got Questions?
                                </div>
                                <h2 class="section-main-title">Frequently Asked Questions</h2>
                                <p class="section-description">Find answers to common questions about {{ $categoryInfo->name }}</p>
                            </div>
                            <div class="faq-accordion" data-aos="fade-up" data-aos-duration="800">
                                <div class="row">
                                    @foreach ($categoryInfo->faqs as $index => $faq)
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

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // FAQ Accordion
            const faqItems = document.querySelectorAll('.faq-accordion-item');

            faqItems.forEach(item => {
                const questionBtn = item.querySelector('.faq-question-btn');
                const answerWrapper = item.querySelector('.faq-answer-wrapper');
                const icon = item.querySelector('.question-icon i');

                questionBtn.addEventListener('click', function() {
                    faqItems.forEach(otherItem => {
                        if (otherItem !== item && otherItem.classList.contains('active')) {
                            otherItem.classList.remove('active');
                            otherItem.querySelector('.faq-answer-wrapper').style.display = 'none';
                            otherItem.querySelector('.question-icon i').classList.remove('fa-minus');
                            otherItem.querySelector('.question-icon i').classList.add('fa-plus');
                        }
                    });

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
