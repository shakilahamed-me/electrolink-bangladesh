@extends('admins.layouts.master')
@section('title', 'Customer Edit')
@section('content')
    {{--    {{ dd($dataInfo) }} --}}
    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8">
                    <h2 class="content-header-title float-left mb-0">Customer Edit</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse">
                    <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.customer.index') }}"> <i data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form"
                            action="{{ route('admin.customer.update', ['id' => $dataInfo->id]) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ $dataInfo->id }}" name="id">
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Name</strong>
                                <input type="text" class="form-control custom-input" name="name"
                                    value="{{ $dataInfo->name }}" id="customer_title" required
                                    placeholder="Type Customer Name" />
                                @if ($errors->has('name'))
                                    <span class="error">{{ $errors->first('name') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-grou">
                                <strong>Email</strong>
                                <input type="email" class="form-control custom-input" name="email"
                                    value="{{ $dataInfo->email }}" id="email" placeholder="Type Customer Email Here" />
                                @if ($errors->has('email'))
                                    <span class="error">{{ $errors->first('email') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Phone</strong>
                                <input type="number" class="form-control custom-input" name="phone"
                                    value="{{ $dataInfo->phone }}" id="phone" placeholder="Type Phone Number" />
                                @if ($errors->has('phone'))
                                    <span class="error">{{ $errors->first('phone') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group input-with-post-icon datepicker"
                                id="date-picker-example">
                                <strong>Date of Birth</strong>
                                <input type="date" name="dob" value="{{ $dataInfo->dob }}" placeholder="Choose Date"
                                    class="form-control custom-input" id="datepicker">
                                @if ($errors->has('dob'))
                                    <span class="dob">{{ $errors->first('dob') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Image</strong>
                                <input type="file" name="photo" class="form-control custom-input"
                                    placeholder="Customer Image">
                                @if ($errors->has('photo'))
                                    <span class="error">{{ $errors->first('photo') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Password</strong>
                                <input type="password" class="form-control custom-input" name="password"
                                    value="{{ $dataInfo->password }}" id="password" placeholder="Type password">
                                @if ($errors->has('password'))
                                    <span class="error">{{ $errors->first('password') }}</span>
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
        </div> <!-- end row -->
    </div>
@endsection

@push('js')
    <script type="text/javascript">
        $(function() {
            $('.datepicker').datepicker({
                language: "es",
                autoclose: true,
                format: "dd/mm/yyyy"
            });
        });
    </script>
@endpush
