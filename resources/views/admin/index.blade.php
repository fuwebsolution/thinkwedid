@extends('layouts.admin-app')
@section('title', 'Admin Dashboard | ThinkWeDid')
@section('content')
<div class="main-content">
      <!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Dashboard</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Analysis</li>
							</ol>
						</nav>
					</div>
				</div>
				<!--end breadcrumb-->
     
        <div class="row">
          <div class="col-xxl-8 d-flex align-items-stretch">
            <div class="card w-100 overflow-hidden rounded-4">
              <div class="card-body position-relative p-4">
                <div class="row">
                  <div class="col-12 col-sm-7">
                    <div class="d-flex align-items-center gap-3 mb-5">
                      <img src="{{ asset(auth()->user()->avatar) }}" class="rounded-circle bg-grd-info p-1"  width="60" height="60" alt="user">
                      <div class="">
                        <p class="mb-0 fw-semibold">Welcome back</p>
                        <h4 class="fw-semibold mb-0 fs-4 mb-0">{{ auth()->user()->name }}</h4>
                      </div>
                    </div>
                    <div class="d-flex align-items-center gap-5">
                      <div class="">
                        <h4 class="mb-1 fw-semibold d-flex align-content-center">$0<i class="ti ti-arrow-up-right fs-5 lh-base text-success"></i>
                        </h4>
                        <p class="mb-3">Today's Sales</p>
                        <div class="progress mb-0" style="height:5px;">
                          <div class="progress-bar bg-grd-success" role="progressbar" style="width: 5%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                      </div>
                      <div class="vr"></div>
                      <div class="">
                        <h4 class="mb-1 fw-semibold d-flex align-content-center">0%<i class="ti ti-arrow-up-right fs-5 lh-base text-success"></i>
                        </h4>
                        <p class="mb-3">Growth Rate</p>
                        <div class="progress mb-0" style="height:5px;">
                          <div class="progress-bar bg-grd-danger" role="progressbar" style="width: 5%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-sm-5">
                    <div class="welcome-back-img pt-4">
                       <img src="assets/images/gallery/welcome-back-3.png" height="180" alt="">
                    </div>
                  </div>
                </div><!--end row-->
              </div>
            </div>
          </div>
          <div class="col-xl-6 col-xxl-2 d-flex align-items-stretch">
  <div class="card w-100 rounded-4">
    <div class="card-body">
      <div class="d-flex align-items-start justify-content-between mb-1">
        <div class="">
          <h5 class="mb-0">{{ number_format($activeUsers) }}</h5>
          <p class="mb-0">Active Users</p>
        </div>
      </div>
      <div class="chart-container2">
        <div id="chart1"></div>
      </div>
      <div class="text-center">
        <p class="mb-0 font-12">Updated from database</p>
      </div>
    </div>
  </div>
</div>

<div class="col-xl-6 col-xxl-2 d-flex align-items-stretch">
  <div class="card w-100 rounded-4">
    <div class="card-body">
      <div class="d-flex align-items-start justify-content-between mb-3">
        <div class="">
          <h5 class="mb-0">{{ number_format($totalUsers) }}</h5>
          <p class="mb-0">Total Users</p>
        </div>
      </div>
      <div class="chart-container2">
        <div id="chart2"></div>
      </div>
      <div class="text-center">
        <p class="mb-0 font-12">Dynamic count from users table</p>
      </div>
    </div>
  </div>
