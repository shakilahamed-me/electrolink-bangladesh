@extends('admins.layouts.master')
@section('title', 'FAQ Edit')
@section('content')

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">FAQ Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm" href="{{ route('admin.faq.index') }}"> <i
                            data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.faq.update') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ $dataInfo->id }}" name="id">
                            <div class="col-md-4 col-sm-6 form-group">
                                <label>Type</label>
                                <select name="type" id="type" class="form-control">
                                    <option value="">--Select Type--</option>
                                    <option value="Product" {{ (isset($module) && $module == 'Product') ? 'selected' : '' }}>Product</option>
                                    <option value="Industry" {{ (isset($module) && $module == 'Industry') ? 'selected' : '' }}>Industry</option>
                                    <option value="Solution" {{ (isset($module) && $module == 'Solution') ? 'selected' : '' }}>Solution</option>
                                    <option value="Resource" {{ (isset($module) && $module == 'Resource') ? 'selected' : '' }}>Resource</option>
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <label>Main Category</label>
                                <select name="main_category_id" id="main_category_id" class="form-control">
                                    <option value="">--Select Main Category--</option>
                                    @foreach ($mainCategories as $category)
                                        <option value="{{ $category->id }}" {{ (isset($mainCategoryId) && $mainCategoryId == $category->id) ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group" id="sub_category_wrapper" style="display: {{ (isset($module) && $module == 'Product') ? 'block' : 'none' }};">
                                <label>Sub Category</label>
                                <select name="category_id" id="category_id" class="form-control">
                                    <option value="">--Select Sub Category--</option>
                                    {{-- Populated via AJAX --}}
                                </select>
                            </div>


                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Question</strong>
                                <textarea class="form-control custom-input" id="question" name="question" rows="3" required
                                    placeholder="Question">{{ $dataInfo->question }}</textarea>
                                @if ($errors->has('question'))
                                    <span class="error">{{ $errors->first('question') }}</span>
                                @endif
                            </div>

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Answer</strong>
                                <textarea class="form-control custom-input" id="answer" name="answer" rows="4" required placeholder="Answer">{{ $dataInfo->answer }}</textarea>
                                @if ($errors->has('answer'))
                                    <span class="error">{{ $errors->first('answer') }}</span>
                                @endif
                            </div>

                            <div class="col-md-6 col-sm-6 form-group d-none">
                                <strong>Slug</strong>
                                <input type="text" class="form-control custom-input" name="slug" id="slug"
                                    value="{{ $dataInfo->slug }}" placeholder="Slug" required />
                                @if ($errors->has('slug'))
                                    <span class="error">{{ $errors->first('slug') }}</span>
                                @endif
                            </div>
                            <div class="col-md-6 col-sm-6 form-group d-none">
                                <strong>Meta Title</strong>
                                <input type="text" class="form-control custom-input" name="meta_title"
                                    value="{{ $dataInfo->meta_title }}" placeholder="Meta Title" />
                            </div>
                            <div class="col-md-6 col-sm-6 form-group d-none">
                                <strong>Meta Keywords</strong>
                                <input type="text" class="form-control custom-input" name="meta_keywords"
                                    value="{{ $dataInfo->meta_keywords }}" placeholder="Meta Keywords" />
                            </div>
                            <div class="col-md-6 col-sm-6 form-group d-none">
                                <strong>Sorting</strong>
                                <input type="number" class="form-control custom-input" name="sorting"
                                    value="{{ $dataInfo->sorting }}" />
                            </div>

                            <div class="col-md-12 form-group d-none">
                                <strong>Meta Description</strong>
                                <textarea name="meta_description" class="form-control custom-input" rows="3" placeholder="Meta Description">{{ $dataInfo->meta_description }}</textarea>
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
        </div>
    </div>
@endsection

@push('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript">
        $('#question').keyup(function(e) {
            $('#slug').val(convertToSlug($(this).val()));
        });
        function convertToSlug(Text) {
            return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        }

        $(document).ready(function() {
            // Determine IDs
            let mainCategoryId = '{{ $mainCategoryId ?? '' }}';
            let dataCategoryId = '{{ $dataInfo->category_id ?? '' }}';

            // If mainCategoryId != dataCategoryId, then dataCategoryId IS the Sub ID.
            let currentSubId = (mainCategoryId != dataCategoryId) ? dataCategoryId : '';

            // Load Main Categories function
            function loadMainCategories(module, selectedId = null) {
                 $('#main_category_id').empty().append('<option value="">--Select Main Category--</option>');
                 $('#category_id').empty().append('<option value="">--Select Sub Category--</option>');

                 if(module) {
                      $.ajax({
                        url: "{{ route('admin.category.getMainCategoriesByModule') }}",
                        type: "GET",
                        data: { module: module },
                        success: function(response) {
                            $.each(response, function(key, value) {
                                let isSelected = (value.id == selectedId) ? 'selected' : '';
                                $('#main_category_id').append('<option value="' + value.id + '" ' + isSelected + '>' + value.name + '</option>');
                            });
                        }
                    });
                 }
            }

            // Load Sub Categories function
            function loadSubCategories(parentId, selectedId = null) {
                $('#category_id').empty().append('<option value="">--Select Sub Category--</option>');
                
                if (parentId) {
                    $.ajax({
                        url: "{{ route('admin.category.getSubCategories') }}",
                        type: "GET",
                        data: { parent_id: parentId },
                        success: function(response) {
                            $.each(response, function(key, value) {
                                let isSelected = (value.id == selectedId) ? 'selected' : '';
                                $('#category_id').append('<option value="' + value.id + '" ' + isSelected + '>' + value.name + '</option>');
                            });
                        }
                    });
                }
            }

            // Initial Load
            if (mainCategoryId) {
                loadSubCategories(mainCategoryId, currentSubId);
            }

            // Event Listeners
            $('#type').change(function() {
                let module = $(this).val();
                if (module === 'Product') {
                    $('#sub_category_wrapper').show();
                } else {
                    $('#sub_category_wrapper').hide();
                }
                loadMainCategories(module);
            });

            $('#main_category_id').change(function() {
                let id = $(this).val();
                loadSubCategories(id);
            });
        });
    </script>
@endpush
