@extends('layouts.admin-app')
@section('title', 'Admin Dashboard | ThinkWeDid')
@section('content')
<div class="main-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Components</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Product Requests</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card rounded-4">
                <div class="card-body">
                    <h5 class="mb-3">Product Requests</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Developer Name</th>
                                    <th>Product Title</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $product)
                                <tr>
                                    <td>{{ $product->developer->name ?? 'N/A' }}</td>
                                    <td>{{ $product->product_title }}</td>
                                    <td>
                                        <span class="badge bg-{{ $product->status == 1 ? 'success' : 'secondary' }}">
                                            {{ $product->status == 1 ? 'Approved' : 'Pending' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if(!$product->status)
                                        <form action="{{ route('admin.products.approve', $product->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-primary">Approve</button>
                                        </form>
                                        @else
                                        <span class="text-success">Approved</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">No product requests found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
