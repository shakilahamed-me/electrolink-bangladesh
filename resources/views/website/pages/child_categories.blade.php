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
    <div class="pageHeader">
        <div class="pageHeader_bg"><img src="{{ asset('frontend/images/global/pageHeader_bg.png') }}" alt="{{ $categoryInfo->name ?? 'Category' }}"
                loading="lazy"></div>
        <div class="pageHeader_inner">
            <h1 class="pageHeader_title">{{ $categoryInfo->name ?? 'Category' }}</h1>
        </div>
    </div>

    <nav class="pankuzu">
        <div class="pankuzu_inner">
            <ul class="pankuzu_list">
                <li class="pankuzu_item"><a href="{{ route('home') }}">HOME</a></li>
                <li class="pankuzu_item">{{ $categoryInfo->name ?? 'Category' }}</li>
            </ul>
        </div>
    </nav>

    <div class="contents contents-noSide">
        <article class="contents_main">
            <div class="select" data-tab='{ "defaultOpen": 1  }'>
                <div class="select_inner">
                    <ul class="select_tabs">
                        <li class="select_tab"><a href="#select-cat1" data-tab-btn-active>Search by category</a></li>
                    </ul>
                    <div class="select_container">
                        <div class="select_content" data-tab-content="1">
                            <div class="select_catBody">
                                <section class="section" id="select-cat1">
                                    <div class="section_inner">
                                        <ul class="select_catList">
                                            @foreach ($childCategoryList as $subcat)
                                                <li class="select_catItem">
                                                    <a href="{{ route('dynamicUrl', ['slug' => $subcat->slug]) }}">
                                                        <div class="select_catImg"><img src="{{ asset($subcat->image) }}"
                                                                alt="{{ $subcat->name }}" loading="lazy"></div>
                                                        <div class="select_catName beforeArrowBtn beforeArrowBtn-green">
                                                            <div>{{ $subcat->name }}</div>
                                                        </div>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </article>
    </div>


    <section class="bottomContact bottomContact-product">
        <div class="bottomContact_bg"><img src="{{ asset('frontend/images/global/bottomContact_bg.png') }}" alt="CONTACT"
                loading="lazy"></div>
        <div class="bottomContact_inner">
            <div class="bottomContact_container">
                <h2 class="bottomContact_title">For inquiries:</h2>
                <p class="bottomContact_text">Please feel free to contact us for any inquiries.</p>
            </div>
            <div class="bottomContact_btn"><a href="{{ route('contactUs') }}" class="btn btn-white btn-afterArrowRight">
                    <span>Contact Us</span></a>
            </div>
        </div>
    </section>

@endsection

@push('schema')
    <script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "Products",
  "description": "{{ $categoryInfo->meta_description ?? 'Explore our wide range of products.' }}",
  "url": "{{ url()->current() }}",
  "image": "{{ asset($categoryInfo->image ?? 'frontend/images/default.png') }}"
}
</script>
@endpush
