@extends('layouts.developer-app')
@section('title', 'Developer Dashboard | ThinkWeDid')
@section('content')



     
<div class="container my-5">
 
    <h6 class="mb-0 text-uppercase"><i class="material-icons-outlined">support_agent</i> User Inquiries</h6>
    <hr>
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Submitted On</th>
                            <th>Status</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>1</td>
                            <td>Ali Khan</td>
                            <td>Billing Issue</td>
                            <td>I'm charged twice for the Pro Plan...</td>
                            <td>2025-07-15</td>
                            <td><span class="badge bg-warning text-dark">Pending</span></td>
                            <td><button class="btn btn-sm btn-primary">View</button></td>
                          </tr>
                          <tr>
                            <td>2</td>
                            <td>Sara Ahmed</td>
                            <td>Feature Request</td>
                            <td>Can you add a dark mode option?</td>
                            <td>2025-07-12</td>
                            <td><span class="badge bg-success">Resolved</span></td>
                            <td><button class="btn btn-sm btn-primary">View</button></td>
                          </tr>
                          <tr>
                            <td>3</td>
                            <td>John Doe</td>
                            <td>Account Access</td>
                            <td>I can't log in to my dashboard...</td>
                            <td>2025-07-10</td>
                            <td><span class="badge bg-danger">Closed</span></td>
                            <td><button class="btn btn-sm btn-primary">View</button></td>
                          </tr>
                          <!-- Add more rows dynamically -->
                        </tbody>
                    <tfoot>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Submitted On</th>
                            <th>Status</th>
                            <th>Action</th>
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
