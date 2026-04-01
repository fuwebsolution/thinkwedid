@extends('layouts.developer-app')
@section('title',  'Developer Dashboard | ThinkWeDid')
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
								<li class="breadcrumb-item active" aria-current="page">Add Product</li>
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
                    <h5 class="mb-0 fw-bold">Add Product</h5>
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
	<!--<form class="row g-4" method="POST" action="{{ route('storeProduct') }}" enctype="multipart/form-data">-->
 <!--     @csrf-->
    
 <!--     <div class="col-md-6">-->
 <!--       <label for="productTitle" class="form-label">Product Title</label>-->
 <!--       <input type="text" class="form-control" id="productTitle" name="product_title" placeholder="Enter Product Title">-->
 <!--     </div>-->
    
 <!--     <div class="col-md-6">-->
 <!--       <label for="productLink" class="form-label">Product Live Link</label>-->
 <!--       <input type="url" class="form-control" id="productLink" name="product_link" placeholder="https://example.com">-->
 <!--     </div>-->
    
 <!--     <div class="col-md-12">-->
 <!--       <label for="productDescription" class="form-label">Product Description</label>-->
 <!--       <textarea class="form-control" id="productDescription" name="product_description" placeholder="Enter Product Description"></textarea>-->
 <!--     </div>-->
    
 <!--     <div class="col-md-6">-->
 <!--       <label for="subscriptionType" class="form-label">Product Subscription Type</label>-->
 <!--       <select class="form-select" id="subscriptionType" name="subscription_type" onchange="toggleSubscriptionPricing(this.value)">-->
 <!--         <option selected disabled>Select Subscription Type</option>-->
 <!--         <option value="free">Free</option>-->
 <!--         <option value="premium">Premium</option>-->
 <!--       </select>-->
 <!--     </div>-->
    
 <!--     <div class="col-md-6 d-none" id="subscriptionPricing">-->
 <!--       <label class="form-label">Pricing Details (Premium)</label>-->
 <!--       <div class="d-flex gap-2">-->
 <!--         <input type="text" class="form-control" name="monthly_price" placeholder="Monthly Price">-->
 <!--         <input type="text" class="form-control" name="yearly_price" placeholder="Yearly Price">-->
 <!--       </div>-->
 <!--     </div>-->
    
 <!--     <div class="col-md-6">-->
 <!--       <label for="productVideo" class="form-label">Product Working Video</label>-->
 <!--       <input type="url" class="form-control" id="productVideo" name="product_video" placeholder="https://youtube.com/...">-->
 <!--     </div>-->
    
 <!--     <div class="col-md-6">-->
 <!--       <label for="productImages" class="form-label">Product Images</label>-->
 <!--       <input type="file" class="form-control" id="productImages" name="product_images[]" multiple>-->
 <!--     </div>-->
    
 <!--     <div class="col-md-12">-->
 <!--       <label for="productCategory" class="form-label">Product Category</label>-->
 <!--       <select id="productCategory" class="form-select" name="product_category">-->
 <!--         <option selected disabled>Select Product Category</option>-->
 <!--         @foreach($categories as $category)-->
 <!--         <option value="{{ $category->title }}">{{ $category->title }}</option>-->
 <!--         @endforeach-->
 <!--       </select>-->
 <!--     </div>-->
    
 <!--     <div class="col-md-12">-->
 <!--       <div class="d-md-flex d-grid align-items-center gap-3">-->
 <!--         <button type="submit" class="btn btn-grd-primary px-4">Submit Product</button>-->
 <!--         <button type="reset" class="btn btn-light px-4">Reset</button>-->
 <!--       </div>-->
 <!--     </div>-->
    
 <!--   </form>-->
 <form class="row g-4" method="POST" action="{{ route('dev.products.store') }}" enctype="multipart/form-data">
  @csrf

  {{-- Product Title --}}
  <div class="col-md-6">
    <label class="form-label">Product Title</label>
    <input type="text" class="form-control" name="product_title" required>
  </div>

  {{-- Product Category --}}
  <div class="col-md-6">
    <label class="form-label">Product Category</label>
    <select class="form-select" name="product_category" required>
      <option selected disabled>Select Category</option>
      @foreach($categories as $category)
        <option value="{{ $category->title }}">{{ $category->title }}</option>
      @endforeach
    </select>
  </div>

  {{-- Product Images --}}
  <div class="col-md-12">
    <label class="form-label">Product Images (Min 7-8)</label>
    <input type="file" class="form-control" name="product_images[]" multiple accept="image/*" required onchange="validateImageCount(this)">
  </div>

  {{-- SSL Secured and Award Winner --}}
  <div class="col-md-6">
    <label class="form-label d-block">Badges</label>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="checkbox" name="ssl_secured" id="ssl_secured">
      <label class="form-check-label" for="ssl_secured">SSL Secured</label>
    </div>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="checkbox" name="award_winner" id="award_winner">
      <label class="form-check-label" for="award_winner">Award Winner</label>
    </div>
  </div>

  {{-- Price and Discount --}}
  <div class="col-md-3">
    <label class="form-label">Price</label>
    <input type="number" class="form-control" name="price" placeholder="e.g. 100">
  </div>

  <div class="col-md-3">
    <label class="form-label">Discount (%)</label>
    <input type="number" class="form-control" name="discount" placeholder="e.g. 20">
  </div>

  {{-- Product Description --}}
  <div class="col-md-12">
    <label class="form-label">Product Description</label>
    <textarea class="form-control" name="product_description" rows="3"></textarea>
  </div>

  {{-- Pricing Type --}}
  <div class="col-md-6">
    <label class="form-label">Pricing Type</label>
    <select class="form-select" name="pricing_type" id="pricingTypeSelect" onchange="togglePricingFields()">
      <option selected disabled>Select Pricing Type</option>
      <option value="freemium">Freemium</option>
      <option value="premium">Premium</option>
    </select>
  </div>

  {{-- Pricing Fields --}}
  <div class="col-md-6 d-none" id="pricingFields">
    <label class="form-label">Pricing Details</label>
    <!--<div class="d-flex gap-2 flex-wrap">-->
    <!--  <input type="text" class="form-control" name="monthly_price" placeholder="Monthly Price">-->
    <!--  <input type="text" class="form-control" name="yearly_price" placeholder="Annual Price">-->
    <!--  <input type="text" class="form-control" name="lifetime_price" placeholder="Lifetime Price">-->
    <!--</div>-->
    {{-- Pricing --}}
      <div class="col-md-12 mb-3">
        <label class="form-label">Monthly Price</label>
        <input type="number" class="form-control" name="monthly_price" placeholder="e.g. PKR:1000/-">
      </div>
    
      <div class="col-md-12 mb-3">
        <label class="form-label">Yearly Price</label>
        <input type="number" class="form-control" name="yearly_price" placeholder="e.g. PKR:11,999/-">
      </div>
      
      <div class="col-md-12 mb-3">
        <label class="form-label">Lifetime Price</label>
        <input type="number" class="form-control" name="lifetime_price" placeholder="e.g. PKR:24,999/-">
      </div>
  </div>

  {{-- Plan Details --}}
  <div class="col-md-12">
    <label class="form-label">Plan Features</label>
    <textarea class="form-control" name="plan_details" rows="4" placeholder="e.g. Unlimited projects, Team collaboration, etc."></textarea>
  </div>

  {{-- Money Back Guarantee --}}
  <div class="col-md-6">
    <label class="form-label">Money Back Guarantee</label>
    <select class="form-select" name="moneyback_guarantee">
      <option selected disabled>Select Option</option>
      <option value="7">7 Days</option>
      <option value="14">14 Days</option>
      <option value="30">30 Days</option>
    </select>
  </div>

  {{-- Platform Details --}}
  <div class="col-md-6">
    <label class="form-label">Platform Supported</label>
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="platforms[]" value="Web" id="web">
      <label class="form-check-label" for="web">Web</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="platforms[]" value="iOS" id="ios">
      <label class="form-check-label" for="ios">iOS</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="platforms[]" value="Android" id="android">
      <label class="form-check-label" for="android">Android</label>
    </div>
  </div>

  <div class="col-md-4">
    <label class="form-label">Team Size</label>
    <select class="form-select" name="team_size">
      <option selected disabled>Select Team Size</option>
      <option value="Up to 10">Up to 10 members</option>
      <option value="Up to 50">Up to 50 members</option>
      <option value="Unlimited">Unlimited</option>
    </select>
  </div>

  <div class="col-md-4">
    <label class="form-label">Storage</label>
    <input type="text" class="form-control" name="storage" placeholder="e.g. 100GB">
  </div>

  <div class="col-md-4">
    <label class="form-label">Support</label>
    <input type="text" class="form-control" name="support" placeholder="e.g. 24/7 Priority">
  </div>

  {{-- Features --}}
  <div class="col-md-12">
    <label class="form-label">Features</label>
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="free_trial" value="14 days" id="trial">
      <label class="form-check-label" for="trial">14-Day Free Trial (or Lifetime if Free)</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="setup_time" value="< 5 minutes" id="setup">
      <label class="form-check-label" for="setup">Setup Time &lt; 5 Minutes</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="api_access" value="Full REST API" id="api">
      <label class="form-check-label" for="api">API Access</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="integration" value="100+ Available" id="integration">
      <label class="form-check-label" for="integration">100+ Integrations Available</label>
    </div>
  </div>

  {{-- FAQ --}}
 
                <!-- FAQ -->
                <div class="col-md-12">
                    <label class="form-label">FAQ</label>
                    <div id="faq-wrapper">
                        <div class="row mb-2">
                            <div class="col-md-5">
                                <input type="text" class="form-control" name="faq_question[]" placeholder="Question">
                            </div>
                            <div class="col-md-5">
                                <input type="text" class="form-control" name="faq_answer[]" placeholder="Answer">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-success add-faq">+</button>
                            </div>
                        </div>
                    </div>
                </div>

  {{-- Compare & Competitions --}}
  <div class="col-md-6">
    <label class="form-label">Compare</label>
    <input type="text" class="form-control" name="compare" placeholder="e.g. Similar to XYZ product">
  </div>

  <div class="col-md-6">
    <label class="form-label">Feature Competitions (A, B)</label>
    <input type="text" class="form-control" name="feature_competitions" placeholder="e.g. Competitor A, Competitor B">
  </div>
  
  {{-- Product Link & Product Video Link --}}
  <div class="col-md-6">
    <label class="form-label">Product Link</label>
    <input type="url" class="form-control" name="product_link" placeholder="e.g. https://www.mySaasProduct...">
  </div>

  <div class="col-md-6">
    <label class="form-label">Product Video</label>
    <input type="file" class="form-control" name="product_video" placeholder="e.g. Add Product Video Here">
  </div>

  {{-- Submit --}}
  <div class="col-md-12">
    <div class="d-flex gap-3">
      <button type="submit" class="btn btn-grd-primary">Submit Product</button>
      <button type="reset" class="btn btn-light">Reset</button>
    </div>
  </div>
