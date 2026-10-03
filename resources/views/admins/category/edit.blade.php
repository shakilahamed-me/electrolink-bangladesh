@extends('admins.layouts.master')
@section('title', 'Edit Category')
@section('content')
    <div class="row mb-1">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Edit Category</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
            <a class="btn btn-primary btn-round btn-sm" href="{{ route('admin.category.index') }}">List View</a>
        </div>
    </div>
    <div class="content-body">
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.category.update') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ $dataInfo->id }}" name="id">

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Category Type</strong>
                                <select class="form-control custom-input" name="type" id="category_type">
                                    <option value="Main" @if ($dataInfo->type == 'Main') selected @endif>Main Category
                                    </option>
                                    <option value="Sub" @if ($dataInfo->type == 'Sub') selected @endif>Sub Category
                                    </option>
                                    <option value="Normal" @if ($dataInfo->type == 'Normal') selected @endif>Normal
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group" id="parent_input">
                                <strong>Parent Category</strong>
                                <select class="form-control custom-input" name="parent_id" id="parent_id">
                                    <option value="">--Select A Parent Category--</option>
                                    @foreach ($categories as $categoryInfo)
                                        <option value="{{ $categoryInfo->id }}"
                                            @if ($dataInfo->parent_id == $categoryInfo->id) selected @endif>
                                            {{ $categoryInfo->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Image</strong>
                                <input type="file" name="image" class="form-control custom-input"
                                    placeholder="Category Image">
                                @if ($errors->has('image'))
                                    <span class="error">{{ $errors->first('image') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Title</strong>
                                <input type="text" class="form-control custom-input" name="name" id="category_title"
                                    required placeholder="Type Category Name" value="{{ $dataInfo->name }}" />
                                @if ($errors->has('name'))
                                    <span class="error">{{ $errors->first('name') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Slug</strong>
                                <input type="text" class="form-control custom-input" name="slug" id="slug"
                                    placeholder="Type Slug Here" value="{{ $dataInfo->slug }}" />
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Meta Title</strong>
                                <input type="text" class="form-control custom-input" name="meta_title" id="meta_title"
                                    placeholder="Type Meta Title" value="{{ $dataInfo->meta_title }}" />
                                @if ($errors->has('meta_title'))
                                    <span class="error">{{ $errors->first('meta_title') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Meta Keyword</strong>
                                <input type="text" class="form-control custom-input" name="meta_keywords"
                                    id="meta_keywords" placeholder="Type Meta Keyword"
                                    value="{{ $dataInfo->meta_keywords }}" />
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Tagline</strong>
                                <input type="text" class="form-control custom-input" name="tagline" id="tagline"
                                    placeholder="Category Tag line " value="{{$dataInfo->tagline}}" />
                            </div>
                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Meta Description</strong>
                                <textarea required class="form-control custom-input" name="meta_description" id="meta_description" rows="5"
                                    placeholder="Target Description">{{ $dataInfo->meta_description }}</textarea>
                            </div>
                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Description</strong>
                                <textarea class="form-control custom-input" name="description" id="description" rows="5"
                                    placeholder="Description">{!!$dataInfo->description!!}</textarea>
                            </div>

                            <div class="col-12 d-flex flex-row-reverse">
                                <button class="btn btn-primary btn-icon" id="save-btn" type="submit">
                                    <i data-feather='save'></i> Update
                                </button>
                                <a href="{{ route('admin.category.index') }}" class="btn btn-warning btn-icon mr-1">
                                    <i data-feather='refresh-ccw'></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div> <!-- end col -->
        </div>
    </div>
@endsection

<!-- Add this part at the end of your existing JavaScript code -->
@push('js')
    <script type="text/javascript">
        $('#category_title').keyup(function(e) {
            $('#meta_title').val(convertToSlug($(this).val()));
            $('#slug').val(convertToSlug($(this).val()));
            $('#meta_description').val(convertToSlug($(this).val()));
        });

        function convertToSlug(Text) {
            return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        }

        // Initial setup based on the selected category type
        // $('#parent_input').hide();
        if ($('#category_type').val() !== 'Main') {
            $('#parent_input').show();
        }

        // Show/hide parent input based on category type change
        $('#category_type').on('change', function() {
            if (this.value === 'Main') {
                $("#parent_id").val("");
                $('#parent_input').hide();
            } else {
                $('#parent_input').show();
            }
        });
    </script>

    <script src="https://cdn.ckeditor.com/4.20.0/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('description', {
            filebrowserUploadUrl: "{{ route('admin.imageUpload', ['_token' => csrf_token()]) }}",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "300px",
            toolbar: [{
                    name: 'document',
                    items: ['Preview']
                },
                {
                    name: 'clipboard',
                    items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo']
                },
                {
                    name: 'editing',
                    items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt']
                },
                {
                    name: 'insert',
                    items: ['Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar', 'PageBreak']
                },
                '/',
                {
                    name: 'styles',
                    items: ['Styles', 'Format']
                },
                {
                    name: 'basicstyles',
                    items: ['Bold', 'Italic', 'Strike', '-', 'RemoveFormat']
                },
                {
                    name: 'paragraph',
                    items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', 'list',
                        'blocks', 'align', 'bidi', 'paragraph', 'justify', 'left', 'right'
                    ]
                },
                {
                    name: 'links',
                    items: ['Link', 'Unlink', 'Anchor']
                },
                {
                    name: 'tools',
                    items: ['Maximize', '-', 'About']
                },

            ],

            // extraPlugins:["justify"]
        });
    </script>
@endpush
