<section class="agricko-hero">
    <div class="hero-slider">

        @foreach ($sliderList as $key => $sliderInfo)
            @if($key === 0)
                @push('style')
                    <link rel="preload" as="image" href="{{ asset($sliderInfo->slider) }}" fetchpriority="high">
                @endpush
            @endif

            <div class="single-slider">
                <div class="image-layer bg_cover"
                    style="background-image: url({{ asset($sliderInfo->slider) }});">
                </div>

                <div class="container-fluid">
                    <div class="row justify-content-center">
                        <div class="col-lg-7">

                            <div class="hero-content text-center">
                                <span class="tag-line" data-aos="fade-up" data-aos-duration="1000">
                                    <i class="flaticon-leaves"></i>
                                    {{ $sliderInfo->tagline }}
                                </span>


                                @if($key == 0)
                                    <h1 data-aos="fade-up" data-aos-duration="1200">
                                        {{ $sliderInfo->title }}
                                    </h1>
                                @else
                                    <h2 data-aos="fade-up" data-aos-duration="1200">
                                        {{ $sliderInfo->title }}
                                    </h2>
                                @endif

                                @if($sliderInfo->caption)
                                    <p data-aos="fade-up" data-aos-duration="1300" style="color: white; font-size: 18px; margin-bottom: 30px; text-align:center; margin-left: auto; margin-right: auto;">
                                        {{ $sliderInfo->caption }}
                                    </p>
                                @endif

                                <div class="hero-button" data-aos="fade-up" data-aos-duration="1400">
                                    <a href="{{ $sliderInfo->button_url }}" target="{{ $sliderInfo->url_type }}"
                                        class="theme-btn style-one">
                                       {{ $sliderInfo->button_text }}
                                    </a><a href="{{ route('contactUs') }}" target="{{ $sliderInfo->url_type }}"
                                        class="theme-btn style-two">
                                        {{ $sliderInfo->button_text2 ?: 'Contact Us' }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
</section>
