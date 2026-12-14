@extends('admins.layouts.master')
@section('title', 'Home FAQ List')

@section('navbar_search')
    <form action="" method="get" class="navbar-search-form">
        <input class="form-control custom-input" name="question" placeholder="Search by question..." value="{{ request()->question }}">
        <button type="submit" class="btn btn-primary btn-sm">
            <i data-feather="search" style="width: 14px; height: 14px;"></i>
            <span>Search</span>
        </button>
    </form>
@endsection

@section('content')

    <div class="content-body">
        <div class="card">
            <!-- Basic Tables start -->
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Home FAQ List</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.homeFaq.create') }}"> <i
                            data-feather="plus"></i> Add New</a>
                </div>
            </div>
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
