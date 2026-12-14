@extends('website.layouts.master')
@section('title', $newsroomItems[0]->meta_title ?? 'Newsroom')
@section('description', $newsroomItems[0]->meta_description ?? 'Latest product and corporate news from our company.')
@section('keyword', $newsroomItems[0]->meta_keywords ?? 'news, updates, product news, corporate news')
@section('image', $newsroomItems[0]->image ?? imageNotFound())
@section('url', url()->current())
@section('canonical', url()->current())



@section('content')

    <main class="region region-content main">
        <div data-drupal-messages-fallback class="hidden"></div>

        <div class="hdg1-01">
            <div>
                <h1 class="hdg">Newsroom</h1>
            </div>
            <!-- / .hdg1-01 -->
        </div>

        <p class="breadcrumb">
            <a href="{{ route('home') }}">Home</a><b>Newsroom</b>
        </p>

        <div class="content flex">
            <div class="inner">
                <div class="box-search-02">
                    <form class="views-exposed-form bef-exposed-form"
                        data-drupal-selector="views-exposed-form-content-list-news" action="#" method="get"
                        id="views-exposed-form-content-list-news" accept-charset="UTF-8">
                        <div class="box">
                            <dl>
                                <div>
                                    <dt>
                                        <label for="edit-created" id="year"><span>Year</span></label>
                                    </dt>
                                    <dd>
                                        <select id="edit-created" name="created">
                                            <option value="">All</option>
                                            @foreach ($allYears as $yr)
                                                <option value="{{ $yr }}"
                                                    {{ request('created') == $yr ? 'selected' : '' }}>{{ $yr }}
                                                </option>
                                            @endforeach
                                        </select>

                                    </dd>
                                </div>
                                <div>
                                    <dt>
                                        <label for="edit-field-category-target-id"
                                            id="category"><span>Category</span></label>
                                    </dt>
                                    <dd>
                                        <select id="edit-field-category-target-id" name="field_category_target_id">
                                            <option value="All"
                                                {{ request('field_category_target_id') == 'All' ? 'selected' : '' }}>All
                                                News</option>
                                            <option value="Product"
                                                {{ request('field_category_target_id') == 'Product' ? 'selected' : '' }}>
                                                Product</option>
                                            <option value="Corporate"
                                                {{ request('field_category_target_id') == 'Corporate' ? 'selected' : '' }}>
                                                Corporate</option>
                                            <option value="News"
                                                {{ request('field_category_target_id') == 'News' ? 'selected' : '' }}>News
                                            </option>
                                        </select>

                                    </dd>
                                </div>
                            </dl>
                            <p class="btn-01">
                                <button type="submit"><span>Select</span></button>
                            </p>
                        </div>
                    </form>
                </div>

                <ul class="list-news-01 parallel">
                    @forelse($newsroomItems as $item)
                        <li>
                            <a href="{{ route('news.details', $item->slug) }}">
                                <span class="txt">{{ Str::limit($item->title, 100) }}</span>
                                <span class="data">
                                    <span class="day">{{ \Carbon\Carbon::parse($item->date)->format('M. d, Y') }}</span>
                                    <span class="label-02">{{ $item->category }}</span>
                                </span>
                            </a>
                        </li>
                    @empty
                        <li>No news found for selected filters.</li>
                    @endforelse
                </ul>


                {{-- <ol class="link-pager-01">
                    <li class="pager__item current">
                        <a href="news02e4.html?page=0" title="Current page" class="current">
                            <span class="visually-hidden"> Current page </span>1</a>
                    </li>
                    <li class="pager__item">
                        <a href="news2679.html?page=1" title="Go to page 2" class="">
                            <span class="visually-hidden"> Page </span>2</a>
                    </li>
                    <li class="pager__item">
                        <a href="news4658.html?page=2" title="Go to page 3" class="">
                            <span class="visually-hidden"> Page </span>3</a>
                    </li>
                    <li class="pager__item">
                        <a href="news9ba9.html?page=3" title="Go to page 4" class="">
                            <span class="visually-hidden"> Page </span>4</a>
                    </li>
                    <li class="next">
                        <a href="news9ba9.html?page=3" title="Go to last page" rel="next">
                            <span class="visually-hidden">Last page</span>
                            <span aria-hidden="true">Last »</span>
                        </a>
                    </li>
                </ol> --}}

                <!-- / .inner -->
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
                    <!-- / #local-menu-01 -->
                </nav>

                <!-- / .side -->
            </div>
            <!-- / .content -->
        </div>
    </main>

@endsection
@push('schema')
    <script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "Newsroom",
  "description": "{{ $newsroomItems[0]->meta_description ?? 'Latest product and corporate news from our company.' }}",
  "url": "{{ url()->current() }}",
  "image": "{{ asset($newsroomItems[0]->thumbnail ?? 'frontend/images/default.png') }}"
}
</script>
@endpush

