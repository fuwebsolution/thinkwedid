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
								<li class="breadcrumb-item active" aria-current="page">Add Category</li>
							</ol>
						</nav>
					</div>
				</div>
				<!--end breadcrumb-->


                <div class="row">
                   <div class="col-12 col-xl-12">
                    <div class="card rounded-4 border-top border-4 border-primary border-gradient-1">
                      <div class="card-body p-4">
                        <div class="d-flex align-items-start justify-content-between mb-3">
                          <div class="">
                            <h5 class="mb-0 fw-bold">Add Category</h5>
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
						    <form class="row g-4" method="POST" action="{{ route('storeCategory') }}" enctype="multipart/form-data">
                                @csrf
                            
                                <div class="col-md-12">
                                    <label for="title" class="form-label">Category Title</label>
                                    <input type="text" class="form-control" id="title" name="title" placeholder="Enter Category Title" required>
                                </div>
                            
                                <div class="col-md-12">
                                    <label for="description" class="form-label">Category Description</label>
                                    <textarea class="form-control" name="description" id="description" placeholder="Enter Category Description"></textarea>
                                </div>
                            
                                <div class="col-md-12">
                                    <label for="image" class="form-label">Category Representation Image</label>
                                    <input type="file" class="form-control" id="image" name="image">
                                </div>
                            
                                <div class="col-md-12">
                                    <div class="d-md-flex d-grid align-items-center gap-3">
                                        <button type="submit" class="btn btn-grd-primary px-4">Create Category</button>
                                        <button type="reset" class="btn btn-light px-4">Reset</button>
                                    </div>
                                </div>
                            </form>

						 </div>
            </div>
           </div>
        </div>
        <!--end row-->
    </div>
  <!--end main wrapper-->
@endsection