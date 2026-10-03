@extends('admins.layouts.master')
@section('title', 'Union Edit')
@section('content')
    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Union Edit</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
            <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.union.index') }}">List View</a>
        </div>
    </div>
    <div class="content-body">
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.union.update', ['id' => $dataInfo->id]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ $dataInfo->id }}" name="id">
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>District Name</strong>
                                <select class="" name="thana_id"  id="">
                                    <option value="">--Select Thana--</option>
                                    @foreach($thanas as $thana)
                                        <option value="{{ $thana->id }}" {{ $thana->id == $dataInfo->id ? 'selected' : '' }} >{{ $thana->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Union Name</strong>
                                <input type="text" class="form-control custom-input" name="name" value="{{ $dataInfo->name }}" required placeholder="Type Union Name"/>
                                @if($errors->has('name'))
                                    <span class="error">{{ $errors->first('name') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Union Name (Bangla)</strong>
                                <input type="text" class="form-control custom-input" name="bn_name" value="{{ $dataInfo->bn_name }}" required placeholder="Type Union Name (Bangla)"/>
                                @if($errors->has('bn_name'))
                                    <span class="error">{{ $errors->first('bn_name') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Union Url</strong>
                                <input type="url" class="form-control custom-input" name="url" value="{{ $dataInfo->url }}" required placeholder="Type Union Url"/>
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
