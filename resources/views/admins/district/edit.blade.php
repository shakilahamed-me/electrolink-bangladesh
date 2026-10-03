@extends('admins.layouts.master')
@section('title', 'District Edit')
@section('content')
    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Division Edit</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
            <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.district.index') }}">List View</a>
        </div>
    </div>
    <div class="content-body">
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.district.update', ['id' => $dataInfo->id]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ $dataInfo->id }}" name="id">
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>District Name</strong>
                                <input type="text" class="form-control custom-input" name="name" value="{{ $dataInfo->name }}" required placeholder="Type District Name"/>
                                @if($errors->has('name'))
                                    <span class="error">{{ $errors->first('name') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>District Name (Bangla)</strong>
                                <input type="text" class="form-control custom-input" name="bn_name" value="{{ $dataInfo->bn_name }}" required placeholder="Type District Name (Bangla)"/>
                                @if($errors->has('bn_name'))
                                    <span class="error">{{ $errors->first('bn_name') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>District Lat</strong>
                                <input type="number" class="form-control custom-input" name="lat" value="{{ $dataInfo->lat }}" required placeholder="Type District Lot"/>
                                @if($errors->has('lat'))
                                    <span class="error">{{ $errors->first('lat') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>District Lon</strong>
                                <input type="number" class="form-control custom-input" name="lon" value="{{ $dataInfo->lon }}" required placeholder="Type District lon"/>
                                @if($errors->has('lon'))
                                    <span class="error">{{ $errors->first('lon') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>District Url</strong>
                                <input type="url" class="form-control custom-input" name="url" value="{{ $dataInfo->url }}" required placeholder="Type District Url"/>
                                @if($errors->has('url'))
                                    <span class="error">{{ $errors->first('url') }}</span>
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
        </div>
    </div>
@endsection
