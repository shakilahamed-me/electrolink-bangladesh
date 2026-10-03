@extends('website.layouts.master')
@section('title', 'Services | Regenerative Agrotech Limited')
@section('description', 'Explore the key services of our regenerative agro project, including crop farming, livestock
    development, renewable energy, and sustainable agriculture.')
@section('keyword', 'regenerative agriculture, services, sustainable farming, livestock development, renewable
    energy')
@section('image', imageNotFound())
@section('url', url()->current())
@section('canonical', url()->current())


@section('content')
    <main><!--====== Start Page Banner ======-->
        <section class="page-banner bg_cover"
            style="background-image: url({{ $banner && $banner->banner ? asset($banner->banner) : asset('frontend/images/innerpage/bg/page-banner.jpg') }});">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1>{{ $banner->title ?? 'Our Services' }}</h1>
                            <ul>
                                <li>
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li>{{ $banner->title ?? 'Our Services' }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!--====== End Page Banner ======-->
        <section class="agricko-service-sec pt-80 pb-100">
            <div class="container">
                <div class="row justify-content-center">
                    @foreach ($servicesList as $service)
                        <div class="col-xl-4 col-md-6 col-sm-12">
                            <!--=== Agricko Service Item ===-->
                            <div class="agricko-service-item mb-40" data-aos="fade-up" data-aos-duration="1000">
                                <div class="modern-card">
                                    <div class="thumbnail-wrap">
                                        <a href="{{ route('services.details', $service->slug) }}">
                                             <img src="{{ $service->image ? asset($service->image) : asset('frontend/images/no-image.jpg') }}" alt="{{ $service->title }}">
                                        </a>
                                    </div>
                                    <div class="card-content">
                                        <h4 class="card-title">
                                            <a href="{{ route('services.details', $service->slug) }}">
                                                {{ $service->title }}
                                            </a>
                                        </h4>
                                        <a href="{{ route('services.details', $service->slug) }}" class="view-more-btn">View More <i class="far fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </section>

    </main>

@endsection
@push('schema')
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "Services",
  "description": "Key services of our regenerative and sustainable agro project, including crop farming, livestock development, renewable energy, and community support.",
  "url": "{{ url()->current() }}",
  "publisher": {
    "@type": "Organization",
    "name": "{{ config('app.name') }}",
    "url": "{{ url('/') }}"
  }
}
</script>
@endpush
