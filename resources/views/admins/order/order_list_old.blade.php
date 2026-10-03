@extends('admins.layouts.master')
@section('title','Order List')
@section('content')
<div class="dashboard_main_content">

  <div class="dashboard_main_content">
    <div class="all_order_and_search">
      <div class="row">
        <div class="col-lg-8 align-self-center">
          <div class="title">
            <h3>All Orders</h3>
          </div>
        </div>
        <div class="col-lg-4 align-self-center">
          <div class="search text-end">
            <form action="#">
              <div class="input_groups position-relative">
                <input type="text" class="form-control sm" placeholder="Search">
                {{-- <button type="submit" class="position-absolute">Search</button> --}}
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <hr class=" ">
 
    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h2 class="modal-title" id="staticBackdropLabel">Order Status Update</h2>
            <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form id="ajax_form"  action="{{ route('admin.order.status.update') }}" method="POST">
          <div class="modal-body">
              @csrf 
                <div class="row">
                  <input type="hidden" name="order_id" id="order_id" value="">
                  <div class="col-md-6 mb-2">
                    <label for="exampleFormControlInput1" class="form-label">Orders Status Update</label>
                    <select class="form-control custom-input" name="status" id="exampleFormControlInput1">
                      <option value="">--Select Status--</option>
                      @foreach ($orderStatusList as $orderStatus)
                        <option value="{{ $orderStatus->id }}">{{ $orderStatus->office_label }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-6 mb-2">
                    <label for="exampleFormControlInput1" class="form-label">Url</label> 
                    <input class="form-control custom-input" name="track_url"  type="text">
                  </div>
                  <div class="col-md-12 mb-2">
                    <label for="exampleFormControlInput1" class="form-label">Note</label> 
                    <textarea class="form-control custom-input" name="note"></textarea>
                  </div> 
                </div> 

                <div class="order_table_widget table-responsive">
                  <table class="table table-bordered">
                    <thead class="table-dark">
                      <tr>
                        <th class="text-center">#</th>
                        <th>Order No</th>
                        <th>Order Date</th>
                        <th>Customer Name</th>
                      </tr>
                    </thead>
                    @php
                        $key =  0;
                    @endphp
                    <!-- table collapse one -->
                    @foreach ($orderList[$key]->getAllStatus as $k=>$orderInfo )
                    <tr>
                      <td class="text-center">{{ $orderList->getAllStatus->firstItem() + $k }}</td>
                      <td>{{ $orderInfo->id }}</td>
                      <td>{{ $orderInfo->id }}</td>  
                    </tr>
                    @endforeach 
            
            
                  </table>
             
                </div>
            
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
            <button type="submit" id="save-btn"  class="btn btn-primary btn-sm">Update</button>
          </div>
        </form>
        </div>
      </div>
    </div> 


    <div class="order_table_widget table-responsive">
      <table class="table table-bordered">
        <thead class="table-dark">
          <tr>
            <th class="text-center">#</th>
            <th>Order No</th>
            <th>Order Date</th>
            <th>Customer Name</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <!-- table collapse one -->
        @foreach ($orderList as $key=>$orderInfo )
        <tr>
          <td class="text-center">{{ $orderList->firstItem() + $key }}</td>
          <td>{{ $orderInfo->order_no }}</td>
          <td>{{ $orderInfo->order_date }}</td>
          <td>{{ $orderInfo->customerInfo?->name }}</td>
          <td class="text-end">{{ $orderInfo->product_price??'' }}</td>
          <td class="text-center">
            <button type="button" style="background-color: {{ $orderInfo->getStatus->statusName->bg_color?? '' }}; color:{{ $orderInfo->getStatus->statusName->font_color?? '' }}" class="btn btn-info btn-sm" onclick="statusButton({{ $orderInfo->id }})" data-toggle="modal" data-target="#staticBackdrop">
                {{ $orderInfo->getStatus->statusName->office_label?? 'Empty' }} 
            </button>
          </td>
          <td class="text-center">
            <a href="javascript:void(0)" class="btn btn-sm btn-primary" title="Print Invoice">
              <i class="fa fa-print"></i>
            </a>
          </td>
        </tr>
        @endforeach


        {{-- <tr>
              <td>01</td>
              <td>Fluke 101 Digital multimeter</td>
              <td>BDT: 5999</td>
              <td>F001</td>
              <td><span class="status_danger">Pending</span></td>
              <td width="150" class="text-center">
                <button class="product_status expandChildTable">Update <i class="fa-solid fa-caret-right"></i></button>
              </td>
            </tr>
            
            <tr class="childTableRow">
              <td colspan="6">
                <table class="table border-0 mb-0">
                  <tbody>
                    <tr>
                      <td class="border-0">
                        <div class="form-check">
                          <input class="form-check-input shadow-none" type="checkbox" value="" id="flexCheckChecked1">
                          <label class="form-check-label" for="flexCheckChecked1">
                            Sourcing
                          </label>
                        </div>
                      </td>
                      <td class="border-0">
                        <div class="form-check">
                          <input class="form-check-input shadow-none" type="checkbox" value="" id="flexCheckChecked2">
                          <label class="form-check-label" for="flexCheckChecked2">
                            Delivering
                          </label>
                        </div>
                      </td>
                      <td class="border-0">
                        <div class="form-check">
                          <input class="form-check-input shadow-none" type="checkbox" value="" id="flexCheckChecked3">
                          <label class="form-check-label" for="flexCheckChecked3">
                            Pending
                          </label>
                        </div>
                      </td>
                      <td class="border-0">
                        <div class="form-check">
                          <input class="form-check-input shadow-none" type="checkbox" value="" id="flexCheckChecked4">
                          <label class="form-check-label" for="flexCheckChecked4">
                            Canceled
                          </label>
                        </div>
                      </td>
                      <td class="border-0">
                        <div class="form-check">
                          <input class="form-check-input shadow-none" type="checkbox" value="" id="flexCheckChecked5">
                          <label class="form-check-label" for="flexCheckChecked5">
                            Delivered
                          </label>
                        </div>
                      </td>
                      <td class="border-0" width="320">
                        <div class="live_tracking">
                          <div class="input-group">
                            <span class="input-group-text">Live Track </span>
                            <input type="text" class="form-control shadow-none" placeholder="URL">
                          </div>
                        </div>
                      </td>
                      <td class="border-0" width="140">
                        <button type="button" class="update_status">Update Now</button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </td>
            </tr>  --}}


      </table>

      <tfoot>
        <tr>
          <td colspan="8" class="text-right">
            {!! $orderList->links('pagination::bootstrap-5') !!}
          </td>
        </tr>
      </tfoot>
    </div>
  </div>
</div>

@endsection

@push('js')
<script>
  function statusButton(value){
   $('#order_id').val(value);
}  
</script>
@endpush
