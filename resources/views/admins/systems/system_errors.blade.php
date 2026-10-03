@extends('admins.layouts.master')
@section('title', 'System Error Logs')
@push('css')
    <style>
        .table th,
        .table td {
            padding: 0.2rem 0.2rem;
            !important;
        }
    </style>
@endpush
@section('content')
    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-hea  der-title float-left mb-0">System Error Logs</h2>
        </div>

    </div>
    <div class="content-body">
        <!-- Basic Tables start -->
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="" method="get" class="row">

                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Start Date:</strong>
                                <input type="date" class="form-control custom-input" name="start_date"
                                    placeholder="start" value="{{ request()->start_date }}">
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>End Date:</strong>
                                <input type="date" class="form-control custom-input" name="end_date" placeholder="end"
                                    value="{{ request()->end_date }}">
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
