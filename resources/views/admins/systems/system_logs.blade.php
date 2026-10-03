@extends('admins.layouts.master')
@section('title', 'System Logs')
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
            <h2 class="content-hea  der-title float-left mb-0">System Logs</h2>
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
                                <strong>DB Table:</strong>
                                <select class="form-control custom-input" name="reference_table">
                                    <option value="">Select One</option>
                                    @foreach ($dbTables as $key => $table)
                                        <option value="{{ $table->Tables_in_toolsbangladesh_demo }}"
                                            {{ $table->Tables_in_toolsbangladesh_demo == request()->reference_table ? 'select' : '' }}>{{ $table->Tables_in_toolsbangladesh_demo }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong></strong><br>
                                <button type="submit" class="btn-icon btn btn-primary btn-round btn-sm ">
                                    <i data-feather='search'></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive">

                        <table class="table">
                            <thead>

                                <tr>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">Date</th>
                                    <th class="text-center">Data No</th>
                                    <th class="text-center">Reference</th>
                                    <th class="text-center">User</th>
                                    <th class="text-center">Note</th>

                                </tr>

                            </thead>
                            <tbody>
                                @foreach ($datas as $key => $dataInfo)
                                    <tr>
                                        <td class="text-center">{{ $datas->firstItem() + $key }}</td>
                                        <td class="text-center">{{ $dataInfo->date_time }}</td>
                                        <td class="text-center">{{ $dataInfo->data_id }}</td>
                                        <td class="text-center">{{ $dataInfo->reference_table }}</td>
                                        <td class="text-center">{{ $dataInfo->adminInfo?->full_name }}</td>
                                        <td>{{ $dataInfo->note }}</td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>

                    </div>
                    <x-pagination :datas="$datas"></x-pagination>
                </div>
            </div>
        </div>
        <!-- Basic Tables end -->
    </div>

@endsection
