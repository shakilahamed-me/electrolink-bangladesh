@extends('website.layouts.master')
@section('title', $products[0]->meta_title ?? '')
@section('description', $products[0]->meta_description ?? '')
@section('keyword', $products[0]->meta_key ?? '')
@section('image', $products[0]->thumbnail ?? imageNotFound())
@section('url', url()->current())
@section('canonical', url()->current())


@section('content')


    <div class="pageHeader">
        <div class="pageHeader_bg"><img src="{{ asset('frontend/images/global/pageHeader_bg.png') }}" alt="Search Results"
                loading="lazy">
        </div>
        <div class="pageHeader_inner">
            <div class="pageHeader_title">Search Results</div>
        </div>
    </div>
    <nav class="pankuzu">
        <div class="pankuzu_inner">
            <ul class="pankuzu_list">
                <li class="pankuzu_item"><a href="{{ route('home') }}">HOME</a></li>
                <li class="pankuzu_item"><a href="{{ route('products') }}">Products</a></li>
                <li class="pankuzu_item">Free word search results</li>
            </ul>
        </div>
    </nav>
    <div class="contents">
        <article class="contents_main">
            <section class="section">
                <div class="section_inner">
                    <h1 class="headLine1" style="font-size:35px">Search by {{ request()->search }} </h1>
                    <p></p>
                    <div class="product" data-tab='{ "defaultOpen": 1  }'>
                        <div class="product_head">
                            <p class="product_result">
                                {{ $products->count() }} hits </p>
                            <div class="product_headRight">
                                <ul class="product_countList">
                                    <li class="product_countItem">
                                        <a href="{{ route('compare.page') }}">Compare</a>
                                        <p class="product_countNum productsCount" id="compareCount" data-count="0"></p>
                                    </li>
                                </ul>
                                <ul class="product_tabs">
                                    <li class="product_tab product_tab-list"><a class="product_tab_a"
                                            href="javascript: void(0);"
                                            data-tab-btn="1"><span></span><span></span><span></span><span></span><span></span><span></span></a>
                                    </li>
                                    <li class="product_tab product_tab-grid"><a class="product_tab_a"
                                            href="javascript: void(0);"
                                            data-tab-btn="2"><span></span><span></span><span></span><span></span></a></li>

                                </ul>
                            </div>
                        </div>
                        <div class="product_body">
                            <div class="product_container">
                                <div class="list" data-tab-content="1">
                                    <ul class="list_items">
                                        @foreach ($products as $product)
                                            <li class="list_item">
                                                <div class="list_left">
                                                    <div class="list_img ">
                                                        <a href="{{ route('dynamicUrl', ['slug' => $product->slug]) }}"><img
                                                                src="{{ asset($product->thumbnail) }}" alt="{{ $product->name }}"
                                                                loading="lazy"></a>
                                                    </div>
                                                    <div class="list_btnArea">
                                                        <div class="list_link"><a
                                                                href="{{ route('dynamicUrl', ['slug' => $product->slug]) }}">Learn
                                                                more</a></div>
                                                        <ul class="list_adds">
                                                            <li class="list_add list_add-comparison">
                                                                <label>
                                                                    <input type="checkbox" name="comparison"
                                                                        class="compare-checkbox"
                                                                        data-product-id="{{ $product->id }}"><span
                                                                        class="list_addInner"><span
                                                                            class="list_addIcon"></span></span>
                                                                </label>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="list_right">
                                                    <p class="list_name">
                                                        {{ $product->name }}
                                                    </p>
                                                    <div class="list_meta">
                                                        {{-- <h2 class="list_model"><a
                                                                href="{{ route('dynamicUrl', ['slug' => $product->slug]) }}">{{ $product->name }}</a>
                                                        </h2> --}}
                                                        <div class="list_stateArea">
                                                            <ul class="list_states">
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <p class="list_txt">{!! Str::limit($product->tagline, 100) !!}</p>
                                                </div>
                                                <ul class="list_marks">
                                                    @foreach ($product->productImage as $img)
                                                        <li class="list_mark">
                                                            <img src="{{ asset($img->image) }}" alt="{{ $product->name }}"
                                                                loading="lazy" title="{{ $img->title ?? '' }}">
                                                        </li>
                                                    @endforeach

                                                </ul>
                                            </li>
                                        @endforeach


                                    </ul>
                                </div>
                                <div class="grid" data-tab-content="2">
                                    <ul class="grid_list">
                                        @foreach ($products as $product)
                                            <li class="grid_item">
                                                <div class="grid_img ">
                                                    <a href="{{ route('dynamicUrl', ['slug' => $product->slug]) }}">
                                                        <img src="{{ asset($product->thumbnail) }}"
                                                            alt="{{ $product->name }}" loading="lazy">
                                                        <ul class="grid_states">
                                                        </ul>
                                                    </a>
                                                </div>
                                                <div class="grid_body">
                                                    <div class="grid_content">
                                                        <p class="grid_name">
                                                            {{ $product->name }}
                                                        </p>
                                                        {{-- <h2 class="grid_model"><a
                                                                href="{{ route('dynamicUrl', ['slug' => $product->slug]) }}">{{ $product->name }}</a></h2> --}}
                                                        <p class="grid_txt">{!! Str::limit($product->tagline, 50) !!}</p>
                                                    </div>
                                                    <div class="grid_btnArea">
                                                        <div class="grid_link"><a
                                                                href="{{ route('dynamicUrl', ['slug' => $product->slug]) }}">Learn
                                                                more</a></div>
                                                        <ul class="grid_adds">
                                                            <li class="grid_add grid_add-comparison"><label>
                                                                    <input type="checkbox" name="price"
                                                                        class="compare-checkbox"
                                                                        data-product-id="{{ $product->id }}">
                                                                    <span class="grid_addInner"><span
                                                                            class="grid_addIcon"></span></span></label>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="grid grid-sp">
                                    <ul class="grid_list">
                                        @foreach ($products as $product)
                                            <li class="grid_item">
                                                <div class="grid_img ">
                                                    <a href="{{ route('dynamicUrl', ['slug' => $product->slug]) }}">
                                                        <img src="{{ asset($product->thumbnail) }}"
                                                            alt="{{ $product->name }}" loading="lazy">
                                                        <ul class="grid_states">
                                                        </ul>
                                                    </a>
                                                </div>
                                                <div class="grid_body">
                                                    <div class="grid_content">
                                                        <p class="grid_name">
                                                            DIGITAL MULTIMETER
                                                        </p>
                                                        <h2 class="grid_model"><a
                                                                href="{{ route('dynamicUrl', ['slug' => $product->slug]) }}">{{ $product->name }}</a>
                                                        </h2>
                                                        <p class="grid_txt">{!! Str::limit($product->tagline, 80) !!}</p>
                                                    </div>
                                                    <div class="grid_btnArea">
                                                        <div class="grid_link"><a
                                                                href="{{ route('dynamicUrl', ['slug' => $product->slug]) }}">Learn
                                                                more</a></div>
                                                        <ul class="grid_adds">
                                                            <li class="grid_add grid_add-comparison"><label>
                                                                    <input type="checkbox" name="price"
                                                                        class="compare-checkbox"
                                                                        data-product-id="{{ $product->id }}"><span
                                                                        class="grid_addInner"><span
                                                                            class="grid_addIcon"></span></span></label>
                                                            </li>

                                                        </ul>
                                                    </div>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </article>
        <div class="contents_side">
            <section class="sideSection">

                <div class="sideMenu">
                    <div class="sideMenu_head"><span>Search Product</span></div>
                    <div class="sideMenu_body">
                        <div class="sideMenu_list">
                            <dl class="sideMenu_item">
                                <dt>Free Word</dt>
                                <dd>
                                    <form class="sideMenu_search" action="#" method="get">
                                        <div class="sideMenu_form">
                                            <input type="text" name="fw" placeholder="Product or Model name"
                                                value="{{ request()->search }}">
                                            <button type="submit"></button>
                                        </div>
                                    </form>
                                </dd>
                            </dl>
                            <dl class="sideMenu_item">
                                <dt>Category</dt>
                                <dd>
                                    <div class="treeMenu" data-tree>
                                        <ul class="treeMenu_list" data-tree-list>
                                            @foreach ($subCategories as $main)
                                                <li class="treeMenu_item" data-tree-item>
                                                    <div class="treeMenu_itemHead" data-tree-head>
                                                        <a href="{{ route('dynamicUrl', ['slug' => $main->slug]) }}"
                                                            class="treeMenu_name">
                                                            {{ strtoupper($main->name) }}
                                                        </a>
                                                        @if ($main->childs && $main->childs->count() > 0)
                                                            <button type="button" class="treeMenu_toggle"
                                                                data-tree-toggle></button>
                                                        @endif
                                                    </div>
                                                    {{-- Subcategories --}}
                                                    @if ($main->childs && $main->childs->count() > 0)
                                                        <ul class="treeMenu_list" data-tree-list>
                                                            @foreach ($main->childs as $sub)
                                                                <li class="treeMenu_item" data-tree-item>
                                                                    <div class="treeMenu_itemHead" data-tree-head>
                                                                        <a href="{{ route('dynamicUrl', ['slug' => $sub->slug]) }}"
                                                                            class="treeMenu_name">
                                                                            {{ $sub->name }}
                                                                        </a>
                                                                    </div>

                                                                    {{-- Child Categories --}}
                                                                    @if ($sub->childs && $sub->childs->count() > 0)
                                                                        <ul class="treeMenu_list" data-tree-list>
                                                                            @foreach ($sub->childs as $child)
                                                                                <li class="treeMenu_item" data-tree-item>
                                                                                    <div class="treeMenu_itemHead"
                                                                                        data-tree-head>
                                                                                        <a href="{{ route('dynamicUrl', ['slug' => $child->slug]) }}"
                                                                                            class="treeMenu_name">
                                                                                            {{ $child->name }}
                                                                                        </a>
                                                                                    </div>
                                                                                </li>
                                                                            @endforeach
                                                                        </ul>
                                                                    @endif
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
