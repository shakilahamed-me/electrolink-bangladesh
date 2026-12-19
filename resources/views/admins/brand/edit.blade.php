@extends('admins.layouts.master')
@section('title', 'Brand Edit')
@section('content')
    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Brand Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm" href="{{ route('admin.brand.index') }}"> <i
                            data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.brand.update') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ $dataInfo->id }}" name="id">

                            <div class="col-md-6 col-sm-12 form-group">
                                <label class="form-label">Brand Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control custom-input" id="brand_title" name="name"
                                    value="{{ $dataInfo->name }}" required placeholder="Enter Brand Name" />
                                @if ($errors->has('name'))
                                    <span class="error">{{ $errors->first('name') }}</span>
                                @endif
                            </div>

                            <div class="col-md-6 col-sm-12 form-group">
                                <label class="form-label">Slug (Auto-generated)</label>
                                <input type="text" class="form-control custom-input" id="slug" name="slug"
                                    value="{{ $dataInfo->slug }}" placeholder="Auto-generated from name" required />
                                @if ($errors->has('slug'))
                                    <span class="error">{{ $errors->first('slug') }}</span>
                                @endif
                            </div>

                            <div class="col-md-4 col-sm-12 form-group">
                                <label class="form-label">Brand Image (Thumbnail)</label>
                                <input type="file" name="logo" class="form-control custom-input" accept="image/*"
                                    onchange="previewImage(event)">
                                <img id="image-preview"
                                    src="{{ $dataInfo->logo ? asset($dataInfo->logo) : asset('no-image.png') }}"
                                    alt="Image Preview"
                                    style="display:{{ $dataInfo->logo ? 'block' : 'none' }}; margin-top:8px; height:52px; width:52px; object-fit:contain; border:1px solid #e7ebef; padding:3px; border-radius:4px;" />
                                @if ($errors->has('logo'))
                                    <span class="error">{{ $errors->first('logo') }}</span>
                                @endif
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <label class="form-label">Display Sort Order (Sequence)</label>
                                <input type="number" class="form-control custom-input" name="sorting"
                                    value="{{ $dataInfo->sorting ?? 0 }}" placeholder="e.g. 1" />
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-control custom-input">
                                    <option value="Active" {{ ($dataInfo->status ?? 'Active') === 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Inactive" {{ ($dataInfo->status ?? '') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>

                            <div class="col-12 d-flex flex-row-reverse mt-2">
                                <button class="btn btn-primary btn-icon" id="save-btn" type="submit">
                                    <i data-feather='save'></i> Update
                                </button>
                                <a href="{{ route('admin.brand.index') }}" class="btn btn-warning btn-icon mr-1">
                                    <i data-feather='refresh-ccw'></i> Cancel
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
    <script type="text/javascript">
        $('#brand_title').keyup(function() {
            $('#slug').val($(this).val().toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, ''));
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
    </script>
@endpush
