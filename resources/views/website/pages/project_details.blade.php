@extends('website.layouts.master')
@section('title', $projectInfo->title)
@section('description', $projectInfo->meta_description ?? 'Explore ' . ($projectInfo->title ?? 'our project') . ' at Unique Prime Engineering Solutions.')
@section('keyword', $projectInfo->meta_keywords ?? ($projectInfo->title ?? 'Project') . ', engineering solutions, testing, calibration')
@section('image', asset($projectInfo->image))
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
                        <h1>Project Details</h1>
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Project Details</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Page Banner ======-->

    <!--====== Start Project Details Section ======-->
    <section class="project-details-sec pt-60">
        <div class="container">
            <div class="project-details-wrapper">
                <div class="project-item">
                    <div class="thumbnail" data-aos="fade-up" data-aos-duration="1000">
                        <img src="{{ asset($projectInfo->image) }}"
                            alt="{{ $projectInfo->title }}">
                    </div>

                    <div class="content" data-aos="fade-up" data-aos-duration="1200">
                        <h3 class="title">{{ $projectInfo->title }}</h4>

                        @foreach ($projectInfo->contents as $descriptionInfo)
                            {!! $descriptionInfo->details_segment !!}
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Project Details Section ======-->

     <!--====== Start Project Section ======-->
    <section class="recent-project-sec pt-80 pb-190">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title text-center mb-55" data-aos="fade-up" data-aos-duration="1000">
                        <span class="sub-title"><i class="flaticon-leaves"></i>Recent Projects</span>
                        <h2>Similar Engineering Projects</h2>


                    </div>
                </div>
            </div>
            <div class="row">
                @foreach ($projectsList as $project)
                <div class="col-xl-4 col-md-6 col-sm-12">
                    <!--=== Agricko Project Item ===-->
                    <div class="agricko-project-item mb-40" data-aos="fade-up" data-aos-duration="{{ 1000 + $loop->index * 200 }}">
                        <div class="thumbnail">
                            <img src="{{ asset($project->image) }}"
                                alt="{{$project->title}}">
                            <div class="hover-overlay">
                                <div class="hover-content-wrap">
                                    <div class="content">
                                        <h4>{{ $project->title }}</h4>
                                        <p>{{ $project->segment }}</p>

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
  "@type": "Project",
  "name": "Engineering Development Project",
  "description": "A successful engineering project focusing on advanced testing, calibration, and power solutions in Bangladesh.",
  "image": "{{ asset('frontend/images/innerpage/project/project-single1.jpg') }}",
  "url": "{{ url()->current() }}",
  "creator": {
    "@type": "Organization",
    "name": "Unique Prime Engineering Solutions"
  }
}
</script>
@endpush
