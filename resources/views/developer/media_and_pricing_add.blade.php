@extends('layouts.developer-app')
@section('title', 'Developer Dashboard | ThinkWeDid')
@section('content')

                <!--main content-->
                <div class="col-12 col-xl-8 m-auto">
                    <div class="card">
                                    <div class="card-body p-4">
                                        <h5 class="mb-4">Media & Pricing</h5>
                                       <form class="row g-3" action="{{ route('media.store') }}" method="POST" enctype="multipart/form-data">
                                           @csrf
                                            <div class="mb-3">
                                                <label for="appLogo" class="form-label">App Logo</label>
                                                <input class="form-control" type="file" id="appLogo" name="appLogo">
                                              </div>
                                      
                                              <div class="mb-3">
                                                <label for="screenshots" class="form-label">Screenshots</label>
                                                <input class="form-control" type="file" id="screenshots" name="screenshots[]" multiple>
                                              </div>
                                      
                                              <div class="mb-3">
                                                <label for="videoUrl" class="form-label">Promo Video URL (YouTube/Vimeo)</label>
                                                <input type="url" class="form-control" id="videoUrl" name="videoUrl" placeholder="https://...">
                                              </div>
                                      
                                              <hr>
                                      
                                              <h5 class="mb-3">Pricing Details</h5>
                                      
                                              <div class="mb-3">
                                                <label for="starterPrice" class="form-label">Starter Plan Price</label>
                                                <input type="number" class="form-control" id="starterPrice" name="starterPrice" placeholder="$10">
                                              </div>
                                      
                                              <div class="mb-3">
                                                <label for="proPrice" class="form-label">Pro Plan Price</label>
                                                <input type="number" class="form-control" id="proPrice" name="proPrice" placeholder="$25">
                                              </div>
                                      
                                              <div class="mb-3">
                                                <label for="enterprisePrice" class="form-label">Enterprise Plan Price</label>
                                                <input type="number" class="form-control" id="enterprisePrice" name="enterprisePrice" placeholder="$50">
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
       

 

  <!--bootstrap js-->
  <script src="assets/js/bootstrap.bundle.min.js"></script>

  <!--plugins-->
  <script src="assets/js/jquery.min.js"></script>
  <!--plugins-->
  <script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
  <script src="assets/plugins/metismenu/metisMenu.min.js"></script>
  <script src="assets/plugins/apexchart/apexcharts.min.js"></script>
  <script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
  <script src="assets/plugins/peity/jquery.peity.min.js"></script>
  <script>
    $(".data-attributes span").peity("donut")
  </script>
  <script src="assets/js/main.js"></script>
  <script src="assets/js/dashboard1.js"></script>
  <script>
	   new PerfectScrollbar(".user-list")
  </script>
@endsection