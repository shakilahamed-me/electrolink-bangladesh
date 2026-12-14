@extends('admins.layouts.master')
@section('title', 'Banner Create')
@section('content')

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8">
                    <h2 class="content-header-title float-left mb-0">Banner Create </h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse">
                    <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.banner.index') }}"> <i data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.banner.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Banner Title</strong>
                                <input type="text" class="form-control custom-input" name="title" required
                                    placeholder="Type Banner Name" />
                                @if ($errors->has('banner'))
                                    <span class="error">{{ $errors->first('banner') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Page Slug / URL</strong>
                                <input type="text" required class="form-control custom-input" name="target_url"
                                    list="banner-target-pages" placeholder="e.g. about-us, products, contact" />
                                <datalist id="banner-target-pages">
                                    <option value="about-us">About Us Page</option>
                                    <option value="our-business">Our Business Page</option>
                                    <option value="products">Products Page</option>
                                    <option value="industries">Industries Page</option>
                                    <option value="solutions">Solutions Page</option>
                                    <option value="resources">Resources Page</option>
                                    <option value="activities">Activities Page</option>
                                    <option value="services">Services Page</option>
                                    <option value="projects">Projects Page</option>
                                    <option value="gallery">Gallery Page</option>
                                    <option value="contact">Contact Page</option>
                                </datalist>
                                @if ($errors->has('target_url'))
                                    <span class="error">{{ $errors->first('target_url') }}</span>
                                @endif
                            </div>
                            {{-- <div class="col-md-4 col-sm-6 form-group">
                                <strong>URL Type</strong>
                                <select class="" name="url_type" id="">
                                    <option value="">--Select A Url Type--</option>
                                    <option value="_self">Self Window</option>
                                    <option value="_blank">Blank Window</option>
                                    <option value="_top">Top Window</option>
                                    <option value="_parent">Parent Window</option>
                                </select>
                            </div> --}}
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Banner</strong>

                                <input type="file" name="banner" class="form-control custom-input"
                                    placeholder="Banner Image" onchange="previewImage(event)">
                                @if ($errors->has('banner'))
                                    <span class="error">{{ $errors->first('banner') }}</span>
                                @endif
                                <small>Image Recommended Size: 1920px x 445px</small>
                            </div>
                            <div class="com-md-4">
                                 <img id="image-preview" src="#" alt="Image Preview"
                                    style="display: none; margin-left: 10px; margin-top:10px; height: 100px; width:100px; border:1px solid #ccc; padding:3px; border-radius:5px;" />
                            </div>
                            {{-- <div class="col-md-8 col-sm-8 form-group">
                                <strong>Description</strong>
                                <textarea name="description" class="form-control custom-input" rows="5" placeholder="Description"></textarea>
                            </div> --}}

                            <div class="col-12 d-flex flex-row-reverse">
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
            </div> <!-- end col -->
        </div>
    </div>
@endsection

@push('js')
    <script>
        function previewImage(event) {
            const input = event.target;
            const reader = new FileReader();

            reader.onload = function() {
                const preview = document.getElementById('image-preview');
                preview.src = reader.result;
                preview.style.display = 'block';
            }

            if (input.files && input.files[0]) {
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endpush
