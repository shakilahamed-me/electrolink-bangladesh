@extends('admins.layouts.master')
@section('title','Unit Edit')
@section('content')
    <div class="content-body">
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">
                    <div class="row mb-2 mt-1">
                        <div class="col-8">
                            <h2 class="content-header-title float-left mb-0">Unit Edit</h2>
                        </div>
                        <div class="col-4 d-flex flex-row-reverse">
                            <a class="btn btn-primary btn-round btn-sm " href="{{route('admin.unit.index')}}">List View</a>
                        </div>
                    </div>

                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.unit.update', ['id' => $dataInfo->id]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ $dataInfo->id }}" name="id"/>


                            <div class="col-md-12 col-sm-12 form-group">
                                <strong>Name</strong>
                                <input type="text" class="form-control custom-input" name="name" value="{{ $dataInfo->name }}" id="category_title" required placeholder="Type Category Name"/>
                                @if($errors->has('name'))
                                    <span class="error">{{ $errors->first('name') }}</span>
                                @endif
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
<script type="text/javascript">

        if ( $('#parent_input_show').val() == 'Sub') {
            $('#parent_input').show();
        } else {
            $('#parent_input').hide();
        }

        $('#parent_input_show').on('change', function() {
            if (this.value == 'Sub') {
                $('#parent_input').show();
            } else {
                $('#parent_input').hide();
            }
        });
    </script>
@endpush
