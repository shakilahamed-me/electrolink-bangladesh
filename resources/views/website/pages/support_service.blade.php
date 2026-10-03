@extends('website.layouts.master')
@section('title', $services[0]->meta_title ?? '')
@section('description', $services[0]->meta_description ?? '')
@section('keyword', $services[0]->meta_key ?? '')
@section('image', $services[0]->thumbnail ?? imageNotFound())
@section('url', url()->current())
@section('canonical', url()->current())

@section('content')

<main class="region region-content main">
    <div class="hdg1-01">
        <div>
            <h1 class="hdg">{{ $decodedType }}</h1>
        </div>
    </div>

    <p class="breadcrumb">
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ route('support') }}">Service &amp; Support</a>
        <b>{{ $decodedType }}</b>
    </p>

    <div class="content flex">
        <div class="inner">

            <ul class="nav-index-03 col2">
                @foreach ($services as $service)
                    <li>
                        <a href="{{ route('supportServiceDetails', $service->slug) }}">
                            <div class="img">
                                <img src="{{ $service->image ?? imageNotFound() }}" alt="{{ $service->title }}" />
                            </div>
                            <div class="data">
                                <p>{{ $service->title }}</p>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="side">
            <nav id="local-menu-01">
                <ul>
                    <li>
                        <a href="{{ route('support') }}">Service &amp; Support</a>
                        <ul>
                            <li><a href="{{ route('support.myhioki.login') }}">Login</a></li>
                            <li><a href="{{ route('support.faq') }}">FAQ</a></li>

                            @php
                                $serviceTypes = $servicesTypes->pluck('type')->unique();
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
