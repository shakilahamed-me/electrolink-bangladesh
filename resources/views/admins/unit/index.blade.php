@extends('admins.layouts.master')
@section('title','footerMenu List')

@section('content')

<div class="content-body">
    <!-- Basic Tables start -->
    <div class="row" id="basic-table">
        <div class="col-12">
            <div class="card">
                <div class="row mb-2 mt-1">
                    <div class="col-8">
                        <h2 class="content-header-title float-left mb-0">Unit List</h2>
                        </div>
                        <div class="col-4 d-flex flex-row-reverse">
                        <a class="btn btn-primary btn-round btn-sm " href="{{route('admin.unit.create')}}">Add New</a>
                        </div>
                </div>
                {{-- <div class="card-body">
                   <form action=""  method="get" class="row">

                    <div class="col-md-2 col-sm-6 form-group">
                        <strong>Name:</strong>
                        <input class="form-control custom-input" name="name" placeholder="Name" value="{{request()->title}}">
                    </div>
                    <div class="col-md-2 col-sm-6 form-group">
                        <strong>Parent Footer Menu:</strong>
                        <select class="form-control custom-input" name="parent_id" >
                                <option value="">Choose A Menu</option>
                            @foreach($footer_menus as $key=>$footerMenu)
                                <option value="{{$footerMenu->id}}" {{(request()->parent_id==$footerMenu->id)?'selected':''}}>{{$footerMenu->name}}</option>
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
