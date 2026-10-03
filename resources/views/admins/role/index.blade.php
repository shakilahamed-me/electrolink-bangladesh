@extends('admins.layouts.master')
@section('title', 'Admin Role List')

@section('content')

    <div class="content-body">
        <div class="card">
            <!-- Basic Tables start -->
            <div class="page-header">
                <div class="col-8">
                    <h2 class="content-header-title float-left mb-0">Admin Role List</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse">
                    <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.role.create') }}"><i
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
