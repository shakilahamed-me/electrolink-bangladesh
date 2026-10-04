@extends('website.layouts.master')
@section('title', $service->meta_title ?? '')
@section('description', $service->meta_description ?? 'Learn about our ' . ($service->title ?? 'service') . ' at Unique Prime Engineering Solutions.')
@section('keyword', $service->meta_keywords ?? ($service->title ?? 'Service') . ', engineering services, electrical testing')
@section('image', asset($service->image ?? imageNotFound()))
@section('url', url()->current())
@section('canonical', url()->current())

@push('style')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [{
    "@type": "ListItem",
    "position": 1,
    "name": "Home",
    "item": "{{ url('/') }}"
  },{
    "@type": "ListItem",
    "position": 2,
    "name": "Service & Support",
    "item": "{{ route('support') }}"
  },{
    "@type": "ListItem",
    "position": 3,
    "name": "{{ $service->type }}",
    "item": "{{ route('support.service', ['typeSlug' => Str::slug($service->type)]) }}"
  },{
    "@type": "ListItem",
    "position": 4,
    "name": "{{ $service->title ?? '' }}",
    "item": "{{ url()->current() }}"
  }]
}
</script>
@endpush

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
                                <li><a href="{{ route('customer.loginPage') }}">Login</a></li>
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
