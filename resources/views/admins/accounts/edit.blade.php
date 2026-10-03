@extends('admins.layouts.master')
@section('title', 'Edit Account')
@section('content')

<div class="content-body">
    <div class="card">
    <div class="page-header">
        <div class="col-8">
            <h2 class="content-header-title float-left mb-0">Edit Account</h2>
        </div>
        <div class="col-4 d-flex flex-row-reverse">
            <a class="btn btn-primary btn-round btn-sm" href="{{ route('admin.account.index') }}"> <i data-feather="list"></i> List View</a>
        </div>
    </div>
    <div class="row" id="basic-table">
            <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.account.update') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Account Holder Name</strong>
                                <input type="hidden" name="id" value="{{  $dataInfo->id }}">
                                <input type="text" class="form-control custom-input" name="account_holder_name" required
                                    value="{{ old('account_holder_name',  $dataInfo->account_holder_name) }}" />
                                @if($errors->has('account_holder_name'))
                                    <span class="error">{{ $errors->first('account_holder_name') }}</span>
                                @endif
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Account Number</strong>
                                <input type="text" required class="form-control custom-input" name="account_number"
                                    value="{{ old('account_number',  $dataInfo->account_number) }}" />
                                @if($errors->has('account_number'))
                                    <span class="error">{{ $errors->first('account_number') }}</span>
                                @endif
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Branch</strong>
                                <input type="text" required class="form-control custom-input" name="branch"
                                    value="{{ old('branch',  $dataInfo->branch) }}" />
                                @if($errors->has('branch'))
                                    <span class="error">{{ $errors->first('branch') }}</span>
                                @endif
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Routing Number</strong>
                                <input type="text" required class="form-control custom-input" name="routing_number"
                                    value="{{ old('routing_number',  $dataInfo->routing_number) }}" />
                                @if($errors->has('routing_number'))
                                    <span class="error">{{ $errors->first('routing_number') }}</span>
                                @endif
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Account Type</strong>
                                <select class="form-control custom-input" name="account_type" required>
                                    <option value="">-- Select an Account Type --</option>
                                    @foreach ($accountTypes as $key => $accountType)
                                        <option value="{{ $accountType }}" {{ old('account_type',  $dataInfo->account_type) === $accountType ? 'selected' : '' }}>
                                            {{ $accountType }}
                                        </option>
                                    @endforeach
                                </select>
                                @if($errors->has('account_type'))
                                    <span class="error">{{ $errors->first('account_type') }}</span>
                                @endif
                            </div>

                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>User Type</strong>
                                <select class="form-control custom-input" name="user_type">
                                    <option value="Admin" {{ old('user_type',  $dataInfo->user_type) === 'Admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="Customer" {{ old('user_type',  $dataInfo->user_type) === 'Customer' ? 'selected' : '' }}>Customer</option>
                                </select>
                                @if($errors->has('user_type'))
                                    <span class="error">{{ $errors->first('user_type') }}</span>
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
