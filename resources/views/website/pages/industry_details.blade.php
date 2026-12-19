@extends('website.layouts.master')
@section('title', $industry->meta_title ?? $industry->title)
@section('description', $industry->meta_description ?? $industry->title)
@section('keyword', $industry->title)
@section('image', industryImage($industry->image))
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')
@php
    $waRaw = !empty($siteInfo->whatsapp_number) ? $siteInfo->whatsapp_number : ($siteInfo->phone ?? '');
    $waDigits = preg_replace('/\D+/', '', $waRaw);
    if (str_starts_with($waDigits, '0') && strlen($waDigits) === 11) {
        $waDigits = '88' . $waDigits;
    }
    $waMessage = urlencode("Hi, I'm interested in solutions for {$industry->title}. Can you share more details?");
@endphp

<main class="id-page-wrap">
    <!--====== Start Industry Details Section ======-->
    <section class="id-main-sec">
        <div class="container">
            <div class="row g-4 align-items-start">
                <!-- Left Main Article -->
                <div class="col-lg-8">
                    <article class="id-article-card">
                        @if(!empty($industry->category) || !empty($industry->subCategory))
                            <div class="pd-meta-pills mb-3">
                                @if(!empty($industry->category))
                                    <span class="pd-pill">Industry Sector: <strong>{{ $industry->category->name }}</strong></span>
                                @endif
                                @if(!empty($industry->subCategory))
                                    <span class="pd-pill">Sub Sector: <strong>{{ $industry->subCategory->name }}</strong></span>
                                @endif
                            </div>
                        @endif

                        <h1 class="id-title">{{ $industry->title }}</h1>

                        @if(!empty($industry->image))
                            <div class="id-hero-img">
                                <img src="{{ industryImage($industry->image) }}" alt="{{ $industry->title }}">
                            </div>
                        @endif

                        @if(!empty($industry->description))
                            <div class="id-description cms-content">
                                {!! $industry->description !!}
                            </div>
                        @else
                            <div class="id-description cms-content">
                                <p>Comprehensive electrical testing, calibration, and power engineering solutions tailored for {{ $industry->title }}.</p>
                            </div>
                        @endif
                    </article>
                </div>

                <!-- Right Sticky Sidebar -->
                <div class="col-lg-4">
                    <aside class="id-sidebar">
                        @if(isset($industriesList) && $industriesList->count() > 0)
                            <div class="id-side-card mb-4">
                                <div class="id-side-head">
                                    <span class="id-side-dot"></span>
                                    <h3 class="id-side-title">All Industries</h3>
                                </div>
                                <ul class="id-side-list" id="id-sidebar-list">
                                    @foreach ($industriesList as $index => $industryItem)
                                        <li class="id-side-item {{ $index >= 8 ? 'id-side-hidden' : '' }}" @if($index >= 8) style="display: none;" @endif>
                                            <a href="{{ url($industryItem->slug) }}"
                                               class="id-side-link {{ $industryItem->id === $industry->id ? 'is-active' : '' }}">
                                                <span>{{ $industryItem->title }}</span>
                                                <i class="fas fa-arrow-right"></i>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                                @if($industriesList->count() > 8)
                                    <button type="button" id="id-side-more-btn" class="id-side-more-btn">
                                        <span>Show All ({{ $industriesList->count() }})</span>
                                        <i class="fas fa-chevron-down"></i>
                                    </button>
                                @endif
                            </div>
                        @endif

                        <div class="id-cta-card">
                            <span class="id-cta-eyebrow">Engineering Support</span>
                            <h3 class="id-cta-title">Need Solutions for {{ $industry->title }}?</h3>
                            <p class="id-cta-text">Get expert consultation and special pricing for testing &amp; industrial equipment.</p>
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
    <!--====== End Industry Details Section ======-->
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
    "@@context": "http://schema.org",
    "@type": "Article",
    "headline": "{{ $industry->title }}",
    "description": "{{ $industry->meta_description ?? $industry->title }}",
    "image": "{{ industryImage($industry->image) }}",
    "url": "{{ url()->current() }}",
    "datePublished": "{{ $industry->created_at }}",
    "publisher": {
        "@type": "Organization",
        "name": "{{ $siteInfo->name ?? 'Electrolink Bangladesh' }}"
    }
}
</script>
@endpush
