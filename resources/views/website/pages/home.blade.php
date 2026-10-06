@extends('website.layouts.master')
@section('title', 'Electrical Testing and Test Equipment Supplier in Bangladesh')
@section('description', 'Unique Prime Engineering Solutions provides professional electrical testing services and test equipment Supplier in Bangladesh, including power solutions, power plant solutions, industrial automation and energy efficiency solutions.')
@section('keyword',
'Electrical Testing, Electrical Testing Services, Test Equipment Supplier Bangladesh, Electrical Test Equipment, Electrical Testing Equipment, Electrical Testing Bangladesh, Electrical Engineering Solutions, Power Solutions, Power Plant Solutions, Industrial Automation, Energy Efficiency, Electrical Maintenance, Smart Power Solutions, Engineering Services Bangladesh, Electrical Measurement Equipment, Electrical Inspection Services')
@section('image', $siteInfo->logo ?? '')
@section('url', url()->current())
@section('canonical', url()->current())


@section('content')

    <main><!--====== Start Hero Section ======-->
        @include('website.sections.slider')
        <!--====== End Hero Section ======-->


        <!--====== Start About Section ======-->
        <section class="agricko-about-sec pt-100">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6 col-lg-8">
                        <!--=== Agricko Image Box ===-->
                        <div class="agricko-image-box mb-5 mb-xl-0">
                            <div class="agricko-image image-one" data-aos="fade-up" data-aos-duration="1000">
                                <img src="{{ asset('frontend/images/aboutunique.jpg') }}" class="about_image" alt="Unique Prime Engineering Solutions" width="538" height="404">
                            </div>

                            <!--=== Experience / Highlight Box ===-->
                            <div class="experience-box" data-aos="fade-up" data-aos-duration="1400">
                                <i class="flaticon-leaves-1"></i>
                                <h3>Future-Ready <span>Unique Prime Engineering Solutions</span></h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-6 col-lg-8">
                        <!--=== Agricko Content Box ===-->
                        <div class="agricko-content-box">
                            <!--=== Section-Title ===-->
                            <div class="section-title mb-20" data-aos="fade-up" data-aos-duration="1000">
                                <span class="sub-title">
                                    <i class="flaticon-leaves"></i>About Unique Prime
                                </span>
                                <h2 style="font-size: 34px; line-height: 1.3;">Leading Electrical Engineering & Testing Solutions in Bangladesh</h2>
                            </div>

                            <p class="mb-30" style="text-align: justify;" data-aos="fade-up" data-aos-duration="1200">
                               Unique Prime Engineering Solutions is a trusted provider of electrical engineering, testing and industrial solutions in Bangladesh. We provide professional electrical testing services and test & measurement equipment for industrial, commercial and power applications. Our expertise also includes power solutions, power plant solutions, industrial automation and energy efficiency, helping businesses improve electrical safety, reliability, performance and operational efficiency.
                            </p>

                            <div class="iconic-box-list mb-40">
                                <div class="agricko-left-iconic-box" data-aos="fade-up" data-aos-duration="1400">
                                    <div class="icon">
                                        <i class="fas fa-bolt"></i>
                                    </div>
                                    <div class="content">
                                        <h3>Electrical Testing & Inspection</h3>
                                        <p style="text-align: justify;">Professional electrical testing, inspection and measurement services to identify electrical faults, improve system safety and ensure reliable performance.</p>
                                    </div>
                                </div>

                                <div class="agricko-left-iconic-box" data-aos="fade-up" data-aos-duration="1800">
                                    <div class="icon">
                                        <i class="fas fa-industry"></i>
                                    </div>
                                    <div class="content">
                                        <h3>Power & Industrial Solutions</h3>
                                        <p style="text-align: justify;">Integrated power, power plant, industrial automation and energy efficiency solutions designed to improve productivity, reliability and long-term operational performance.</p>
                                    </div>
                                </div>
                            </div>

                            <!--=== Agricko Button Box ===-->
                            <div class="agricko-button-wrap" data-aos="fade-up" data-aos-duration="2000">
                                <div class="agricko-button">
                                    <a href="{{ route('aboutUs') }}" class="theme-btn style-one" aria-label="Learn More About Our Engineering Solutions">Learn More About Our Engineering Solutions</a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End About Section ======-->

        <!--====== Start Activities Section ======-->
        <section class="agricko-service-sec pt-50 pb-50">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <!--=== Section Title ===-->
                        <div class="section-title text-center mb-50" data-aos="fade-up" data-aos-duration="1000">
                            <span class="sub-title"><i class="flaticon-leaves"></i>Activities</span>
                            <h2>Explore Our Activities</h2>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    @foreach ($activitesList as $activity)
                        <div class="col-xl-4 col-md-6 col-sm-12">
                            <!--=== Agricko Activity Item ===-->
                            <div class="agricko-service-item mb-40" data-aos="fade-up"
                                data-aos-duration="{{ 1000 + $loop->index * 200 }}">

                                <div class="modern-card">
                                    <div class="thumbnail-wrap">
                                        <a href="{{ url($activity->slug) }}">
                                             <img src="{{ $activity->image ? asset($activity->image) : asset('frontend/images/no-image.jpg') }}" alt="{{ $activity->title }}" width="400" height="260" loading="lazy">
                                        </a>
                                    </div>
                                    <div class="card-content">
                                        <h3 class="card-title">
                                            <a href="{{ url($activity->slug) }}">
                                                {{ $activity->title }}
                                            </a>
                                        </h3>
                                        <a href="{{ url($activity->slug) }}" class="view-more-btn">View More <i class="far fa-arrow-right"></i></a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>
                 <div class="row justify-content-center mt-30">
                    <div class="col-lg-12 text-center">
                        <a href="{{ route('activities') }}" class="theme-btn style-one">View All Activities</a>
                    </div>
                </div>

            </div>
        </section>
        <!--====== End Activities Section ======-->




        <!--====== Start Choose Section ======-->
        <section class="agricko-choose-sec pt-100 pb-50" style="background-color: #000c0b;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-7">
                        <div class="section-title text-center text-white mb-50" data-aos="fade-up"
                            data-aos-duration="1000">
                            <span class="sub-title" style="border-color: rgba(255,255,255,0.2); background-color: rgba(255,255,255,0.1); color: #fff;">
                                <i class="flaticon-leaves" style="color: #C7DB52;"></i>Why It Matters
                            </span>
                            <h2 style="color: #fff;">Our Commitment to Sustainable Solutions</h2>
                        </div>
                    </div>
                </div>

                <div class="row">
                    @foreach ($matterList as $matter)
                    <div class="col-xl-3 col-md-6 col-sm-12 d-flex align-items-stretch mb-40">
                        <div class="agricko-choose-item w-100" style="margin-bottom: 0;" data-aos="fade-up" data-aos-duration="{{ 1000 + $loop->index * 200 }}">
                            <div class="icon" style="background-color: #08b4e5; width: 80px; height: 80px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 25px;">
                                @php
                                    $icons = [
                                        'fas fa-clipboard-check',
                                        'fas fa-toolbox',
                                        'fas fa-cogs',
                                        'fas fa-headset'
                                    ];
                                    $iconClass = $icons[$loop->index] ?? 'fas fa-star';
                                @endphp
                                <i class="{{ $iconClass }}" style="font-size: 35px; color: #fff;"></i>
                            </div>
                            <div class="content">
                                <h3 style="color: #fff; font-size: 20px; margin-bottom: 15px;">{{ $matter->title }}</h3>
                                <div style="color: rgba(255, 255, 255, 0.8); font-size: 15px; line-height: 1.6;">
                                    {!! $matter->description !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!--====== End Choose Section ======-->
        
        <!--====== Start Partners Section ======-->
        <section class="partners-section pt-80 pb-80 bg-light">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <!--=== Section Title ===-->
                        <div class="section-title text-center mb-50" data-aos="fade-up" data-aos-duration="1000">
                            <span class="sub-title"><i class="flaticon-leaves"></i>Our Partners</span>
                            <h2>Our Partners</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="partners-slider-wrapper" data-aos="fade-up" data-aos-duration="1200">
                            <div class="partners-slider">
                                @foreach($partnerList as $partner)
                                    <div class="partner-item">
                                        <a href="{{ $partner->link ?? '#' }}" target="_blank" class="partner-logo-box" tabindex="-1">
                                            <img src="{{ $partner->logo }}" alt="{{ $partner->name }}" width="120" height="70" loading="lazy">
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Partners Section ======-->

        <!--====== Start FAQ Section ======-->
        <section class="modern-faq-section" style="padding-top: 40px; padding-bottom: 40px;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="section-header text-center mb-5" data-aos="fade-up">
                            <div class="section-subtitle">
                                <i class="fas fa-question-circle"></i> Got Questions?
                            </div>
                            <h2 class="section-main-title">Frequently Asked Questions</h2>
                            <p class="section-description">Find answers to common questions about our sustainable solutions.</p>
                        </div>

                        <div class="faq-accordion" data-aos="fade-up" data-aos-duration="800">
                            <div class="row">
                                @foreach ($faqList as $index => $faq)
                                    <div class="col-lg-6 mb-3">
                                        <div class="faq-accordion-item">
                                            <div class="faq-question-wrapper">
                                                <button class="faq-question-btn" type="button">
                                                    <span class="question-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                                    <span class="question-text">{{ $faq->question }}</span>
                                                    <span class="question-icon">
                                                        <i class="fas fa-plus"></i>
                                                    </span>
                                                </button>
                                            </div>
                                            <div class="faq-answer-wrapper" style="display: none;">
                                                <div class="faq-answer-content">
                                                    {!! $faq->answer !!}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End FAQ Section ======-->
    </main>

@endsection
@push('schema')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "{{ $siteInfo->name }}",
  "url": "{{ url()->current() }}",
  "logo": "{{ $siteInfo->logo ?? '' }}",
  "description": "Unique Prime Engineering Solutions delivers reliable electrical services, innovative power solutions, and sustainable technologies to enhance industrial performance.",
  "sameAs": [
    "{{ $siteInfo->facebook ?? '' }}",
    "{{ $siteInfo->linkedin ?? '' }}"
  ],
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "{{ $siteInfo->phone ?? '' }}",
    "contactType": "Customer Support",
    "availableLanguage": ["English", "Bengali"]
  }
}
</script>
@endpush

