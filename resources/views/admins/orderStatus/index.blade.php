@extends('admins.layouts.master')
@section('title', 'Order Status List')

@section('content')

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8">
                    <h2 class="content-header-title float-left mb-0">Order Status List</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse">
                    <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.orderStatus.create') }}"> <i data-feather="plus"></i> Add New</a>
                </div>
            </div>
            <!-- Basic Tables start -->
            <div class="row" id="basic-table">
                <div class="col-12">
                    {{-- <div class="card-body">
                   <form action=""  method="get" class="row">

                    <div class="col-md-2 col-sm-6 form-group">
                        <strong>Name:</strong>
                        <input class="form-control custom-input" name="name" placeholder="Name" value="kkk">
                    </div>
                    <div class="col-md-2 col-sm-6 form-group">
                        <strong>Parent Footer Menu:</strong>
                        <select class="form-control custom-input" name="parent_id" >
                                <option value="">Choose A Menu</option>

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
