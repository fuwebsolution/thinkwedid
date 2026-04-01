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
								<li class="breadcrumb-item active" aria-current="page">Manage User</li>
							</ol>
						</nav>
					</div>
				</div>
				<!--end breadcrumb-->

                <div class="row">
                  <div class="col-lg-12 col-xxl-12 d-flex align-items-stretch">
                    <div class="card w-100 rounded-4">
                      <div class="card-body">
                       <div class="d-flex align-items-start justify-content-between mb-3">
                          <div class="">
                            <h5 class="mb-0">Manage Users</h5>
                          </div>
                          <div class="dropdown">
                            <a href="javascript:;" class="dropdown-toggle-nocaret options dropdown-toggle"
                              data-bs-toggle="dropdown">
                              <span class="material-icons-outlined fs-5">more_vert</span>
                            </a>
                            <ul class="dropdown-menu">
                              <li><a class="dropdown-item" href="javascript:;">Action</a></li>
                              <li><a class="dropdown-item" href="javascript:;">Another action</a></li>
                              <li><a class="dropdown-item" href="javascript:;">Something else here</a></li>
                            </ul>
                          </div>
                        </div>
                        <div class="order-search position-relative my-3">
                          <input class="form-control rounded-5 px-5" type="text" placeholder="Search">
                          <span class="material-icons-outlined position-absolute ms-3 translate-middle-y start-0 top-50">search</span>
                        </div>
                         <div class="table-responsive">
                             <table class="table align-middle">
                               <thead>
                                <tr>
                                  <th>User Name</th>
                                  <th>User Email</th>
                                  <th>Phone</th>
                                  <th>Status</th>
                                  <th>Action</th>
                                </tr>
                               </thead>
                                <tbody>
                                  @forelse($users as $user)
                                  <tr>
                                    <td>
                                      <div class="d-flex align-items-center gap-3">
                                        <div class="">
                                          <img src="{{ $user->avatar ? asset('uploads/users/' . $user->avatar) : 'https://placehold.co/110x110/png' }}" class="rounded-circle" width="50" height="50" alt="">
                                        </div>
                                        <p class="mb-0">{{ $user->name }}</p>
                                      </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->phone ?? 'N/A' }}</td>
                                    <td>
                                      <p class="dash-lable mb-0 bg-success bg-opacity-10 text-success rounded-2">Active</p>
                                    </td>
                                    <td>
                                      <div class="d-flex gap-2">
                                        <!-- Edit Button -->
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}">
                                          Edit
                                        </button>
                                    
                                        <!-- Delete Button -->
                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteUserModal{{ $user->id }}">
                                          Delete
                                        </button>
                                      </div>
                                    
                                      <!-- Edit Modal -->
                                      <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" aria-labelledby="editUserModalLabel{{ $user->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                          <form method="POST" action="{{ route('updateUser', $user->id) }}" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-content">
                                              <div class="modal-header">
                                                <h5 class="modal-title">Edit User</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                              </div>
                                              <div class="modal-body">
                                                <div class="mb-3">
                                                  <label>Name</label>
                                                  <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                  <label>Email</label>
                                                  <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                                                </div>
                                                <div class="mb-3">
                                                  <label>Phone</label>
                                                  <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
                                                </div>
                                                <div class="mb-3">
                                                  <label>Avatar (optional)</label>
                                                  <input type="file" name="avatar" class="form-control">
                                                </div>
                                              </div>
                                              <div class="modal-footer">
                                                <button type="submit" class="btn btn-success">Update</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                              </div>
                                            </div>
                                          </form>
                                        </div>
                                      </div>
                                    
                                      <!-- Delete Modal -->
                                      <div class="modal fade" id="deleteUserModal{{ $user->id }}" tabindex="-1" aria-labelledby="deleteUserModalLabel{{ $user->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                          <form method="POST" action="{{ route('deleteUser', $user->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-content">
                                              <div class="modal-header">
                                                <h5 class="modal-title">Confirm Deletion</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                              </div>
                                              <div class="modal-body">
                                                Are you sure you want to delete <strong>{{ $user->name }}</strong>?
                                              </div>
                                              <div class="modal-footer">
                                                <button type="submit" class="btn btn-danger">Delete</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                              </div>
                                            </div>
                                          </form>
                                        </div>
                                      </div>
                                    </td>

                                  </tr>
                                  @empty
                                  <tr>
                                    <td colspan="5" class="text-center">No users found.</td>
                                  </tr>
                                  @endforelse
                                </tbody>

                             </table>
                         </div>
                      </div>
                    </div>
                  </div>
        
                </div><!--end row-->
       


    </div>
  <!--end main wrapper-->
@endsection