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
								<li class="breadcrumb-item active" aria-current="page">Add Developer</li>
							</ol>
						</nav>
					</div>
					<div class="ms-auto">
						<div class="btn-group">
							<button type="button" class="btn btn-primary">Settings</button>
							<button type="button" class="btn btn-primary split-bg-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">	<span class="visually-hidden">Toggle Dropdown</span>
							</button>
							<div class="dropdown-menu dropdown-menu-right dropdown-menu-lg-end">	<a class="dropdown-item" href="javascript:;">Action</a>
								<a class="dropdown-item" href="javascript:;">Another action</a>
								<a class="dropdown-item" href="javascript:;">Something else here</a>
								<div class="dropdown-divider"></div>	<a class="dropdown-item" href="javascript:;">Separated link</a>
							</div>
						</div>
					</div> 
				</div>
				<!--end breadcrumb-->
      

        <!--<div class="card rounded-4">-->
        <!--  <div class="card-body p-4">-->
        <!--     <div class="position-relative mb-5">-->
        <!--      <img src="https://placehold.co/1920x500/png" class="img-fluid rounded-4 shadow" alt="">-->
        <!--      <div class="profile-avatar position-absolute top-100 start-50 translate-middle">-->
        <!--        <img src="https://placehold.co/110x110/png" class="img-fluid rounded-circle p-1 bg-grd-danger shadow" width="170" height="170" alt="">-->
        <!--      </div>-->
        <!--     </div>-->
        <!--      <div class="profile-info pt-5 d-flex align-items-center justify-content-between">-->
        <!--        <div class="">-->
        <!--          <h3>Jhon Deo</h3>-->
        <!--          <p class="mb-0">Engineer at BB Agency Industry<br>-->
        <!--           New York, United States</p>-->
        <!--        </div>-->
        <!--        <div class="">-->
        <!--          <a href="javascript:;" class="btn btn-grd-primary rounded-5 px-4"><i class="bi bi-chat me-2"></i>Send Message</a>-->
        <!--        </div>-->
        <!--      </div>-->
        <!--      <div class="kewords d-flex align-items-center gap-3 mt-4 overflow-x-auto">-->
        <!--         <button type="button" class="btn btn-sm btn-light rounded-5 px-4">UX Research</button>-->
        <!--         <button type="button" class="btn btn-sm btn-light rounded-5 px-4">CX Strategy</button>-->
        <!--         <button type="button" class="btn btn-sm btn-light rounded-5 px-4">Management</button>-->
        <!--      </div>-->
        <!--  </div>-->
        <!--</div>-->

        <div class="row">
           <div class="col-12 col-xl-12">
            <div class="card rounded-4 border-top border-4 border-primary border-gradient-1">
              <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-3">
                  <div class="">
                    <h5 class="mb-0 fw-bold">Add Developer</h5>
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
<form class="row g-4" method="POST" action="{{ route('storeDeveloper') }}" enctype="multipart/form-data">
    @csrf


  <!-- Basic Info -->
  <div class="col-md-6">
    <label for="fullName" class="form-label">Full Name</label>
    <input type="text" class="form-control" id="fullName" name="name" placeholder="Enter full name" required>
  </div>

  <div class="col-md-6">
    <label for="email" class="form-label">Email Address</label>
    <input type="email" class="form-control" id="email" name="email" placeholder="Enter email address" required>
  </div>

  <div class="col-md-6">
    <label for="phone" class="form-label">Phone Number</label>
    <input type="text" class="form-control" id="phone" name="phone" placeholder="Enter phone number" required>
  </div>

  <div class="col-md-6">
    <label for="password" class="form-label">Password</label>
    <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
  </div>

  <div class="col-md-12">
    <label for="profileImage" class="form-label">Profile Image</label>
    <input type="file" class="form-control" id="profileImage" name="profile_image" accept="image/*" required>
  </div>

  <!-- Developer Details -->
  <div class="col-md-12">
    <label for="portfolioLink" class="form-label">Portfolio Link</label>
    <input type="url" class="form-control" id="portfolioLink" name="portfolio_link" placeholder="https://yourportfolio.com" required>
  </div>

  <div class="col-md-6">
    <label for="skills" class="form-label">Skills / Tech Stack</label>
    <input type="text" class="form-control" id="skills" name="skills" placeholder="e.g. Laravel, React, Node.js, etc." required>
  </div>

  <div class="col-md-6">
    <label for="experience" class="form-label">Experience Level</label>
    <select class="form-select" id="experience" name="experience" required>
      <option selected disabled>Select level</option>
      <option value="beginner">Beginner</option>
      <option value="intermediate">Intermediate</option>
      <option value="expert">Expert</option>
    </select>
  </div>

  <div class="col-md-6">
    <label for="networkType" class="form-label">Network Type</label>
    <select class="form-select" id="networkType" name="network_type" required>
      <option selected disabled>Select network type</option>
      <option value="individual">Individual Developer</option>
      <option value="agency">Agency</option>
      <option value="team">Team / Group</option>
    </select>
  </div>

  <div class="col-md-6">
    <label for="githubLink" class="form-label">GitHub / Code Repository</label>
    <input type="url" class="form-control" id="githubLink" name="github_link" placeholder="https://github.com/username">
  </div>

  <div class="col-md-12">
    <label for="paymentMethod" class="form-label">Preferred Payment Method</label>
    <select class="form-select" id="paymentMethod" name="payment_method" required>
      <option selected disabled>Select a payment method</option>
      <option value="jazzcash">JazzCash</option>
      <option value="easypaisa">EasyPaisa</option>
      <option value="bank">Bank Transfer</option>
      <option value="paypal">PayPal</option>
      <option value="wise">Wise</option>
      <option value="crypto">Crypto Wallet</option>
    </select>
  </div>

  <div class="col-md-12">
    <label for="paymentDetails" class="form-label">Payment Account / Wallet Details</label>
    <input type="text" class="form-control" id="paymentDetails" name="payment_details" placeholder="Enter account number, IBAN, or wallet ID" required>
  </div>

  <!-- Optional: About -->
  <div class="col-md-12">
    <label for="about" class="form-label">About You (Optional)</label>
    <textarea class="form-control" id="about" name="about" rows="4" placeholder="Briefly describe yourself, your experience, and what you offer."></textarea>
  </div>

  <!-- Buttons -->
  <div class="col-md-12">
    <div class="d-md-flex d-grid align-items-center gap-3">
      <button type="submit" class="btn btn-grd-primary px-4">Add Developer</button>
      <button type="reset" class="btn btn-light px-4">Reset</button>
    </div>
  </div>

