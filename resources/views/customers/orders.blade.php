@extends('customers.layouts.master')
@section('description', 'Tools E-commerce')
@section('title', 'Tools')
@section('customer_content')

    @push('css')
        <style>
            .pagination {
                margin-top: 0px;
            }
        </style>
    @endpush
    <div class="dashboard_main_content">

        <div class="dashboard_main_content">
            <div class="all_order_and_search">
                <div class="row">
                    <div class="col-lg-8 align-self-center">
                        <div class="title">
                            <h4>All Orders</h4>
                        </div>
                    </div>
                    <div class="col-lg-4 align-self-center">
                        <div class="search text-end">
                            <form action="" method="get">
                                @csrf
                                <div class="input_groups position-relative">
                                    <input type="text" placeholder="Search" name="order_no">
                                    <button type="submit" class="position-absolute">Search</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-4">

            <div class="order_table_widget table-responsive mt-4" style="padding: 5px">
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">#</th>
                            <th>Order No</th>
                            <th>Order Date</th>
                            <th>Delivery Address</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <!-- table collapse one -->
                    @foreach ($orderList as $key => $orderInfo)
                        <tr>
                            <td class="text-center">{{ $orderList->firstItem() + $key }}</td>
                            <td>{{ $orderInfo->order_no }}</td>
                            <td>{{ $orderInfo->order_date }}</td>
                            <td>
                                {{ $orderInfo->deliveryAddress?->name }}<br>
                                {{ $orderInfo->deliveryAddress?->phone }}<br>
                                {{ $orderInfo->deliveryAddress?->address }}<br>
                            </td>
                            <td class="text-end">{{ $orderInfo->total_amount ?? 0.00 }}</td>
                            <td class="text-center">
                                @if (!is_null($orderInfo->lastStatus))
                                    <span class="badge p-1"
                                        style="background-color:{{ $orderInfo->lastStatus?->bg_color ?? 'blue' }};color:{{ $orderInfo->lastStatus?->font_color ?? 'white' }};">
                                        {{ $orderInfo->lastStatus?->customer_label ?? '' }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('customer.invoicePrint',['order_no'=>$orderInfo->order_no]) }}" class="btn btn-sm btn-primary" title="Print Invoice">
                                    <i class="fa fa-print"></i>
                                </a>
                                <a href="{{ route('customer.challanPrint',['order_no'=>$orderInfo->order_no]) }}" class="btn btn-sm btn-primary" title="Print Challan">
                                    <i class="fa fa-file"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach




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
