@extends('customers.layouts.master')
@section('description', 'Tools E-commerce')
@section('title', 'Tools')
@section('customer_content')
    <div class="dashboard_main_content">
        <div class="customer_panel_widget">
            <!-- add new product part start -->
            <div class="add_a_new_product">
                <div class="title">
                    <h4>Password Change</h4>
                </div>
                <div class="add_product_widget mt-3">
                    <div class="add_product_form">

                        <form class="" id="ajax_form" action="{{ route('customer.profile.change.password.update') }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf

                            <input type="hidden" name="id" value="{{ $dataInfo->id ?? '' }}">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="input_groups">
                                        <label>Current Password : </label>
                                        <input type="password" class="form-control custom-input" name="current_password" value=""
                                            required placeholder="Current Password" />
                                        @error('current_password')
                                            <span class="error">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="input_groups">
                                        <label>New Password : </label>
                                        <input type="password" class="form-control custom-input" name="password"
                                            value="" id="product_title" required
                                            placeholder="New Password" />
                                        @if ($errors->has('password'))
                                            <span class="error">{{ $errors->first('password') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="input_groups">
                                        <label>Confirm Password : </label>
                                        <input type="password" class="form-control custom-input" name="password_confirmation"
                                            value="" id="product_title" required
                                            placeholder="Confirm Password" />
                                        @if ($errors->has('password_confirmation'))
                                            <span class="error">{{ $errors->first('password_confirmation') }}</span>
                                        @endif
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

