@extends('admins.layouts.master')
@section('title', 'Edit Home Industry')

@section('content')
<style>
    html, body { overflow-x: hidden !important; }
</style>
<div class="content-body">
    <div class="card">
        <div class="page-header">
            <div class="col-8 px-0">
                <h2 class="content-header-title float-left mb-0">Edit Home Industry</h2>
            </div>
            <div class="col-4 d-flex flex-row-reverse px-0">
                <a class="btn btn-primary btn-round btn-sm" href="{{ route('admin.home-industries.index') }}">
                    <i data-feather="arrow-left"></i> Back
                </a>
            </div>
        </div>

        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('admin.home-industries.update', $homeIndustry->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <div class="form-group">
                            <label class="form-label mb-1">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $homeIndustry->title) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-2">
                        <div class="form-group">
                            <label class="form-label mb-1">Icon Image</label>
                            <input type="file" name="icon" class="form-control" accept="image/*">
                            @if(!empty($homeIndustry->icon) && file_exists(public_path($homeIndustry->icon)))
                                <div class="mt-1">
                                    <img src="{{ asset($homeIndustry->icon) }}" alt="Icon" style="width: 40px; height: 40px; object-fit: contain; border: 1px solid #e7ebef; border-radius: 6px; padding: 4px;">
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-12 mb-2">
                        <div class="form-group">
                            <label class="form-label mb-1">Description</label>
                            <textarea name="description" class="form-control" rows="4">{{ old('description', $homeIndustry->description) }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <div class="form-group">
                            <label class="form-label mb-1">Status</label>
                            <select name="status" class="form-control" data-minimum-results-for-search="Infinity" style="width: 100%;">
                                <option value="Active" {{ old('status', $homeIndustry->status) === 'Active' ? 'selected' : '' }}>Active</option>
                                <option value="Inactive" {{ old('status', $homeIndustry->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12 mt-1">
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
