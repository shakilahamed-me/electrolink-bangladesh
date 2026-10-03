@extends('website.layouts.master')

@section('title', 'Our Activities | Regenerative Agro Operations')
@section('description', 'Explore our ongoing agricultural activities including crop cultivation, livestock management,
    fodder production, and sustainable farming practices.')
@section('keyword', 'agro activities, regenerative farming activities, livestock farming, fodder production, sustainable
    agriculture')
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
                            <h1>{{ $banner->title ?? 'Activities' }}</h1>
                            <ul>
                                <li>
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li>{{ $banner->title ?? 'Activities' }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!--====== End Page Banner ======-->
        <!--====== Start Blog Section ======-->
        <section class="blog-grid-sec pt-130 pb-190">
            <div class="container">
                <div class="row">
                    @foreach ($activitesList as $activity)
                        <div class="col-xl-4 col-md-6 col-sm-12">
                            <!--=== Agricko Post Item ===-->
                            <div class="agricko-post-item mb-40" data-aos="fade-up"
                                data-aos-duration="{{ 1000 + $loop->index * 200 }}">
                                <div class="post-thumbnail">
                                    <img src="{{ asset($activity->image) }}" alt="blog image">

                                </div>
                                <div class="post-content">

                                    <h4><a
                                            href="{{ url($activity->slug) }}">{{ $activity->title }}</a>
                                    </h4>
                                    <a href="{{ url($activity->slug) }}"
                                        class="read-more style-one">Learn More</a>
                                </div>
                            </div>
                        </div>
                    @endforeach


                </div>
            </div>
        </section><!--====== End Blog Section ======-->

    </main>
@endsection

@push('schema')
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "Our Activities",
  "description": "Our ongoing agricultural activities including crop cultivation, livestock management, fodder production, and regenerative farming practices.",
  "url": "{{ url()->current() }}",
  "isPartOf": {
    "@type": "WebSite",
    "name": "Regenerative Agrotech Limited",
    "url": "{{ url('/') }}"
  },
  "mainEntity": {
    "@type": "ItemList",
    "itemListOrder": "https://schema.org/ItemListOrderAscending",
    "numberOfItems": {{ $activitesList->count() }},
    "itemListElement": [
      @foreach ($activitesList as $index => $activity)
      {
        "@type": "ListItem",
        "position": {{ $index + 1 }},
        "url": "{{ url($activity->slug) }}",
        "name": "{{ $activity->title }}"
      }@if(!$loop->last),@endif
      @endforeach
    ]
  }
}
</script>
@endpush
