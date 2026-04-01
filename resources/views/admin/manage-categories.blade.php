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
								<li class="breadcrumb-item active" aria-current="page">Manage Categories</li>
							</ol>
						</nav>
					</div>
				</div>
				<!--end breadcrumb-->

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card rounded-4">
                            <div class="card-body">
                                <h5 class="mb-3">Manage Categories</h5>
                
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle">
                                        <thead>
                                            <tr>
                                                <th>Category Title</th>
                                                <th>Category Description</th>
                                                <th>Category Image</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($categories as $category)
                                                <tr>
                                                    <td>{{ $category->title }}</td>
                                                    <td>{{ $category->description }}</td>
                                                    <td>
                                                        <img 
                                                            src="{{ asset('assets/images/admin/'. $category->image) }}" 
                                                            width="60" 
                                                            height="60" 
                                                            class="rounded"
                                                        >
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editcategoryModal{{ $category->id }}">Edit</button>
                                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deletecategoryModal{{ $category->id }}">Delete</button>
                                                    </td>
                                                </tr>
                
                                                <!-- Edit Modal -->
                                                <div class="modal fade" id="editcategoryModal{{ $category->id }}" tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg">
                                                        <form action="{{ route('updateCategory', $category->id) }}" method="POST" enctype="multipart/form-data">
                                                            @csrf
                                                            @method('PUT')
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Edit Category</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                </div>
                                                
                                                                <div class="modal-body row g-3">
                                                                    <div class="col-md-6">
                                                                        <label>Title</label>
                                                                        <input type="text" name="title" class="form-control" value="{{ $category->title }}" required>
                                                                    </div>
                                                
                                                                    <div class="col-md-6">
                                                                        <label>Type</label>
                                                                        <input type="text" name="type" class="form-control" value="{{ $category->type }}" required>
                                                                    </div>
                                                
                                                                    <div class="col-md-12">
                                                                        <label>Description</label>
                                                                        <textarea name="description" class="form-control">{{ $category->description }}</textarea>
                                                                    </div>
                                                
                                                                    <div class="col-md-12">
                                                                        <label>Image (optional)</label>
                                                                        <input type="file" name="image" class="form-control">
                                                                        @if ($category->image)
                                                                            <small class="text-muted d-block mt-1">Current: <img src="{{ asset('assets/images/admin/' . $category->image) }}" height="40"></small>
                                                                        @endif
                                                                    </div>
                                                
                                                                    <div class="col-md-12">
                                                                        <label>Status</label>
                                                                        <select name="status" class="form-select">
                                                                            <option value="active" {{ $category->status == 'active' ? 'selected' : '' }}>Active</option>
                                                                            <option value="inactive" {{ $category->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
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
                                                <div class="modal fade" id="deletecategoryModal{{ $category->id }}" tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <form action="{{ route('deleteCategory', $category->id) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Delete Category</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                </div>
                                                
                                                                <div class="modal-body">
                                                                    Are you sure you want to delete <strong>{{ $category->title }}</strong>?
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
                                                    <td colspan="5" class="text-center">No categorys found.</td>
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