@extends('website.layouts.master')
@section('title', $brand->meta_title ?? $brand->name)
@section('description', $brand->meta_description ?? 'Discover the ' . ($brand->name ?? 'engineering brand') . ' at Unique Prime Engineering Solutions.')
@section('keyword', $brand->meta_keywords ?? ($brand->name ?? 'Brand') . ', trusted engineering partners, testing equipment')
@section('image', asset($brand->logo))
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')
    <main>
        <!--====== Start Page Banner ======-->
        <section class="page-banner bg_cover"
            style="background-image: url({{ asset('frontend/images/innerpage/bg/page-banner.jpg') }});">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1>{{ $brand->name }}</h1>
                            <ul>
                                <li>
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li>
                                    <a href="{{ route('brands') }}">Brands</a>
                                </li>
                                <li>Brand Details</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Page Banner ======-->

        <section class="brand-details-sec pt-80 pb-100">
            <div class="container">
                <div class="brand-hero-card mb-50" data-aos="fade-up">
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center">
                            <div class="brand-hero-logo">
                                <img src="{{ asset($brand->logo) }}" alt="{{ $brand->name }}">
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="brand-hero-info">
                                <h2 class="brand-hero-name">{{ $brand->name }}</h2>
                                @if($brand->subtitle)
                                    <p class="brand-hero-subtitle">{{ $brand->subtitle }}</p>
                                @endif
                                <div class="brand-hero-meta">
                                    <span class="brand-meta-item">
                                        <i class="fas fa-box-open"></i> {{ $products->count() }} Products
                                    </span>
                                    @if(isset($faqs) && $faqs->count() > 0)
                                        <span class="brand-meta-item">
                                            <i class="fas fa-question-circle"></i> {{ $faqs->count() }} FAQs
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="section-title mb-40" data-aos="fade-up">
                    <h3><i class="fas fa-box-open" style="color: #72a536;"></i> Products by {{ $brand->name }}</h3>
                </div>

                <div class="row justify-content-center" id="load-more-container">
                    @foreach ($products as $index => $product)
                        <div class="col-xl-4 col-md-6 col-sm-12 load-more-item" @if($index >= 9) style="display: none;" @endif>
                            <!--=== modern-card ===-->
                            <div class="agricko-service-item mb-40" data-aos="fade-up" data-aos-duration="1000">
                                <div class="modern-card">
                                    <div class="thumbnail-wrap">
                                        <a href="{{ url($product->slug) }}">
                                            <img src="{{ asset($product->thumbnail) }}" alt="{{ $product->name }}">
                                        </a>
                                    </div>
                                    <div class="card-content">
                                        <h4 class="card-title text-center"><a href="{{ url($product->slug) }}">{{ $product->name }}</a></h4>
                                        <a href="{{ url($product->slug) }}" class="view-more-btn">View More <i class="far fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    @if($products->count() == 0)
                        <div class="col-12 text-center">
                            <p>No products found for this brand.</p>
                        </div>
                    @endif
                </div>

                @if(count($products) > 9)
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
                                <p class="section-description">Find answers to common questions about {{ $brand->name }}.</p>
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
