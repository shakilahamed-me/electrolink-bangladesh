@extends('website.layouts.master')
@section('title', $solution->meta_title ?? $solution->title)
@section('description', $solution->meta_description ?? $solution->title)
@section('keyword', $solution->title)
@section('image', solutionImage($solution->image))
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')
@php
    $waRaw = !empty($siteInfo->whatsapp_number) ? $siteInfo->whatsapp_number : ($siteInfo->phone ?? '');
    $waDigits = preg_replace('/\D+/', '', $waRaw);
    if (str_starts_with($waDigits, '0') && strlen($waDigits) === 11) {
        $waDigits = '88' . $waDigits;
    }
    $waMessage = urlencode("Hi, I'm interested in {$solution->title}. Can you share more details?");
@endphp

<main class="id-page-wrap">
    <!--====== Start Solution Details Section ======-->
    <section class="id-main-sec">
        <div class="container">
            <div class="row g-4 align-items-start">
                <!-- Left Main Article -->
                <div class="col-lg-8">
                    <article class="id-article-card">
                        @if(!empty($solution->category) || !empty($solution->subCategory))
                            <div class="pd-meta-pills mb-3">
                                @if(!empty($solution->category))
                                    <span class="pd-pill">Solution Category: <strong>{{ $solution->category->name }}</strong></span>
                                @endif
                                @if(!empty($solution->subCategory))
                                    <span class="pd-pill">Sub Category: <strong>{{ $solution->subCategory->name }}</strong></span>
                                @endif
                            </div>
                        @endif

                        <h1 class="id-title">{{ $solution->title }}</h1>

                        @if(!empty($solution->image))
                            <div class="id-hero-img">
                                <img src="{{ solutionImage($solution->image) }}" alt="{{ $solution->title }}">
                            </div>
                        @endif

                        @if(!empty($solution->description))
                            <div class="id-description cms-content">
                                {!! $solution->description !!}
                            </div>
                        @else
                            <div class="id-description cms-content">
                                <p>Tailored power systems, testing, calibration, and engineering services for {{ $solution->title }}.</p>
                            </div>
                        @endif
                    </article>
                </div>

                <!-- Right Sticky Sidebar -->
                <div class="col-lg-4">
                    <aside class="id-sidebar">
                        @if(isset($solutionsList) && $solutionsList->count() > 0)
                            <div class="id-side-card mb-4">
                                <div class="id-side-head">
                                    <span class="id-side-dot"></span>
                                    <h3 class="id-side-title">All Solutions</h3>
                                </div>
                                <ul class="id-side-list" id="id-sidebar-list">
                                    @foreach ($solutionsList as $index => $solutionItem)
                                        <li class="id-side-item {{ $index >= 8 ? 'id-side-hidden' : '' }}" @if($index >= 8) style="display: none;" @endif>
                                            <a href="{{ url($solutionItem->slug) }}"
                                               class="id-side-link {{ $solutionItem->id === $solution->id ? 'is-active' : '' }}">
                                                <span>{{ $solutionItem->title }}</span>
                                                <i class="fas fa-arrow-right"></i>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                                @if($solutionsList->count() > 8)
                                    <button type="button" id="id-side-more-btn" class="id-side-more-btn">
                                        <span>Show All ({{ $solutionsList->count() }})</span>
                                        <i class="fas fa-chevron-down"></i>
                                    </button>
                                @endif
                            </div>
                        @endif

                        <div class="id-cta-card">
                            <span class="id-cta-eyebrow">Engineering Support</span>
                            <h3 class="id-cta-title">Need {{ $solution->title }}?</h3>
                            <p class="id-cta-text">Contact our engineering team for consultation and customized project support.</p>
                            <div class="id-cta-actions">
                                @if(!empty($waDigits))
                                    <a href="https://wa.me/{{ $waDigits }}?text={{ $waMessage }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="id-cta-wa">
                                        <i class="fab fa-whatsapp"></i>
                                        <span>Chat on WhatsApp</span>
                                    </a>
                                @endif
                                @if(!empty($siteInfo->phone))
                                    <a href="tel:{{ $siteInfo->phone }}" class="id-cta-call">
                                        <i class="fas fa-phone-alt"></i>
                                        <span>Call: {{ $siteInfo->phone }}</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Solution Details Section ======-->
</main>
@endsection

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var btn = document.getElementById('id-side-more-btn');
        if (btn) {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.id-side-hidden').forEach(function(item) {
                    item.style.display = 'block';
                });
                btn.style.display = 'none';
            });
        }
    });
</script>
@endpush

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "Article",
  "headline": "{{ $solution->title }}",
  "description": "{{ $solution->meta_description ?? $solution->title }}",
  "image": "{{ solutionImage($solution->image) }}",
  "url": "{{ url()->current() }}",
  "publisher": {
    "@type": "Organization",
    "name": "{{ $siteInfo->name ?? 'Electrolink Bangladesh' }}"
  }
}
</script>
@endpush
