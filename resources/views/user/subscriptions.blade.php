@extends('layouts.user-app')

@section('title', 'Subscriptions Dashboard | ThinkWeDid')

@section('content')
<div class="main-content py-4">
    <!-- Breadcrumb -->
    <div class="page-breadcrumb d-flex align-items-center mb-4">
        <div class="breadcrumb-title pe-3 fw-bold text-dark">Dashboard</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0 bg-transparent">
                    <li class="breadcrumb-item">
                        <a href="{{ route('user.dashboard') }}" class="text-decoration-none text-muted">
                            <i class="bx bx-home-alt fs-5"></i>
                        </a>
                    </li>
                    <li class="breadcrumb-item active fw-semibold" aria-current="page">My Subscriptions</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <a href="#" class="btn btn-gradient-primary px-4 rounded-pill shadow-sm">Settings</a>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <div class="row">
        <div class="col-12 col-lg-10 mx-auto">

            <!-- Page Heading -->
            <div class="text-center mb-5">
                <h2 class="fw-bold text-uppercase text-primary">My Subscriptions</h2>
                <p class="text-muted">Manage your active, past subscriptions and billing history all in one place.</p>
                <hr class="w-25 mx-auto opacity-75">
            </div>

            <!-- Active Subscriptions -->
            <div class="card border-0 shadow-sm rounded-4 mb-5">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-semibold text-dark">Active Subscriptions</h5>
                    <i class="bx bx-check-circle text-success fs-4"></i>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Start Date</th>
                                <th>Renewal Date</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($subscriptions as $sub)
                                <tr>
                                    <td>
                                        <a href="{{ $sub->product_link }}" target="_blank" class="fw-semibold text-decoration-none text-light">
                                            {{ $sub->product_name }}
                                        </a>
                                    </td>
                                    <td>{{ $sub->date_subscribed->format('M d, Y') }}</td>
                                    <td>
                                        @if($sub->subscription_type === 'annual')
                                            {{ $sub->date_subscribed->copy()->addYear()->format('M d, Y') }}
                                        @elseif($sub->subscription_type === 'monthly')
                                            {{ $sub->date_subscribed->copy()->addMonth()->format('M d, Y') }}
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td class="fw-semibold">${{ number_format($sub->product_price, 2) }}</td>
                                    <td>
                                        <span class="badge rounded-pill bg-success px-3 py-2">Active</span>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary rounded-pill px-3">Renew</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="bx bx-package fs-3 d-block mb-2"></i>
                                        No active subscriptions yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Past Subscriptions -->
            <div class="card border-0 shadow-sm rounded-4 mb-5">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-semibold text-dark">Past Subscriptions</h5>
                    <i class="bx bx-history text-secondary fs-4"></i>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Price</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($subscriptions->where('status', 'cancelled') as $sub)
                                <tr>
                                    <td>{{ $sub->product_name }}</td>
                                    <td>{{ $sub->date_subscribed->format('M d, Y') }}</td>
                                    <td>{{ $sub->updated_at->format('M d, Y') }}</td>
                                    <td class="fw-semibold">${{ number_format($sub->product_price, 2) }}</td>
                                    <td>
                                        <span class="badge rounded-pill bg-danger px-3 py-2">Cancelled</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="bx bx-x-circle fs-3 d-block mb-2"></i>
                                        No past subscriptions found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Billing History -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-semibold text-dark">Billing History</h5>
                    <i class="bx bx-receipt text-primary fs-4"></i>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Invoice #</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th class="text-center">Download</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($subscriptions as $index => $sub)
                                <tr>
                                    <td class="fw-semibold">INV-{{ str_pad($sub->id, 3, '0', STR_PAD_LEFT) }}</td>
                                    <td>{{ $sub->date_subscribed->format('M d, Y') }}</td>
                                    <td class="fw-semibold">${{ number_format($sub->product_price, 2) }}</td>
                                    <td>
                                        <span class="badge rounded-pill bg-success px-3 py-2">Paid</span>
                                    </td>
                                    <td class="text-center">
                                        <a href="#" class="btn btn-sm btn-outline-primary rounded-pill px-3">Download</a>
                                    </td>
                                </tr>
                            @endforeach
                            @if($subscriptions->isEmpty())
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="bx bx-receipt fs-3 d-block mb-2"></i>
                                        No billing history available.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
