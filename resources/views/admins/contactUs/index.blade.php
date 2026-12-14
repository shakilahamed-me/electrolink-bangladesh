@extends('admins.layouts.master')
@section('title', 'Contact Us List')

@section('navbar_search')
    <form action="{{ route('admin.contactUs.index') }}" method="get" class="navbar-search-form">
        <input type="text" class="form-control custom-input" name="name" placeholder="Search by name..." value="{{ request()->name }}">
        <button type="submit" class="btn btn-primary btn-sm">
            <i data-feather="search" style="width: 14px; height: 14px;"></i>
            <span>Search</span>
        </button>
    </form>
@endsection

@section('content')
<div class="content-body">
    <div class="card">
        <div class="row" id="basic-table">
            <div class="col-12">
                <x-base-table :tableHeaders="$tableHeaders" :dataFields="$dataFields" :datas="$datas"></x-base-table>
                <x-pagination :datas="$datas"></x-pagination>
            </div>
        </div>
    </div>
</div>
@endsection