</div>

          <div class="col-xl-6 col-xxl-4 d-flex align-items-stretch">
            <div class="card w-100 rounded-4">
              <div class="card-header border-0 p-3 border-bottom">
                <div class="d-flex align-items-start justify-content-between">
                  <div class="">
                    <h5 class="mb-0">New Users</h5>
                  </div>
                  <div class="dropdown">
                    <a href="javascript:;" class="dropdown-toggle-nocaret options dropdown-toggle" data-bs-toggle="dropdown">
                      <span class="material-icons-outlined fs-5">more_vert</span>
                    </a>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="{{ route('addUser') }}">Add User</a></li>
                      <li><a class="dropdown-item" href="{{ route('manageUser') }}">Manage User</a></li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="card-body p-0">
                <div class="user-list p-3">
                  <div class="d-flex flex-column gap-3">
                  @foreach($newUsers as $user)
                    <div class="d-flex align-items-center gap-3">
                      <img src="{{ $user->profile_image ? asset('storage/' . $user->profile_image) : 'https://placehold.co/110x110/png' }}"
                           width="45" height="45" class="rounded-circle" alt="User Image">
                      <div class="flex-grow-1">
                        <h6 class="mb-0">{{ $user->name }}</h6>
                        <p class="mb-0">{{ '@' . Str::slug($user->name, '_') }}</p>
                      </div>
                      <div class="form-check form-check-inline me-0">
                        <input class="form-check-input ms-0" type="checkbox">
                      </div>
                    </div>
                  @endforeach
                </div>

                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-12 col-xxl-8 d-flex align-items-stretch">
            <div class="card w-100 rounded-4">
              <div class="card-body">
               <div class="d-flex align-items-start justify-content-between mb-3">
                  <div class="">
                    <h5 class="mb-0">Recent Subscriptions</h5>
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
                          <th>Amount</th>
                          <th>Developer</th>
                          <th>Status</th>
                          <th>Rating</th>
                        </tr>
                       </thead>
                        <tbody>
                          <!--<tr>-->
                          <!--  <td>-->
                          <!--    <div class="d-flex align-items-center gap-3">-->
                          <!--       <div class="">-->
                          <!--          <img src="https://placehold.co/110x110/png" class="rounded-circle" width="50" height="50" alt="">-->
                          <!--       </div>-->
                          <!--       <p class="mb-0">Sports Shoes</p>-->
                          <!--    </div>-->
                          <!--  </td>-->
                          <!--  <td>$149</td>-->
                          <!--  <td>Julia Sunota</td>-->
                          <!--  <td><p class="dash-lable mb-0 bg-success bg-opacity-10 text-success rounded-2">Completed</p></td>-->
                          <!--  <td>-->
                          <!--    <div class="d-flex align-items-center gap-1">-->
                          <!--      <p class="mb-0">5.0</p>-->
                          <!--      <i class="material-icons-outlined text-warning fs-6">star</i>-->
                          <!--    </div>-->
                          <!--  </td>-->
                          <!--</tr>-->
                          <!--<tr>-->
                          <!--  <td>-->
                          <!--    <div class="d-flex align-items-center gap-3">-->
                          <!--       <div class="">-->
                          <!--          <img src="https://placehold.co/110x110/png" class="rounded-circle" width="50" height="50" alt="">-->
                          <!--       </div>-->
                          <!--       <p class="mb-0">Goldan Watch</p>-->
                          <!--    </div>-->
                          <!--  </td>-->
                          <!--  <td>$168</td>-->
                          <!--  <td>Julia Sunota</td>-->
                          <!--  <td><p class="dash-lable mb-0 bg-success bg-opacity-10 text-success rounded-2">Completed</p></td>-->
                          <!--  <td>-->
                          <!--    <div class="d-flex align-items-center gap-1">-->
                          <!--      <p class="mb-0">5.0</p>-->
                          <!--      <i class="material-icons-outlined text-warning fs-6">star</i>-->
                          <!--    </div>-->
                          <!--  </td>-->
                          <!--</tr>-->
                          <!--<tr>-->
                          <!--  <td>-->
                          <!--    <div class="d-flex align-items-center gap-3">-->
                          <!--       <div class="">-->
                          <!--          <img src="https://placehold.co/110x110/png" class="rounded-circle" width="50" height="50" alt="">-->
                          <!--       </div>-->
                          <!--       <p class="mb-0">Men Polo Tshirt</p>-->
                          <!--    </div>-->
                          <!--  </td>-->
                          <!--  <td>$124</td>-->
                          <!--  <td>Julia Sunota</td>-->
                          <!--  <td><p class="dash-lable mb-0 bg-warning bg-opacity-10 text-warning rounded-2">Pending</p></td>-->
                          <!--  <td>-->
                          <!--    <div class="d-flex align-items-center gap-1">-->
                          <!--      <p class="mb-0">4.0</p>-->
                          <!--      <i class="material-icons-outlined text-warning fs-6">star</i>-->
                          <!--    </div>-->
                          <!--  </td>-->
                          <!--</tr>-->
                          <!--<tr>-->
                          <!--  <td>-->
                          <!--    <div class="d-flex align-items-center gap-3">-->
                          <!--       <div class="">-->
                          <!--          <img src="https://placehold.co/110x110/png" class="rounded-circle" width="50" height="50" alt="">-->
                          <!--       </div>-->
                          <!--       <p class="mb-0">Blue Jeans Casual</p>-->
                          <!--    </div>-->
                          <!--  </td>-->
                          <!--  <td>$289</td>-->
                          <!--  <td>Julia Sunota</td>-->
                          <!--  <td><p class="dash-lable mb-0 bg-success bg-opacity-10 text-success rounded-2">Completed</p></td>-->
                          <!--  <td>-->
                          <!--    <div class="d-flex align-items-center gap-1">-->
                          <!--      <p class="mb-0">3.0</p>-->
                          <!--      <i class="material-icons-outlined text-warning fs-6">star</i>-->
                          <!--    </div>-->
                          <!--  </td>-->
                          <!--</tr>-->
                          <!--<tr>-->
                          <!--  <td>-->
                          <!--    <div class="d-flex align-items-center gap-3">-->
                          <!--       <div class="">-->
                          <!--          <img src="https://placehold.co/110x110/png" class="rounded-circle" width="50" height="50" alt="">-->
                          <!--       </div>-->
                          <!--       <p class="mb-0">Fancy Shirts</p>-->
                          <!--    </div>-->
                          <!--  </td>-->
                          <!--  <td>$389</td>-->
                          <!--  <td>Julia Sunota</td>-->
                          <!--  <td><p class="dash-lable mb-0 bg-danger bg-opacity-10 text-danger rounded-2">Canceled</p></td>-->
                          <!--  <td>-->
                          <!--    <div class="d-flex align-items-center gap-1">-->
                          <!--      <p class="mb-0">2.0</p>-->
                          <!--      <i class="material-icons-outlined text-warning fs-6">star</i>-->
                          <!--    </div>-->
                          <!--  </td>-->
                          <!--</tr>-->

                        </tbody>
                     </table>
                          <p class="text-center">No Subscriptions Found</p>
                 </div>
              </div>
            </div>
          </div>
        </div>



    </div>
    <script>
    let chartMonths = @json($months);
    let chartData = @json($chartData);
</script>

@endsection