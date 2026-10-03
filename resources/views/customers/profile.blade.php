@extends('customers.layouts.master')
@section('description', 'Tools E-commerce')
@section('title', 'Tools')
@section('customer_content')
    <div class="dashboard_main_content">
        <div class="customer_panel_widget">
            <!-- add new product part start -->
            <div class="add_a_new_product">
                <div class="title">
                    <h4>Profile Details</h4>
                </div>
                <div class="add_product_widget mt-3">
                    <div class="add_product_form">

                        <form class="" id="ajax_form" action="{{ route('customer.profile.update') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <input type="hidden" name="id" value="{{ $dataInfo->id ?? '' }}">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="input_groups">
                                        <label>Name </label>
                                        <input type="text" class="form-control custom-input" name="name"
                                            value="{{ $dataInfo->name ?? '' }}" id="product_title" required
                                            placeholder="Name" />
                                        @if ($errors->has('name'))
                                            <span class="error">{{ $errors->first('name') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input_groups">
                                        <label>Phone </label>
                                        <input type="text" class="form-control custom-input" name="phone"
                                            value="{{ $dataInfo->phone ?? '' }}" id="phone" placeholder="phone Here" />
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input_groups">
                                        <label>Email </label>
                                        <input type="email" class="form-control custom-input" name="email"
                                            value="{{ $dataInfo->email ?? '' }}" id="email" placeholder="email Here" />
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="input_groups">
                                        <label>Thumbnail</label>
                                        <input type="file" name="photo" class="form-control custom-input"
                                            placeholder="photo Image">
                                        @if ($errors->has('photo'))
                                            <span class="error">{{ $errors->first('photo') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="input_groups">
                                        <label>Date of Birth</label>
                                        <input type="date" name="dob" class="form-control custom-input"
                                            value="{{ $dataInfo->dob ?? '' }}" placeholder="Date of Birth" required>
                                        @if ($errors->has('dob'))
                                            <span class="error">{{ $errors->first('dob') }}</span>
                                        @endif
                                    </div>
                                </div>


                                @if (!empty($dataInfo->address))
                                    @foreach ($dataInfo->address as $address)
                                        <input type="hidden" name="address_id[]" value="{{ $address->id }}">
                                        <div class="col-lg-12">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="input_groups">
                                                        <label>Address</label>
                                                        <textarea name="address[]" style="height: 135px;" class="form-control custom-input">{{ $address->address }}</textarea>
                                                        @if ($errors->has('address'))
                                                            <span class="error">{{ $errors->first('address') }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="row">
                                                        <div class="input_groups col-md-12">
                                                            <label>Address Type</label>
                                                            <select class="form-control custom-input" name="address_type[]"
                                                                required id="address_type">
                                                                <option value="">--Select Address Type--</option>
                                                                <option value="Delivery"
                                                                    {{ $address->address_type == 'Delivery' ? 'selected' : '' }}>
                                                                    Delivery</option>
                                                                <option value="Billing"
                                                                    {{ $address->address_type == 'Billing' ? 'selected' : '' }}>
                                                                    Billing</option>
                                                            </select>
                                                        </div>

                                                        <div class="input_groups col-md-12">
                                                            <label>Phone</label>
                                                            <input type="number" name="mobile[]"
                                                                class="form-control custom-input"
                                                                value="{{ $address->phone ?? '' }}" placeholder="Phone"
                                                                required>
                                                            @if ($errors->has('phone'))
                                                                <span class="error">{{ $errors->first('phone') }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif

                                <div class="col-lg-12">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="input_groups">
                                                <label>Address</label>
                                                <textarea name="address[]" style="height: 135px;" class="form-control custom-input"></textarea>
                                                @if ($errors->has('address'))
                                                    <span class="error">{{ $errors->first('address') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="row">
                                                <div class="input_groups col-md-12">
                                                    <label>Address Type</label>
                                                    <select class="form-control custom-input" name="address_type[]"
                                                        id="address_type">
                                                        <option value="">--Select Address Type--</option>
                                                        <option value="Delivery">
                                                            Delivery</option>
                                                        <option value="Billing">
                                                            Billing</option>
                                                    </select>
                                                </div>

                                                <div class="input_groups col-md-12">
                                                    <label>Phone</label>
                                                    <input type="number" name="mobile[]"
                                                        class="form-control custom-input" value=""
                                                        placeholder="Phone" required>
                                                    @if ($errors->has('phone'))
                                                        <span class="error">{{ $errors->first('phone') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-lg-4">
                                    <button id="submit-btn" type="submit" class="submit_btn"> Update </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
