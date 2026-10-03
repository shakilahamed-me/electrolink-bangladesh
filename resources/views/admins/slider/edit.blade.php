@extends('admins.layouts.master')
@section('title', 'Slider Edit')
@section('content')
    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Slider Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.slider.index') }}"> <i
                            data-feather="list"></i>List View</a>
                </div>
            </div>
            <div class="row">
                <div class="col-12" id="basic-table">
                    <div class="card-body">
                        <form class="row" id="ajax_form"
                            action="{{ route('admin.slider.update', ['id' => $dataInfo->id ?? '']) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ $dataInfo->id ?? '' }}" name="id" />
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Title</strong>
                                <input type="text" class="form-control custom-input" name="title"
                                    value="{{ $dataInfo->title }}" required placeholder="Type Slider Name" />
                                @if ($errors->has('title'))
                                    <span class="error">{{ $errors->first('title') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Tagline</strong>
                                <input type="text" class="form-control custom-input" name="tagline"
                                    value="{{ $dataInfo->tagline }}" placeholder="Type Slider Tagline" />
                                @if ($errors->has('tagline'))
                                    <span class="error">{{ $errors->first('tagline') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Caption</strong>
                                <input type="text" class="form-control custom-input" name="caption"
                                    value="{{ $dataInfo->caption }}" placeholder="Type Slider Caption" />
                                @if ($errors->has('caption'))
                                    <span class="error">{{ $errors->first('caption') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Button Url</strong>
                                <input type="url" class="form-control custom-input" name="button_url"
                                    value="{{ $dataInfo->button_url }}" placeholder="Button Url Here" />
                                @if ($errors->has('button_url'))
                                    <span class="error">{{ $errors->first('button_url') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Button Text</strong>
                                <input type="text" class="form-control custom-input" name="button_text"
                                    value="{{ $dataInfo->button_text }}" placeholder="Button Text Here" />
                                @if ($errors->has('button_text'))
                                    <span class="error">{{ $errors->first('button_text') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Button Url2</strong>
                                <input type="url" class="form-control custom-input" name="button_url2"
                                    value="{{ $dataInfo->button_url2 }}" placeholder="Button Url Here" />
                                @if ($errors->has('button_url2'))
                                    <span class="error">{{ $errors->first('button_url2') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Button Text2</strong>
                                <input type="text" class="form-control custom-input" name="button_text2"
                                    value="{{ $dataInfo->button_text2 }}" placeholder="Button Text Here" />
                                @if ($errors->has('button_text2'))
                                    <span class="error">{{ $errors->first('button_text2') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Url Type</strong>
                                <select class="form-control custom-input" name="url_type" id="">
                                    <option value="">--Select A Url Type--</option>
                                    <option value="_self" {{ $dataInfo->url_type == '_self' ? 'selected' : '' }}>Self
                                        Window</option>
                                    <option value="_blank" {{ $dataInfo->url_type == '_blank' ? 'selected' : '' }}>Blank
                                        Window</option>
                                    <option value="_top" {{ $dataInfo->url_type == '_top' ? 'selected' : '' }}>Top Window
                                    </option>
                                    <option value="_parent" {{ $dataInfo->url_type == '_parent' ? 'selected' : '' }}>Parent
                                        Window</option>
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Sorting</strong>
                                <input type="number" required class="form-control custom-input" name="sorting"
                                    value="{{ $dataInfo->sorting }}" placeholder="Type Sorting">
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Slider</strong>
                                <input type="file" name="slider" class="form-control custom-input"
                                    placeholder="Slider Image" onchange="previewImage(event)">
                                <small class="text-muted">Required size: 1920x930 px</small>
                                @if ($errors->has('slider'))
                                    <span class="error">{{ $errors->first('slider') }}</span>
                                @endif

                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong></strong>
                                    <img id="image-preview"
                                    src="{{ $dataInfo->slider ? asset($dataInfo->slider) : asset('no-image.png') }}"
                                    alt="Image Preview"
                                    style="display:block; margin-left:10px; margin-top:10px; height:100px; width:100px; border:1px solid #ccc; padding:3px; border-radius:5px;" />

                            </div>

                            <div class="col-md-12 col-sm-12 form-group d-none">
                                <strong>Description</strong>
                                <textarea class="form-control custom-input" name="description" rows="3" placeholder="Description">{{ $dataInfo->description }}</textarea>
                            </div>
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
        </div> <!-- end row -->
    </div>
@endsection

@push('js')
    <script>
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
    </script>
@endpush
