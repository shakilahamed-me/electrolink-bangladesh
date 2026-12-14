@extends('website.layouts.master')
@section('title', $dataInfo->meta_title ?? 'Our Business | Unique Prime Engineerng Solutions')
@section('description', $dataInfo->meta_description ?? 'Discover our integrated business model engineering solutions, testing, calibration, and sustainable electrical engineering solutions.')
@section('keyword', $dataInfo->meta_keywords ?? 'engineering solutions business, sustainable engineering solutions, renewable energy')
@section('image', (isset($dataInfo->image) && $dataInfo->image) ? asset($dataInfo->image) : ($siteInfo->logo ?? ''))
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')

    <main>
        <!--====== Start Page Banner ======-->
        @if($banner && $banner->banner)
        <section class="page-banner bg_cover" style="background-image: url('{{ asset($banner->banner) }}');">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1>{{ $dataInfo->title ?? ($banner->title ?? 'Our Business') }}</h1>
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li>{{ $dataInfo->title ?? ($banner->title ?? 'Our Business') }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif
        <!--====== End Page Banner ======-->

        @if($dataInfo && ($dataInfo->sub_title || $dataInfo->description || $dataInfo->image))
        <!--====== Start Business Intro Section ======-->
        <section class="business-intro-section pt-100 pb-100">
            <div class="container">
                <div class="row align-items-center">
                    @if($dataInfo->image)
                    <div class="col-lg-6">
                        <div class="business-intro-img mb-50" data-aos="fade-right" data-aos-duration="1000">
                            <img src="{{ asset($dataInfo->image) }}" alt="{{ $dataInfo->title ?? 'Our Business' }}" class="img-fluid rounded-4 shadow-lg">
                        </div>
                    </div>
                    @endif
                    <div class="{{ $dataInfo->image ? 'col-lg-6' : 'col-lg-12' }}">
                        <div class="business-intro-content mb-50" data-aos="fade-left" data-aos-duration="1000">
                            @if($dataInfo->sub_title)
                            <div class="section-title mb-25">
                                <h2>{{ $dataInfo->sub_title }}</h2>
                            </div>
                            @endif
                            @if($dataInfo->description)
                            <div class="cms-content">
                                {!! $dataInfo->description !!}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Business Intro Section ======-->
        @endif

        @php
            $pillars = collect([
                ['num' => '01', 'data' => $pillar1, 'reverse' => true],
                ['num' => '02', 'data' => $pillar2, 'reverse' => false],
                ['num' => '03', 'data' => $pillar3, 'reverse' => true],
                ['num' => '04', 'data' => $pillar4, 'reverse' => false],
            ])->filter(fn($p) => $p['data'] && ($p['data']->title || $p['data']->description || $p['data']->image));
        @endphp

        @if($pillars->count() > 0)
        <!--====== Start Business Pillars Section (Z-Pattern) ======-->
        <section class="business-pillars-section pt-100 pb-50 bg-light">
            <div class="container">
                <div class="row justify-content-center mb-60">
                    <div class="col-lg-8">
                        <div class="section-title text-center" data-aos="fade-up" data-aos-duration="1000">
                            <span class="sub-title"><i class="fas fa-cogs"></i> Our Business Pillars</span>
                            <h2>Our Business Verticals</h2>
                        </div>
                    </div>
                </div>

                @foreach($pillars as $pillar)
                @php $pData = $pillar['data']; @endphp
                <div class="row align-items-center {{ !$loop->last ? 'mb-100' : 'mb-50' }}">
                    @if($pData->image)
                    <div class="col-lg-6 {{ $pillar['reverse'] ? 'order-lg-2' : '' }}">
                        <div class="pillar-img mb-50" data-aos="{{ $pillar['reverse'] ? 'fade-left' : 'fade-right' }}" data-aos-duration="1000">
                            <img src="{{ asset($pData->image) }}" alt="{{ $pData->title ?? 'Business Pillar' }}" class="img-fluid rounded-4 shadow">
                        </div>
                    </div>
                    @endif
                    <div class="{{ $pData->image ? 'col-lg-6' : 'col-lg-12' }} {{ $pillar['reverse'] && $pData->image ? 'order-lg-1' : '' }}">
                        <div class="pillar-content mb-50" data-aos="{{ $pillar['reverse'] ? 'fade-right' : 'fade-left' }}" data-aos-duration="1000">
                            <div class="pillar-header">
                                <span class="pillar-num">{{ $pillar['num'] }}</span>
                                @if($pData->title)
                                    <h3>{{ $pData->title }}</h3>
                                @endif
                            </div>
                            @if($pData->description)
                            <div class="cms-content">
                                {!! $pData->description !!}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        <!--====== End Business Pillars Section ======-->
        @endif

        <!--====== Start Impact Section ======-->
        <section class="impact-stats-section pt-100 pb-100 bg_cover" style="background-image: url({{ asset('frontend/images/home-one/bg/intro-bg.jpg') }});">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-card" data-aos="zoom-in" data-aos-duration="1000">
                            <div class="icon"><i class="fas fa-industry"></i></div>
                            <h2 class="counter">500</h2><span class="plus">+</span>
                            <p>Projects Completed</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-card" data-aos="zoom-in" data-aos-duration="1200">
                            <div class="icon"><i class="fas fa-users"></i></div>
                            <h2 class="counter">100</h2><span class="plus">+</span>
                            <p>Clients Served</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-card" data-aos="zoom-in" data-aos-duration="1400">
                            <div class="icon"><i class="fas fa-hard-hat"></i></div>
                            <h2 class="counter">50</h2><span class="plus">+</span>
                            <p>Engineers Deployed</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="stat-card" data-aos="zoom-in" data-aos-duration="1600">
                            <div class="icon"><i class="fas fa-tools"></i></div>
                            <h2 class="counter">1000</h2><span class="plus">+</span>
                            <p>Equipment Calibrated</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Impact Section ======-->

        <!--====== Start Why Partner Section ======-->
        <section class="why-partner-section pt-100 pb-100">
            <div class="container">
                <div class="row justify-content-center mb-60">
                    <div class="col-lg-8">
                        <div class="section-title text-center" data-aos="fade-up" data-aos-duration="1000">
                            <span class="sub-title"><i class="fas fa-cogs"></i> Why Partner With Us</span>
                            <h2>The Engineering Advantage</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    @php
                        $advantages = [
                            ['icon' => 'flaticon-idea', 'title' => 'Innovation First', 'desc' => 'Cutting-edge technologies for maximum efficiency.'],
                            ['icon' => 'flaticon-eco-friendly', 'title' => 'Holistic Integration', 'desc' => 'Synergies between verticals create resource efficiency.'],
                            ['icon' => 'flaticon-medal', 'title' => 'Quality Assured', 'desc' => 'Premium engineering solutions benefitting industries.'],
                            ['icon' => 'flaticon-group', 'title' => 'Client Focused', 'desc' => 'Dedicated support and execution for our clients.'],
                        ];
                    @endphp
                    @foreach($advantages as $adv)
                        <div class="col-lg-3 col-md-6 mb-30">
                            <div class="adv-card text-center" data-aos="fade-up" data-aos-duration="1000">
                                <div class="adv-icon"><i class="{{ $adv['icon'] }}"></i></div>
                                <h4>{{ $adv['title'] }}</h4>
                                <p>{{ $adv['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!--====== End Why Partner Section ======-->

        <!--====== Start CTA Section ======-->
        <section class="business-cta pt-80 pb-80" style="background: var(--primary-color, #72a536);">
            <div class="container text-center">
                <div class="cta-content text-white" data-aos="zoom-in" data-aos-duration="1000">
                    <h2 class="text-white mb-20">Ready to build a sustainable future together?</h2>
                    <p class="text-white mb-40">Whether you're interested in our products, partnerships, or learning about Unqie Prime, we're here to help.</p>
                    <a href="{{ route('contactUs') }}" class="main-btn btn-white">Get In Touch</a>
                </div>
            </div>
        </section>

    </main>

@endsection

@push('style')
<style>
    .bg-light { background-color: #f9fbf7 !important; }
    
    .business-intro-img {
        position: relative;
    }
    .business-intro-img img {
        height: 450px;
        width: 100%;
        object-fit: cover;
    }
    .experience-tag {
        position: absolute;
        bottom: 30px;
        right: 30px;
        background: #08b4e5;
        color: #fff;
        padding: 15px 25px;
        border-radius: 10px;
        font-weight: 700;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .pillar-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 20px;
    }
    .pillar-num {
        font-size: 48px;
        font-weight: 900;
        color: rgba(114, 165, 54, 0.2);
        line-height: 1;
    }
    .pillar-header h3 {
        font-size: 28px;
        font-weight: 700;
        margin: 0;
        color: #1a1a1a;
    }
    .pillar-img img {
        width: 100%;
        height: 350px;
        object-fit: cover;
    }
    
    .impact-stats-section {
        position: relative;
        padding: 80px 0;
    }
    .impact-stats-section::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.8);
    }
    .stat-card {
        position: relative;
        text-align: center;
        color: #fff;
        z-index: 1;
    }
    .stat-card .icon i {
        font-size: 50px;
        color: #72a536;
        margin-bottom: 20px;
    }
    .stat-card h2 {
        display: inline-block;
        font-size: 45px;
        font-weight: 800;
        color: #fff;
        margin: 0;
    }
    .stat-card .plus {
        font-size: 25px;
        font-weight: 700;
        color: #72a536;
        margin-left: 5px;
    }
    .stat-card p {
        font-size: 16px;
        color: rgba(255,255,255,0.8);
        margin-top: 10px;
    }
    
    .adv-card {
        background: #fff;
        padding: 40px 30px;
        border-radius: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        height: 100%;
    }
    .adv-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.1);
    }
    .adv-icon {
        width: 70px;
        height: 70px;
        background: #f0f7e8;
        color: #72a536;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        font-size: 30px;
    }
    .adv-card h4 {
        margin-bottom: 15px;
        font-weight: 700;
        color: #1a1a1a;
    }
    .adv-card p {
        margin: 0;
        color: #666;
        line-height: 1.6;
    }
    
    .cms-content {
        font-size: 16px;
        line-height: 1.8;
        color: #666;
    }
</style>
@endpush

@push('js')
<script>
    $(document).ready(function() {
        $('.counter').each(function() {
            var $this = $(this);
            var countTo = parseInt($this.text());
            $({ countNum: 0 }).animate({
                countNum: countTo
            }, {
                duration: 2000,
                easing: 'swing',
                step: function() {
                    $this.text(Math.floor(this.countNum));
                },
                complete: function() {
                    $this.text(this.countNum);
                }
            });
        });
    });
</script>
@endpush
