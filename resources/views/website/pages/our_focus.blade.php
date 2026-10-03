@extends('website.layouts.master')
@section('title', 'Our Focus Areas | Regenerative Agrotech Limited')
@section('description', 'Explore the key focus areas of our regenerative agro project, including crop farming, livestock
    development, renewable energy, and sustainable agriculture.')
@section('keyword', 'regenerative agriculture, focus areas, sustainable farming, livestock development, renewable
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
                            <h1>{{ $banner->title ?? 'Our Focus' }}</h1>
                            <ul>
                                <li>
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li>{{ $banner->title ?? 'Our Focus' }}</li>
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
                    @foreach ($focuslist as $focus)
                        <div class="col-xl-4 col-md-6 col-sm-12">
                            <!--=== Agricko Service Item ===-->
                            <div class="agricko-service-item mb-40" data-aos="fade-up" data-aos-duration="1000">
                                <div class="thumbnail">
                                    <img src="{{ asset($focus->image) }}" alt="service image">
                                    <div class="hover-overlay"></div>
                                    <div class="hover-content-wrap">
                                        <div class="content">
                                            <h4><a
                                                    href="{{ route('ourFocusDetails', $focus->slug) }}">{{ $focus->title }}</a>
                                            </h4>
                                        </div>
                                        <div class="icon-button">
                                            <a href="{{ route('ourFocusDetails', $focus->slug) }}" class="icon-btn"><i
                                                    class="far fa-arrow-right"></i></a>
                                        </div>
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
  "name": "Our Focus Areas",
  "description": "Key focus areas of our regenerative and sustainable agro project, including crop farming, livestock development, renewable energy, and community support.",
  "url": "{{ url()->current() }}",
  "publisher": {
    "@type": "Organization",
    "name": "{{ config('app.name') }}",
    "url": "{{ url('/') }}"
  }
}
</script>
@endpush
