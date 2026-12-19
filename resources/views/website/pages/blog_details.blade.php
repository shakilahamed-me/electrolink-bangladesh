@extends('website.layouts.master')
@section('title', $blogInfo->meta_title ?? $blogInfo->title)
@section('description', $blogInfo->meta_description ?? 'Read about ' . ($blogInfo->title ?? 'our activities') . ' at Electrolink Bangladesh.')
@section('keyword', $blogInfo->meta_keywords ?? ($blogInfo->title ?? 'Blog') . ', engineering activities, testing, calibration')
@section('image', $blogInfo->image ? asset($blogInfo->image) : imageNotFound())
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')
@php
    $waRaw = !empty($siteInfo->whatsapp_number) ? $siteInfo->whatsapp_number : ($siteInfo->phone ?? '');
    $waDigits = preg_replace('/\D+/', '', $waRaw);
    if (str_starts_with($waDigits, '0') && strlen($waDigits) === 11) {
        $waDigits = '88' . $waDigits;
    }
    $waMessage = urlencode("Hi, I'm interested in {$blogInfo->title}. Can you share more details?");
@endphp

<main class="id-page-wrap">
    <!--====== Start Blog Details Section ======-->
    <section class="id-main-sec">
        <div class="container">
            <div class="row g-4 align-items-start">
                <!-- Left Main Article -->
                <div class="col-lg-8">
                    <article class="id-article-card">
                        @if(!empty($blogInfo->segment))
                            <div class="pd-meta-pills mb-3">
                                <span class="pd-pill">{{ $blogInfo->segment }}</span>
                            </div>
                        @endif

                        <h1 class="id-title">{{ $blogInfo->title }}</h1>

                        @if(!empty($blogInfo->image))
                            <div class="id-hero-img">
                                <img src="{{ asset($blogInfo->image) }}" alt="{{ $blogInfo->title }}">
                            </div>
                        @endif

                        @if($blogInfo->contents && $blogInfo->contents->count() > 0)
                            <div class="id-description cms-content">
                                @foreach ($blogInfo->contents as $content)
                                    {!! $content->details_segment !!}
                                @endforeach
                            </div>
                        @endif
                    </article>
                </div>

                <!-- Right Sticky Sidebar -->
                <div class="col-lg-4">
                    <aside class="id-sidebar">
                        @if(isset($activitesList) && $activitesList->count() > 0)
                            <div class="id-side-card mb-4">
                                <div class="id-side-head">
                                    <span class="id-side-dot"></span>
                                    <h3 class="id-side-title">Recent Blogs</h3>
                                </div>
                                <ul class="id-side-list">
                                    @foreach ($activitesList as $activity)
                                        <li class="id-side-item">
                                            <a href="{{ url($activity->slug) }}"
                                               class="id-side-link {{ $activity->id === $blogInfo->id ? 'is-active' : '' }}">
                                                <span>{{ $activity->title }}</span>
                                                <i class="fas fa-arrow-right"></i>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="id-cta-card">
                            <span class="id-cta-eyebrow">Technical Support</span>
                            <h3 class="id-cta-title">Have Questions About This Topic?</h3>
                            <p class="id-cta-text">Connect with our engineers for guidance, equipment selection, or testing inquiries.</p>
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
    <!--====== End Blog Details Section ======-->
</main>
@endsection

@push('schema')
<script type="application/ld+json">
{
    "@@context": "http://schema.org",
    "@type": "BlogPosting",
    "headline": "{{ $blogInfo->title }}",
    "description": "{{ $blogInfo->meta_description ?? $blogInfo->title }}",
    "image": "{{ $blogInfo->image ? asset($blogInfo->image) : imageNotFound() }}",
    "url": "{{ url()->current() }}",
    "datePublished": "{{ $blogInfo->created_at }}",
    "publisher": {
        "@type": "Organization",
        "name": "{{ $siteInfo->name ?? 'Electrolink Bangladesh' }}"
    }
}
</script>
@endpush
