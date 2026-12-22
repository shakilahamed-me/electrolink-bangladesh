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

        <!--====== Start Home About Section ======-->
        @php
            $homeAbout = \App\Models\AboutUs::where('type', 'Home About')->where('status', 'Active')->first();
        @endphp
        @if($homeAbout && ($homeAbout->title || $homeAbout->description || $homeAbout->image))
        <section class="home-about-clean">
            <div class="container">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="{{ !empty($homeAbout->image) ? 'col-lg-7' : 'col-lg-10 mx-auto' }}">
                        <div class="home-about-clean-body">
                            @if(!empty($homeAbout->sub_title))
                                <span class="home-about-clean-eyebrow">{{ $homeAbout->sub_title }}</span>
                            @endif

                            @if(!empty($homeAbout->title))
                                <h2 class="home-about-clean-title">{{ $homeAbout->title }}</h2>
                            @endif

                            @if(!empty($homeAbout->description))
                                <div class="home-about-clean-desc">
                                    {!! $homeAbout->description !!}
                                </div>
                            @endif

                            <div class="home-about-clean-actions">
                                <a href="{{ route('aboutUs') }}" class="home-about-clean-btn">
                                    Learn More <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                                <a href="{{ route('contactUs') }}" class="home-about-clean-outline">
                                    Contact Us
                                </a>
                            </div>
                        </div>
                    </div>

                    @if(!empty($homeAbout->image))
                        <div class="col-lg-5">
                            <div class="home-about-clean-img">
                                <img src="{{ asset($homeAbout->image) }}"
                                     alt="{{ $homeAbout->title ?? ($siteInfo->name ?? 'Home About') }}">
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
        @endif
        <!--====== End Home About Section ======-->

        @if(isset($activitesList) && $activitesList->count() > 0)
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
        @endif

        @if(isset($homeIndustryList) && $homeIndustryList->count() > 0)
        <!--====== Start Industries We Serve Section ======-->
        <section class="home-industries-sec">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="home-industries-header text-center" data-aos="fade-up" data-aos-duration="900">
                            <span class="home-industries-eyebrow">Sectors We Cover</span>
                            <h2 class="home-industries-title">Industries We Serve</h2>
                            <p class="home-industries-subtitle">
                                We provide electrical testing, test and measurement equipment, power solutions and engineering services for a wide range of industries across Bangladesh. Our solutions help businesses improve electrical safety, reliability, efficiency and operational performance.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row g-4">
                    @foreach($homeIndustryList as $index => $industry)
                    <div class="col-lg-3 col-md-6 col-12 d-flex align-items-stretch mb-4" data-aos="fade-up" data-aos-duration="{{ 900 + $index * 80 }}">
                        <div class="home-industry-card w-100">
                            <div class="home-industry-icon">
                                @if(!empty($industry->icon) && file_exists(public_path($industry->icon)))
                                    <img src="{{ asset($industry->icon) }}" alt="{{ $industry->title }}" style="width: 28px; height: 28px; object-fit: contain;">
                                @else
                                    <i class="{{ $industry->icon }}"></i>
                                @endif
                            </div>
                            <h4 class="home-industry-title">{{ $industry->title }}</h4>
                            <p class="home-industry-text">{{ $industry->description }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!--====== End Industries We Serve Section ======-->
        @endif


        @if(isset($matterList) && $matterList->count() > 0)
        <!--====== Start Choose Section ======-->
        <section class="home-choose-sec">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="home-choose-header text-center" data-aos="fade-up" data-aos-duration="900">
                            <span class="home-choose-eyebrow">Why Choose {{ $siteInfo->name ?? 'Us' }}</span>
                            <h2 class="home-choose-title">Reliable Electrical Testing &amp; Engineering Solutions</h2>
                            <p style="max-width: 720px; margin: 12px auto 0; color: #64748b; font-size: 15.5px; line-height: 1.7;">
                                We deliver certified equipment, practical engineering expertise, and responsive support to keep your electrical systems safe, compliant, and operating at peak efficiency.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="home-choose-grid">
                    @foreach ($matterList as $matter)
                    <div class="home-choose-card" data-aos="fade-up" data-aos-duration="{{ 900 + $loop->index * 100 }}">
                        <div class="home-choose-card-top">
                            @if(!empty($matter->image))
                            <div class="home-choose-icon">
                                <img src="{{ asset($matter->image) }}" alt="{{ $matter->title }}">
                            </div>
                            @endif
                            <span class="home-choose-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="home-choose-content">
                            <h3 class="home-choose-card-title">{{ $matter->title }}</h3>
                            <div class="home-choose-card-desc">
                                {!! $matter->description !!}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!--====== End Choose Section ======-->
        @endif

        @if(isset($homeStatList) && $homeStatList->count() > 0)
        <!--====== Start Statistics Section ======-->
        <section class="statistics-sec">
            <div class="container">
                <div class="row justify-content-center">
                    @foreach($homeStatList as $index => $stat)
                    <div class="col-lg-3 col-md-6 col-sm-6 mb-4" data-aos="fade-up" data-aos-duration="{{ 900 + $index * 100 }}">
                        <div class="premium-stat-box text-center">
                            @if(!empty($stat->icon) && file_exists(public_path($stat->icon)))
                            <div class="stat-icon">
                                <img src="{{ asset($stat->icon) }}" alt="{{ $stat->title }}" style="width: 28px; height: 28px; object-fit: contain;">
                            </div>
                            @endif
                            <h2 class="stat-number"><span class="counter">{{ $stat->number }}</span>@if(!empty($stat->suffix))<span class="plus-sign">{{ $stat->suffix }}</span>@endif</h2>
                            <div class="stat-divider"></div>
                            <p class="stat-title">{{ $stat->title }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!--====== End Statistics Section ======-->
        @endif

        @if(isset($gallerylist) && $gallerylist->count() > 0)
        <!--====== Start Portfolio Section ======-->
        <section class="home-portfolio-sec">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="home-portfolio-header text-center" data-aos="fade-up" data-aos-duration="900">
                            <span class="home-portfolio-eyebrow">Our Portfolio</span>
                            <h2 class="home-portfolio-title">Recent Successful Projects</h2>
                            <p style="max-width: 720px; margin: 12px auto 0; color: #64748b; font-size: 15.5px; line-height: 1.7;">
                                Explore highlights from our electrical testing, installation, and industrial power projects completed for clients across Bangladesh.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="home-portfolio-grid" data-aos="fade-up" data-aos-duration="1000">
                    @foreach($gallerylist as $gallery)
                        <div class="home-portfolio-card">
                            <img src="{{ asset($gallery->image) }}" alt="Portfolio Image">
                        </div>
                    @endforeach
                </div>
                <div class="text-center mt-4 pt-2">
                    <a href="{{ url('gallery') }}" class="home-portfolio-btn">
                        <span>View Full Gallery</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>
        <!--====== End Portfolio Section ======-->
        @endif
        
        @if(isset($partnerList) && $partnerList->count() > 0)
        <!--====== Start Partners Section ======-->
        <section class="home-partners-sec">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="home-partners-header text-center" data-aos="fade-up" data-aos-duration="900">
                            <span class="home-partners-eyebrow">Trusted Collaborations</span>
                            <h2 class="home-partners-title">Our Partners</h2>
                            <p style="max-width: 720px; margin: 12px auto 0; color: #64748b; font-size: 15.5px; line-height: 1.7;">
                                We are proud to collaborate with leading power plants, industrial groups, and engineering organizations across Bangladesh.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="home-partners-grid" data-aos="fade-up" data-aos-duration="1000">
                    @foreach($partnerList as $partner)
                        <a href="{{ $partner->link ?? '#' }}" target="_blank" class="home-partner-card" title="{{ $partner->name }}">
                            <img src="{{ $partner->logo }}" alt="{{ $partner->name }}" loading="lazy">
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
        <!--====== End Partners Section ======-->
        @endif

        @if(isset($faqList) && $faqList->count() > 0)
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
        @endif
    </main>

@endsection
@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "Organization",
  "name": "{{ $siteInfo->name ?? config('app.name') }}",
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
        transition: border-color 0.3s ease;
    }
    .partner-logo-box:hover {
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

