<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FundingPro - User Funding System Consulting</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c7873;
            --secondary-color: #1a5a56;
            --accent-color: #3fb8af;
            --text-dark: #2c3e50;
            --text-light: #6c757d;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
        }

        /* Header Styles */
        .navbar {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            color: white !important;
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: color 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: white !important;
        }

        .btn-get-started {
            background-color: var(--accent-color);
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-get-started:hover {
            background-color: #359a92;
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 8rem 0 6rem;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="rgba(255,255,255,0.1)"><polygon points="0,0 1000,100 1000,0"/></svg>');
            background-size: cover;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        /* Section Styles */
        .section {
            padding: 5rem 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1rem;
        }

        .section-title p {
            font-size: 1.1rem;
            color: var(--text-light);
            max-width: 600px;
            margin: 0 auto;
        }

        /* About Section */
        .about {
            background-color: #f8f9fa;
        }

        .about-content {
            display: flex;
            align-items: center;
            gap: 3rem;
        }

        .about-text h3 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1rem;
        }

        /* Services Section */
        .service-card {
            background: white;
            padding: 2.5rem;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease;
            height: 100%;
        }

        .service-card:hover {
            transform: translateY(-10px);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 2rem;
        }

        /* Stats Section */
        .stats {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .stat-item {
            text-align: center;
            padding: 2rem;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            display: block;
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Team Section */
        .team-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .team-card:hover {
            transform: translateY(-5px);
        }

        .team-img {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
        }

        .team-info {
            padding: 1.5rem;
            text-align: center;
        }

        /* Contact Section */
        .contact {
            background-color: #f8f9fa;
        }

        .contact-form {
            background: white;
            padding: 3rem;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .form-control {
            border: 2px solid #e9ecef;
            padding: 0.75rem;
            border-radius: 5px;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(44, 120, 115, 0.25);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 25px;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        /* Footer */
        .footer {
            background-color: var(--text-dark);
            color: white;
            padding: 3rem 0 1rem;
        }

        .footer h5 {
            color: var(--accent-color);
            margin-bottom: 1rem;
        }

        .footer a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer a:hover {
            color: white;
        }

        .social-links a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background-color: var(--primary-color);
            color: white;
            text-align: center;
            line-height: 40px;
            border-radius: 50%;
            margin-right: 10px;
            transition: background-color 0.3s ease;
        }

        .social-links a:hover {
            background-color: var(--accent-color);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .about-content {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#home">FundingPro.</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto me-4">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#why-choose-us">Why Choose Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#pricing">Pricing</a>
                    </li>
                    {{-- <li class="nav-item">
                        <a class="nav-link" href="#team">Team</a>
                    </li> --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            More
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#portfolio">Portfolio</a></li>
                            <li><a class="dropdown-item" href="#testimonials">Testimonials</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
                {{-- <a href="#contact" class="btn btn-get-started text-white"> --}}
                <ul class="navbar-nav ms-auto btn btn-get-started text-white">
                    <!-- Authentication Links -->
                    @guest
                        @if (Route::has('login'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                            </li>
                        @endif

                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                            </li>
                        @endif
                    @else
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                {{ Auth::user()->name }}
                            </a>

                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                {{-- Conditional Dashboard Link --}}
                                @php
                                    $role = Auth::user()->role_id;
                                @endphp

                                @if ($role == 1)
                                    <a class="dropdown-item" href="{{ route('user.dashboard') }}">
                                        {{ __('Dashboard') }}
                                    </a>
                                @elseif ($role == 2)
                                    <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                        {{ __('Dashboard') }}
                                    </a>
                                @endif

                                <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    {{ __('Logout') }}
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </li>
                    @endguest
                </ul>

                {{-- </a> --}}
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center hero-content">
                    <h1>Transform Your Funding Strategy</h1>
                    <p>Expert consulting for user funding systems, crowdfunding platforms, and investment management
                        solutions</p>
                    <div class="mt-4">
                        <a href="#services" class="btn btn-light btn-lg me-3">Our Services</a>
                        <a href="#contact" class="btn btn-outline-light btn-lg">Get Consultation</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section about">
        <div class="container">
            <div class="section-title">
                <h2>About FundingPro</h2>
                <p>Leading experts in user funding system development and financial technology consulting</p>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-text">
                        <h3>Revolutionizing Funding Solutions</h3>
                        <p>With over a decade of experience in financial technology, we specialize in creating
                            innovative user funding systems that connect investors with opportunities and help
                            businesses secure the capital they need to grow.</p>
                        <p>Our team has successfully implemented funding platforms that have facilitated over $500M in
                            transactions, serving thousands of users worldwide.</p>
                        <ul class="list-unstyled mt-4">
                            <li><i class="fas fa-check text-success me-2"></i> Custom funding platform development</li>
                            <li><i class="fas fa-check text-success me-2"></i> Regulatory compliance consulting</li>
                            <li><i class="fas fa-check text-success me-2"></i> User experience optimization</li>
                            <li><i class="fas fa-check text-success me-2"></i> Risk management systems</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <div
                            style="width: 100%; height: 400px; background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="section">
        <div class="container">
            <div class="section-title">
                <h2>Our Services</h2>
                <p>Comprehensive funding system solutions tailored to your business needs</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <h4>Platform Development</h4>
                        <p>Custom crowdfunding and investment platforms built with cutting-edge technology and
                            user-centric design.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Compliance & Security</h4>
                        <p>Ensure your funding platform meets all regulatory requirements with our comprehensive
                            compliance solutions.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>User Experience</h4>
                        <p>Optimize user engagement and conversion rates with our proven UX/UI design strategies.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <h4>Analytics & Reporting</h4>
                        <p>Advanced analytics and reporting tools to track performance and make data-driven decisions.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h4>Mobile Solutions</h4>
                        <p>Native and responsive mobile applications to reach users wherever they are.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <h4>Integration Services</h4>
                        <p>Seamless integration with payment processors, banks, and third-party financial services.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="section stats">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <span class="stat-number">500M+</span>
                        <span class="stat-label">Funding Facilitated</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <span class="stat-number">150+</span>
                        <span class="stat-label">Successful Projects</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <span class="stat-number">50K+</span>
                        <span class="stat-label">Active Users</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <span class="stat-number">99.9%</span>
                        <span class="stat-label">Uptime Guarantee</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section id="why-choose-us" class="section">
        <div class="container">
            <div class="section-title">
                <h2>Why Choose FundingPro</h2>
                <p>We deliver results that matter to your business and your users</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="d-flex align-items-start mb-4">
                        <div class="flex-shrink-0">
                            <div class="service-icon" style="width: 60px; height: 60px; font-size: 1.5rem;">
                                <i class="fas fa-award"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Industry Expertise</h5>
                            <p>Over 10 years of experience in fintech and funding platform development.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-start mb-4">
                        <div class="flex-shrink-0">
                            <div class="service-icon" style="width: 60px; height: 60px; font-size: 1.5rem;">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Fast Delivery</h5>
                            <p>Rapid development cycles without compromising on quality or security.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-start mb-4">
                        <div class="flex-shrink-0">
                            <div class="service-icon" style="width: 60px; height: 60px; font-size: 1.5rem;">
                                <i class="fas fa-headset"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>24/7 Support</h5>
                            <p>Round-the-clock technical support and maintenance services.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-start mb-4">
                        <div class="flex-shrink-0">
                            <div class="service-icon" style="width: 60px; height: 60px; font-size: 1.5rem;">
                                <i class="fas fa-lock"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>Bank-Grade Security</h5>
                            <p>Enterprise-level security measures to protect your users and data.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="section" style="background-color: #f8f9fa;">
        <div class="container">
            <div class="section-title">
                <h2>Pricing Plans</h2>
                <p>Choose the perfect plan for your funding platform needs</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="service-card">
                        <h4>Starter</h4>
                        <div class="mb-3">
                            <span style="font-size: 2.5rem; font-weight: 700; color: var(--primary-color);">$5K</span>
                            <span class="text-muted">/project</span>
                        </div>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i> Basic platform setup</li>
                            <li><i class="fas fa-check text-success me-2"></i> User management system</li>
                            <li><i class="fas fa-check text-success me-2"></i> Payment integration</li>
                            <li><i class="fas fa-check text-success me-2"></i> 3 months support</li>
                        </ul>
                        <a href="#contact" class="btn btn-outline-primary w-100 mt-3">Get Started</a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="service-card" style="border: 3px solid var(--primary-color);">
                        <div class="text-center mb-2">
                            <span class="badge bg-primary">Most Popular</span>
                        </div>
                        <h4>Professional</h4>
                        <div class="mb-3">
                            <span style="font-size: 2.5rem; font-weight: 700; color: var(--primary-color);">$15K</span>
                            <span class="text-muted">/project</span>
                        </div>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i> Complete platform development</li>
                            <li><i class="fas fa-check text-success me-2"></i> Advanced analytics</li>
                            <li><i class="fas fa-check text-success me-2"></i> Mobile app included</li>
                            <li><i class="fas fa-check text-success me-2"></i> 12 months support</li>
                        </ul>
                        <a href="#contact" class="btn btn-primary w-100 mt-3">Get Started</a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="service-card">
                        <h4>Enterprise</h4>
                        <div class="mb-3">
                            <span
                                style="font-size: 2.5rem; font-weight: 700; color: var(--primary-color);">Custom</span>
                        </div>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i> Custom development</li>
                            <li><i class="fas fa-check text-success me-2"></i> White-label solution</li>
                            <li><i class="fas fa-check text-success me-2"></i> Dedicated team</li>
                            <li><i class="fas fa-check text-success me-2"></i> Lifetime support</li>
                        </ul>
                        <a href="#contact" class="btn btn-outline-primary w-100 mt-3">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section id="team" class="section">
        <div class="container">
            <div class="section-title">
                <h2>Our Expert Team</h2>
                <p>Meet the professionals behind your funding platform success</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="team-card">
                        <div class="team-img">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="team-info">
                            <h5>Sarah Johnson</h5>
                            <p class="text-muted">CEO & Founder</p>
                            <div class="social-links">
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="team-card">
                        <div class="team-img">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="team-info">
                            <h5>Michael Chen</h5>
                            <p class="text-muted">CTO</p>
                            <div class="social-links">
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-github"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="team-card">
                        <div class="team-img">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="team-info">
                            <h5>Emily Rodriguez</h5>
                            <p class="text-muted">Lead Designer</p>
                            <div class="social-links">
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-dribbble"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="team-card">
                        <div class="team-img">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="team-info">
                            <h5>David Kim</h5>
                            <p class="text-muted">Financial Advisor</p>
                            <div class="social-links">
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section contact">
        <div class="container">
            <div class="section-title">
                <h2>Get In Touch</h2>
                <p>Ready to transform your funding strategy? Let's discuss your project</p>
            </div>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="contact-form">
                        <form>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="name" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="company" class="form-label">Company</label>
                                    <input type="text" class="form-control" id="company">
                                </div>
                                <div class="col-md-6">
                                    <label for="budget" class="form-label">Project Budget</label>
                                    <select class="form-control" id="budget">
                                        <option>Under $10K</option>
                                        <option>$10K - $50K</option>
                                        <option>$50K - $100K</option>
                                        <option>$100K+</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Project Details</label>
                                    <textarea class="form-control" id="message" rows="5"
                                        placeholder="Tell us about your funding platform requirements..."></textarea>
                                </div>
                                <div class="col-12 text-center">
                                    <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5>FundingPro</h5>
                    <p>Transforming the future of funding with innovative technology solutions and expert consulting
                        services.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-lg-2">
                    <h5>Services</h5>
                    <ul class="list-unstyled">
                        <li><a href="#services">Platform Development</a></li>
                        <li><a href="#services">Compliance</a></li>
                        <li><a href="#services">UX Design</a></li>
                        <li><a href="#services">Analytics</a></li>
                    </ul>
                </div>
                <div class="col-lg-2">
                    <h5>Company</h5>
                    <ul class="list-unstyled">
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#team">Our Team</a></li>
                        <li><a href="#pricing">Pricing</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5>Contact Info</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-map-marker-alt me-2"></i> 123 Business Ave, Tech City, TC 12345</li>
                        <li><i class="fas fa-phone me-2"></i> +1 (555) 123-4567</li>
                        <li><i class="fas fa-envelope me-2"></i> info@fundingpro.com</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2024 FundingPro. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="me-3">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar background change on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(44, 120, 115, 0.95)';
            } else {
                navbar.style.background = 'linear-gradient(135deg, var(--primary-color), var(--secondary-color))';
            }
        });

        // Counter animation for stats
        function animateCounters() {
            const counters = document.querySelectorAll('.stat-number');
            counters.forEach(counter => {
                const target = counter.textContent;
                const numericTarget = parseInt(target.replace(/[^\d]/g, ''));
                let current = 0;
                const increment = numericTarget / 100;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= numericTarget) {
                        counter.textContent = target;
                        clearInterval(timer);
                    } else {
                        if (target.includes('M')) {
                            counter.textContent = Math.floor(current) + 'M+';
                        } else if (target.includes('K')) {
                            counter.textContent = Math.floor(current) + 'K+';
                        } else if (target.includes('%')) {
                            counter.textContent = (current / numericTarget * 99.9).toFixed(1) + '%';
                        } else {
                            counter.textContent = Math.floor(current) + '+';
                        }
                    }
                }, 20);
            });
        }

        // Trigger counter animation when stats section is visible
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    observer.unobserve(entry.target);
                }
            });
        });

        const statsSection = document.querySelector('.stats');
        if (statsSection) {
            observer.observe(statsSection);
        }
    </script>
</body>

</html>
