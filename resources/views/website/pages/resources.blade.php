@extends('website.layouts.master')
@section('title', 'Blog | ' . ($siteInfo->name ?? 'Electrolink Bangladesh'))
@section('description', ($siteInfo->name ?? 'Electrolink Bangladesh') . ' blog articles and technical insights across industrial and electrical engineering solutions.')
@section('keyword', 'modern equipment, engineering solutions, electrical, civil, mechanical')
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
                            <h1>{{ $banner->title ?? 'Blog' }}</h1>
                            <ul>
                                <li>
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li>Blog</li>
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
                @if(isset($blogs) && $blogs->count() > 0)
                    <div class="row g-4">
                        @foreach ($blogs as $blog)
                            @php
                                $rawDesc = $blog->contents->first()->description ?? ($blog->meta_description ?? '');
                                $excerpt = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($rawDesc)))), 90);
                            @endphp
                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                                <a href="{{ url($blog->slug) }}" class="pc-card bl-card">
                                    <div class="pc-thumb">
                                        @if(!empty($blog->image))
                                            <img src="{{ asset($blog->image) }}" alt="{{ $blog->title }}" loading="lazy">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center w-100 h-100 bg-light text-muted">
                                                <i class="fas fa-image fa-2x opacity-50"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="pc-body">
                                        <div>
                                            @if($blog->created_at)
                                                <div class="bl-date">
                                                    <i class="far fa-calendar-alt"></i>
                                                    <span>{{ $blog->created_at->format('M d, Y') }}</span>
                                                </div>
                                            @endif
                                            <h3 class="pc-title bl-title">{{ $blog->title }}</h3>
                                            @if(!empty($excerpt))
                                                <p class="bl-excerpt">{{ $excerpt }}</p>
                                            @endif
                                        </div>
                                        <div class="pc-footer">
                                            <span class="pc-link-label">Read Article</span>
                                            <span class="pc-arrow"><i class="fas fa-arrow-right"></i></span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>

                    @if($blogs->hasPages())
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="modern-pagination-wrapper">
                                    {{ $blogs->links() }}
                                </div>
                            </div>
                        </div>
                    @endif
                @elseif(isset($categoryList) && $categoryList->count() > 0)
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
                        <i class="far fa-newspaper"></i>
                        <h3>No Blogs Found</h3>
                        <p>We couldn't find any blog posts at the moment.</p>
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
                                <p class="section-description">Find answers to common questions about our engineering and technical articles.</p>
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
  "name": "Blog",
  "description": "{{ ($siteInfo->name ?? 'Electrolink Bangladesh') . ' blog articles and technical insights.' }}",
  "url": "{{ url()->current() }}",
  "isPartOf": {
    "@type": "WebSite",
    "name": "{{ $siteInfo->name ?? 'Electrolink Bangladesh' }}",
    "url": "{{ url('/') }}"
  },
  "mainEntity": {
    "@type": "ItemList",
    "itemListOrder": "https://schema.org/ItemListOrderAscending",
    @php
        $schemaItems = (isset($blogs) && $blogs->count() > 0) ? $blogs : ($categoryList ?? collect());
    @endphp
    "numberOfItems": {{ $schemaItems->count() }},
    "itemListElement": [
      @foreach ($schemaItems as $index => $item)
      {
        "@type": "ListItem",
        "position": {{ $index + 1 }},
        "url": "{{ url($item->slug) }}",
        "name": "{{ $item->title ?? $item->name }}"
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
