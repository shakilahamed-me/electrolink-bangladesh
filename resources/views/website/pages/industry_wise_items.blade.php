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

        <!--====== Start Industries Grid Section ======-->
        <section class="agricko-service-sec pt-80 pb-100">
            <div class="container">
                <div class="row justify-content-center">
                    @foreach ($items as $index => $item)
                        <div class="col-xl-4 col-md-6 col-sm-12">
                            <!--=== Agricko Service Item ===-->
                            <div class="agricko-service-item mb-40" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="{{ $index * 100 }}">
                                <div class="modern-card">
                                    <div class="thumbnail-wrap">
                                        <a href="{{ url($item->slug) }}">
                                             <img src="{{ industryImage($item->image) }}" alt="{{ $item->title }}">
                                        </a>
                                    </div>
                                    <div class="card-content">
                                        <h3 class="card-title">
                                            <a href="{{ url($item->slug) }}">
                                                {{ $item->title }}
                                            </a>
                                        </h3>
                                        <a href="{{ url($item->slug) }}" class="view-more-btn">View Details <i class="far fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @if($items->count() == 0)
                        <div class="col-12 text-center mt-5">
                            <h3>No Industries Found</h3>
                            <p>We couldn't find any industries in this category at the moment.</p>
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
        <!--====== End Industries Grid Section ======-->
    </main>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Enhanced FAQ Accordion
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

            // Smooth scroll for category links
            document.querySelectorAll('.main-category-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    const arrow = this.querySelector('.category-arrow');
                    if (arrow) {
                        const subMenu = this.parentElement.querySelector('.sub-category-navigation');
                        if (subMenu && !e.ctrlKey && !e.metaKey) {
                            e.preventDefault();
                            subMenu.classList.toggle('show');
                            arrow.querySelector('i').classList.toggle('fa-chevron-down');
                            arrow.querySelector('i').classList.toggle('fa-chevron-up');
                        }
                    }
                });
            });
        });
    </script>
@endpush
