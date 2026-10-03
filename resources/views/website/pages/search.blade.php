@extends('website.layouts.master')

@section('title', 'Search Results for "' . e($q) . '"')
@section('description', 'Search results for "' . e($q) . '" on ' . ($siteInfo->name ?? 'our website'))
@section('keyword', e($q))
@section('image', $siteInfo->logo ?? imageNotFound())
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')

<main>
    <!--====== Page Banner ======-->
    <section class="page-banner bg_cover"
        style="background-image: url({{ asset('frontend/images/innerpage/bg/page-banner.jpg') }});">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="page-content text-center">
                        <h1>Search Results</h1>
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Search</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Page Banner ======-->

    <!--====== Dynamic Search Result (Shop Style) ======-->
    <section class="pt-80 pb-150">
    <div class="container">

        <div class="mb-40 text-left">
            <h4>
                Results for:
                <span class="text-success">“{{ $q }}”</span>
                ({{ $results->count() }})
            </h4>
        </div>

        @if($results->count())
            <div class="search-list">

                @foreach($results as $item)
                    <div class="search-item" data-aos="fade-up">

                        @if(!empty($item['image']))
                            <div class="search-thumb">
                                <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}">
                            </div>
                        @endif

                        <div class="search-content">
                            <span class="search-type">{{ $item['type'] }}</span>

                            <h4 class="search-title">
                                <a href="{{ $item['url'] }}">
                                    {{ $item['title'] }}
                                </a>
                            </h4>
                        </div>

                    </div>
                @endforeach

            </div>
        @else
            <div class="text-center">
                <img src="{{ asset('frontend/images/no-result.png') }}" width="180" class="mb-20">
                <h4>No results found</h4>
                <p>Try different keywords.</p>
            </div>
        @endif

    </div>
</section>

    <!--====== End Search Result ======-->

</main>

@endsection
