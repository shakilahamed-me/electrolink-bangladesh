@extends('admins.layouts.master')
@section('title','Seller Edit')
@section('content')
    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Seller Edit</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
            <a class="btn btn-primary btn-round btn-sm " href="{{route('admin.seller.index')}}">List View</a>
        </div>
    </div>

    <div class="content-body">
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.seller.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ $dataInfo->id }}" name="id">
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Title</strong>
                                <input type="text" class="form-control custom-input" name="name" value="{{ $dataInfo->name }}" id="category_title" required placeholder="Type Seller Name"/>
                                @if($errors->has('name'))
                                    <span class="error">{{ $errors->first('name') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Shop Name</strong>
                                <input type="text" class="form-control custom-input" name="shop_name" value="{{ $dataInfo->shop_name }}" id="slug" placeholder="Type Shop name Here"/>
                                @if($errors->has('shop_name'))
                                    <span class="error">{{ $errors->first('shop_name') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Address</strong>
                                <textarea class="form-control custom-input" name="address" placeholder="Type Seller Addreess Title">{{ $dataInfo->address }}</textarea>
                                @if($errors->has('address'))
                                    <span class="error">{{ $errors->first('address') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Phone</strong>
                                <input type="number" class="form-control custom-input" name="phone" value="{{ $dataInfo->phone }}" placeholder="Type Seller Phone number"/>
                                @if($errors->has('phone'))
                                    <span class="error">{{ $errors->first('phone') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Email</strong>
                                <input type="email" class="form-control custom-input" name="email" value="{{ $dataInfo->email }}" placeholder="Type Seller Email Address"/>
                                @if($errors->has('email'))
                                    <span class="error">{{ $errors->first('email') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>NID</strong>
                                <input type="number" class="form-control custom-input" name="nid" value="{{ $dataInfo->nid }}" placeholder="Type Seller NID number"/>
                                @if($errors->has('nid'))
                                    <span class="error">{{ $errors->first('nid') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Logo</strong>
                                <div>
                                    <input type="file" name="logo" class="form-control custom-input"  placeholder="Seller Logo">
                                    @if($errors->has('logo'))
                                        <span class="error">{{ $errors->first('logo') }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Trade License</strong>
                                <input type="file" name="trade_license" class="form-control custom-input"  placeholder="Seller Logo" >
                                @if($errors->has('trade_license'))
                                    <span class="error">{{ $errors->first('trade_license') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Password</strong>
                                <input type="password" class="form-control custom-input" name="password"  placeholder="Type Seller Password"/>
                                @if($errors->has('name'))
                                    <span class="error">{{ $errors->first('name') }}</span>
                                @endif
                            </div>
                            <div class="col-12 d-flex flex-row-reverse">
                                <button class="btn btn-primary btn-icon" id="save-btn" type="submit">
                                    <i data-feather='save'></i> Update
                                </button>
                                <button class="btn btn-warning btn-icon mr-1" type="reset">
                                    <i data-feather='refresh-ccw'></i> Reset
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div>
@endsection