@push('js')
<script>
    $(document).ready(function(){
        $('.partners-slider').slick({
            accessibility: false,
            dots: false,
            arrows: false,
            infinite: true,
            speed: 4000,
            autoplay: true,
            autoplaySpeed: 0,
            cssEase: 'linear',
            slidesToShow: 6,
            slidesToScroll: 1,
            pauseOnHover: true,
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 5
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 4
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 2
                    }
                }
            ]
        });
        
        // FAQ Accordion Logic
        const faqItems = document.querySelectorAll('.faq-accordion-item');
        faqItems.forEach(item => {
            const questionBtn = item.querySelector('.faq-question-btn');
            const answerWrapper = item.querySelector('.faq-answer-wrapper');
            const icon = item.querySelector('.question-icon i');

            questionBtn.addEventListener('click', function() {
                // Close all other items
                faqItems.forEach(otherItem => {
                    if (otherItem !== item && otherItem.classList.contains('active')) {
                        otherItem.classList.remove('active');
                        otherItem.querySelector('.faq-answer-wrapper').style.display = 'none';
                        otherItem.querySelector('.question-icon i').classList.remove('fa-minus');
                        otherItem.querySelector('.question-icon i').classList.add('fa-plus');
                    }
                });

                // Toggle current item
                item.classList.toggle('active');
                
                if (item.classList.contains('active')) {
                    answerWrapper.style.display = 'block';
                    icon.classList.remove('fa-plus');
                    icon.classList.add('fa-minus');
                } else {
                    answerWrapper.style.display = 'none';
                    icon.classList.remove('fa-minus');
                    icon.classList.add('fa-plus');
                }
            });
        });

        // Refresh AOS after a short delay to ensure slick layout is ready
        setTimeout(function() {
            if (typeof AOS !== 'undefined') {
                AOS.refresh();
            }
        }, 1000);
    });
</script>
@endpush

@push('style')
<style>
    .partners-section {
        border-top: 1px solid #ebebeb;
        background-color: #f9fbf7 !important;
    }
    .partner-item {
        padding: 15px;
    }
    .partner-logo-box {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 120px;
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 20px;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .partner-logo-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        border-color: #72a536;
    }
    .partner-logo-box img {
        max-height: 70px;
        max-width: 100%;
        width: auto;
        filter: grayscale(100%);
        transition: all 0.3s ease;
        opacity: 0.7;
    }
    .partner-logo-box:hover img {
        filter: grayscale(0%);
        opacity: 1;
    }
    .partners-slider .slick-track {
        display: flex;
        align-items: center;
    }
</style>
@endpush

