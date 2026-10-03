@extends('admins.layouts.master')
@section('title', 'Product Reviews')

@section('content')
    <div class="card">
        <div class="page-header">
            <div class="col-8">
                <h2 class="content-header-title float-left mb-0">Product Reviews</h2>
            </div>
        </div>
        <div class="content-body">
            <div class="row" id="basic-table">
                <div class="col-12">
                    <div class="card-body">
                        <form action="" method="get" class="row">
                            <div class="col-md-3 col-sm-6 form-group">
                                <strong>Review Text:</strong>
                                <input class="form-control custom-input" name="review" placeholder="Search review..."
                                    value="{{ request()->review }}">
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>Status:</strong>
                                <select class="form-control custom-input" name="status">
                                    <option value="">All</option>
                                    <option value="Inactive" {{ request()->status == 'Inactive' ? 'selected' : '' }}>Pending</option>
                                    <option value="Active" {{ request()->status == 'Active' ? 'selected' : '' }}>Approved</option>
                                </select>
                            </div>
                            <div class="col-md-2 col-sm-6 form-group">
                                <strong>&nbsp;</strong><br>
                                <button type="submit"
                                    class="btn btn-primary btn-round btn-sm d-flex align-items-center justify-content-center"
                                    style="min-width: 100px; min-height:38px; gap: 8px;">
                                    <i data-feather="search" style="width: 14px; height: 14px;"></i>
                                    <span>Search</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive px-1">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Reviewer</th>
                                    <th>Product</th>
                                    <th>Rating</th>
                                    <th>Review</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($datas as $index => $review)
                                <tr>
                                    <td>{{ $datas->firstItem() + $index }}</td>
                                    <td>{{ $review->reviewer_name ?? $review->customer_name ?? 'Anonymous' }}</td>
                                    <td>{{ $review->product_name }}</td>
                                    <td>
                                        <span class="text-warning">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $review->rating)
                                                    &#9733;
                                                @else
                                                    &#9734;
                                                @endif
                                            @endfor
                                        </span>
                                        ({{ $review->rating }}/5)
                                    </td>
                                    <td style="max-width: 250px;">{{ Str::limit($review->review, 100) }}</td>
                                    <td>
                                        @if($review->status == 'Active')
                                            <span class="badge badge-success">Approved</span>
                                        @else
                                            <span class="badge badge-warning">Pending</span>
                                        @endif
                                    </td>
                                    <td>{{ $review->created_at ? $review->created_at->format('d M Y') : '' }}</td>
                                    <td>
                                        <div class="d-flex gap-1" style="gap: 4px;">
                                            @if($review->status == 'Inactive')
                                                <a href="{{ route('admin.product.status.change.review', ['id' => $review->id, 'status' => 'Active']) }}"
                                                   class="btn btn-success btn-sm status_change"
                                                   title="Approve Review">
                                                    <i data-feather="check" style="width:14px;height:14px;"></i>
                                                </a>
                                            @else
                                                <a href="{{ route('admin.product.status.change.review', ['id' => $review->id, 'status' => 'Inactive']) }}"
                                                   class="btn btn-secondary btn-sm status_change"
                                                   title="Revoke Approval">
                                                    <i data-feather="x" style="width:14px;height:14px;"></i>
                                                </a>
                                            @endif
                                            <a href="{{ route('admin.product.destroyReview', ['id' => $review->id]) }}"
                                               class="btn btn-danger btn-sm delete"
                                               title="Delete">
                                                <i data-feather="trash-2" style="width:14px;height:14px;"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">No reviews found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <x-pagination :datas="$datas"></x-pagination>
                </div>
            </div>
        </div>
    </div>
@endsection
