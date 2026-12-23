@extends('website.layouts.master')
@section('title', 'Download | ' . (!empty($siteInfo?->name) ? $siteInfo->name : 'Electrolink Bangladesh'))
@section('description', 'Download catalogs and manuals of all Unique Prime Engineering Solutions products. Find all product guides and manuals here.')
@section('keywords', 'engineering products, product download, catalog, manual, support')
@section('image', asset('frontend/images/page_header/ph_download.png'))
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')
    <div class="pageHeader">
        <div class="pageHeader_bg">
            <img src="{{ asset('frontend/images/page_header/ph_download.png') }}" alt="page-header" loading="lazy">
        </div>
        <div class="pageHeader_inner">
            <h1 class="pageHeader_title" style="color: #ffffff;">DOWNLOAD</h1>
        </div>
    </div>

    <nav class="pankuzu">
        <div class="pankuzu_inner">
            <ul class="pankuzu_list">
                <li class="pankuzu_item"><a href="{{ route('home') }}">HOME</a></li>
                <li class="pankuzu_item">DOWNLOAD</li>
            </ul>
        </div>
    </nav>
    <div class="contents contents-noSide">
        <article class="contents_main">
            <div class="model">
                <div class="model_inner">
                    {{-- ========= Sub Category Jump Menu ========= --}}
                    <div class="model_head">
                        <ul class="model_jumps5">
                            @foreach ($subCategories as $sub)
                                @if ($sub->products->count() > 0)
                                    <li class="model_jump">
                                        <a href="#cat{{ $sub->id }}"><span>{{ strtoupper($sub->name) }}</span></a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                        <p class="mt70-pc mt40-sp color-gray font-s indent12e">
                            Information in the catalog is subject to change.<br>
                        </p>
                    </div>

                    <div class="model_body">
                        <ul class="model_list">
                            {{-- ======= Each Sub Category Section ======= --}}
                            @foreach ($subCategories as $sub)
                                @if ($sub->products->count() > 0)
                                    <li class="model_item" id="cat{{ $sub->id }}">
                                        <h2 class="headLine2">{{ strtoupper($sub->name) }}</h2>

                                        <div class="scrollTable">
                                            <table class="model_table model_table-download">
                                                <thead>
                                                    <tr>
                                                        <th>Product Name</th>
                                                        <th>Download</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($sub->products as $p)
                                                        <tr class="downloads_name downloads_name-doc">
                                                            <td>{{ $p->name }}</td>
                                                            <td class="pr15 pl15 pb10-pc pb5-sp">
                                                                <ul class="model_downloads model_downloads-global">

                                                                    @if ($p->catalog)
                                                                        <li class="model_download">
                                                                            <a href="{{ asset('storage/' . $p->catalog) }}"
                                                                                target="_blank">
                                                                                Catalog
                                                                            </a>
                                                                        </li>
                                                                    @endif

                                                                    @if ($p->manual)
                                                                        <li class="model_download">
                                                                            <a href="{{ asset('storage/' . $p->manual) }}"
                                                                                target="_blank">
                                                                                Manual
                                                                            </a>
                                                                        </li>
                                                                    @endif

                                                                </ul>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>

                </div>
            </div>
        </article>
    </div>
@endsection
