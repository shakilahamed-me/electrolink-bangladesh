@extends('admins.layouts.master')
@section('title', 'Feature Edit')
@section('content')

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Feature Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.feature.index') }}">
                        <i data-feather="list"></i> List View
                    </a>
                </div>
            </div>

            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.feature.update') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{ $dataInfo->id }}">

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Title</strong>
                                <input type="text" class="form-control custom-input" name="title" id="title"
                                    required placeholder="Enter Title" value="{{ $dataInfo->title }}" />
                                @error('title')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Slug</strong>
                                <input type="text" class="form-control custom-input" id="slug" name="slug"
                                    required placeholder="Type slug" value="{{ $dataInfo->slug }}" />
                                @error('slug')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>



                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Type</strong>
                                <select class="form-control custom-input" name="type" required>
                                    <option value="">-- Select A Type --</option>
                                    <option value="Feature" {{ $dataInfo->type == 'Feature' ? 'selected' : '' }}>Feature
                                    </option>
                                    <option value="Matters" {{ $dataInfo->type == 'Matters' ? 'selected' : '' }}>Matters
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Image</strong>

                                <div class="d-flex">
                                    <input type="file" name="image" class="form-control custom-input"
                                        onchange="previewImage(event)" placeholder="blog image" style="width:90%">
                                        @if ($errors->has('image'))
                                        <span class="error">{{ $errors->first('image') }}</span>
                                        @endif

                                        <img id="image-preview"
                                        src="{{ $dataInfo->image ? asset($dataInfo->image) : asset('no-image.png') }}"
                                        alt="Image Preview"
                                        style="display:block; margin-left:10px; height:50px; width:50px; border:1px solid #ccc; padding:3px; border-radius:5px;" />
                                    </div>
                                    <small>Image Recommended Size: 45x145px</small>
                            </div>

                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Description</strong>
                                <textarea class="form-control custom-input" name="description" id="description" placeholder="Type description">{{ $dataInfo->description }}</textarea>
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
        </div> <!-- end row -->
    </div>

@endsection


@push('js')
    <script src="https://cdn.ckeditor.com/4.20.0/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('description', {
            filebrowserUploadUrl: "{{ route('admin.imageUpload', ['_token' => csrf_token()]) }}",
            filebrowserUploadMethod: 'form',
            width: "100%",
            height: "200px",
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

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const output = document.getElementById('image-preview');
                output.src = reader.result;
                output.style.display('block');

            }
            if (event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>

    <script type="text/javascript">
        $('#title').keyup(function(e) {
            $('#slug').val(convertToSlug($(this).val()));
        });

        function convertToSlug(Text) {
            return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        }
    </script>
@endpush
