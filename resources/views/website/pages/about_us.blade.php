@extends('website.layouts.master')
@section('title', !empty($whoWeAre->meta_title) ? $whoWeAre->meta_title : 'About Us | ' . ($siteInfo->name ?? 'Electrolink Bangladesh'))
@section('description', !empty($whoWeAre->meta_description) ? $whoWeAre->meta_description : 'Learn about ' . ($siteInfo->name ?? 'Electrolink Bangladesh') . ', our vision, mission, and commitment to electrical testing, calibration, and maintenance in Bangladesh.')
@section('keyword', !empty($whoWeAre->meta_keywords) ? $whoWeAre->meta_keywords : ($siteInfo->name ?? 'Electrolink Bangladesh') . ', electrical testing, calibration services, maintenance, engineering solutions')
@section('image', imageNotFound())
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
                            <h1>{{ $banner->title ?? ($whoWeAre->title ?? 'About us') }}</h1>
                            <ul>
                                <li>
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li>{{ $banner->title ?? ($whoWeAre->title ?? 'About us') }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif
        <!--====== End Page Banner ======-->
        @if($whoWeAre && ($whoWeAre->title || $whoWeAre->description || $whoWeAre->image))
        <!--====== Start Who We Are Section ======-->
        <section class="about-intro-sec">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="{{ $whoWeAre->image ? 'col-lg-6' : 'col-lg-12' }}">
                        @if($whoWeAre->sub_title)
                            <span class="about-intro-eyebrow">{{ $whoWeAre->sub_title }}</span>
                        @endif
                        @if($whoWeAre->title)
                            <h2 class="about-intro-title">{{ $whoWeAre->title }}</h2>
                        @endif
                        @if($whoWeAre->description)
                            <div class="about-intro-desc cms-content">
                                {!! $whoWeAre->description !!}
                            </div>
                        @endif
                    </div>
                    @if($whoWeAre->image)
                    <div class="col-lg-6">
                        <div class="about-intro-media">
                            <img src="{{ asset($whoWeAre->image) }}" alt="{{ $whoWeAre->title ?? 'Who We Are' }}">
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </section>
        <!--====== End Who We Are Section ======-->
        @endif

        @php
            $mvvItems = collect([$mission ?? null, $vision ?? null, $values ?? null])->filter(function ($item) {
                return $item && ($item->title || $item->description || $item->image);
            })->values();
        @endphp

        @if($mvvItems->count() > 0)
        <!--====== Start Mission, Vision & Values Section ======-->
        <section class="about-cards-sec">
            <div class="container">
                <div class="row g-4 justify-content-center">
                    @foreach($mvvItems as $item)
                        <div class="col-lg-4 col-md-6 col-12 d-flex align-items-stretch">
                            <div class="about-feature-card w-100">
                                <div class="about-feature-head">
                                    @if($item->image)
                                        <div class="about-feature-thumb">
                                            <img src="{{ asset($item->image) }}" alt="{{ $item->title ?? 'About' }}">
                                        </div>
                                    @endif
                                    <div>
                                        @if($item->sub_title)
                                            <span class="about-feature-eyebrow">{{ $item->sub_title }}</span>
                                        @endif
                                        @if($item->title)
                                            <h3 class="about-feature-title">{{ $item->title }}</h3>
                                        @endif
                                    </div>
                                </div>
                                @if($item->description)
                                    <div class="about-feature-desc cms-content">
                                        {!! $item->description !!}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!--====== End Mission, Vision & Values Section ======-->
        @endif

    </main>
@endsection

