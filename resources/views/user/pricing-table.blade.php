@extends('layouts.user-app')
@section('title', 'Pricing Table User Dashboard | ThinkWeDid')
@section('content')
<div class="main-content">
      <!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Dashboard</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Pricing Table</li>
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
      
       <!-- ✅ Current Plan Badge -->
<div class="mb-4">
  <h4>Your Current Plan: <span class="badge bg-success">Standard</span></h4>
  <p>Next Renewal Date: <strong>31 Aug, 2025</strong></p>
</div>

<div class="row">
  <!-- Your Plan Cards: Starter, Standard, Premium -->
  <!-- 👍 Existing cards, updated below with new buttons -->

  <div class="col-12 col-xl-4">
    <div class="card border-top border-4 border-primary">
      <div class="card-body p-4">
        <div class="px-2 py-1 fw-medium bg-primary bg-opacity-10 text-primary text-uppercase w-25 text-center rounded">Starter</div>
        <div class="my-4">
          <h3 class="mb-2">Starter Pack</h3>
          <p class="mb-0">Perfect for individuals</p>
        </div>
        <div class="pricing-content d-flex flex-column gap-3">
          <div class="d-flex align-items-center justify-content-between">
            <p class="mb-0 fs-6">Bandwidth</p>
            <p class="mb-0 fw-medium fs-6">50 GB</p>
          </div>
          <div class="d-flex align-items-center justify-content-between">
            <p class="mb-0 fs-6">Add-On Domains</p>
            <p class="mb-0 fw-medium fs-6">10</p>
          </div>
          <div class="d-flex align-items-center justify-content-between">
            <p class="mb-0 fs-6">SSD Storage</p>
            <p class="mb-0 fw-medium fs-6">250 GB</p>
          </div>
          <div class="d-flex align-items-center justify-content-between">
            <p class="mb-0 fs-6">Mail Addresses</p>
            <p class="mb-0 fw-medium fs-6">25</p>
          </div>
          <div class="d-flex align-items-center justify-content-between">
            <p class="mb-0 fs-6">Support</p>
            <p class="mb-0 fw-medium fs-6">Mail Only</p>
          </div>
        </div>
        <div class="price-tag d-flex align-items-center justify-content-center gap-2 my-4">
          <h5 class="mb-0 align-self-end text-primary">$</h5>
          <h1 class="mb-0 lh-1 price-amount text-primary">19</h1>
          <h5 class="mb-0 align-self-end text-primary">/month</h5>
        </div>
        <div class="d-grid">
          <button class="btn btn-lg btn-primary">Downgrade to Starter</button>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-xl-4">
    <div class="card border-top border-4 border-success">
      <div class="card-body p-4">
        <div class="px-2 py-1 fw-medium bg-success bg-opacity-10 text-success text-uppercase w-25 text-center rounded">Standard</div>
        <div class="my-4">
          <h3 class="mb-2">Standard Pack</h3>
          <p class="mb-0">Most popular for small teams</p>
        </div>
        <div class="pricing-content d-flex flex-column gap-3">
          <div class="d-flex align-items-center justify-content-between">
            <p class="mb-0 fs-6">Bandwidth</p>
            <p class="mb-0 fw-medium fs-6">200 GB</p>
          </div>
          <div class="d-flex align-items-center justify-content-between">
            <p class="mb-0 fs-6">Add-On Domains</p>
            <p class="mb-0 fw-medium fs-6">50</p>
          </div>
          <div class="d-flex align-items-center justify-content-between">
            <p class="mb-0 fs-6">SSD Storage</p>
            <p class="mb-0 fw-medium fs-6">1 TB</p>
          </div>
          <div class="d-flex align-items-center justify-content-between">
            <p class="mb-0 fs-6">Mail Addresses</p>
            <p class="mb-0 fw-medium fs-6">100</p>
          </div>
          <div class="d-flex align-items-center justify-content-between">
            <p class="mb-0 fs-6">Support</p>
            <p class="mb-0 fw-medium fs-6">Priority Mail</p>
          </div>
        </div>
        <div class="price-tag d-flex align-items-center justify-content-center gap-2 my-4">
          <h5 class="mb-0 align-self-end text-success">$</h5>
          <h1 class="mb-0 lh-1 price-amount text-success">49</h1>
          <h5 class="mb-0 align-self-end text-success">/month</h5>
        </div>
        <div class="d-grid">
          <button class="btn btn-lg btn-success disabled">Current Plan</button>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-xl-4">
    <div class="card border-top border-4 border-danger">
      <div class="card-body p-4">
        <div class="px-2 py-1 fw-medium bg-danger bg-opacity-10 text-danger text-uppercase w-25 text-center rounded">Premium</div>
        <div class="my-4">
          <h3 class="mb-2">Premium Pack</h3>
          <p class="mb-0">Best for large companies</p>
        </div>
        <div class="pricing-content d-flex flex-column gap-3">
          <div class="d-flex align-items-center justify-content-between">
            <p class="mb-0 fs-6">Bandwidth</p>
            <p class="mb-0 fw-medium fs-6">500 GB</p>
          </div>
          <div class="d-flex align-items-center justify-content-between">
            <p class="mb-0 fs-6">Add-On Domains</p>
            <p class="mb-0 fw-medium fs-6">Unlimited</p>
          </div>
          <div class="d-flex align-items-center justify-content-between">
            <p class="mb-0 fs-6">SSD Storage</p>
            <p class="mb-0 fw-medium fs-6">5 TB</p>
          </div>
          <div class="d-flex align-items-center justify-content-between">
            <p class="mb-0 fs-6">Mail Addresses</p>
            <p class="mb-0 fw-medium fs-6">Unlimited</p>
          </div>
          <div class="d-flex align-items-center justify-content-between">
            <p class="mb-0 fs-6">Support</p>
            <p class="mb-0 fw-medium fs-6">24/7 Phone & Mail</p>
          </div>
        </div>
        <div class="price-tag d-flex align-items-center justify-content-center gap-2 my-4">
          <h5 class="mb-0 align-self-end text-danger">$</h5>
          <h1 class="mb-0 lh-1 price-amount text-danger">99</h1>
          <h5 class="mb-0 align-self-end text-danger">/month</h5>
        </div>
        <div class="d-grid">
          <button class="btn btn-lg btn-danger">Upgrade to Premium</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ✅ Billing History Table -->
<div class="mt-5">
  <h4>Billing History</h4>
  <div class="table-responsive">
    <table class="table table-striped">
      <thead>
        <tr>
          <th>Date</th>
          <th>Amount</th>
          <th>Status</th>
          <th>Invoice</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>July 1, 2025</td>
          <td>$49</td>
          <td><span class="badge bg-success">Paid</span></td>
          <td><a href="#">Download</a></td>
        </tr>
        <tr>
          <td>June 1, 2025</td>
          <td>$49</td>
          <td><span class="badge bg-success">Paid</span></td>
          <td><a href="#">Download</a></td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

        </div>
@endsection
