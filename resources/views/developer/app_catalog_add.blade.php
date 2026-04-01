@extends('layouts.developer-app')
@section('title', 'Developer Dashboard | ThinkWeDid')
@section('content')
                <div class="col-12 col-xl-8 m-auto">
                    <div class="card">
                                    <div class="card-body p-4">
                                        <h5 class="mb-4">Add App</h5>
                                        <form class="row g-3" method="POST" action="{{ route('apps.store') }}" enctype="multipart/form-data">
                                            @csrf
                                            <div class="mb-3">
                                                <label for="appName" class="form-label">App Name</label>
                                                <input type="text" class="form-control" id="appName" name="name" placeholder="Enter app name">
                                              </div>
                                      
                                            <div class="mb-3">
                                                <label for="appDescription" class="form-label">Description</label>
                                                <textarea class="form-control" id="appDescription" name="description" rows="4" placeholder="Enter app description"></textarea>
                                              </div>
                                      
                                              <div class="mb-3">
                                                <label for="appCategory" class="form-label">Category</label>
                                                <select class="form-select" id="appCategory"name="category">
                                                  <option selected disabled>Select category</option>
                                                  <option value="productivity">Productivity</option>
                                                  <option value="marketing">Marketing</option>
                                                  <option value="analytics">Analytics</option>
                                                  <option value="communication">Communication</option>
                                                </select>
                                              </div>
                                      
                                              <div class="mb-3">
                                                <label for="pricingTier" class="form-label" >Pricing Tier</label>
                                                <select class="form-select" id="pricingTier"name="pricing_tier">
                                                  <option selected disabled>Select pricing tier</option>
                                                  <option value="starter">Starter</option>
                                                  <option value="pro">Pro</option>
                                                  <option value="enterprise">Enterprise</option>
                                                </select>
                                              </div>
                                      
                                              <div class="mb-3">
                                                <label for="appLogo" class="form-label">App Logo</label>
                                                <input class="form-control" type="file" id="appLogo" name="logo">
                                              </div>
                                      
                                              <div class="mb-3">
                                                <label for="screenshots" class="form-label">Screenshots</label>
                                                <input class="form-control" type="file" id="screenshots" name="screenshots" multiple>
                                              </div>
                                            <div class="col-md-12">
                                                <div class="d-md-flex d-grid align-items-center gap-3">
                                                    <button type="submit" class="btn btn-grd-primary px-4">Submit</button>
                                                    <button type="button" class="btn btn-grd-royal px-4">Reset</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                  </div>
       



  
  <script>
    $(".data-attributes span").peity("donut")
  </script>
  
  <script>
	   new PerfectScrollbar(".user-list")
  </script>

@endsection