@extends('admins.layouts.master')
@section('title', 'Blog Edit')
@section('content')

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Blog Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm" href="{{ route('admin.blog.index') }}">
                        <i data-feather="list"></i> List View
                    </a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.blog.update') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ $dataInfo->id }}" name="id">
                            <input type="hidden" name="type" value="Blog">

                            <div class="col-md-6 col-sm-12 form-group">
                                <strong>Title <span class="text-danger">*</span></strong>
                                <input type="text" class="form-control custom-input" name="title" id="blog_title"
                                    required placeholder="Type Title" value="{{ $dataInfo->title }}">
                                @if ($errors->has('title'))
                                    <span class="error">{{ $errors->first('title') }}</span>
                                @endif
                            </div>

                            <div class="col-md-6 col-sm-12 form-group">
                                <strong>Slug (Auto-generated)</strong>
                                <input type="text" class="form-control custom-input" name="slug"
                                    placeholder="Type slug" value="{{ $dataInfo->slug }}" id="slug">
                                @if ($errors->has('slug'))
                                    <span class="error">{{ $errors->first('slug') }}</span>
                                @endif
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Image</strong>
                                <div class="d-flex align-items-center">
                                    <input type="file" name="image" class="form-control custom-input"
                                        accept="image/*" onchange="previewImage(event)" style="max-width: 84%">
                                    <img id="image-preview"
                                        src="{{ $dataInfo->image ?: '#' }}"
                                        alt="Image Preview"
                                        style="display: {{ $dataInfo->image ? 'block' : 'none' }}; margin-left: 10px; height: 44px; width: 44px; object-fit: cover; border: 1px solid #ccc; padding: 2px; border-radius: 5px;" />
                                </div>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Sorting</strong>
                                <input type="number" class="form-control custom-input" name="sorting"
                                    value="{{ $dataInfo->sorting ?? 1 }}" placeholder="1" />
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Status</strong>
                                <select name="status" class="form-control custom-input">
                                    <option value="Active" {{ ($dataInfo->status ?? 'Active') === 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Inactive" {{ ($dataInfo->status ?? '') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>

                            <div class="col-md-12 col-sm-12 form-group">
                                <strong>Content</strong>
                                <textarea class="form-control custom-input" name="content" id="Content" placeholder="Type Content">@foreach ($dataInfo->contents as $contentInfo){!! $contentInfo->details_segment !!}@endforeach</textarea>
                            </div>

                            <div class="col-12 d-flex flex-row-reverse">
                                <button class="btn btn-primary btn-icon" id="save-btn" type="submit">
                                    <i data-feather='save'></i> Update
                                </button>
                                <a href="{{ route('admin.blog.index') }}" class="btn btn-warning btn-icon mr-1">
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
        CKEDITOR.replace('content', {
            filebrowserUploadUrl: "{{ route('admin.imageUpload', ['_token' => csrf_token()]) }}",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "420px",
            toolbar: [
                { name: 'document', items: ['Preview'] },
                { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
                { name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll'] },
                { name: 'insert', items: ['Image', 'Table', 'HorizontalRule', 'SpecialChar'] },
                '/',
                { name: 'styles', items: ['Styles', 'Format'] },
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Strike', '-', 'RemoveFormat'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'JustifyLeft', 'JustifyCenter', 'JustifyRight'] },
                { name: 'links', items: ['Link', 'Unlink', 'Anchor'] },
                { name: 'tools', items: ['Maximize'] }
            ]
        });

        function previewImage(event) {
            if (event.target.files && event.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function() {
                    const output = document.getElementById('image-preview');
                    output.src = reader.result;
                    output.style.display = 'block';
                };
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>
@endpush
