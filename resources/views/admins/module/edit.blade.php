@extends('admins.layouts.master')
@section('title', 'Module Edit')
@section('content')

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8">
                    <h2 class="content-header-title float-left mb-0">Module Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse">
                    <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.module.index') }}"> <i data-feather="list"></i> List View</a>
                </div>
            </div>
            <!-- Basic Tables start -->
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.module.update') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="id" value="{{ $dataInfo->id }}">
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Parent Module:</strong>
                                <select class="form-control custom-input" name="parent_id">
                                    <option value="">Choose A Module</option>
                                    @foreach ($modules as $key => $module)
                                        <option value="{{ $module->id }}"
                                            {{ $dataInfo->parent_id == $module->id ? 'selected' : '' }}>{{ $module->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Module Name:</strong>
                                <input type="text" name="name" placeholder="Module Name"
                                    class="form-control custom-input" value="{{ $dataInfo->name }}" required>
                                <span style="color:red"></span>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Route Name :</strong>
                                <select class="form-control custom-input" name="route">
                                    <option value="">-- Select A Route Name -- </option>
                                    @foreach ($routes as $key => $route)
                                        <option value="{{ $route['name'] }}"
                                            {{ $route['name'] == $dataInfo->route ? 'selected' : '' }}>{{ $route['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Icon Name:</strong>
                                <select class="form-control custom-input" name="icon">
                                    <option value="">-- Select An Icon-- </option>
                                    @foreach ($icons as $key => $icon)
                                        <option value="{{ $key }}"
                                            {{ $key == $dataInfo->icon ? 'selected' : '' }}>
                                            {{ $key }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>


                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Sorting:</strong>
                                <input type="number" value="{{ $dataInfo->sorting }}" name="sorting"
                                    placeholder="Serial Number" class="form-control custom-input">
                                <span style="color:red"></span>
                            </div>

                            <div class="col-12 d-flex flex-row-reverse">
                                <button class="btn btn-primary btn-icon" id="save-btn" type="submit">
                                    <i data-feather='save'></i> Save
                                </button>
                                <button class="btn btn-warning btn-icon mr-1" type="reset">
                                    <i data-feather='refresh-ccw'></i> Reset
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
