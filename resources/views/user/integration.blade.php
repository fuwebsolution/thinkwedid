@extends('layouts.user-app')
@section('title', 'Integration User Dashboard | ThinkWeDid')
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
              <li class="breadcrumb-item active" aria-current="page">Compare Tools</li>
            </ol>
          </nav>
        </div>
        <div class="ms-auto">
          <div class="btn-group">
            <button type="button" class="btn btn-primary">Settings</button>
            <button type="button" class="btn btn-primary split-bg-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown"><span class="visually-hidden">Toggle Dropdown</span>
            </button>
            <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg-end"><a class="dropdown-item" href="javascript:;">Action</a>
              <a class="dropdown-item" href="javascript:;">Another action</a>
              <a class="dropdown-item" href="javascript:;">Something else here</a>
              <div class="dropdown-divider"></div><a class="dropdown-item" href="javascript:;">Separated link</a>
            </div>
          </div>
        </div>
      </div>
      <!--end breadcrumb-->
      <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h2 class="fw-bold">Integration Center</h2>
        </div>
        <div class="row g-4">
          <div class="col-lg-8">
            <div class="card h-100 p-4">
              <h4 class="mb-3">Step-by-Step API Guides</h4>
              <div id="apiGuides">
                <!-- Example Guide -->
                <div class="mb-4">
                  <h5 class="fw-semibold">Cloud Sync API</h5>
                  <ol class="ps-3">
                    <li>Obtain your API key from the Cloud Sync dashboard.</li>
                    <li>Send a POST request to <code>/api/sync</code> with your credentials.</li>
                    <li>Receive a sync status response and handle errors.</li>
                  </ol>
                  <a href="#" class="btn btn-sm btn-outline-primary">View Full Docs</a>
                </div>
                <div class="mb-4">
                  <h5 class="fw-semibold">Security Suite API</h5>
                  <ol class="ps-3">
                    <li>Register your application in the Security Suite portal.</li>
                    <li>Use the <code>/api/encrypt</code> endpoint to secure data.</li>
                    <li>Monitor threats via the <code>/api/threats</code> endpoint.</li>
                  </ol>
                  <a href="#" class="btn btn-sm btn-outline-primary">View Full Docs</a>
                </div>
                <div class="mb-4">
                  <h5 class="fw-semibold">Analytics Pro API</h5>
                  <ol class="ps-3">
                    <li>Sign up for Analytics Pro and access your dashboard.</li>
                    <li>Send data to <code>/api/analytics</code> using your API token.</li>
                    <li>Review analytics reports and export results.</li>
                  </ol>
                  <a href="#" class="btn btn-sm btn-outline-primary">View Full Docs</a>
                </div>
                <div class="mb-4">
                  <h5 class="fw-semibold">API Integrator</h5>
                  <ol class="ps-3">
                    <li>Connect your app using OAuth in the API Integrator portal.</li>
                    <li>Configure endpoints for workflow automation.</li>
                    <li>Test integration and monitor logs.</li>
                  </ol>
                  <a href="#" class="btn btn-sm btn-outline-primary">View Full Docs</a>
                </div>
                <div class="mb-4">
                  <h5 class="fw-semibold">Support Desk API</h5>
                  <ol class="ps-3">
                    <li>Register for Support Desk and get your API credentials.</li>
                    <li>Create tickets via <code>/api/tickets</code> endpoint.</li>
                    <li>Track ticket status and receive notifications.</li>
                  </ol>
                  <a href="#" class="btn btn-sm btn-outline-primary">View Full Docs</a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="card h-100 p-4">
              <h4 class="mb-3">Platform Status</h4>
              <ul class="list-group mb-3" id="platformStatusList">
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  Cloud Sync <span class="badge" id="status-cloud">Operational</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  Security Suite <span class="badge" id="status-security">Operational</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  Analytics Pro <span class="badge" id="status-analytics">Degraded</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  API Integrator <span class="badge" id="status-api">Operational</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  Support Desk <span class="badge" id="status-support">Down</span>
                </li>
              </ul>
              <button class="btn btn-sm btn-outline-info" id="refreshStatusBtn"><i class="material-icons-outlined me-1">refresh</i>Refresh Status</button>
              <a href="#" class="btn btn-sm btn-outline-info mt-2">View Status Page</a>
            </div>
          </div>
        </div>
      </div>

    <!--start overlay-->
    <div class="overlay btn-toggle"></div>
    <!--end overlay-->
    </div>
@endsection