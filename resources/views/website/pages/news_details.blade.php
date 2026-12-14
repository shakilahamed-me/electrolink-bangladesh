@extends('website.layouts.master')
@section('title', $news->meta_title ?? $news->title ?? 'Newsroom')
@section('description', $news->meta_description ?? Str::limit(strip_tags($news->description), 160))
@section('keyword', $news->meta_keywords ?? 'news, updates, product news, corporate news')
@section('image', asset($news->thumbnail ?? 'frontend/images/default.png'))
@section('url', url()->current())
@section('canonical', url()->current())
@section('content')

    <main class="region region-content main">
        <div data-drupal-messages-fallback class="hidden"></div>

        <p class="breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('news') }}">Newsroom</a>
            <b>{{ $news->title }}</b>
        </p>


        <div class="content flex">
            <div class="inner">
                <div class="news-old">
                    <div class="hdg1-03">
                        <div>

                            <p class="data">
                                <span class="label-02">{{ $news->category }}</span>
                                <span class="day">{{ \Carbon\Carbon::parse($news->date)->format('M. d, Y') }}</span>
                            </p>
                            <h1 class="hdg">{{ $news->title }}</h1>
                        </div>
                        <!-- / .hdg1-01 -->
                    </div>

                    <div class="lyt-img-02 right">
                        <div class="txt">
                            {!! $news->description !!}
                        </div>
                        <!-- / .lyt-image-02 -->
                    </div>

                    <ul class="link-list-01"></ul>

                    <p class="btn-02 back">
                        <a href="{{ route('news') }}">Newsroom</a>
                    </p>
                </div>
                <!-- / .inner -->
            </div>

            <div class="side">
                <nav id="local-menu-01">
                    <ul>
                        <li>
                            <a href="{{ route('news') }}">Newsroom</a>
                            <ul>
                                <li><a href="{{ route('events') }}">Events</a></li>
                            </ul>
                        </li>
                    </ul>
                    <!-- / #local-menu-01 -->
                </nav>

                <!-- / .side -->
            </div>
            <!-- / .content -->
        </div>
    </main>

@endsection

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "NewsArticle",
  "headline": "{{ $news->title }}",
  "datePublished": "{{ \Carbon\Carbon::parse($news->date)->toIso8601String() }}",
  "dateModified": "{{ \Carbon\Carbon::parse($news->updated_at)->toIso8601String() }}",
  "author": {
    "@type": "Organization",
    "name": "Hioki Bangladesh"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Hioki Bangladesh",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ asset('frontend/images/logo.png') }}"
    }
  },
  "description": "{{ $news->meta_description ?? Str::limit(strip_tags($news->description), 160) }}",
  "image": "{{ asset($news->image ?? 'frontend/images/default.png') }}",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ url()->current() }}"
  }
}
</script>
@endpush
