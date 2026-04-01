@extends('layouts.admin-app')
@section('title', 'Admin Dashboard | ThinkWeDid')
@section('content')
  <!--start main wrapper-->
    <div class="main-content">
      <!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Components</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Manage Products</li>
							</ol>
						</nav>
					</div>
				</div>
				<!--end breadcrumb-->

                <div class="row">
    <div class="col-lg-12">
        <div class="card rounded-4">
            <div class="card-body">
                <h5 class="mb-3">Manage Products</h5>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Product Title</th>
                                <th>Product Link</th>
                                <th>Product Description</th>
                                <th>Subscription Type</th>
                                <th>Monthly Price</th>
                                <th>Yearly Price</th>
                                <th>Product Image</th>
                                <th>Product Video</th>
                                <th>Product Category</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr>
                                    <td>{{ $product->product_title }}</td>
                                    <td>{{ $product->product_link }}</td>
                                    <td>{{ $product->product_description }}</td>
                                    <td>{{ $product->subscription_type }}</td>
                                    <td>{{ $product->monthly_price }}</td>
                                    <td>{{ $product->yearly_price }}</td>
                                    <td>
                                        <img 
                                            src="{{ is_array($product->product_images) 
                                                ? asset('' . $product->product_images[0]) 
                                                : asset('' . $product->product_images) }}" 
                                            width="60" 
                                            height="60" 
                                            class="rounded"
                                        >
                                    </td>

                                    <td><a href="{{ $product->product_video }}">{{ $product->product_video }}</a></td>
                                    <td>{{ $product->product_category }}</td>
                                    <td>
                                        <span class="badge bg-{{ $product->status == 'active' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($product->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editProductModal{{ $product->id }}">Edit</button>
                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteProductModal{{ $product->id }}">Delete</button>
                                    </td>
                                </tr>

                                <!-- Edit Modal -->
                                <div class="modal fade" id="editProductModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <form action="{{ route('updateProduct', $product->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Product</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body row g-3">
                                                    <div class="col-md-6">
                                                        <label>Title</label>
                                                        <input type="text" name="title" class="form-control" value="{{ $product->title }}" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Price</label>
                                                        <input type="number" name="price" class="form-control" value="{{ $product->price }}" required>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label>Image (optional)</label>
                                                        <input type="file" name="product_images[]" class="form-control" multiple>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label>Status</label>
                                                        <select name="status" class="form-select">
                                                            <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>Active</option>
                                                            <option value="inactive" {{ $product->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-success">Update</button>
                                                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Delete Modal -->
                                <div class="modal fade" id="deleteProductModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('deleteProduct', $product->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Delete Product</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    Are you sure you want to delete <strong>{{ $product->title }}</strong>?
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-danger">Delete</button>
                                                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No products found.</td>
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
  <!--end main wrapper-->
@endsection