@extends('website.layouts.master')

@section('title', 'Projects | Regenerative Agrotech Limited')
@section('description', 'Explore ongoing and completed agricultural projects of Regenerative Agrotech Limited including crop cultivation, livestock development, fodder production, and sustainable agro initiatives.')
@section('keyword', 'Regenerative Agrotech Projects, Sustainable Agriculture Projects, Agro Projects Bangladesh, Livestock Projects, Crop Farming Projects')
@section('image', asset('frontend/images/innerpage/bg/page-banner.jpg'))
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
                            <h1>{{ $banner->title ?? 'Projects' }}</h1>
                            <ul>
                                <li>
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li>{{ $banner->title ?? 'Projects' }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--====== End Page Banner ======-->
        <!--====== Start Project Section ======-->
        <section class="agricko-project-sec pt-130 pb-190">
            <div class="container">
                <div class="row">
                    @foreach ($projectList as $project)
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <!--=== Agricko Project Item ===-->
                        <div class="agricko-project-item mb-40" data-aos="fade-up" data-aos-duration="1000">
                            <div class="thumbnail">
                                <img src="{{ asset($project->image) }}" alt="{{ $project->title }}">
                                <div class="hover-overlay">
                                    <div class="hover-content-wrap">
                                        <div class="content">
                                            <h4><a href="{{ route('projects.details', $project->slug) }}">{{ $project->title }}</a></h4>
                                            <p>{{$project->segment}}</p>
                                        </div>
                                        <div class="icon-button">
                                            <a href="{{ route('projects.details', $project->slug) }}" class="icon-btn"><i
                                                    class="far fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach



                </div>
            </div>
        </section>
        <!--====== End Project Section ======-->

    </main>

@endsection
@push('schema')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "Projects - Regenerative Agrotech Limited",
  "description": "A collection of sustainable agriculture and livestock development projects by Regenerative Agrotech Limited.",
  "url": "{{ url()->current() }}",
  "publisher": {
    "@type": "Organization",
    "name": "{{ $siteInfo->name ?? 'Regenerative Agrotech Limited' }}",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ $siteInfo->logo ?? asset('frontend/images/logo.png') }}"
    }
  }
}
</script>
@endpush
