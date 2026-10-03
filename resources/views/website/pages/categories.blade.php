@extends('website.layouts.master')


@section('title', $categoryInfo->meta_title)
@section('description', $categoryInfo->meta_description)
@section('keyword', $categoryInfo->meta_keywords)
@section('image', $categoryInfo->image)
@section('url', url()->current())
@section('canonical', url()->current())




@section('content')
    <div class="bread-crumb text-center">
        <div class="container">
            <div class="text">
                <h1 style="color:#ffffff;"> {{ $categoryInfo->name }}</h1>
                <h6 style="color:#ffffff;"> {{ $categoryInfo->tagline }}</h4>
            </div>
        </div>
    </div>
    <section class="categories-page">
        <div class="container">
            <div class="all-categories mt-4">
                <div class="row g-1">
                    @foreach ($categoryInfo->childs ?? [] as $key => $childCategory)
                        <div class="col-6 col-lg-2 col-sm-4">
                            <div class="common_category_widget text-center">
                                <a href="{{ route('subCategory', ['category' => $categoryInfo->slug, 'slug' => $childCategory->slug]) }}"
                                    class="d-block w-100">
                                    <div class="icon">
                                        <img src="{{ $childCategory->image }}" alt="{{ $childCategory->name }}"
                                            width="60" onerror="this.onerror=null;this.src='{{ imageNotFound() }}';">
                                    </div>
                                    <div class="title">
                                        <h4>{{ $childCategory->name }}</h4>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="description-area my-4">
                <div class="row">
                    <div class="col-md-12">
                        <h4 class="common_title text-center">Description</h4>
                        <p>{!! $categoryInfo->description !!}</p>
                    </div>
                </div>
            </div>

            <div id="brand-section">

            </div>


        </div>
    </section>
@endsection
@push('js')
    <script>
        $(document).ready(function() {
            $("#brand_title").text("Featured Brands");
            setTimeout(() => {
                loadBrandSection();
            }, 200);
        });

        function loadBrandSection() {
            $.ajax({
                url: "{{ route('ajax.brand.section') }}",
                type: 'GET',
                data: {
                    limit: 6
                },
                success: function(view) {
                    $("#brand-section").html(view);
                },
                error: function(err) {
                    console.log('Error:', err);
                }
            });
        }
    </script>
@endpush
