@extends('admins.layouts.master')
@section('title', 'Admin Edit')
@section('content')


    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8">
                    <h2 class="content-header-title float-left mb-0">Admin Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse">
                    <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.admin.index') }}"> <i data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form id="ajax_form" action="{{ route('admin.admin.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{ $dataInfo->id }}">
                            <div class="row">
                                <div class="col-6 form-group">
                                    <strong>First Name :</strong>
                                    <input type="text" name="first_name"
                                        value="{{ old('first_name', $dataInfo->first_name) }}" class="form-control"
                                        required>
                                </div>
                                <div class="col-6 form-group">
                                    <strong>Last Name :</strong>
                                    <input type="text" name="last_name"
                                        value="{{ old('last_name', $dataInfo->last_name) }}" class="form-control" required>
                                </div>
                                <div class="col-6 form-group">
                                    <strong>Email:</strong>
                                    <input type="email" name="email" value="{{ old('email', $dataInfo->email) }}"
                                        class="form-control" required>
                                </div>
                                <div class="col-6 form-group">
                                    <strong>Phone:</strong>
                                    <input type="text" name="phone" value="{{ old('phone', $dataInfo->phone) }}"
                                        class="form-control" required>
                                </div>
                                <div class="col-6 form-group">
                                    <strong>Role:</strong>
                                    <select class="form-control" name="role_id">
                                        <option value="">Choose A Role</option>
                                        @foreach ($roles as $roleInfo)
                                            <option value="{{ $roleInfo->id }}"
                                                {{ $dataInfo->role_id == $roleInfo->id ? 'selected' : '' }}>
                                                {{ $roleInfo->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6 form-group" style="display: none;">
                                    <strong>Password:</strong>
                                    <input type="password" name="password" class="form-control">
                                    <small class="text-muted">Leave blank if you don't want to change the password.</small>
                                </div>
                                <div class="col-4 form-group">
                                    <strong>Photo:</strong>
                                    <input type="file" name="photo" class="form-control">

                                </div>
                                <div class="col-2 form-group">
                                    <strong>Current Photo:</strong>
                                    @if ($dataInfo->photo)
                                        <img src="{{ asset($dataInfo->photo) }}" alt="Admin Photo" class="img-fluid"
                                            style="width: 50px; height: 50px;">
                                    @else
                                        <p>No photo available</p>
                                    @endif
                                </div>

                                <div class="col-6 form-group">
                                    <strong>Address:</strong>
                                    <textarea class="form-control" name="address">{{ $dataInfo->address }}</textarea>
                                </div>

                            </div>
                            <div class="col-12 d-flex flex-row-reverse">
                                <button type="submit" id="save-btn" class="btn btn-primary">Update Admin</button>
                                <a href="{{ route('admin.admin.index') }}" class="btn btn-secondary mr-1">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
