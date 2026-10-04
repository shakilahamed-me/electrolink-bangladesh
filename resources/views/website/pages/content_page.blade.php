@extends('website.layouts.master')
@section('title', $blogInfo->title)
@section('description', $blogInfo->meta_description ?? 'Read about ' . ($blogInfo->title ?? 'our content') . ' at Unique Prime Engineering Solutions.')
@section('keyword', $blogInfo->meta_keywords ?? ($blogInfo->title ?? 'Content') . ', engineering solutions')
@section('image', $blogInfo->image)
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
                        <h1>{{ $blogInfo->title }}</h1>
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>{{ $blogInfo->title }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Page Banner ======-->

    <!--====== Start Project Details Section ======-->
    <section class="project-details-sec pb-100 pt-60">
        <div class="container">
            <div class="project-details-wrapper">
                <div class="project-item">
                    <div class="content" data-aos="fade-up" data-aos-duration="1200">
                        <h4 class="title">{{ $blogInfo->title }}</h4>
                        @foreach ($blogInfo->contents as $descriptionInfo)
                            {!! $descriptionInfo->details_segment !!}
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== End Project Details Section ======-->

</main>
@endsection
