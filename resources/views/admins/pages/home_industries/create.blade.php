@extends('admins.layouts.master')
@section('title', 'Add Home Industry')

@section('content')
<style>
    html, body { overflow-x: hidden !important; }
</style>
<div class="content-body">
    <div class="card">
        <div class="page-header">
            <div class="col-8 px-0">
                <h2 class="content-header-title float-left mb-0">Add Home Industry</h2>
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
            <form action="{{ route('admin.home-industries.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <div class="form-group">
                            <label class="form-label mb-1">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required placeholder="e.g. Power Utilities & Substations">
                        </div>
                    </div>
                    <div class="col-md-6 mb-2">
                        <div class="form-group">
                            <label class="form-label mb-1">Icon Image <span class="text-danger">*</span></label>
                            <input type="file" name="icon" class="form-control" accept="image/*" required>
                        </div>
                    </div>
                    <div class="col-12 mb-2">
                        <div class="form-group">
                            <label class="form-label mb-1">Description</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Enter short description">{{ old('description') }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <div class="form-group">
                            <label class="form-label mb-1">Status</label>
                            <select name="status" class="form-control" data-minimum-results-for-search="Infinity" style="width: 100%;">
                                <option value="Active" {{ old('status') === 'Active' ? 'selected' : '' }}>Active</option>
                                <option value="Inactive" {{ old('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12 mt-1">
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
