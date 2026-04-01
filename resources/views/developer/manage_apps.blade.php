@extends('layouts.developer-app')
@section('title', 'Developer Dashboard | ThinkWeDid')
@section('content')
<div class="container my-5">
    <div class="d-flex">
    <h6 class="mb-0 text-uppercase">Manage Apps</h6>
    <button href="{{route('apps.create')}}" class="btn bg-primary ms-auto">+ Add</button>
    </div>
    <hr>
    
    <div class="card">
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table id="appsTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>App Name</th>
                            <th>Description</th>
                            <th>Category</th>
                            <th>Pricing Tier</th>
                            <th>App Logo</th>
                            <th>Screenshots</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($apps as $index => $app)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $app->name }}</td>
                            <td>{{ $app->description }}</td>
                            <td>{{ ucfirst($app->category) }}</td>
                            <td>{{ ucfirst($app->pricing_tier) }}</td>
                            <td>
                                @if($app->logo)
                                    <img src="{{ asset('storage/' . $app->logo) }}" alt="Logo" width="50">
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>
                                @if($app->screenshots)
                                    @foreach(json_decode($app->screenshots, true) as $screenshot)
                                        <img src="{{ asset('storage/' . $screenshot) }}" alt="Screenshot" width="50">
                                    @endforeach
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('apps.edit', $app->id) }}" class="btn btn-sm btn-primary me-2">Edit</a>
                                <form action="{{ route('apps.destroy', $app->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>#</th>
                            <th>App Name</th>
                            <th>Description</th>
                            <th>Category</th>
                            <th>Pricing Tier</th>
                            <th>App Logo</th>
                            <th>Screenshots</th>
                            <th>Actions</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<!--bootstrap js-->
<script src="{{ asset('developer/assets/js/bootstrap.bundle.min.js')}}"></script>

<!--plugins-->
<script src="{{ asset('developer/assets/js/jquery.min.js') }}"></script>
<!--plugins-->
<script src="assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<script src="assets/plugins/metismenu/metisMenu.min.js"></script>
<script src="{{ asset('developer/assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('developer/assets/plugins/datatable/js/dataTables.bootstrap5.min.js') }}"></script>
 <script>
    $(document).ready(function () {
        $('#appsTable').DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [],
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ apps",
            }
        });
    });
</script>
<script src="assets/plugins/simplebar/js/simplebar.min.js"></script>
<script src="assets/js/main.js"></script>

@endsection
