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
        <section class="agricko-service-sec pt-100 pb-70">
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

        <!--====== Start Industries We Serve Section ======-->
        <section class="industries-we-serve-sec pt-100 pb-70" style="background-color: #f8f9fa;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="section-title text-center mb-50" data-aos="fade-up" data-aos-duration="1000">
                            <span class="sub-title">
                                <i class="flaticon-leaves"></i>Sectors We Cover
                            </span>
                            <h2>Industries We Serve</h2>
                            <p style="margin-top: 15px; color: #666; max-width: 800px; margin-left: auto; margin-right: auto; line-height: 1.6;">
                                We provide electrical testing, test and measurement equipment, power solutions and engineering services for a wide range of industries across Bangladesh. Our solutions help businesses improve electrical safety, reliability, efficiency and operational performance.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    @php
                        $industries = [
                            [
                                'name' => 'Power Utilities & Substations', 
                                'icon' => 'fas fa-bolt',
                                'desc' => 'Electrical testing, substation testing, power system inspection and maintenance solutions for utilities, substations and distribution networks.'
                            ],
                            [
                                'name' => 'Manufacturing & Factories', 
                                'icon' => 'fas fa-industry',
                                'desc' => 'Electrical testing, power quality analysis, energy efficiency and industrial automation solutions for factories and manufacturing facilities.'
                            ],
                            [
                                'name' => 'Textile & Garments', 
                                'icon' => 'fas fa-tshirt',
                                'desc' => 'Electrical safety testing, energy efficiency, power quality and electrical inspection services for textile and garment industries.'
                            ],
                            [
                                'name' => 'Construction & Infrastructure', 
                                'icon' => 'fas fa-hard-hat',
                                'desc' => 'Electrical testing, commissioning, inspection and test equipment solutions for construction, infrastructure and commercial development projects.'
                            ],
                            [
                                'name' => 'Commercial Buildings', 
                                'icon' => 'fas fa-building',
                                'desc' => 'Electrical inspection, safety testing, power quality analysis and energy efficiency solutions for offices, buildings and commercial facilities.'
                            ],
                            [
                                'name' => 'Oil & Gas', 
                                'icon' => 'fas fa-gas-pump',
                                'desc' => 'Electrical testing, inspection, condition monitoring and reliable test equipment for oil, gas and industrial energy facilities.'
                            ],
                            [
                                'name' => 'Healthcare', 
                                'icon' => 'fas fa-heartbeat',
                                'desc' => 'Electrical safety testing, power quality monitoring and reliable test and measurement solutions for hospitals and healthcare facilities.'
                            ],
                            [
                                'name' => 'Engineering & Industrial Projects', 
                                'icon' => 'fas fa-drafting-compass',
                                'desc' => 'Electrical testing, commissioning, measurement equipment and engineering solutions for industrial plants, engineering projects and technical applications.'
                            ],
                        ];
                    @endphp

                    @foreach($industries as $index => $industry)
                    <div class="col-lg-3 col-md-6 col-12 d-flex align-items-stretch mb-30" data-aos="fade-up" data-aos-duration="{{ 1000 + $index * 100 }}">
                        <div class="industry-card w-100 text-center" style="background: #fff; padding: 30px 20px; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); transition: all 0.3s ease; border-bottom: 3px solid transparent;">
                            <div class="icon-wrap" style="width: 70px; height: 70px; background: rgba(36, 47, 94, 0.08); color: #242F5E; font-size: 30px; line-height: 70px; border-radius: 50%; margin: 0 auto 20px auto; transition: all 0.3s ease;">
                                <i class="{{ $industry['icon'] }}"></i>
                            </div>
                            <h4 style="font-size: 18px; margin: 0 0 15px 0; color: #1a1a1a; transition: all 0.3s ease;">{{ $industry['name'] }}</h4>
                            <p style="font-size: 16px; color: #666; margin: 0; line-height: 1.6;">{{ $industry['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        <style>
            .industry-card:hover {
                border-bottom: 3px solid #2A53A1 !important;
                box-shadow: 0 10px 30px rgba(42, 83, 161, 0.15) !important;
            }
            .industry-card:hover .icon-wrap {
                background: #2A53A1 !important;
                color: #fff !important;
            }
            .industry-card:hover h4 {
                color: #2A53A1 !important;
            }
        </style>
        <!--====== End Industries We Serve Section ======-->


        <!--====== Start Choose Section ======-->
        <section class="agricko-choose-sec pt-100 pb-50" style="background-color: #000c0b;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-7">
                        <div class="section-title text-center text-white mb-50" data-aos="fade-up"
                            data-aos-duration="1000">
                            <span class="sub-title" style="border-color: rgba(255,255,255,0.2); background-color: rgba(255,255,255,0.1); color: #fff;">
                                <i class="fas fa-check-circle" style="color: #08b4e5;"></i>Why Choose Unique Prime
                            </span>
                            <h2 style="color: #fff;">Reliable Electrical Testing & Engineering Solutions</h2>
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

        <!--====== Start Statistics Section ======-->
        <section class="statistics-sec pt-100 pb-100" style="background-color: #ffffff; border-bottom: 1px solid #f0f0f0; position: relative;">
            <div class="container">
                <div class="row">
                    <!-- Item 1 -->
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-30" data-aos="fade-up" data-aos-duration="1000">
                        <div class="premium-stat-box text-center">
                            <div class="stat-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <h2 class="stat-number"><span class="counter">10</span><span class="plus-sign">+</span></h2>
                            <div class="stat-divider"></div>
                            <p class="stat-title">Years of Experience</p>
                        </div>
                    </div>
                    <!-- Item 2 -->
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-30" data-aos="fade-up" data-aos-duration="1200">
                        <div class="premium-stat-box text-center">
                            <div class="stat-icon">
                                <i class="fas fa-project-diagram"></i>
                            </div>
                            <h2 class="stat-number"><span class="counter">500</span><span class="plus-sign">+</span></h2>
                            <div class="stat-divider"></div>
                            <p class="stat-title">Successful Projects</p>
                        </div>
                    </div>
                    <!-- Item 3 -->
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-30" data-aos="fade-up" data-aos-duration="1400">
                        <div class="premium-stat-box text-center">
                            <div class="stat-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h2 class="stat-number"><span class="counter">200</span><span class="plus-sign">+</span></h2>
                            <div class="stat-divider"></div>
                            <p class="stat-title">Happy Clients</p>
                        </div>
                    </div>
                    <!-- Item 4 -->
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-30" data-aos="fade-up" data-aos-duration="1600">
                        <div class="premium-stat-box text-center">
                            <div class="stat-icon">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <h2 class="stat-number"><span class="counter">50</span><span class="plus-sign">+</span></h2>
                            <div class="stat-divider"></div>
                            <p class="stat-title">Expert Engineers</p>
                        </div>
                    </div>
                </div>
            </div>
            <style>
                .premium-stat-box {
                    padding: 40px 20px;
                    background: #ffffff;
                    transition: all 0.4s ease;
                    border-radius: 16px;
                    border: 1px solid #e2e8f0;
                    height: 100%;
                }
                .premium-stat-box:hover {
                    box-shadow: 0 15px 40px rgba(13, 38, 70, 0.06);
                    border-color: #cbd5e1;
                }
                .premium-stat-box .stat-icon {
                    width: 75px;
                    height: 75px;
                    margin: 0 auto 25px;
                    background: rgba(42, 83, 161, 0.08);
                    color: #2A53A1;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 32px;
                    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                }
                .premium-stat-box:hover .stat-icon {
                    background: #2A53A1;
                    color: #ffffff;
                    transform: scale(1.15) rotate(5deg);
                    box-shadow: 0 10px 20px rgba(42, 83, 161, 0.2);
                }
                .premium-stat-box .stat-number {
                    font-size: 55px;
                    font-weight: 800;
                    color: #1e293b;
                    margin-bottom: 18px;
                    line-height: 1;
                    letter-spacing: -1px;
                }
                .premium-stat-box .stat-number .plus-sign {
                    color: #08b4e5;
                    font-size: 45px;
                    vertical-align: top;
                    font-weight: 700;
                }
                .premium-stat-box .stat-divider {
                    width: 40px;
                    height: 4px;
                    background: linear-gradient(90deg, #2A53A1, #08b4e5);
                    margin: 0 auto 20px;
                    border-radius: 2px;
                    transition: width 0.4s ease;
                }
                .premium-stat-box:hover .stat-divider {
                    width: 80px;
                }
                .premium-stat-box .stat-title {
                    font-size: 15px;
                    font-weight: 700;
                    color: #64748b;
                    text-transform: uppercase;
                    letter-spacing: 1.5px;
                    margin: 0;
                }
            </style>
        </section>
        <!--====== End Statistics Section ======-->

        <!--====== Start Portfolio Section ======-->
        <section class="portfolio-sec pt-100 pb-70" style="overflow: hidden;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="section-title text-center mb-50" data-aos="fade-up">
                            <span class="sub-title"><i class="fas fa-briefcase" style="color: #08b4e5;"></i> Our Portfolio</span>
                            <h2>Recent Successful Projects</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="gallery-slider-wrapper" data-aos="fade-up" data-aos-duration="1000">
                            <div class="gallery-slider">
                                @if(isset($gallerylist) && $gallerylist->count() > 0)
                                    @foreach($gallerylist as $gallery)
                                        <div class="gallery-item px-3">
                                            <div class="project-card" style="border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                                                <img src="{{ asset($gallery->image) }}" alt="Portfolio Image" style="width: 100%; height: 250px; object-fit: cover;">
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="gallery-item px-3">
                                        <div class="project-card" style="border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                                            <img src="{{ asset('frontend/images/no-image.jpg') }}" alt="Placeholder" style="width: 100%; height: 250px; object-fit: cover;">
                                        </div>
                                    </div>
                                    <div class="gallery-item px-3">
                                        <div class="project-card" style="border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                                            <img src="{{ asset('frontend/images/no-image.jpg') }}" alt="Placeholder" style="width: 100%; height: 250px; object-fit: cover;">
                                        </div>
                                    </div>
                                    <div class="gallery-item px-3">
                                        <div class="project-card" style="border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                                            <img src="{{ asset('frontend/images/no-image.jpg') }}" alt="Placeholder" style="width: 100%; height: 250px; object-fit: cover;">
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-12 text-center">
                        <a href="{{ url('gallery') }}" class="theme-btn style-one">View Full Gallery</a>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Portfolio Section ======-->
        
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

        $('.gallery-slider').slick({
            accessibility: false,
            dots: false,
            arrows: false,
            infinite: true,
            speed: 8000,
            autoplay: true,
            autoplaySpeed: 0,
            cssEase: 'linear',
            slidesToShow: 3,
            slidesToScroll: 1,
            pauseOnHover: true,
            responsive: [
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1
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

