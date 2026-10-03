@extends('admins.layouts.master')
@section('title', 'Order List')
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
    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8">
                    <h2 class="content-header-title float-left mb-0">Order List</h2>
                </div>

            </div>
            <!-- Basic Tables start -->
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form action="" method="get" class="row">
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Order ID:</strong>
                                <input type="text" class="form-control custom-input" name="order_id" placeholder="name"
                                    value="{{ request()->order_id }}">
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Status:</strong>
                                <select name="status_id" class="form-control custom-input">
                                    <option value="">All</option>
                                    @foreach ($orderStatusList as $status)
                                        <option value="{{ $status->id }}"
                                            {{ request('status_id') == $status->id ? 'selected' : '' }}>
                                            {{ $status->office_label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Start Date:</strong>
                                <input type="date" class="form-control custom-input" name="start_date"
                                    placeholder="start" value="{{ request()->order_id }}">
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>End Date:</strong>
                                <input type="date" class="form-control custom-input" name="end_date" placeholder="end"
                                    value="{{ request()->order_id }}">
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong></strong><br>
                                 <button type="submit"
                                    class="btn btn-primary btn-round btn-sm d-flex align-items-center justify-content-center"
                                    style="min-width: 100px; min-height:38px; gap: 8px;">
                                    <i data-feather="search" style="width: 14px; height: 14px;"></i>
                                    <span>Search</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive">

                        <table class="table">
                            <thead>

                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">Order No</th>
                                    <th class="text-center">Order Date</th>
                                    <th class="text-center">Customer</th>
                                    <th class="text-center">Delivery Address</th>
                                    <th class="text-center">Order Amount</th>
                                    <th class="text-center">Payment Info</th>
                                    <th class="text-center"> Status</th>
                                    <th class="text-center">Action</th>
                                </tr>

                            </thead>
                            <tbody>
                                @foreach ($orderList as $key => $orderInfo)
                                    <tr>
                                        <td class="text-center">{{ $orderList->firstItem() + $key }}</td>
                                        <td>{{ $orderInfo->order_no }}</td>
                                        <td>{{ $orderInfo->order_date }}</td>
                                        <td>{{ $orderInfo->customerInfo?->name ?? '' }}</td>
                                        <td>
                                            {{ $orderInfo->deliveryAddress?->name ?? '' }}<br>
                                            {{ $orderInfo->deliveryAddress?->phone ?? '' }}<br>
                                            {{ $orderInfo->deliveryAddress?->address ?? '' }}
                                        </td>
                                        <td class="text-right">{{ $orderInfo->total_amount ?? '' }}</td>
                                        <td class="text-right">{{ $orderInfo->paymentInfo ?? '' }}</td>
                                        <td class="text-center">
                                            <span class="badge round-pill"
                                                style="padding: 0.35rem; background-color: {{ $orderInfo->lastStatus?->bg_color ?? '' }}; color:{{ $orderInfo->lastStatus->font_color ?? '' }}">
                                                {{ $orderInfo->lastStatus->office_label ?? '' }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.order.statusLogs', ['order_id' => $orderInfo->id]) }}"
                                                class="btn btn-sm btn-warning btn_modal" title="status log">
                                                <i data-feather='list'></i>
                                            </a>
                                            <a href="{{ route('admin.order.invoice.print', ['order_no' => $orderInfo->order_no]) }}"
                                                target="_blank" class="btn btn-sm btn-primary" title="Print Invoice">
                                                <i data-feather='printer'></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>

                    </div>
                    <x-pagination :datas="$orderList"></x-pagination>
                </div>
            </div>
        </div>

        <!-- Basic Tables end -->

        {{--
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
                    @foreach ($orderList[$key]->getAllStatus as $k => $orderInfo)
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
    </div>  --}}

    </div>
@endsection
@push('js')
    <script>
        function statusButton(value) {
            $('#order_id').val(value);
        }
    </script>
@endpush