</form>


<!-- JavaScript for Subscription Toggle -->
<script>
  function toggleSubscriptionPricing(value) {
    const pricingFields = document.getElementById('subscriptionPricing');
    if (value === 'premium') {
      pricingFields.classList.remove('d-none');
    } else {
      pricingFields.classList.add('d-none');
    }
  }
</script>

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
<script>
  function togglePricingFields() {
    const pricingType = document.getElementById('pricingTypeSelect').value;
    const pricingFields = document.getElementById('pricingFields');
    pricingFields.classList.toggle('d-none', pricingType !== 'premium');
  }

//   function validateImageCount(input) {
//     const files = input.files;
//     if (files.length < 1) {
//       alert('Please upload at least 1 product images.');
//       input.value = ''; // Reset input
//     }
//   }

 document.addEventListener('click', function (e) {
        if (e.target.classList.contains('add-faq')) {
            let wrapper = document.getElementById('faq-wrapper');
            let html = `
                <div class="row mb-2">
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="faq_question[]" placeholder="Question">
                    </div>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="faq_answer[]" placeholder="Answer">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger remove-faq">-</button>
                    </div>
                </div>`;
            wrapper.insertAdjacentHTML('beforeend', html);
        }

        if (e.target.classList.contains('remove-faq')) {
            e.target.closest('.row').remove();
        }
    });
</script>


@endsection