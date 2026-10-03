@extends('website.layouts.master')
@section('title', $event->meta_title ?? $event->title)
@section('description', $event->meta_description ?? '')

@section('content')
<main class="region region-content main">
    <p class="breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('news') }}">Newsroom</a>
        <a href="{{ route('events') }}">Events</a>
        <b>{{ $event->title }}</b>
    </p>

    <div class="content flex">
        <div class="inner">
            <div class="hdg1-03">
                <p class="data">
                    <span class="label-02">Event</span>
                    {{-- <span class="label-01">{{ $event->status === 'Active' ? 'Registration Open' : 'Closed' }}</span> --}}
                    <span class="day">{{ \Carbon\Carbon::parse($event->date)->format('M. d, Y') }}</span>
                    <span class="place">Hosted by Hioki Bangladesh</span>
                </p>
                <h1 class="hdg">{{ $event->title }}</h1>
                <p class="updata">Updated: {{ $event->updated_at->format('M. d, Y') }}</p>
            </div>

            {{-- Optional: image --}}
            @if(!empty($event->image))
                <div class="lyt-img-01 col1">
                    <ul class="item">
                        <li>
                            <div class="img">
                                <img src="{{ asset('uploads/events/' . $event->image) }}" alt="{{ $event->title }}">
                            </div>
                        </li>
                    </ul>
                </div>
            @endif

            {!! $event->description !!}

            <p class="btn-02 back">
                <a href="{{ route('events') }}">Back to Events</a>
            </p>
        </div>

        <div class="side">
            <nav id="local-menu-01">
                <ul>
                    <li>
                        <a href="{{ route('news') }}">Newsroom</a>
                        <ul>
                            <li><a href="{{ route('events') }}">Events</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</main>
@endsection
