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
        <section class="about-who-sec">
            <div class="container">
                <div class="about-who-card" data-aos="fade-up" data-aos-duration="900">
                    <div class="row align-items-center g-4">
                        <div class="{{ $whoWeAre->image ? 'col-lg-7' : 'col-lg-12' }}">
                            @if($whoWeAre->sub_title)
                                <span class="about-eyebrow">{{ $whoWeAre->sub_title }}</span>
                            @endif
                            @if($whoWeAre->title)
                                <h2 class="about-who-title">{{ $whoWeAre->title }}</h2>
                            @endif
                            @if($whoWeAre->description)
                                <div class="about-desc cms-content">
                                    {!! $whoWeAre->description !!}
                                </div>
                            @endif
                        </div>
                        @if($whoWeAre->image)
                        <div class="col-lg-5">
                            <div class="about-who-media">
                                <img src="{{ asset($whoWeAre->image) }}" alt="{{ $whoWeAre->title ?? 'Who We Are' }}">
                            </div>
                        </div>
                        @endif
                    </div>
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
        <section class="about-pillars-sec">
            <div class="container">
                <div class="about-pillars-stack">
                    @foreach($mvvItems as $index => $item)
                        <div class="about-pillar-card" data-aos="fade-up" data-aos-duration="{{ 900 + $index * 100 }}">
                            <div class="row align-items-center g-4">
                                <div class="{{ $item->image ? 'col-lg-7' : 'col-lg-12' }} {{ $index % 2 === 1 ? 'order-lg-2' : '' }}">
                                    <div class="about-pillar-meta">
                                        <span class="about-pillar-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                        @if($item->sub_title)
                                            <span class="about-eyebrow mb-0">{{ $item->sub_title }}</span>
                                        @endif
                                    </div>
                                    @if($item->title)
                                        <h3 class="about-pillar-title">{{ $item->title }}</h3>
                                    @endif
                                    @if($item->description)
                                        <div class="about-desc cms-content">
                                            {!! $item->description !!}
                                        </div>
                                    @endif
                                </div>
                                @if($item->image)
                                    <div class="col-lg-5 {{ $index % 2 === 1 ? 'order-lg-1' : '' }}">
                                        <div class="about-pillar-media">
                                            <img src="{{ asset($item->image) }}" alt="{{ $item->title ?? 'About Section' }}">
                                        </div>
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

