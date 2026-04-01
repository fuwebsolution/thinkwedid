@extends('layouts.developer-app')
@section('title', 'Manage Developer Products | ThinkWeDid')

@section('content')
<div class="main-content">

    <!-- Breadcrumb -->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Developer</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active">Manage API Documents</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <div class="row">
        <div class="col-12">
            <div class="card rounded-4">
                <div class="card-body">
                    <div class="d-flex">
                        <h5 class="mb-3">Manage API Documents</h5>
                        <a href="{{ route('api-docs.create') }}" class="btn btn-primary mb-3 ms-auto">+ Add New Document</a>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>File</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($docs as $doc)
                                    <tr>
                                        <td>{{ $doc->title }}</td>
                                        <td>{{ $doc->description }}</td>
                                        <td>
                                            <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank">View File</a>
                                        </td>
                                        <td>
                                            <a href="{{ route('api-docs.edit', $doc->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('api-docs.destroy', $doc->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure to delete this?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No documents found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>
@endsection
