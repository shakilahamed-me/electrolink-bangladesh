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

        <!--====== Start Industries Grid Section ======-->
        <section class="pc-section">
            <div class="container">
                @if($items->count() > 0)
                    <div class="row g-4">
                        @foreach ($items as $index => $item)
                            @php
                                $rawDesc = $item->description ?? ($item->meta_description ?? '');
                                $excerpt = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($rawDesc)))), 90);
                            @endphp
                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                                <a href="{{ url($item->slug) }}" class="pc-card bl-card">
                                    <div class="pc-thumb">
                                        <img src="{{ industryImage($item->image) }}" alt="{{ $item->title }}" loading="lazy">
                                    </div>
                                    <div class="pc-body">
                                        <div>
                                            <h3 class="pc-title bl-title">{{ $item->title }}</h3>
                                            @if(!empty($excerpt))
                                                <p class="bl-excerpt">{{ $excerpt }}</p>
                                            @endif
                                        </div>
                                        <div class="pc-footer">
                                            <span class="pc-link-label">View Details</span>
                                            <span class="pc-arrow"><i class="fas fa-arrow-right"></i></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="gl-empty">
                        <i class="far fa-industry"></i>
                        <h3>No Industries Found</h3>
                        <p>We couldn't find any industries in this category at the moment.</p>
                    </div>
                @endif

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
