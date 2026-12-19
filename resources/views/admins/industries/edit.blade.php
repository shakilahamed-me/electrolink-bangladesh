@extends('admins.layouts.master')
@section('title', 'Industry Edit')
@section('content')

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Industry Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm" href="{{ route('admin.industries.index') }}">
                        <i data-feather="list"></i> List View
                    </a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.industries.update') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{ $dataInfo->id }}">

                            <div class="col-md-6 col-sm-12 form-group">
                                <strong>Title <span class="text-danger">*</span></strong>
                                <input type="text" class="form-control custom-input" name="title" id="title" required
                                    placeholder="Type Title" value="{{ $dataInfo->title }}" />
                                @if ($errors->has('title'))
                                    <span class="error">{{ $errors->first('title') }}</span>
                                @endif
                            </div>

                            <div class="col-md-6 col-sm-12 form-group">
                                <strong>Slug (Auto-generated)</strong>
                                <input type="text" class="form-control custom-input" name="slug" id="slug"
                                    placeholder="Type slug" value="{{ $dataInfo->slug }}" />
                                @if ($errors->has('slug'))
                                    <span class="error">{{ $errors->first('slug') }}</span>
                                @endif
                            </div>

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Main Category</strong>
                                <select name="category_id" id="main_category" class="form-control custom-input"
                                    onchange="loadSubCategories(this.value)">
                                    <option value="">--Select Main Category--</option>
                                    @foreach ($mainCategories as $category)
                                        <option value="{{ $category->id }}" {{ $dataInfo->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Sub Category</strong>
                                <select name="sub_category_id" id="sub_category_id" class="form-control custom-input"
                                    {{ count($subCategories) > 0 ? 'required' : '' }}>
                                    @if (count($subCategories) > 0)
                                        <option value="">--Select A Sub Category--</option>
                                        @foreach ($subCategories as $subCat)
                                            <option value="{{ $subCat->id }}" {{ $dataInfo->sub_category_id == $subCat->id ? 'selected' : '' }}>
                                                {{ $subCat->name }}
                                            </option>
                                        @endforeach
                                    @else
                                        <option value="">--No Sub Category--</option>
                                    @endif
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Image</strong>
                                <div class="d-flex align-items-center">
                                    <input type="file" class="form-control custom-input" name="image" id="image"
                                        accept="image/*" onchange="previewImage(event)" style="max-width: 84%" />
                                    <img id="image-preview" src="{{ $dataInfo->image ?: '#' }}" alt="Image Preview"
                                        style="display: {{ $dataInfo->image ? 'block' : 'none' }}; margin-left: 10px; height: 44px; width: 44px; object-fit: cover; border: 1px solid #ccc; padding: 2px; border-radius: 5px;" />
                                </div>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Sorting</strong>
                                <input type="number" class="form-control custom-input" name="sorting" id="sorting"
                                    placeholder="Sorting Order" value="{{ $dataInfo->sorting ?? 0 }}" />
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Status</strong>
                                <select name="status" class="form-control custom-input">
                                    <option value="Active" {{ $dataInfo->status == 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Inactive" {{ $dataInfo->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>

                            <div class="col-md-12 col-sm-12 form-group">
                                <strong>Description</strong>
                                <textarea class="form-control custom-input" name="description" id="description" placeholder="Type Description">{!! $dataInfo->description !!}</textarea>
                            </div>

                            <div class="col-12 d-flex flex-row-reverse">
                                <button class="btn btn-primary btn-icon" id="save-btn" type="submit">
                                    <i data-feather='save'></i> Update
                                </button>
                                <a href="{{ route('admin.industries.index') }}" class="btn btn-warning btn-icon mr-1">
                                    <i data-feather='x'></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="https://cdn.ckeditor.com/4.20.0/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('description', {
            filebrowserUploadUrl: "{{ route('admin.imageUpload', ['_token' => csrf_token()]) }}",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "360px"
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

        function loadSubCategories(categoryId) {
            var $target = $('#sub_category_id');
            $target.html('<option value="">--Select A Sub Category--</option>').prop('required', false);
            if (!categoryId) return;

            $.ajax({
                url: '{{ route('admin.category.loadSubCategory') }}',
                method: 'GET',
                data: { dataId: categoryId },
                success: function(data) {
                    if (Array.isArray(data) && data.length > 0) {
                        var options = '<option value="">--Select A Sub Category--</option>';
                        data.forEach(function(item) {
                            options += '<option value="' + item.id + '">' + item.name + '</option>';
                        });
                        $target.html(options).prop('required', true);
                    } else {
                        $target.html('<option value="">--No Sub Category--</option>').prop('required', false);
                    }
                }
            });
        }
    </script>
@endpush
