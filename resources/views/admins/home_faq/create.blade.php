@extends('admins.layouts.master')
@section('title', 'Home FAQ Create')
@section('content')

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Home FAQ Create</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.homeFaq.index') }}"> <i
                            data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.homeFaq.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                             <div class="col-md-12 form-group">
                                <strong>Question</strong>
                                <textarea class="form-control custom-input" id="question" name="question" rows="2" required
                                    placeholder="Question"></textarea>
                                @if ($errors->has('question'))
                                    <span class="error">{{ $errors->first('question') }}</span>
                                @endif
                            </div>

                            <div class="col-md-12 form-group">
                                <strong>Answer</strong>
                                <textarea class="form-control custom-input" id="answer" name="answer" rows="4" required placeholder="Answer"></textarea>
                                @if ($errors->has('answer'))
                                    <span class="error">{{ $errors->first('answer') }}</span>
                                @endif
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
        </div>
    </div>
@endsection
@push('js')
    <script type="text/javascript">
        $('#question').keyup(function(e) {
            $('#slug').val(convertToSlug($(this).val()));
        });

        function convertToSlug(Text) {
            return Text.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
        }
    </script>

@endpush
