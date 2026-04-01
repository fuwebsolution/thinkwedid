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
								<li class="breadcrumb-item active" aria-current="page">Manage Developers</li>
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
                                  <th>Avatar</th>
                                  <th>Name</th>
                                  <th>Email</th>
                                  <th>Phone</th>
                                  <th>Portfolio</th>
                                  <th>Skills</th>
                                  <th>Experience</th>
                                  <th>Network</th>
                                  <th>GitHub</th>
                                  <th>Payment Method</th>
                                  <th>Payment Details</th>
                                  <th>About</th>
                                  <th>Action</th>
                                </tr>
                              </thead>
                              <tbody>
                                @forelse($developers as $developer)
                                <tr>
                                  <td>
                                    <img src="{{ $developer->user->avatar ? asset('uploads/users/' . $developer->user->avatar) : 'https://placehold.co/100x100' }}"
                                         width="50" height="50" class="rounded-circle" alt="Avatar">
                                  </td>
                                  <td>{{ $developer->user->name }}</td>
                                  <td>{{ $developer->user->email }}</td>
                                  <td>{{ $developer->user->phone ?? 'N/A' }}</td>
                                  <td>
                                    @if($developer->portfolio_link)
                                      <a href="{{ $developer->portfolio_link }}" target="_blank">Portfolio</a>
                                    @else
                                      N/A
                                    @endif
                                  </td>
                                  <td>{{ $developer->skills }}</td>
                                  <td>{{ ucfirst($developer->experience) }}</td>
                                  <td>{{ ucfirst($developer->network_type) }}</td>
                                  <td>
                                    @if($developer->github_link)
                                      <a href="{{ $developer->github_link }}" target="_blank">GitHub</a>
                                    @else
                                      N/A
                                    @endif
                                  </td>
                                  <td>{{ ucfirst($developer->payment_method) }}</td>
                                  <td>{{ $developer->payment_details }}</td>
                                  <td>{{ $developer->about ?? '—' }}</td>
                                  <td>
                                    <!-- Edit & Delete Buttons (Same as before) -->
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editDeveloperModal{{ $developer->id }}">Edit</button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteDeveloperModal{{ $developer->id }}">Delete</button>
                                  </td>
                                </tr>
                                @empty
                                <tr>
                                  <td colspan="13" class="text-center">No developers found.</td>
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