@extends('admins.layouts.master')
@section('title', 'Account Create')
@section('content')

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8">
                    <h2 class="content-header-title float-left mb-0">Account Create</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse">
                    <a class="btn btn-primary btn-round btn-sm" href="{{ route('admin.account.index') }}"> <i
                            data-feather="list"></i> List View</a>
                </div>
            </div>
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.account.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Account Holder Name</strong>
                                <input type="text" class="form-control custom-input" name="account_holder_name" required
                                    placeholder="Type Account Holder Name" />
                                @if ($errors->has('account_holder_name'))
                                    <span class="error">{{ $errors->first('account_holder_name') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Account Number</strong>
                                <input type="text" required class="form-control custom-input" name="account_number"
                                    placeholder="Account Number" />
                                @if ($errors->has('account_number'))
                                    <span class="error">{{ $errors->first('account_number') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Branch</strong>
                                <input type="text" required class="form-control custom-input" name="branch"
                                    placeholder="Branch" />
                                @if ($errors->has('branch'))
                                    <span class="error">{{ $errors->first('branch') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Routing Number</strong>
                                <input type="text" required class="form-control custom-input" name="routing_number"
                                    placeholder="Routing Number" />
                                @if ($errors->has('routing_number'))
                                    <span class="error">{{ $errors->first('routing_number') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Balance</strong>
                                <input type="number" step="0.01" required class="form-control custom-input"
                                    name="balance" placeholder="Balance" />
                                @if ($errors->has('balance'))
                                    <span class="error">{{ $errors->first('balance') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Opening Balance</strong>
                                <input type="number" step="0.01" required class="form-control custom-input"
                                    name="opening_balance" placeholder="Opening Balance" />
                                @if ($errors->has('opening_balance'))
                                    <span class="error">{{ $errors->first('opening_balance') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>Account Type</strong>
                                <select class="form-control custom-input" name="account_type" required>
                                    <option value="">-- Select an Account Type--</option>
                                    @foreach ($accountTypes as $key => $accountType)
                                        <option value="{{ $accountType }}">{{ $accountType }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('account_type'))
                                    <span class="error">{{ $errors->first('account_type') }}</span>
                                @endif
                            </div>
                            <div class="col-md-4 col-sm-6 form-group">
                                <strong>User Type</strong>
                                <select class="form-control custom-input" name="user_type">
                                    <option value="Admin">Admin</option>
                                    <option value="Customer">Customer</option>
                                </select>
                                @if ($errors->has('user_type'))
                                    <span class="error">{{ $errors->first('user_type') }}</span>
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
