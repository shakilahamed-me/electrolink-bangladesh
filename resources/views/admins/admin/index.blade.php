@extends('admins.layouts.master')
@section('title', 'Admin List')

@section('content')

    <div class="content-body">
        <div class="card">
            <!-- Basic Tables start -->
            <div class="page-header">
                <div class="col-8">
                    <h2 class="content-header-title float-left mb-0">Admin List</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse">
                    <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.admin.create') }}"><i
                            data-feather="plus"></i> Add New</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">

                    {{-- <div class="card-body">
                        <form action="" method="get" class="row">

                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Name:</strong>
                                <input class="form-control custom-input" name="name" placeholder="Name"
                                    value="{{ request()->name }}">
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Phone:</strong>
                                <input class="form-control custom-input" name="phone" placeholder="phone"
                                    value="{{ request()->phone }}">
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Email:</strong>
                                <input class="form-control custom-input" name="email" placeholder="email"
                                    value="{{ request()->email }}">
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Role:</strong>
                                <select class="form-control custom-input" name="role_id">
                                    <option value="">Choose A Role</option>
                                    @foreach ($roles as $key => $roleInfo)
                                        <option value="{{ $roleInfo->id }}"
                                            {{ request()->role_id == $roleInfo->id ? 'selected' : '' }}>
                                            {{ $roleInfo->name }}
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
                    </div> --}}

                    <x-base-table :tableHeaders="$tableHeaders" :dataFields="$dataFields" :datas="$datas"></x-base-table>
                    <x-pagination :datas="$datas"></x-pagination>
                </div>
            </div>
        </div>
        <!-- Basic Tables end -->
    </div>
@endsection
