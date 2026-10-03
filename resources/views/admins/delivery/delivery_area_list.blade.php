@extends('admins.layouts.master')
@section('title', 'Delivery Charge Set')
@push('css')
<style>
    .table th,
    .table td {
        padding: 0.2rem 0.2rem;
         !important;
    }
</style>
@endpush
@section('content')
<div class="row mb-1">
    <div class="col-8">
        <h2 class="content-header-title float-left mb-0">Delivery Charge Set</h2>
    </div>
    <div class="col-4 d-flex flex-row-reverse">

    </div>
</div>
<div class="content-body">
    <!-- Basic Tables start -->
    <div class="row" id="basic-table">
        <div class="col-12">
            <div class="card">

                <div class="card-body">
                    <form action="" method="get" class="row">

                        <div class="col-md-2 col-sm-6 form-group">
                            <strong>Area Name:</strong>
                            <input class="form-control custom-input" name="name" placeholder="Area Name Here"
                                value="{{ request()->name }}">
                        </div>
                        <div class="col-md-2 col-sm-6 form-group">
                            <strong></strong><br>
                            <button type="submit" class="btn-icon btn btn-primary btn-round btn-sm ">
                                <i data-feather='search'></i>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="text-center">Sl/No</th>
                                <th class="text-center">Division Name</th>
                                <th class="text-center">District Name</th>
                                <th class="text-center">Thana Name</th>
                                <th class="text-center">Union Name</th>
                                <th class="text-center">Delivery Charge</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dataList as $key => $data)
                            <tr>
                                <td class="text-center">{{ ++$key }}</td>
                                <td class="text-center">{{ $data->division_name }}<br>{{ $data->division_bangla_name }}
                                </td>
                                <td class="text-center">{{ $data->district_name }}<br>{{ $data->district_bangla_name }}
                                </td>
                                <td class="text-center">{{ $data->thana_name }}<br>{{ $data->thana_bangla_name }}</td>
                                <td class="text-center">{{ $data->union_name }}<br>{{ $data->union_bangla_name }}</td>
                                <td class="text-center">
                                    <input type="hidden" id="union_{{ $data->union_id }}" value="{{ $data->union_id }}">
                                    <input class="form-control custom-input" type="number"
                                        id="delivery_charge_{{ $data->union_id }}" placeholder="Delivery Charge"
                                        value="{{ $data->delivery_charge??0 }}" onfocusout="updateDeliveryCharge({{ $data->union_id }})">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="row mt-1 mr-1 ">
                    <div class="col-md-4 ">
                        <p>Displaying {{ getDataFrom($dataList) }} to {{ getDataTo($dataList) }} of {{
                            $dataList->total() }} items</p>
                    </div>
                    <div class="col-md-8 d-flex flex-row-reverse">
                        {!! $dataList->links('pagination::bootstrap-4') !!}
                    </div>
                </div>


            </div>
        </div>
    </div>
    <!-- Basic Tables end -->
</div>
@endsection

@push('js')
<script>
    function updateDeliveryCharge(unionId) {
        var delivery_charge = $("#delivery_charge_"+unionId).val();
        $.ajax({
            type: 'POST',
            url: "{{ route('admin.delivery.chargeSet') }}",
            data: {
                id: unionId,
                delivery_charge: delivery_charge,
                _token: '{{ csrf_token() }}'
            },
            success: function(responseData) {
              if(responseData.status==true){
                successMessage(responseData.message);
                if(responseData.redirectUrl)
                  setTimeout(function()  {  document.location.href = responseData.redirectUrl; }, 1500);

              }else if(responseData.status==false){
                if(responseData.errorMessage)
                  errorMessage(responseData.errorMessage);
                if(responseData.warningMessage)
                  warningMessage(responseData.warningMessage)
                if(responseData.redirectUrl)
                  setTimeout(function()  {  document.location.href = responseData.redirectUrl; }, 1500)

              }
            },
            error:function (response){
                // errorMessage()
            }
        });
    }
</script>
@endpush