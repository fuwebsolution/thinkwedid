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
            <h6 class="mb-0 text-uppercase"><i class="material-icons-outlined">subscriptions</i> Customer List</h6>
            <hr>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Customer Name</th>
                                    <th>Email</th>
                                    <th>Subscription Plan</th>
                                    <th>Status</th>
                                    <th>Renewal Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($subscriptions as $subscription)
                                    <tr>
                                        <td>{{ $subscription->name }}</td>
                                        <td>{{ $subscription->email }}</td>
                                        <td>{{ ucfirst($subscription->subscription_plan) }}</td>
                                        <td>
                                            <span class="badge bg-success">Active</span> {{-- You can customise this later --}}
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($subscription->created_at)->addYear()->format('Y-m-d') }}</td>
                                        <td>
                                            <a href="#" class="btn btn-sm btn-primary">View</a> {{-- Add real route here --}}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No customer subscriptions found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>Customer Name</th>
                                    <th>Email</th>
                                    <th>Subscription Plan</th>
                                    <th>Status</th>
                                    <th>Renewal Date</th>
                                    <th>Action</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- JS libraries -->
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<script src="assets/plugins/metismenu/metisMenu.min.js"></script>
<script src="assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
<script src="assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });
</script>
<script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
<script src="assets/js/main.js"></script>
@endsection
