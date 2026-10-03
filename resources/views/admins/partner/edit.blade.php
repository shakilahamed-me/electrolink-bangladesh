@extends('admins.layouts.master')
@section('title', 'Partner Edit')
@section('content')

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Partner Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.partner.index') }}"> <i
                            data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.partner.update', $dataInfo->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Partner Name</strong>
                                <input type="text" class="form-control custom-input" name="name"
                                    placeholder="Partner Name" value="{{ $dataInfo->name }}" />
                                @if ($errors->has('name'))
                                    <span class="error">{{ $errors->first('name') }}</span>
                                @endif
                            </div>

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Sorting</strong>
                                <input type="number" class="form-control custom-input" name="sorting"
                                    placeholder="Sorting" value="{{ $dataInfo->sorting }}" />
                            </div>

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Link (URL)</strong>
                                <input type="url" class="form-control custom-input" name="link" placeholder="https://example.com" value="{{ $dataInfo->link }}" />
                                @if ($errors->has('link'))
                                    <span class="error">{{ $errors->first('link') }}</span>
                                @endif
                            </div>

                            <div class="col-md-6 col-sm-6 form-group">
                                <strong>Logo</strong>
                                <div class="d-flex">
                                    <input type="file" name="logo" class="form-control custom-input"
                                        placeholder="Partner Logo" onchange="previewImage(event)" style="max-width: 88%">
                                    <img id="image-preview" src="{{ $dataInfo->logo }}" alt="Image Preview"
                                        style="display: {{ $dataInfo->logo ? 'block' : 'none' }}; margin-left: 10px; height: 50px; width:100px; border:1px solid #ccc; padding:3px; border-radius:5px; object-fit: contain;" />

                                    @if ($errors->has('logo'))
                                        <span class="error">{{ $errors->first('logo') }}</span>
                                    @endif
                                </div>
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
            </div>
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
        if( input.files && input.files[0]){
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
