@extends('admins.layouts.master')
@section('title', 'Sub Category Create')
@section('content')
    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Sub Category Create</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm" href="{{ route(($routePrefix ?? 'admin') . '.category.sub.index') }}"><i
                            data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.category.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="type" value="Sub">
                            <input type="hidden" name="module" value="{{ $module ?? 'Product' }}">

                            <div class="col-md-4 col-sm-12 form-group" id="parent_input">
                                <label class="form-label">Parent Category <span class="text-danger">*</span></label>
                                <select class="form-control custom-input" name="parent_id" id="parent_id" required>
                                    <option value="">--Select Parent Category--</option>
                                    @foreach ($mainCategories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-12 form-group">
                                <label class="form-label">Category Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control custom-input" name="name" id="category_title"
                                    required placeholder="Enter Category Name" />
                                @if ($errors->has('name'))
                                    <span class="error">{{ $errors->first('name') }}</span>
                                @endif
                            </div>

                            <div class="col-md-4 col-sm-12 form-group">
                                <label class="form-label">Slug (Auto-generated)</label>
                                <input type="text" class="form-control custom-input" name="slug" id="slug"
                                    placeholder="Auto-generated from name" />
                            </div>

                            <div class="col-md-4 col-sm-12 form-group" id="image_field">
                                <label class="form-label">Category Image (Thumbnail)</label>
                                <input type="file" name="image" class="form-control custom-input" accept="image/*"
                                    onchange="previewImage(event)">
                                <img id="image-preview" src="#" alt="Image Preview"
                                    style="display:none; margin-top:8px; height:52px; width:52px; object-fit:contain; border:1px solid #e7ebef; padding:3px; border-radius:4px;" />
                                @if ($errors->has('image'))
                                    <span class="error">{{ $errors->first('image') }}</span>
                                @endif
                            </div>

                            <div class="col-md-4 col-sm-6 form-group" id="sorting_field">
                                <label class="form-label">Display Sort Order (Sequence)</label>
                                <input type="number" class="form-control custom-input" name="sorting" id="sorting"
                                    value="0" placeholder="e.g. 1" />
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-control custom-input">
                                    <option value="Active" selected>Active</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                            </div>

                            <div class="col-12 d-flex flex-row-reverse mt-2">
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

@push('js')
    <script type="text/javascript">
        $('#category_title').keyup(function() {
            $('#slug').val($(this).val().toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, ''));
        });

        function previewImage(event) {
            const input = event.target;
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function() {
                    const preview = document.getElementById('image-preview');
                    preview.src = reader.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endpush