</form>

							</div>
            </div>
           </div>  
           <!--<div class="col-12 col-xl-4">-->
           <!-- <div class="card rounded-4">-->
           <!--   <div class="card-body">-->
           <!--     <div class="d-flex align-items-start justify-content-between mb-3">-->
           <!--       <div class="">-->
           <!--         <h5 class="mb-0 fw-bold">About</h5>-->
           <!--       </div>-->
           <!--       <div class="dropdown">-->
           <!--         <a href="javascript:;" class="dropdown-toggle-nocaret options dropdown-toggle"-->
           <!--           data-bs-toggle="dropdown">-->
           <!--           <span class="material-icons-outlined fs-5">more_vert</span>-->
           <!--         </a>-->
           <!--         <ul class="dropdown-menu">-->
           <!--           <li><a class="dropdown-item" href="javascript:;">Action</a></li>-->
           <!--           <li><a class="dropdown-item" href="javascript:;">Another action</a></li>-->
           <!--           <li><a class="dropdown-item" href="javascript:;">Something else here</a></li>-->
           <!--         </ul>-->
           <!--       </div>-->
           <!--      </div>-->
           <!--      <div class="full-info">-->
           <!--       <div class="info-list d-flex flex-column gap-3">-->
           <!--         <div class="info-list-item d-flex align-items-center gap-3"><span class="material-icons-outlined">account_circle</span><p class="mb-0">Full Name: Jhon Deo</p></div>-->
           <!--         <div class="info-list-item d-flex align-items-center gap-3"><span class="material-icons-outlined">done</span><p class="mb-0">Status: active</p></div>-->
           <!--         <div class="info-list-item d-flex align-items-center gap-3"><span class="material-icons-outlined">code</span><p class="mb-0">Role: Developer</p></div>-->
           <!--         <div class="info-list-item d-flex align-items-center gap-3"><span class="material-icons-outlined">flag</span><p class="mb-0">Country: USA</p></div>-->
           <!--         <div class="info-list-item d-flex align-items-center gap-3"><span class="material-icons-outlined">language</span><p class="mb-0">Language: English</p></div>-->
           <!--         <div class="info-list-item d-flex align-items-center gap-3"><span class="material-icons-outlined">send</span><p class="mb-0">Email: jhon.xyz</p></div>-->
           <!--         <div class="info-list-item d-flex align-items-center gap-3"><span class="material-icons-outlined">call</span><p class="mb-0">Phone: (124) 895-6724</p></div>-->
           <!--       </div>-->
           <!--     </div>-->
           <!--   </div>-->
           <!-- </div>-->
           <!-- <div class="card rounded-4">-->
           <!--   <div class="card-body">-->
           <!--     <div class="d-flex align-items-start justify-content-between mb-3">-->
           <!--       <div class="">-->
           <!--         <h5 class="mb-0 fw-bold">Accounts</h5>-->
           <!--       </div>-->
           <!--       <div class="dropdown">-->
           <!--         <a href="javascript:;" class="dropdown-toggle-nocaret options dropdown-toggle"-->
           <!--           data-bs-toggle="dropdown">-->
           <!--           <span class="material-icons-outlined fs-5">more_vert</span>-->
           <!--         </a>-->
           <!--         <ul class="dropdown-menu">-->
           <!--           <li><a class="dropdown-item" href="javascript:;">Action</a></li>-->
           <!--           <li><a class="dropdown-item" href="javascript:;">Another action</a></li>-->
           <!--           <li><a class="dropdown-item" href="javascript:;">Something else here</a></li>-->
           <!--         </ul>-->
           <!--       </div>-->
           <!--      </div>-->

           <!--     <div class="account-list d-flex flex-column gap-4">-->
           <!--       <div class="account-list-item d-flex align-items-center gap-3">-->
           <!--         <img src="assets/images/apps/05.png" width="35" alt="">-->
           <!--         <div class="flex-grow-1">-->
           <!--           <h6 class="mb-0">Google</h6>-->
           <!--           <p class="mb-0">Events and Reserch</p>-->
           <!--         </div>-->
           <!--         <div class="form-check form-switch">-->
           <!--           <input class="form-check-input" type="checkbox" checked>-->
           <!--         </div>-->
           <!--       </div>-->
           <!--       <div class="account-list-item d-flex align-items-center gap-3">-->
           <!--         <img src="assets/images/apps/02.png" width="35" alt="">-->
           <!--         <div class="flex-grow-1">-->
           <!--           <h6 class="mb-0">Skype</h6>-->
           <!--           <p class="mb-0">Events and Reserch</p>-->
           <!--         </div>-->
           <!--         <div class="form-check form-switch">-->
           <!--           <input class="form-check-input" type="checkbox" checked>-->
           <!--         </div>-->
           <!--       </div>-->
           <!--       <div class="account-list-item d-flex align-items-center gap-3">-->
           <!--         <img src="assets/images/apps/03.png" width="35" alt="">-->
           <!--         <div class="flex-grow-1">-->
           <!--           <h6 class="mb-0">Slack</h6>-->
           <!--           <p class="mb-0">Communication</p>-->
           <!--         </div>-->
           <!--         <div class="form-check form-switch">-->
           <!--           <input class="form-check-input" type="checkbox" checked>-->
           <!--         </div>-->
           <!--       </div>-->
           <!--       <div class="account-list-item d-flex align-items-center gap-3">-->
           <!--         <img src="assets/images/apps/06.png" width="35" alt="">-->
           <!--         <div class="flex-grow-1">-->
           <!--           <h6 class="mb-0">Instagram</h6>-->
           <!--           <p class="mb-0">Social Network</p>-->
           <!--         </div>-->
           <!--         <div class="form-check form-switch">-->
           <!--           <input class="form-check-input" type="checkbox" checked>-->
           <!--         </div>-->
           <!--       </div>-->
           <!--       <div class="account-list-item d-flex align-items-center gap-3">-->
           <!--         <img src="assets/images/apps/17.png" width="35" alt="">-->
           <!--         <div class="flex-grow-1">-->
           <!--           <h6 class="mb-0">Facebook</h6>-->
           <!--           <p class="mb-0">Social Network</p>-->
           <!--         </div>-->
           <!--         <div class="form-check form-switch">-->
           <!--           <input class="form-check-input" type="checkbox" checked>-->
           <!--         </div>-->
           <!--       </div>-->
           <!--       <div class="account-list-item d-flex align-items-center gap-3">-->
           <!--         <img src="assets/images/apps/11.png" width="35" alt="">-->
           <!--         <div class="flex-grow-1">-->
           <!--           <h6 class="mb-0">Paypal</h6>-->
           <!--           <p class="mb-0">Social Network</p>-->
           <!--         </div>-->
           <!--         <div class="form-check form-switch">-->
           <!--           <input class="form-check-input" type="checkbox" checked>-->
           <!--         </div>-->
           <!--       </div>-->
           <!--     </div>-->



           <!--   </div>-->
           <!-- </div>-->

           <!--</div>-->
        </div><!--end row-->
       


    </div>
  <!--end main wrapper-->
@endsection