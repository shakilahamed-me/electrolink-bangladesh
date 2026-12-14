@extends('admins.layouts.master')
@section('title', 'Product List')

@section('navbar_search')
    <form action="" method="get" class="navbar-search-form" id="searchForm">
        <input class="form-control custom-input" name="name" placeholder="Search product..." value="{{ request()->name }}">
        <select class="form-control custom-input no-select2" name="category_id">
            <option value="">All Categories</option>
            @foreach ($categories as $categoryKey => $category)
                <option value="{{ $category->id }}" {{ $category->id == request()->category_id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <select class="form-control custom-input no-select2" name="brand_id">
            <option value="">All Brands</option>
            @foreach ($brands as $brandKey => $brand)
                <option value="{{ $brand->id }}" {{ $brand->id == request()->brand_id ? 'selected' : '' }}>
                    {{ $brand->name }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary btn-sm">
            <i data-feather="search" style="width: 14px; height: 14px;"></i>
            <span>Search</span>
        </button>
    </form>
@endsection

@section('content')

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Product List</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.product.create') }}"> <i
                            data-feather="plus"></i> Add New</a>
                </div>
            </div>
            <!-- Basic Tables start -->
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div id="table-container">
                        <x-base-table :tableHeaders="$tableHeaders" :dataFields="$dataFields" :datas="$datas"></x-base-table>
                        <x-pagination :datas="$datas"></x-pagination>
                    </div>
                </div>
            </div>
        </div>
        <!-- Basic Tables end -->
    </div>
@endsection

@push('js')
<script>
    var timeout = null;
    var searchForm = document.getElementById('searchForm');
    
    function performSearch() {
        const url = new URL(window.location.origin + window.location.pathname);
        const formData = new FormData(searchForm);
        for (const [key, value] of formData.entries()) {
            if (value && value.trim() !== '') {
                url.searchParams.set(key, value.trim());
            }
        }
        
        // Update URL without reload
        window.history.pushState({}, '', url.toString());

        fetch(url.toString())
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newTable = doc.getElementById('table-container');
                if (newTable) {
                    document.getElementById('table-container').innerHTML = newTable.innerHTML;
                    if (typeof feather !== 'undefined') {
                        feather.replace();
                    }
                }
            });
    }

    $(document).ready(function() {
        $('#searchForm input').on('keyup input', function() {
            clearTimeout(timeout);
            timeout = setTimeout(performSearch, 500);
        });

        $('#searchForm select').on('change', function() {
            clearTimeout(timeout);
            timeout = setTimeout(performSearch, 300);
        });

        $('#searchForm').on('submit', function(e) {
            e.preventDefault();
            performSearch();
        });
    });
</script>
@endpush
