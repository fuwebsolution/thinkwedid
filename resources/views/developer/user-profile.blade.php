@extends('layouts.developer-app')
@section('title', 'Developer Profile User Dashboard | ThinkWeDid')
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
								<li class="breadcrumb-item active" aria-current="page">User Profile</li>
							</ol>
						</nav>
					</div>
				</div>
				<!--end breadcrumb-->
        <form action="{{ route('developer.avatar.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
    
        <div class="card rounded-4">
            <div class="card-body p-4">
    
                {{-- Removed background image --}}
    
                <div class="profile-avatar position-relative text-center mb-4">
                    <label for="avatarUpload" style="cursor:pointer;">
                        <img src="{{ $user->avatar ? asset($user->avatar) : 'https://placehold.co/110x110/png' }}"
                         class="img-fluid rounded-circle p-1 bg-grd-danger shadow"
                         width="170" height="170" alt="Click to upload">

                    </label>
                    <input type="file" name="avatar" id="avatarUpload" class="d-none" onchange="this.form.submit()" accept="image/*">
                </div>
    
                <div class="profile-info pt-3 d-flex align-items-center justify-content-center text-center">
                    <div>
                        <h3>{{ $user->name }}</h3>
                        <p class="mb-0">{{ $user->city ?? 'City not set' }}<br>{{ $user->country ?? 'Country not set' }}</p>
                    </div>
                </div>
    
            </div>
        </div>
    </form>


        <div class="row">
           <div class="col-12 col-xl-8">
            <div class="card rounded-4 border-top border-4 border-primary border-gradient-1">
              <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-3">
                  <div class="">
                    <h5 class="mb-0 fw-bold">Edit Profile</h5>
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
								<form class="row g-4" method="POST" action="{{ route('developer.profile.update') }}">
    @csrf

    <div class="col-md-6">
        <label for="input1" class="form-label">Name</label>
        <input type="text" class="form-control" name="name" id="input1" value="{{ $user->name }}" required>
    </div>

    <div class="col-md-6">
        <label for="input3" class="form-label">Phone</label>
        <input type="text" class="form-control" name="phone" id="input3" value="{{ $user->phone }}">
    </div>

    <div class="col-md-12">
        <label for="input4" class="form-label">Email</label>
        <input type="email" class="form-control" name="email" id="input4" value="{{ $user->email }}" required>
    </div>

    <div class="col-md-12">
        <label for="input5" class="form-label">Password (Leave blank to keep unchanged)</label>
        <input type="password" class="form-control" name="password" id="input5">
    </div>

    <div class="col-md-12">
        <label for="input7" class="form-label">Country</label>
        <input type="text" class="form-control" name="country" id="input7" value="{{ $user->country }}">
    </div>

    <div class="col-md-6">
        <label for="input8" class="form-label">City</label>
        <input type="text" class="form-control" name="city" id="input8" value="{{ $user->city }}">
    </div>

    <div class="col-md-4">
        <label for="input9" class="form-label">State</label>
        <input type="text" class="form-control" name="state" id="input9" value="{{ $user->state }}">
    </div>

    <div class="col-md-2">
        <label for="input10" class="form-label">Zip</label>
        <input type="text" class="form-control" name="zip" id="input10" value="{{ $user->zip }}">
    </div>

    <div class="col-md-12">
        <label for="input11" class="form-label">Address</label>
        <textarea class="form-control" name="address" id="input11" rows="4">{{ $user->address }}</textarea>
    </div>

    <div class="col-md-12">
        <div class="d-md-flex d-grid align-items-center gap-3">
            <button type="submit" class="btn btn-grd-primary px-4">Update Profile</button>
            <button type="reset" class="btn btn-light px-4">Reset</button>
        </div>
    </div>
</form>

							</div>
            </div>
           </div>  
<div class="col-12 col-xl-4">
    <div class="card rounded-4">
        <div class="card-body">
            <div class="d-flex align-items-start justify-content-between mb-3">
                <h5 class="mb-0 fw-bold">About</h5>
            </div>

            <div class="full-info">
                <div class="info-list d-flex flex-column gap-3">

                    <div class="info-list-item d-flex align-items-center gap-3">
                        <span class="material-icons-outlined">account_circle</span>
                        <p class="mb-0">Full Name: {{ $user->name }}</p>
                    </div>

                    <div class="info-list-item d-flex align-items-center gap-3">
                        <span class="material-icons-outlined">done</span>
                        <p class="mb-0">Status: {{ $user->status ?? 'Active' }}</p>
                    </div>

                    <div class="info-list-item d-flex align-items-center gap-3">
                        <span class="material-icons-outlined">code</span>
                        <p class="mb-0">
                            Role:
                            @if($user->role_id == 1)
                                User
                            @elseif($user->role_id == 2)
                                Admin
                            @elseif($user->role_id == 3)
                                Developer
                            @else
                                Unknown
                            @endif
                        </p>
                    </div>

                    <div class="info-list-item d-flex align-items-center gap-3">
                        <span class="material-icons-outlined">flag</span>
                        <p class="mb-0">Country: {{ $user->country ?? 'N/A' }}</p>
                    </div>

                    <div class="info-list-item d-flex align-items-center gap-3">
                        <span class="material-icons-outlined">language</span>
                        <p class="mb-0">Language: English</p> {{-- Optional: Add dynamic language --}}
                    </div>

                    <div class="info-list-item d-flex align-items-center gap-3">
                        <span class="material-icons-outlined">send</span>
                        <p class="mb-0">Email: {{ $user->email }}</p>
                    </div>

                    <div class="info-list-item d-flex align-items-center gap-3">
                        <span class="material-icons-outlined">call</span>
                        <p class="mb-0">Phone: {{ $user->phone ?? 'N/A' }}</p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
        </div><!--end row-->
       


    </div>
  <!--end main wrapper-->
@endsection