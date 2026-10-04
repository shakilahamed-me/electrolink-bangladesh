@extends('website.layouts.master')
@section('title', 'Explore Brands | Unique Prime Engineering Solutions')
@section('description', 'Explore our top quality engineering brands at Unique Prime Engineering Solutions.')
@section('keyword', 'brands, engineering, partners, testing equipment')
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')
    <main>
        <!--====== Start Page Banner ======-->
       <section class="page-banner bg_cover"
            style="background-image: url({{ asset('frontend/images/innerpage/bg/page-banner.jpg') }});">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1>Our Brands</h1>
                            <ul>
                                <li>
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li>Brands</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Page Banner ======-->

        <section class="brands-listing-sec pt-80 pb-100">
            <div class="container">
                <div class="section-title text-center mb-50" data-aos="fade-up">
                    <span class="sub-title"><i class="flaticon-leaves"></i> Trusted Partners</span>
                    <h2>Brands We Represent</h2>
                </div>

                <div class="row" id="load-more-container">
                    @foreach ($brands as $index => $brand)
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 load-more-item" @if($index >= 9) style="display: none;" @endif>
                            <div class="brand-card-v2" data-aos="fade-up" data-aos-duration="{{ 800 + ($index % 3) * 150 }}">
                                <a href="{{ route('brand.details', $brand->slug) }}" class="brand-card-v2-link">
                                    <div class="brand-card-v2-top">
                                        <div class="brand-card-v2-logo">
                                            <img src="{{ asset($brand->logo) }}" alt="{{ $brand->name }}">
                                        </div>
                                        <div class="brand-card-v2-overlay">
                                            <span class="brand-card-v2-cta">View Products <i class="far fa-arrow-right"></i></span>
                                        </div>
                                    </div>
                                    <div class="brand-card-v2-body">
                                        <h4 class="brand-card-v2-name">{{ $brand->name }}</h4>
                                        @if($brand->subtitle)
                                            <p class="brand-card-v2-desc">{{ Str::limit($brand->subtitle, 80) }}</p>
                                        @endif
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
                    @if($brands->count() == 0)
                        <div class="col-12 text-center">
                            <p>No brands found.</p>
                        </div>
                    @endif
                </div>

                @if(count($brands) > 9)
                    <div class="row modern-load-more-container mt-30">
                        <div class="col-lg-12 text-center">
                            <button id="load-more-btn" class="modern-load-more-btn">
                                Load More <i class="fas fa-arrow-down"></i>
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </main>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loadMoreBtn = document.getElementById('load-more-btn');
            if(loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function() {
                    const hiddenItems = Array.from(document.querySelectorAll('.load-more-item')).filter(item => item.style.display === 'none');
                    const nextBatch = hiddenItems.slice(0, 9);
                    
                    nextBatch.forEach(item => {
                        item.style.display = 'block';
                    });
                    
                    if (hiddenItems.length <= 9) {
                        this.parentElement.parentElement.style.display = 'none';
                    }
                });
            }
        });
    </script>
@endpush
