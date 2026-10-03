@extends('admins.layouts.master')
@section('title','Voucher Edit')
@section('content')
    <div class="content-body">
        <div class="row" id="basic-table">
            <div class="col-12">
                <div class="card">
                    <div class="page-header">
                        <div class="col-8">
                            <h2 class="content-header-title float-left mb-0">Voucher Edit</h2>
                        </div>
                        <div class="col-4 d-flex flex-row-reverse">
                            <a class="btn btn-primary btn-round btn-sm " href="{{route('admin.voucher.index')}}"> <i data-feather="list"></i> List View</a>
                        </div>
                    </div>

                    <div class="card-body">
                        <form class="row" id="ajax_form" action="{{ route('admin.voucher.update', ['id' => $dataInfo->id]) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" value="{{ $dataInfo->id }}" name="id"/>

                            <div class="col-md-12 col-sm-12 form-group">
                                <strong>Name</strong>
                                <input type="text" class="form-control custom-input" name="name" id="name" value="{{ $dataInfo->name }}" required placeholder="Type voucher Name"/>
                                @if($errors->has('name'))
                                    <span class="error">{{ $errors->first('name') }}</span>
                                @endif
                            </div>


                            <div class="col-md-4 col-sm-4 form-group">
                                <strong>Voucher Code</strong>
                                <input type="text" class="form-control custom-input" name="voucher_code" id="voucher_code" value="{{ $dataInfo->voucher_code }}" required placeholder="Type voucher Name"/>
                                @if($errors->has('voucher_code'))
                                    <span class="error">{{ $errors->first('voucher_code') }}</span>
                                @endif
                            </div>



                            <div class="col-md-4 col-sm-6 form-group" id="">
                                <strong>Can Be Used</strong>
                                <select class="form-control custom-input" name="can_be_used" id="parent_id">
                                    <option value="">--Select--</option>
                                    <option value="0" {{ 0 == $dataInfo->available ? 'selected' : ''}}>No</option>
                                    <option value="1" {{ 1 == $dataInfo->available ? 'selected' : ''}}>Yes</option>
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group" id="">
                                <strong>Available</strong>
                                <select class="form-control custom-input" name="available" id="">
                                    <option value="">--Select--</option>
                                    <option value="0" {{ 0 == $dataInfo->available ? 'selected' : ''}}>No</option>
                                    <option value="1" {{ 1 == $dataInfo->available ? 'selected' : ''}}>Yes</option>
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-6 form-group" id="">
                                <strong>Available For</strong>
                                <select class="form-control custom-input" name="available_for" id="">
                                    <option value="">--Select--</option>
                                    <option value="0" {{ 0 == $dataInfo->available ? 'selected' : ''}}>Customer</option>
                                    <option value="1" {{ 1 == $dataInfo->available ? 'selected' : ''}}>Staff</option>
                                    <option value="2" {{ 2 == $dataInfo->available ? 'selected' : ''}}>Both</option>
                                </select>
                            </div>


                            <div class="col-md-4 col-sm-6 form-group" id="">
                                <strong>Price Required</strong>
                                <select class="form-control custom-input" name="is_price_required" id="">
                                    <option value="">--Select--</option>
                                    <option value="0" {{ 0 == $dataInfo->is_price_required ? 'selected' : ''}}>No</option>
                                    <option value="1" {{ 1 == $dataInfo->is_price_required ? 'selected' : ''}}>Yes</option>
                                </select>
                            </div>



                            {{-- <div class="col-md-4 col-sm-6 form-group" id="">
                                <strong>price_required</strong>
                                <select class="form-control custom-input" name="price_required" id="">
                                    <option value="">--Select A Menu Type--</option>
                                    <option value="">--Select A Menu Type--</option>
                                    <option value="">--Select A Menu Type--</option>
                                </select>
                            </div> --}}


                            <div class="col-md-4 col-sm-6 form-group" id="">
                                <strong>Discount Percent</strong>
                                <select class="form-control custom-input" name="is_discount_in_percent" id="">
                                    <option value="">--Select--</option>
                                    <option value="0" {{ 0 == $dataInfo->is_discount_in_percent ? 'selected' : ''}}>No</option>
                                    <option value="1" {{ 1 == $dataInfo->is_discount_in_percent ? 'selected' : ''}}>Yes</option>
                                </select>
                            </div>


                            <div class="col-md-4 col-sm-6 form-group" id="">
                                <strong>Discount Amount</strong>
                                <select class="form-control custom-input" name="discount_amount" id="">
                                    <option value="">--Select--</option>
                                    <option value="0" {{ 0 == $dataInfo->discount_amount ? 'selected' : ''}}>No</option>
                                    <option value="1" {{ 1 == $dataInfo->discount_amount ? 'selected' : ''}}>Yes</option>
                                </select>
                            </div>




                            <div class="col-md-4 col-sm-4 form-group">
                                <strong>Start At</strong>
                                <input type="datetime-local" class="form-control custom-input" name="start_at" id="start_at" value="{{ $dataInfo->start_at }}" required placeholder="Type voucher Name"/>
                                @if($errors->has('start_at'))
                                    <span class="error">{{ $errors->first('start_at') }}</span>
                                @endif
                            </div>


                            <div class="col-md-4 col-sm-4 form-group">
                                <strong>End At</strong>
                                <input type="datetime-local" class="form-control custom-input" name="end_at" id="end_at" value="{{ $dataInfo->end_at }}" required placeholder="Type voucher Name"/>
                                @if($errors->has('end_at'))
                                    <span class="error">{{ $errors->first('end_at') }}</span>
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
