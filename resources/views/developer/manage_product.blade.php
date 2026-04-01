@extends('layouts.developer-app')
@section('title', 'Manage Developer Products | ThinkWeDid')

@section('content')
<div class="main-content">

    <!-- Breadcrumb -->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Developer</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active">Manage Developer Products</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <div class="row">
        <div class="col-12">
            <div class="card rounded-4">
                <div class="card-body">
                    <div class="d-flex">
                    <h5 class="mb-3">Manage Products</h5>

                    <a href="{{ route('dev.products.create') }}" class="btn btn-primary mb-3 ms-auto">+ Add New Product</a>
                    </div>    
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Link</th>
                                    <th>Description</th>
                                    <th>Subscription</th>
                                     <th>Monthly Price</th>
                                     <th>Yearly Price</th>
                                    <th>Images</th>
                                    <th>Video</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $product)
                                    <tr>
                                        <td>{{ $product->product_title }}</td>
                                        <td><a href="{{ $product->product_link }}" target="_blank">{{ $product->product_link }}</a></td>
                                        <td>{{ \Illuminate\Support\Str::limit($product->product_description, 50) }}</td>
                                        <td>{{ ucfirst($product->subscription_type) }}</td>
                                        <td>{{ $product->monthly_price }}</td>
                                         <td>{{ $product->yearly_price }}</td>
                                        <td>
                                          @php
                                            $images = is_array(json_decode($product->product_images)) 
                                                ? json_decode($product->product_images) 
                                                : [$product->product_images];
                                        @endphp
                                        
                                        @foreach($images as $img)
                                            <img src="{{ asset('storage/' . $img) }}" width="50" height="50" class="rounded mb-1">
                                        @endforeach                                                                                                                 
                                        </td>
                                        <td>
                                            <a href="{{ $product->product_video }}" target="_blank">{{ $product->product_video }}</a>
                                        </td>
                                        <td>{{ $product->product_category }}</td>
                                          <td>
                                        <td>
                                            <span class="badge bg-{{ $product->status == 1 ? 'success' : 'secondary' }}">
                                                {{ $product->status == 1 ? 'Approved' : 'Pending' }}
                                            </span>
                                        </td>
                                    
                                    </td>
                                        <td>
                                            <a href="{{ route('dev.products.edit', $product->id) }}" class="btn btn-sm btn-primary">Edit</a>

                                            <form action="{{ route('dev.products.delete', $product->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this product?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">No products found.</td>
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
