@extends('website.layouts.master')
@section('title', $eventItems[0]->meta_title ?? 'Events')
@section('description', $eventItems[0]->meta_description ?? 'Check out our latest events and updates.')
@section('keyword', $eventItems[0]->meta_keywords ?? 'events, company news, updates')
@section('image', $eventItems[0]->image ?? imageNotFound())
@section('url', url()->current())
@section('canonical', url()->current())


@section('content')
<main class="region region-content main">
    <div class="hdg1-01">
        <div>
            <h1 class="hdg">Events</h1>
        </div>
    </div>

    <p class="breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('news') }}">Newsroom</a>
        <b>Events</b>
    </p>

    <div class="content flex">
        <div class="inner">
            <ul class="list-news-01 row">
                @forelse($eventItems as $event)
                    <li>
                        <a href="{{ route('events.details', $event->slug) }}">
                            <span class="txt">{{ $event->title }}</span>
                            <span class="data">
                                <span class="day">{{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}</span>
                                <span class="label-02">Event</span>
                                {{-- <span class="label-01">{{ $event->status == 'Active' ? 'Registration Open' : 'Closed' }}</span> --}}
                            </span>
                        </a>
                    </li>
                @empty
                    <li>No events available at the moment.</li>
                @endforelse
            </ul>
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

@push('schema')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "Events",
  "description": "{{ $eventItems[0]->meta_description ?? 'Check out our latest events and updates.' }}",
  "url": "{{ url()->current() }}",
  "image": "{{ asset($eventItems[0]->thumbnail ?? 'frontend/images/default.png') }}"
}
</script>
@endpush
