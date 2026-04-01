@extends('layouts.user-app')
@section('title', 'User Dashboard | ThinkWeDid')
@section('content')

<style>
    .gradient-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .gradient-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    }
    .gradient-success {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
    }
    .gradient-warning {
        background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);
    }
    .gradient-danger {
        background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
    }
    .gradient-info {
        background: linear-gradient(135deg, #0891b2 0%, #06b6d4 100%);
    }
    .metric-card {
        transition: all 0.3s ease;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .metric-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    .progress-modern {
        height: 8px;
        border-radius: 10px;
        background: rgba(255,255,255,0.2);
        overflow: hidden;
    }
    .progress-bar-modern {
        border-radius: 10px;
        transition: width 0.6s ease;
    }
    .social-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
    }
    .chart-container {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border-radius: 20px;
        padding: 20px;
    }
    .welcome-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        color: white;
        position: relative;
        overflow: hidden;
    }
    .welcome-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: float 6s ease-in-out infinite;
    }
    @keyframes float {
        0%, 100% { transform: rotate(0deg); }
        50% { transform: rotate(180deg); }
    }
    .stats-badge {
        background: rgba(255,255,255,0.2);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.3);
        border-radius: 15px;
        padding: 20px;
    }
</style>

<div class="main-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
        <div class="breadcrumb-title pe-3 fw-bold text-primary">
            <i class="bx bx-tachometer me-2"></i>Dashboard
        </div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item">
                        <a href="javascript:;" class="text-decoration-none">
                            <i class="bx bx-home-alt"></i>
                        </a>
                    </li>
                    <li class="breadcrumb-item active fw-semibold" aria-current="page">Business Analytics</li>
                </ol>
            </nav>
        </div>
    </div>
    <!--end breadcrumb-->

    <div class="row g-4">
        <!-- Welcome Section -->
        <div class="col-12">
            <div class="card border-0 rounded-4 overflow-hidden welcome-section">
                <div class="card-body position-relative p-4">
                    <div class="row align-items-center">
                        <div class="col-12 col-lg-8">
                            <div class="d-flex align-items-center gap-4 mb-4">
                                <div class="position-relative">
                                    <img src="{{ asset(auth()->user()->avatar ?? 'assets/images/avatars/default-avatar.jpg') }}" 
                                         class="rounded-circle border border-white border-3 shadow-lg" 
                                         width="80" height="80" alt="user">
                                    <div class="position-absolute bottom-0 end-0 bg-success rounded-circle border border-white border-2" 
                                         style="width: 20px; height: 20px;"></div>
                                </div>
                                <div class="text-white">
                                    <p class="mb-1 opacity-90">Good {{ date('H') < 12 ? 'Morning' : (date('H') < 18 ? 'Afternoon' : 'Evening') }}</p>
                                    <h3 class="fw-bold mb-0">{{ auth()->user()->name ?? 'John Anderson' }}</h3>
                                    <p class="mb-0 opacity-75">Senior Business Analyst</p>
                                </div>
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="stats-badge">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <h4 class="mb-0 fw-bold">$24.8K</h4>
                                            <span class="badge bg-success bg-opacity-20 text-success border border-success border-opacity-30">
                                                <i class="ti ti-trending-up me-1"></i>+12.5%
                                            </span>
                                        </div>
                                        <p class="mb-2 opacity-90">Monthly Revenue Growth</p>
                                        <div class="progress progress-modern">
                                            <div class="progress-bar progress-bar-modern bg-success" style="width: 75%"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="stats-badge">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <h4 class="mb-0 fw-bold">89.2%</h4>
                                            <span class="badge bg-warning bg-opacity-20 text-warning border border-warning border-opacity-30">
                                                <i class="ti ti-trending-up me-1"></i>+8.3%
                                            </span>
                                        </div>
                                        <p class="mb-2 opacity-90">Customer Satisfaction</p>
                                        <div class="progress progress-modern">
                                            <div class="progress-bar progress-bar-modern bg-warning" style="width: 89%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4 text-center">
                            <div class="welcome-back-img pt-3">
                                <img src="assets/images/gallery/welcome-back-3.png" height="200" alt="Welcome illustration" class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Marketing Analytics -->
        <div class="col-xl-6 col-xxl-4">
            <div class="card border-0 rounded-4 shadow-sm metric-card h-100">
                <div class="card-header bg-transparent border-0 pb-0">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="mb-1 fw-bold text-dark">Marketing Analytics</h5>
                            <p class="mb-0 text-muted small">Campaign Performance Overview</p>
                        </div>
                        <div class="dropdown">
                            <a href="javascript:;" class="btn btn-sm btn-outline-secondary rounded-3 dropdown-toggle-nocaret" data-bs-toggle="dropdown">
                                <i class="material-icons-outlined fs-6">more_vert</i>
                            </a>
                            <ul class="dropdown-menu shadow-lg border-0">
                                <li><a class="dropdown-item" href="javascript:;"><i class="bx bx-export me-2"></i>Export Data</a></li>
                                <li><a class="dropdown-item" href="javascript:;"><i class="bx bx-refresh me-2"></i>Refresh</a></li>
                                <li><a class="dropdown-item" href="javascript:;"><i class="bx bx-cog me-2"></i>Settings</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-3">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item px-0 bg-transparent border-0 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="social-icon gradient-primary">
                                    <i class="material-icons-outlined">campaign</i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 fw-semibold">Email Campaigns</h6>
                                    <small class="text-muted">Active campaigns</small>
                                </div>
                                <div class="text-end">
                                    <h6 class="mb-0 fw-bold">127</h6>
                                    <small class="text-success fw-semibold">
                                        <i class="ti ti-arrow-up"></i>+18%
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="list-group-item px-0 bg-transparent border-0 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="social-icon gradient-success">
                                    <i class="material-icons-outlined">mark_email_read</i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 fw-semibold">Emails Delivered</h6>
                                    <small class="text-muted">This month</small>
                                </div>
                                <div class="text-end">
                                    <h6 class="mb-0 fw-bold">45.2K</h6>
                                    <small class="text-success fw-semibold">
                                        <i class="ti ti-arrow-up"></i>+22%
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="list-group-item px-0 bg-transparent border-0 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="social-icon gradient-info">
                                    <i class="material-icons-outlined">visibility</i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 fw-semibold">Email Opens</h6>
                                    <small class="text-muted">Open rate</small>
                                </div>
                                <div class="text-end">
                                    <h6 class="mb-0 fw-bold">18.7K</h6>
                                    <small class="text-success fw-semibold">
                                        <i class="ti ti-arrow-up"></i>+35%
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="list-group-item px-0 bg-transparent border-0 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="social-icon gradient-warning">
                                    <i class="material-icons-outlined">mouse</i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 fw-semibold">Click-Through</h6>
                                    <small class="text-muted">CTR performance</small>
                                </div>
                                <div class="text-end">
                                    <h6 class="mb-0 fw-bold">3.4K</h6>
                                    <small class="text-success fw-semibold">
                                        <i class="ti ti-arrow-up"></i>+28%
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="list-group-item px-0 bg-transparent border-0 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="social-icon gradient-success">
                                    <i class="material-icons-outlined">person_add</i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 fw-semibold">New Subscribers</h6>
                                    <small class="text-muted">Growth rate</small>
                                </div>
                                <div class="text-end">
                                    <h6 class="mb-0 fw-bold">2.1K</h6>
                                    <small class="text-success fw-semibold">
                                        <i class="ti ti-arrow-up"></i>+42%
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="list-group-item px-0 bg-transparent border-0 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="social-icon gradient-danger">
                                    <i class="material-icons-outlined">report</i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 fw-semibold">Bounce Rate</h6>
                                    <small class="text-muted">Quality metric</small>
                                </div>
                                <div class="text-end">
                                    <h6 class="mb-0 fw-bold">2.8%</h6>
                                    <small class="text-danger fw-semibold">
                                        <i class="ti ti-arrow-down"></i>-15%
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="list-group-item px-0 bg-transparent border-0 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="social-icon" style="background: linear-gradient(135deg, #8b5cf6 0%, #a855f7 100%);">
                                    <i class="material-icons-outlined">insights</i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 fw-semibold">Conversion Rate</h6>
                                    <small class="text-muted">Sales conversion</small>
                                </div>
                                <div class="text-end">
                                    <h6 class="mb-0 fw-bold">12.4%</h6>
                                    <small class="text-success fw-semibold">
                                        <i class="ti ti-arrow-up"></i>+31%
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Performance Analytics Chart -->
        <div class="col-xl-6 col-xxl-4">
            <div class="card border-0 rounded-4 shadow-sm metric-card h-100">
                <div class="card-header bg-transparent border-0 pb-0">
                    <h5 class="mb-1 fw-bold text-dark">Performance Analytics</h5>
                    <p class="mb-0 text-muted small">Real-time business metrics</p>
                </div>
                <div class="card-body">
                    <div class="chart-container mb-4">
                        <div id="chart8" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                            <div class="text-center">
                                <div class="spinner-border text-primary mb-3" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="text-muted mb-0">Loading Analytics...</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="flex-grow-1">
                            <h2 class="mb-0 fw-bold text-primary">94.7%</h2>
                            <p class="mb-0 text-muted">Overall Performance</p>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-success bg-opacity-10 rounded-circle p-2">
                                <i class="material-icons-outlined text-success fs-5">trending_up</i>
                            </div>
                            <div>
                                <p class="mb-0 fw-bold text-success">+24.8%</p>
                                <small class="text-muted">vs last month</small>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-4">
                        <div class="metric-item">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-semibold text-dark">Website Traffic</span>
                                <span class="fw-bold text-primary">156.2K</span>
                            </div>
                            <div class="progress progress-modern">
                                <div class="progress-bar progress-bar-modern gradient-primary" style="width: 78%"></div>
                            </div>
                        </div>

                        <div class="metric-item">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-semibold text-dark">User Engagement</span>
                                <span class="fw-bold text-success">89.4K</span>
                            </div>
                            <div class="progress progress-modern">
                                <div class="progress-bar progress-bar-modern gradient-success" style="width: 65%"></div>
                            </div>
                        </div>

                        <div class="metric-item">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-semibold text-dark">Lead Generation</span>
                                <span class="fw-bold text-info">23.7K</span>
                            </div>
                            <div class="progress progress-modern">
                                <div class="progress-bar progress-bar-modern gradient-info" style="width: 52%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Media Analytics -->
        <div class="col-xl-6 col-xxl-4">
            <div class="card border-0 rounded-4 shadow-sm metric-card h-100">
                <div class="card-header bg-transparent border-0 pb-0">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="mb-1 fw-bold text-dark">Social Media ROI</h5>
                            <p class="mb-0 text-muted small">Platform performance metrics</p>
                        </div>
                        <div class="dropdown">
                            <a href="javascript:;" class="btn btn-sm btn-outline-secondary rounded-3 dropdown-toggle-nocaret" data-bs-toggle="dropdown">
                                <i class="material-icons-outlined fs-6">more_vert</i>
                            </a>
                            <ul class="dropdown-menu shadow-lg border-0">
                                <li><a class="dropdown-item" href="javascript:;"><i class="bx bx-bar-chart me-2"></i>View Details</a></li>
                                <li><a class="dropdown-item" href="javascript:;"><i class="bx bx-download me-2"></i>Export Report</a></li>
                                <li><a class="dropdown-item" href="javascript:;"><i class="bx bx-cog me-2"></i>Configure</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-3">
                    <div class="d-flex flex-column gap-4">
                        <!-- Facebook -->
                        <div class="d-flex align-items-center gap-4 p-3 rounded-3 bg-light bg-opacity-50">
                            <div class="social-icon" style="background: linear-gradient(135deg, #1877f2 0%, #42a5f5 100%);">
                                <i class="bx bxl-facebook"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0 fw-semibold">Facebook Ads</h6>
                                <small class="text-muted">Reach: 2.4M users</small>
                            </div>
                            <div class="text-end">
                                <h6 class="mb-0 fw-bold text-primary">$4.2K</h6>
                                <small class="text-success fw-semibold">ROI: 340%</small>
                            </div>
                        </div>

                        <!-- LinkedIn -->
                        <div class="d-flex align-items-center gap-4 p-3 rounded-3 bg-light bg-opacity-50">
                            <div class="social-icon" style="background: linear-gradient(135deg, #0077b5 0%, #00a0dc 100%);">
                                <i class="bx bxl-linkedin"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0 fw-semibold">LinkedIn Campaigns</h6>
                                <small class="text-muted">B2B targeting</small>
                            </div>
                            <div class="text-end">
                                <h6 class="mb-0 fw-bold text-info">$6.8K</h6>
                                <small class="text-success fw-semibold">ROI: 425%</small>
                            </div>
                        </div>

                        <!-- Instagram -->
                        <div class="d-flex align-items-center gap-4 p-3 rounded-3 bg-light bg-opacity-50">
                            <div class="social-icon" style="background: linear-gradient(135deg, #e4405f 0%, #fd1d1d 50%, #fcb045 100%);">
                                <i class="bx bxl-instagram"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0 fw-semibold">Instagram Stories</h6>
                                <small class="text-muted">Visual content</small>
                            </div>
                            <div class="text-end">
                                <h6 class="mb-0 fw-bold text-danger">$3.1K</h6>
                                <small class="text-success fw-semibold">ROI: 280%</small>
                            </div>
                        </div>

                        <!-- Google Ads -->
                        <div class="d-flex align-items-center gap-4 p-3 rounded-3 bg-light bg-opacity-50">
                            <div class="social-icon" style="background: linear-gradient(135deg, #4285f4 0%, #34a853 50%, #fbbc05 75%, #ea4335 100%);">
                                <i class="bx bxl-google"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0 fw-semibold">Google Ads</h6>
                                <small class="text-muted">Search & Display</small>
                            </div>
                            <div class="text-end">
                                <h6 class="mb-0 fw-bold text-warning">$8.9K</h6>
                                <small class="text-success fw-semibold">ROI: 520%</small>
                            </div>
                        </div>

                        <!-- YouTube -->
                        <div class="d-flex align-items-center gap-4 p-3 rounded-3 bg-light bg-opacity-50">
                            <div class="social-icon" style="background: linear-gradient(135deg, #ff0000 0%, #cc0000 100%);">
                                <i class="bx bxl-youtube"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0 fw-semibold">YouTube Ads</h6>
                                <small class="text-muted">Video marketing</small>
                            </div>
                            <div class="text-end">
                                <h6 class="mb-0 fw-bold text-danger">$2.7K</h6>
                                <small class="text-success fw-semibold">ROI: 195%</small>
                            </div>
                        </div>

                        <!-- Twitter -->
                        <div class="d-flex align-items-center gap-4 p-3 rounded-3 bg-light bg-opacity-50">
                            <div class="social-icon" style="background: linear-gradient(135deg, #1da1f2 0%, #0d8bd9 100%);">
                                <i class="bx bxl-twitter"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0 fw-semibold">Twitter Promoted</h6>
                                <small class="text-muted">Trending topics</small>
                            </div>
                            <div class="text-end">
                                <h6 class="mb-0 fw-bold text-info">$1.9K</h6>
                                <small class="text-warning fw-semibold">ROI: 165%</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Analytics Cards -->
        <div class="col-12">
            <div class="row g-4">
                <!-- Revenue Card -->
                <div class="col-md-3">
                    <div class="card border-0 rounded-4 shadow-sm metric-card gradient-primary text-white">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="material-icons-outlined fs-1 opacity-75">account_balance_wallet</i>
                            </div>
                            <h3 class="mb-1 fw-bold">$127.5K</h3>
                            <p class="mb-0 opacity-90">Total Revenue</p>
                            <div class="mt-3">
                                <span class="badge bg-white bg-opacity-20 text-white">
                                    <i class="ti ti-arrow-up me-1"></i>+18.2%
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Users Card -->
                <div class="col-md-3">
                    <div class="card border-0 rounded-4 shadow-sm metric-card gradient-success text-white">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="material-icons-outlined fs-1 opacity-75">group</i>
                            </div>
                            <h3 class="mb-1 fw-bold">24.8K</h3>
                            <p class="mb-0 opacity-90">Active Users</p>
                            <div class="mt-3">
                                <span class="badge bg-white bg-opacity-20 text-white">
                                    <i class="ti ti-arrow-up me-1"></i>+12.7%
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Orders Card -->
                <div class="col-md-3">
                    <div class="card border-0 rounded-4 shadow-sm metric-card gradient-warning text-white">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="material-icons-outlined fs-1 opacity-75">shopping_cart</i>
                            </div>
                            <h3 class="mb-1 fw-bold">8.4K</h3>
                            <p class="mb-0 opacity-90">Total Orders</p>
                            <div class="mt-3">
                                <span class="badge bg-white bg-opacity-20 text-white">
                                    <i class="ti ti-arrow-up me-1"></i>+25.3%
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Growth Card -->
                <div class="col-md-3">
                    <div class="card border-0 rounded-4 shadow-sm metric-card gradient-info text-white">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="material-icons-outlined fs-1 opacity-75">trending_up</i>
                            </div>
                            <h3 class="mb-1 fw-bold">156%</h3>
                            <p class="mb-0 opacity-90">Growth Rate</p>
                            <div class="mt-3">
                                <span class="badge bg-white bg-opacity-20 text-white">
                                    <i class="ti ti-arrow-up me-1"></i>+8.9%
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animate progress bars on load
    setTimeout(() => {
        const progressBars = document.querySelectorAll('.progress-bar-modern');
        progressBars.forEach(bar => {
            const width = bar.style.width;
            bar.style.width = '0%';
            setTimeout(() => {
                bar.style.width = width;
            }, 100);
        });
    }, 500);

    // Add hover effects to metric cards
    const metricCards = document.querySelectorAll('.metric-card');
    metricCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // Simulate chart loading
    setTimeout(() => {
        const chartContainer = document.getElementById('chart8');
        if (chartContainer) {
            chartContainer.innerHTML = `
                <div class="text-center">
                    <div class="bg-primary bg-opacity-10 rounded-circle p-4 d-inline-flex mb-3">
                        <i class="material-icons-outlined text-primary fs-1">analytics</i>
                    </div>
                    <h4 class="text-primary fw-bold">Analytics Ready</h4>
                    <p class="text-muted mb-0">Chart visualization loaded</p>
                </div>
            `;
        }
    }, 2000);
});
</script>

@endsection