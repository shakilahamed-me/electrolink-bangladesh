@extends('website.layouts.master')
@section('title', 'FAQ | ' . (!empty($siteInfo?->name) ? $siteInfo->name : 'Electrolink Bangladesh'))
@section('description', 'Find answers to frequently asked questions about our engineering services, testing equipment, and calibration processes.')
@section('keyword', 'FAQ, frequently asked questions, engineering support, testing queries, calibration answers')
@section('url', url()->current())
@section('canonical', url()->current())
@section('content')
    <div class="pageHeader">
        <div class="pageHeader_bg">
            <img src="{{ asset('frontend/images/faq/pageHeader_bg.png') }}" alt="page header" loading="lazy">
        </div>
        <div class="pageHeader_inner">
            <h1 class="pageHeader_title">FAQs</h1>
        </div>
    </div>
    <nav class="pankuzu">
        <div class="pankuzu_inner">
            <ul class="pankuzu_list">
                <li class="pankuzu_item"><a href="{{ url('/') }}">HOME</a></li>
                <li class="pankuzu_item"><a href="{{ url('/support') }}">Support</a></li>
                <li class="pankuzu_item">FAQs</li>
            </ul>
        </div>
    </nav>
    <div class="contents contents-noSide">
        <article class="contents_main">
            <section class="section">
                <div class="section_inner">
                    {{-- <h2 class="headLine1">FAQs</h2> --}}
                    {{-- Search / Filter Section --}}
                    <div class="search">
                        <div class="search_inner">
                            <div class="search_list">
                                <dl class="search_item">
                                    <dt class="search_title">Filter by Product</dt>
                                    <dd class="search_content">
                                        <ul class="search_btns">
                                            <li class="search_btn {{ request('category') ? '' : 'search_btn-active' }}">
                                                <a href="{{ route('support.faq') }}">All</a>
                                            </li>
                                            @foreach ($categories as $mainCat)
                                                <li
                                                    class="search_btn {{ request('category') == $mainCat->id ? 'search_btn-active' : '' }}">
                                                    <a href="{{ route('support.faq', ['category' => $mainCat->id]) }}">
                                                        {{ strtoupper($mainCat->name) }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>

                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    {{-- Category Accordion --}}
                    @foreach ($categories as $mainCat)
                        @php
                            $subCats = $childCategories->where('parent_id', $mainCat->id);
                            $faqsForMain = $faqList->where('category_id', $mainCat->id);
                        @endphp

                        {{-- Show only selected main category or all --}}
                        @if (!$categoryId || $categoryId == $mainCat->id)
                            <section class="section section-acc" data-acc='{"defaultOpen": true}' data-acc-root="open">
                                <div class="section_inner">
                                    <h3 class="section_accTitle" data-acc-btn="open">{{ strtoupper($mainCat->name) }}</h3>

                                    <div class="section_accContent" data-acc-content="open" style="height: auto;">
                                        @if ($subCats->count())
                                            <div class="search">
                                                <ul class="search_btns search_btns-min">
                                                    <li class="search_btn {{ !$subCategoryId ? 'search_btn-active' : '' }}">
                                                        <a
                                                            href="{{ route('support.faq', ['category' => $mainCat->id]) }}">All</a>
                                                    </li>
                                                    @foreach ($subCats as $sub)
                                                        <li
                                                            class="search_btn {{ $subCategoryId == $sub->id ? 'search_btn-active' : '' }}">
                                                            <a
                                                                href="{{ route('support.faq', ['category' => $mainCat->id, 'sub' => $sub->id]) }}">
                                                                {{ strtoupper($sub->name) }}
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        <div class="faq">
                                            <div class="faq_inner">
                                                <ul class="faq_list">
                                                    @if ($subCategoryId)
                                                        @foreach ($faqsForMain->where('sub_category_id', $subCategoryId) as $faq)
                                                            <li class="faq_item">
                                                                <div class="faq_question"><a
                                                                        href="javascript:void(0)">{{ $faq->question }}</a>
                                                                </div>
                                                                <div class="faq_ans" style="display:none; padding-left:50px;">
                                                                    {!! $faq->answer !!}</div>
                                                            </li>
                                                        @endforeach
                                                    @else
                                                        @foreach ($faqsForMain as $faq)
                                                            <li class="faq_item">
                                                                <div class="faq_question"><a
                                                                        href="javascript:void(0)">{{ $faq->question }}</a>
                                                                </div>
                                                                <div class="faq_ans" style="display:none;padding-left:50px;">
                                                                    {!! $faq->answer !!}</div>
                                                            </li>
                                                        @endforeach
                                                    @endif
                                                </ul>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        @endif
                    @endforeach

                    <p class="mt60">If you cannot find the answer on the FAQ pages, please contact us from
                        <a href="{{ route('contactUs') }}">here</a>.
                    </p>
                </div>
            </section>
        </article>
    </div>
@endsection
@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const faqItems = document.querySelectorAll('.faq_item');

            faqItems.forEach(item => {
                const question = item.querySelector('.faq_question a');
                const answer = item.querySelector('.faq_ans');

                question.addEventListener('click', function() {
                    // Toggle visibility
                    if (answer.style.display === 'none' || answer.style.display === '') {
                        answer.style.display = 'block';
                    } else {
                        answer.style.display = 'none';
                    }
                });
            });
        });
    </script>
@endpush
