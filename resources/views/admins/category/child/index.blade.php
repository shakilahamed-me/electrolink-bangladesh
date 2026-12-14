@extends('admins.layouts.master')
@section('title', 'Child Category List')

@section('navbar_search')
    <form action="" method="get" class="navbar-search-form">
        <input class="form-control custom-input" name="name" placeholder="Search by name..." value="{{ request()->name }}">
        <select class="form-control custom-input no-select2" name="parent_id">
            <option value="">All Categories</option>
            @foreach ($mainCategories as $key => $category)
                <option value="{{ $category->id }}" {{ request()->parent_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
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
                    <h2 class="content-header-title float-left mb-0">Child Category List</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm " href="{{ route(($routePrefix ?? 'admin') . '.category.child.create') }}"><i data-feather="plus"></i> Add New</a>
                </div>
            </div>
            <!-- Basic Tables start -->
            <div class="row" id="basic-table">
                <div class="col-12">
                    <x-base-table :tableHeaders="$tableHeaders" :dataFields="$dataFields" :datas="$datas"></x-base-table>
                    <x-pagination :datas="$datas"></x-pagination>
                </div>
            </div>
        </div>
        <!-- Basic Tables end -->
    </div>
@endsection

