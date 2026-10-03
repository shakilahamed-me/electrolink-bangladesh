@extends('admins.layouts.master')
@section('title','News event List')

@section('content')

<div class="content-body">
    <div class="card">
    <div class="page-header">
        <div class="col-8">
        <h2 class="content-header-title float-left mb-0">News event List</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
        <a class="btn btn-primary btn-round btn-sm " href="{{route('admin.newsevent.create')}}"> <i data-feather="plus"></i> Add New</a>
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
