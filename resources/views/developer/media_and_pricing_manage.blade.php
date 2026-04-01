@extends('layouts.developer-app')
@section('title', 'Developer Dashboard | ThinkWeDid')
@section('content')
<style>
    .main-wrapper{
            margin-top: 7px;
    padding-bottom: 20px;
    margin-left: 122px;
    }
</style>
<main class="main-wrapper">
    <div class="main-content">
<div class="container my-5">
 
    <h6 class="mb-0 text-uppercase">Media & Pricing</h6>
    <hr>
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>App Logo</th>
                            <th>Screenshots</th>
                            <th>Video URL</th>
                            <th>Starter Price</th>
                            <th>Pro Price</th>
                            <th>Enterprise Price</th>
                            <th>Actions</th>
                          </tr>
                        </thead>
                        <tbody>
                          <!-- Sample Row -->
                          <tr>
                            <td>1</td>
                            <td><img src="logo.png" alt="Logo" class="logo-preview"></td>
                            <td>
                              <img src="screenshot1.png" alt="Shot 1" class="screenshot-preview">
                              <img src="screenshot2.png" alt="Shot 2" class="screenshot-preview">
                            </td>
                            <td><a href="https://youtube.com/watch?v=xyz123" target="_blank">Watch Video</a></td>
                            <td>$10</td>
                            <td>$25</td>
                            <td>$50</td>
                            <td>
                              <button class="btn btn-sm btn-primary me-2">Edit</button>
                              <button class="btn btn-sm btn-danger">Delete</button>
                            </td>
                          </tr>
                  
                          <!-- More rows can be added dynamically -->
                        </tbody>
                    <tfoot>
                        <tr>
                            <th>#</th>
                            <th>App Logo</th>
                            <th>Screenshots</th>
                            <th>Video URL</th>
                            <th>Starter Price</th>
                            <th>Pro Price</th>
                            <th>Enterprise Price</th>
                            <th>Actions</th>
                        </tr>
                    </tfoot>
                </table>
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
<script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
  <script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
  <script>
      $(document).ready(function() {
          $('#example').DataTable();
        } );
  </script>
  <script>
      $(document).ready(function() {
          var table = $('#example2').DataTable( {
              lengthChange: false,
              buttons: [ 'copy', 'excel', 'pdf', 'print']
          } );
       
          table.buttons().container()
              .appendTo( '#example2_wrapper .col-md-6:eq(0)' );
      } );
  </script>
<script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
<script src="assets/js/main.js"></script>

@endsection

