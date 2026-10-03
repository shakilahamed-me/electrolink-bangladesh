@extends('admins.layouts.master')
@section('title','District List')
@push('css')
    <style>
        .table th, .table td {
            padding: 0.8rem 0.2rem; !important;
        }
    </style>
@endpush
@section('content')
    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">District List</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
            <a class="btn btn-primary btn-round btn-sm " href="{{route('admin.district.create')}}">Add New</a>
        </div>
    </div>
    <div class="content-body">
        <!-- Basic Tables start -->
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">

                    <div class="card-body">
                        <form action=""  method="get" class="row">

                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Title:</strong>
                                <input class="form-control custom-input" name="title" placeholder="Title" value="{{request()->title}}">
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong></strong><br>
                                <button type="submit" class="btn-icon btn btn-primary btn-round btn-sm ">
                                    <i data-feather='search'></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <x-base-table :tableHeaders="$tableHeaders" :dataFields="$dataFields" :datas="$datas"></x-base-table>
                    <x-pagination :datas="$datas"></x-pagination>
                </div>
            </div>
        </div>
        <!-- Basic Tables end -->
    </div>
@endsection
