@extends('layouts.developer-app')
@section('title', 'Developer Dashboard | ThinkWeDid')
@section('content')
<style>
    .main-wrapper{
            margin-top: 60px;
    padding-bottom: 20px;
    margin-left: 122px;
    }
</style>
  <!--start main wrapper-->
  <div class="main-wrapper">
    <div class="main-content">
     
                <div class="col-12 col-xl-8 m-auto">
                    <div class="card">
                                    <div class="card-body p-4">
                                        <h5 class="mb-4">Upload API Documentation</h5>
                                      
                                       <form id="uploadForm" action="{{ route('api-docs.store') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="mb-3">
                                              <label for="docTitle" class="form-label">Document Title</label>
                                              <input type="text" class="form-control" name="title" id="docTitle" placeholder="e.g. Authentication Guide">
                                            </div>
                                    
                                            <div class="mb-3">
                                              <label for="docDescription" class="form-label">Description</label>
                                              <textarea class="form-control" name="description" id="docDescription" rows="3" placeholder="Brief description of the documentation..."></textarea>
                                            </div>
                                    
                                            <div class="mb-3">
                                              <label for="docFile" class="form-label file-label">Upload File (PDF or Markdown)</label>
                                              <input class="form-control" name="file" type="file" id="docFile" accept=".pdf,.md">
                                            </div>
                                    
                                            <button type="submit" class="btn btn-grd-primary px-4">Upload</button>
                                            <button type="reset" class="btn btn-secondary">Reset</button>
                                          </form>
                                    
                                          <div id="uploadMsg" class="mt-3 text-success" style="display: none;">
                                            ✅ API documentation uploaded successfully (simulated)
                                          </div>
                                        </div>
                                      </div>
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