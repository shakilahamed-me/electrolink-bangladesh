@extends('admins.layouts.master')
@section('title', 'Child Category Edit')
@section('content')
    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Child Category Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm" href="{{ session('category_index_url', route(($routePrefix ?? 'admin') . '.category.child.index')) }}"> <i
                            data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.category.update') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ $dataInfo->id }}" name="id">

                            <input type="hidden" name="type" value="{{ $dataInfo->type }}">
                            <div class="col-md-4 col-sm-6 form-group" id="parent_input">
                                <label class="form-label">Main Category <span class="text-danger">*</span></label>
                                {{-- Main Category Select --}}
                                <select name="main_category" id="main_category" class="form-control">
                                    <option value="">--Select Main Category--</option>
                                    @foreach ($mainCategories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $mainCategoryId == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group" id="parent_input">
                                <label class="form-label">Sub Category <span class="text-danger">*</span></label>
                                <select name="parent_id" id="sub_category" class="form-control">
                                    <option value="">--Select Sub Category--</option>
                                </select>
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <label class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control custom-input" name="name" id="category_title"
                                    required placeholder="Enter Category Name" value="{{ $dataInfo->name }}" />
                                @if ($errors->has('name'))
                                    <span class="error">{{ $errors->first('name') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Slug</strong>
                                <input type="text" class="form-control custom-input" name="slug" id="slug"
                                    placeholder="Enter Slug Here" value="{{ $dataInfo->slug }}" />
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Meta Title</strong>
                                <input type="text" class="form-control custom-input" name="meta_title" id="meta_title"
                                    placeholder="Enter Meta Title" value="{{ $dataInfo->meta_title }}" />
                                @if ($errors->has('meta_title'))
                                    <span class="error">{{ $errors->first('meta_title') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Meta Keyword</strong>
                                <input type="text" class="form-control custom-input" name="meta_keywords"
                                    id="meta_keywords" placeholder="Enter Meta Keyword"
                                    value="{{ $dataInfo->meta_keywords }}" />
                            </div>
                            <div class="col-md-4 col-sm-6 form-group d-none">
                                <strong>Tagline</strong>
                                <input type="text" class="form-control custom-input" name="tagline" id="tagline"
                                    placeholder="Category Tag line " value="{{ $dataInfo->tagline }}" />
                            </div>

                            <div class="col-md-4 col-sm-6 form-group d-none" id="image_field">
                                <strong>Image</strong>
                                <div class="d-flex align-items-center">
                                    <div style="width: 88%;">
                                        <input type="file" name="image" class="form-control custom-input"
                                            placeholder="Category Image" onchange="previewImage(event)">
                                        @if ($errors->has('image'))
                                            <span class="error">{{ $errors->first('image') }}</span>
                                        @endif
                                    </div>
                                    <div style="width: 12%; text-align: center;">
                                        <img id="image-preview"
                                            src="{{ $dataInfo->image ? asset($dataInfo->image) : asset('no-image.png') }}"
                                            alt="Image Preview"
                                            style="display:block; margin-left:10px; height:50px; width:50px; border:1px solid #ccc; padding:3px; border-radius:5px;" />
                                    </div>
                                </div>
                                <small class="text-muted">Required size: 1040x694 px</small>
                            </div>

                            <div class="col-md-12 col-sm-6 form-group">
                                <label class="form-label">Meta Description <span class="text-danger">*</span></label>
                                <textarea required class="form-control custom-input" name="meta_description" id="meta_description" rows="5"
                                    placeholder="Enter Target Description">{{ $dataInfo->meta_description }}</textarea>
                            </div>

                            <div class="col-md-12 col-sm-6 form-group">
                                <label class="form-label">Description</label>
                                <textarea class="form-control custom-input" name="description" id="description" rows="5"
                                    placeholder="Description">{!! $dataInfo->description !!}</textarea>
                            </div>

                            <div class="col-md-12 mt-2">
                                <div class="card border">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                        <h4 class="mb-0">Frequently Asked Questions (FAQs)</h4>
                                        <button type="button" class="btn btn-sm btn-success add-faq">
                                            <i data-feather="plus"></i> Add FAQ
                                        </button>
                                    </div>
                                    <div class="card-body">
                                        <div id="faq-container">
                                            @foreach($dataInfo->faqs as $faq)
                                                <div class="faq-item border p-2 mb-2">
                                                    <div class="row">
                                                        <div class="col-md-11">
                                                            <div class="form-group">
                                                                <label>Question</label>
                                                                <input type="text" name="faq_question[]" class="form-control" value="{{ $faq->question }}" placeholder="Enter Question">
                                                            </div>
                                                            <div class="form-group mb-0">
                                                                <label>Answer</label>
                                                                <textarea name="faq_answer[]" class="form-control" rows="3" placeholder="Enter Answer">{{ $faq->answer }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1 d-flex align-items-center justify-content-center">
                                                            <button type="button" class="btn btn-sm btn-danger remove-faq">
                                                                <i data-feather="trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 d-flex flex-row-reverse mt-2">
                                <button class="btn btn-primary btn-icon" id="save-btn" type="submit">
                                    <i data-feather='save'></i> Update
                                </button>
                                <a href="{{ session('category_index_url', route(($routePrefix ?? 'admin') . '.category.child.index')) }}"
                                    class="btn btn-warning btn-icon mr-1">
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
            $('#slug').val(convertToSlug($(this).val()));
        });

        function convertToSlug(Text) {
            return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        }
    </script>

    <script>
        function loadSubCategories(mainCatId, selectedSubCatId = null) {
            if (mainCatId) {
                $.ajax({
                    url: "{{ route('admin.category.getSubCategories') }}",
                    type: "GET",
                    data: {
                        parent_id: mainCatId
                    },
                    success: function(response) {
                        $('#sub_category').empty();
                        $('#sub_category').append('<option value="">--Select Sub Category--</option>');
                        $.each(response, function(key, value) {
                            let selected = (value.id == selectedSubCatId) ? 'selected' : '';
                            $('#sub_category').append('<option value="' + value.id + '" ' + selected +
                                '>' + value.name + '</option>');
                        });
                    }
                });
            } else {
                $('#sub_category').empty();
                $('#sub_category').append('<option value="">--Select Sub Category--</option>');
            }
        }

        $(document).ready(function() {
            let mainCategoryId = '{{ $mainCategoryId ?? '' }}';
            let selectedSubCategoryId = '{{ $dataInfo->parent_id ?? '' }}';

            if (mainCategoryId) {
                loadSubCategories(mainCategoryId, selectedSubCategoryId);
            }

            $('#main_category').change(function() {
                let mainCatId = $(this).val();
                loadSubCategories(mainCatId);
            });

            // স্লাগ অটো জেনারেট
            $('#category_title').keyup(function() {
                $('#slug').val(convertToSlug($(this).val()));
            });

            function convertToSlug(Text) {
                return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
            }
        });
    </script>


    <script type="text/javascript">
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const output = document.getElementById('image-preview');
                output.src = reader.result;
                output.style.display = 'block';
            };
            if (event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }

        $(document).on('click', '.add-faq', function() {
            let html = `
                <div class="faq-item border p-2 mb-2">
                    <div class="row">
                        <div class="col-md-11">
                            <div class="form-group">
                                <label>Question</label>
                                <input type="text" name="faq_question[]" class="form-control" placeholder="Enter Question">
                            </div>
                            <div class="form-group mb-0">
                                <label>Answer</label>
                                <textarea name="faq_answer[]" class="form-control" rows="3" placeholder="Enter Answer"></textarea>
                            </div>
                        </div>
                        <div class="col-md-1 d-flex align-items-center justify-content-center">
                            <button type="button" class="btn btn-sm btn-danger remove-faq">
                                <i data-feather="trash"></i>
                            </button>
                        </div>
                    </div>
                </div>`;
            $('#faq-container').append(html);
            feather.replace();
        });

        $(document).on('click', '.remove-faq', function() {
            $(this).closest('.faq-item').remove();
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
        });
    </script>
@endpush
