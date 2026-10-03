@extends('admins.layouts.master')
@section('title', 'Product List')

@section('content')

    <div class="content-body">
        <div class="card">
            <div class="page-header">
                <div class="col-8 px-0">
                    <h2 class="content-header-title float-left mb-0">Product List</h2>
                </div>
                <div class="col-4 d-flex flex-row-reverse px-0">
                    <a class="btn btn-primary btn-round btn-sm " href="{{ route('admin.product.create') }}"> <i
                            data-feather="plus"></i> Add New</a>
                </div>
            </div>
            <!-- Basic Tables start -->
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form action="" method="get" class="row">
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Product Title:</strong>
                                <input class="form-control custom-input" name="name" placeholder="name"
                                    value="{{ request()->name }}">
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Main Category:</strong>
                                <select name="category_id">
                                    <option value="">-- Select Category --</option>
                                    @foreach ($categories as $categoryKey => $category)
                                        <option value="{{ $category->id }}"
                                            {{ $category->id == request()->category_id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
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

                    <x-base-table :tableHeaders="$tableHeaders" :dataFields="$dataFields" :datas="$datas"></x-base-table>
                    <x-pagination :datas="$datas"></x-pagination>
                </div>
            </div>
        </div>
        <!-- Basic Tables end -->
    </div>
@endsection
