@extends('admins.layouts.master')

@section('title', 'Our Business Page')

@section('content')
    <div class="content-wrapper">
        <div class="content-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header border-bottom">
                            <h4 class="card-title">Edit Business Page Sections</h4>
                        </div>
                        <div class="card-body pt-2">
                            <!-- Tab Navigation -->
                            <ul class="nav nav-tabs mb-3" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link {{ request('type', 'Our Business') == 'Our Business' ? 'active' : '' }}" 
                                       href="{{ route('admin.ourBusiness.index', ['type' => 'Our Business']) }}">
                                        <i data-feather="briefcase"></i> Main Business Page
                                    </a>
                                </li>
                                @for($i=1; $i<=4; $i++)
                                <li class="nav-item">
                                    <a class="nav-link {{ request('type') == 'Pillar '.$i ? 'active' : '' }}" 
                                       href="{{ route('admin.ourBusiness.index', ['type' => 'Pillar '.$i]) }}">
                                        <i data-feather="layers"></i> Pillar {{ $i }}
                                    </a>
                                </li>
                                @endfor
                            </ul>

                            <form id="ourBusinessForm" method="POST" action="{{ route('admin.ourBusiness.store') }}" 
                                  enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" value="{{ $dataInfo->id ?? '' }}" name="id" />
                                <input type="hidden" value="{{ request('type', 'Our Business') }}" name="type" />

                                <div class="row">
                                    <div class="col-md-6 col-sm-12 form-group mb-2">
                                        <strong>Title</strong>
                                        <input type="text" class="form-control" name="title"
                                            value="{{ $dataInfo->title ?? '' }}" required placeholder="Type Section Title" />
                                    </div>

                                    <div class="col-md-6 col-sm-12 form-group mb-2">
                                        <strong>Sub Title (Optional)</strong>
                                        <input type="text" class="form-control" name="sub_title"
                                            value="{{ $dataInfo->sub_title ?? '' }}" placeholder="Type Sub Title" />
                                    </div>

                                    <div class="col-md-12 col-sm-12 form-group mb-2">
                                        <strong>Image</strong>
                                        <input type="file" class="form-control" name="image" />
                                        @if(isset($dataInfo->image) && $dataInfo->image)
                                            <div class="mt-1">
                                                <img src="{{ asset($dataInfo->image) }}" width="150" class="rounded shadow-sm" />
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="col-md-12 col-sm-12 form-group mb-2">
                                        <strong>Description / Content</strong>
                                        <textarea class="form-control editor" name="description" rows="10">{{ $dataInfo->description ?? '' }}</textarea>
                                    </div>

                                    @if(request('type', 'Our Business') == 'Our Business')
                                    <hr class="my-2" />
                                    <h4 class="mb-1">SEO Metadata</h4>

                                    <div class="col-md-6 col-sm-12 form-group mb-2">
                                        <strong>Meta Title</strong>
                                        <input type="text" class="form-control" name="meta_title"
                                            value="{{ $dataInfo->meta_title ?? '' }}" />
                                    </div>

                                    <div class="col-md-6 col-sm-12 form-group mb-2">
                                        <strong>Meta Keywords</strong>
                                        <input type="text" class="form-control" name="meta_keywords"
                                            value="{{ $dataInfo->meta_keywords ?? '' }}" />
                                    </div>

                                    <div class="col-md-12 col-sm-12 form-group mb-3">
                                        <strong>Meta Description</strong>
                                        <textarea class="form-control" name="meta_description" rows="3">{{ $dataInfo->meta_description ?? '' }}</textarea>
                                    </div>
                                    @endif

                                    <div class="col-12 text-center mt-2">
                                        <button type="submit" class="btn btn-primary me-1">Save Changes</button>
                                        <button type="reset" class="btn btn-outline-secondary">Reset</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
    <script>
        $(document).ready(function() {
            if ($(".editor").length > 0) {
                $('.editor').each(function() {
                    CKEDITOR.replace($(this).attr('name'));
                });
            }

            $("#ourBusinessForm").on("submit", function(e) {
                e.preventDefault();
                for (instance in CKEDITOR.instances) {
                    CKEDITOR.instances[instance].updateElement();
                }

                let formData = new FormData(this);
                let url = $(this).attr("action");

                $.ajax({
                    type: "POST",
                    url: url,
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        if (res.status === 'success') {
                            toastr.success(res.message);
                        } else {
                            toastr.warning(res.message);
                        }
                    },
                    error: function(err) {
                        toastr.error("Something went wrong!");
                    }
                });
            });
        });
    </script>
@endpush
