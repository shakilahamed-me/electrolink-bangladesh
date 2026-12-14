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
                    style="background-image: url('{{ asset($sliderInfo->slider) }}');">
                </div>

                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-8 col-xl-7">
                            <div class="hero-content">
                                @if(!empty($sliderInfo->tagline))
                                    <span class="hero-eyebrow">
                                        {{ $sliderInfo->tagline }}
                                    </span>
                                @endif

                                @if($key == 0)
                                    <h1>{{ $sliderInfo->title }}</h1>
                                @else
                                    <h2>{{ $sliderInfo->title }}</h2>
                                @endif

                                @if(!empty($sliderInfo->caption))
                                    <p class="hero-caption">{{ $sliderInfo->caption }}</p>
                                @endif

                                <div class="hero-button">
                                    @if(!empty($sliderInfo->button_text))
                                        <a href="{{ $sliderInfo->button_url ?: '#' }}"
                                           target="{{ $sliderInfo->url_type ?: '_self' }}"
                                           class="hero-btn-primary">
                                            {{ $sliderInfo->button_text }}
                                        </a>
                                    @endif
                                    <a href="{{ route('contactUs') }}"
                                       target="{{ $sliderInfo->url_type ?: '_self' }}"
                                       class="hero-btn-secondary">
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
