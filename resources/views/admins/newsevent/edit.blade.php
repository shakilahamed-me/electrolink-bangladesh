@extends('admins.layouts.master')
@section('title', 'News Event Edit')
@section('content')

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">News Event Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.newsevent.index') }}">
                        <i data-feather="list"></i> List View
                    </a>
                </div>
            </div>

            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.newsevent.update') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{ $dataInfo->id }}">

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Title</strong>
                                <input type="text" class="form-control custom-input" name="title" id="newsevent_title"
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
                                <strong>Category</strong>
                                <select class="form-control custom-input" name="category" required>
                                    <option value="">-- Select A Category --</option>
                                    <option value="Product" {{ $dataInfo->category == 'Product' ? 'selected' : '' }}>Product
                                    </option>
                                    <option value="Corporate" {{ $dataInfo->category == 'Corporate' ? 'selected' : '' }}>
                                        Corporate</option>
                                    <option value="News" {{ $dataInfo->category == 'News' ? 'selected' : '' }}>News
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Type</strong>
                                <select class="form-control custom-input" name="type" required>
                                    <option value="">-- Select A Type --</option>
                                    <option value="News" {{ $dataInfo->type == 'News' ? 'selected' : '' }}>News</option>
                                    <option value="Event" {{ $dataInfo->type == 'Event' ? 'selected' : '' }}>Event
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Date</strong>
                                <input type="date" class="form-control custom-input" name="date"
                                    value="{{ $dataInfo->date ? \Carbon\Carbon::parse($dataInfo->date)->format('Y-m-d') : '' }}"
                                    placeholder="Type Date" />
                                @error('date')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Meta Title</strong>
                                <input type="text" class="form-control custom-input" name="meta_title" id="meta_title"
                                    placeholder="Type Meta Title" value="{{ $dataInfo->meta_title }}" />
                                @error('meta_title')
                                    <span class="error">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Meta Keyword</strong>
                                <input type="text" class="form-control custom-input" name="meta_keywords"
                                    id="meta_keywords" placeholder="Type Meta Keyword"
                                    value="{{ $dataInfo->meta_keywords }}" />
                            </div>

                            <div class="col-md-12 col-sm-6 form-group">
                                <strong>Meta Description</strong>
                                <textarea required class="form-control custom-input" name="meta_description" id="meta_description" rows="5"
                                    placeholder="Target Description">{{ $dataInfo->meta_description }}</textarea>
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
            height: "600px",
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

    <script type="text/javascript">
        $('#newsevent_title').keyup(function(e) {
            $('#slug').val(convertToSlug($(this).val()));
        });

        function convertToSlug(Text) {
            return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        }
    </script>
@endpush
