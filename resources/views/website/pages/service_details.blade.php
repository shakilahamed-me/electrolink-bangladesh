@extends('website.layouts.master')

@section('title', $service->meta_title ?? '')
@section('description', $service->meta_description ?? '')
@section('keyword', $service->meta_keywords ?? '')
@section('image', $service->image ?? imageNotFound())
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')
    <main class="region region-content main">
        <div class="hdg1-01">
            <div>
                <h1 class="hdg">{{ $service->title }}</h1>
            </div>
        </div>

        <p class="breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ route('support') }}">Service & Support</a>
             <a href="{{ route('support.service', ['typeSlug' => Str::slug($service->type)]) }}">{{ $service->type }}</a>
            <b>{{ $service->title }}</b>
        </p>

        <div class="content flex">
            <div class="inner">
                <h2 class="hdg2-01">{{ $service->tag_line ?? $service->title }}</h2>
                <div>
                    @foreach ($service->contents as $descriptionInfo)
                        {!! $descriptionInfo->details_segment !!}
                    @endforeach
                </div>
            </div>

            <div class="side">
                <nav id="local-menu-01">
                    <ul>
                        <li>
                            <a href="{{ route('support') }}">Service & Support</a>
                            <ul>
                                <li><a href="{{ route('support.myhioki.login') }}">Login</a></li>
                                <li><a href="{{route('support.faq')}}">FAQ</a></li>
                                {{-- Calibration & Repair --}}
                                @php
                                    $serviceTypes = $services->pluck('type')->unique();
                                @endphp

                                 @foreach ($serviceTypes as $type)
                                <li>
                                    <a href="{{ route('support.service', ['typeSlug' => Str::slug($type)]) }}">
                                        {{ $type }}
                                    </a>
                                </li>
                            @endforeach

                                <li><a href="#">Discontinued/Replacement Products</a></li>
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </main>
@endsection
