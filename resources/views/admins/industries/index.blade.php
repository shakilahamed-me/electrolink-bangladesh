@extends('admins.layouts.master')
@section('title','Industry List')

@section('navbar_search')
    <form action="{{ route('admin.industries.index') }}" method="get" class="navbar-search-form">
        <input class="form-control custom-input" name="title" placeholder="Search by title..." value="{{ request()->title }}">
        <select class="form-control custom-input no-select2" name="category_id">
            <option value="">All Categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ request()->category_id == $category->id ? 'selected' : '' }}>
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
        <div class="col-8">
        <h2 class="content-header-title float-left mb-0">Industry List</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
        <a class="btn btn-primary btn-round btn-sm " href="{{route('admin.industries.create')}}"> <i data-feather="plus"></i> Add New</a>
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
