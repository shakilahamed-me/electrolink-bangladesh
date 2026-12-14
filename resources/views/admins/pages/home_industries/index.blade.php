@extends('admins.layouts.master')
@section('title', 'Home Industries')

@section('content')
<div class="content-body">
    <div class="card">
        <div class="page-header">
            <div class="col-8 px-0">
                <h2 class="content-header-title float-left mb-0">Home Industries</h2>
            </div>
            <div class="col-4 d-flex flex-row-reverse px-0">
                <a class="btn btn-primary btn-round btn-sm" href="{{ route('admin.home-industries.create') }}">
                    <i data-feather="plus"></i> Add New
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">SL</th>
                        <th style="width: 80px;">Icon</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th style="width: 110px;">Status</th>
                        <th class="text-right" style="width: 160px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td><strong>{{ $loop->iteration }}</strong></td>
                            <td>
                                @if(!empty($item->icon) && file_exists(public_path($item->icon)))
                                    <img src="{{ asset($item->icon) }}" alt="{{ $item->title }}" style="width: 36px; height: 36px; object-fit: contain; border-radius: 6px; background: rgba(242,142,44,0.12); padding: 4px;">
                                @else
                                    <span class="badge badge-light-warning" style="background:rgba(242,142,44,0.12);color:#F28E2C;padding:6px 10px;font-weight:600;">
                                        {{ $item->icon }}
                                    </span>
                                @endif
                            </td>
                            <td><strong>{{ $item->title }}</strong></td>
                            <td>{{ \Illuminate\Support\Str::limit($item->description, 80) }}</td>
                            <td>
                                <span class="badge {{ $item->status === 'Active' ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="text-right">
                                <a href="{{ route('admin.home-industries.edit', $item->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('admin.home-industries.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this item?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No home industries found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
