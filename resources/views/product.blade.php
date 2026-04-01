
@extends('layouts.app')
@section('title', 'Product - thinkwedid SaaS Platform')
@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 2000
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: '{{ session('error') }}',
    });
</script>
@endif

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        color: #333;
        background-color: #f8fafc;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Breadcrumb Section */
    .breadcrumb-section {
        background: #fff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        padding: 1rem 0;
        margin-bottom: 2rem;
    }

    .breadcrumb-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .breadcrumb {
        color: #6b7280;
        font-size: 0.9rem;
    }

    .breadcrumb a {
        color: #6366f1;
        text-decoration: none;
    }

    .header-actions {
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    .wishlist-btn {
        background: none;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        padding: 0.5rem;
        cursor: pointer;
        transition: all 0.3s;
        color: #6b7280;
    }

    .wishlist-btn:hover,
    .wishlist-btn.active {
        border-color: #ef4444;
        color: #ef4444;
    }

    /* Product Detail Section */
    .product-detail {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        padding: 2rem;
        margin-bottom: 3rem;
    }

    .product-main {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
        margin-bottom: 3rem;
    }

    /* Product Image */
    .product-image {
        position: relative;
    }

    .image-container {
        position: relative;
        overflow: hidden;
        border-radius: 12px;
    }

    .main-image {
        width: 100%;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
        cursor: zoom-in;
    }

    .main-image:hover {
        transform: scale(1.02);
    }

    .zoom-overlay {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(0,0,0,0.7);
        color: white;
        padding: 0.5rem;
        border-radius: 6px;
        font-size: 0.8rem;
        opacity: 0;
        transition: opacity 0.3s;
    }

    .image-container:hover .zoom-overlay {
        opacity: 1;
    }

    .image-gallery {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
        overflow-x: auto;
        padding-bottom: 0.5rem;
    }

    .thumbnail {
        width: 80px;
        height: 60px;
        border-radius: 8px;
        cursor: pointer;
        opacity: 0.7;
        transition: all 0.3s;
        object-fit: cover;
        flex-shrink: 0;
    }

    .thumbnail:hover,
    .thumbnail.active {
        opacity: 1;
        border: 2px solid #6366f1;
        transform: scale(1.05);
    }

    .video-thumbnail {
        position: relative;
    }

    .play-icon {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(0,0,0,0.7);
        color: white;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
    }

    /* Product Info */
    .product-info {
        padding-left: 1rem;
    }

    .product-badges {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }

    .badge {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .badge-new {
        background: #10b981;
        color: white;
    }

    .badge-popular {
        background: #f59e0b;
        color: white;
    }

    .badge-verified {
        background: #3b82f6;
        color: white;
    }

    .product-category {
        color: #6366f1;
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .product-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1rem;
        line-height: 1.2;
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }

    .stars {
        color: #fbbf24;
    }

    .rating-text {
        color: #6b7280;
        font-size: 0.9rem;
    }

    .trust-indicators {
        display: flex;
        gap: 1rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }

    .trust-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #10b981;
        font-size: 0.9rem;
    }

    .product-price {
        display: flex;
        align-items: baseline;
        gap: 1rem;
        margin-bottom: 1rem;
        flex-wrap: wrap;
    }

    .current-price {
        font-size: 3rem;
        font-weight: 700;
        color: #6366f1;
    }

    .original-price {
        font-size: 1.5rem;
        color: #9ca3af;
        text-decoration: line-through;
    }

    .discount-badge {
        background: #ef4444;
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .price-note {
        font-size: 0.9rem;
        color: #6b7280;
        margin-bottom: 1.5rem;
    }

    .product-description {
        color: #4b5563;
        font-size: 1.1rem;
        line-height: 1.7;
        margin-bottom: 2rem;
    }

    /* Plan Selection */
    .plan-selection {
        margin-bottom: 2rem;
    }

    .plan-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: #1f2937;
    }

    .plan-options {
        display: flex;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .plan-option {
        flex: 1;
        padding: 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
        text-align: center;
    }

    .plan-option:hover,
    .plan-option.selected {
        border-color: #6366f1;
        background: #f8fafc;
    }

    .plan-name {
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .plan-price-small {
        color: #6366f1;
        font-weight: 700;
    }

    /* Features List */
    .features-list {
        list-style: none;
        margin-bottom: 2rem;
    }

    .features-list li {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.5rem 0;
        color: #374151;
    }

    .features-list i {
        color: #10b981;
        font-size: 1.1rem;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .btn-primary {
        background: #6366f1;
        color: white;
        padding: 1rem 2rem;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        position: relative;
        overflow: hidden;
    }

    .btn-primary:hover {
        background: #5855eb;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
    }

    .btn-primary:active {
        transform: translateY(0);
    }

    .btn-secondary {
        background: transparent;
        color: #6366f1;
        padding: 1rem 2rem;
        border: 2px solid #6366f1;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-secondary:hover {
        background: #6366f1;
        color: white;
    }

    /* Guarantee Section */
    .guarantee {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .guarantee-icon {
        color: #10b981;
        font-size: 1.5rem;
    }

    .guarantee-text {
        color: #166534;
        font-size: 0.9rem;
    }

    /* Social Sharing */
    .social-sharing {
        margin-bottom: 2rem;
    }

    .sharing-title {
        font-size: 0.9rem;
        color: #6b7280;
        margin-bottom: 0.5rem;
    }

    .social-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .social-btn {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        transition: transform 0.3s;
    }

    .social-btn:hover {
        transform: translateY(-2px);
    }

    .social-btn.facebook { background: #1877f2; }
    .social-btn.twitter { background: #1da1f2; }
    .social-btn.linkedin { background: #0077b5; }
    .social-btn.copy { background: #6b7280; }

    /* Product Tabs */
    .product-tabs {
        margin-top: 3rem;
    }

    .tab-buttons {
        display: flex;
        border-bottom: 2px solid #e5e7eb;
        margin-bottom: 2rem;
        overflow-x: auto;
    }

    .tab-button {
        background: none;
        border: none;
        padding: 1rem 2rem;
        cursor: pointer;
        font-weight: 600;
        color: #6b7280;
        border-bottom: 2px solid transparent;
        transition: all 0.3s;
        white-space: nowrap;
    }

    .tab-button:hover,
    .tab-button.active {
        color: #6366f1;
        border-bottom-color: #6366f1;
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

    /* Specifications */
    .spec-item {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        border-bottom: 1px solid #e5e7eb;
    }

    .spec-label {
        font-weight: 500;
        color: #6b7280;
    }

    .spec-value {
        color: #1f2937;
    }

    /* Reviews Section */
    .reviews-summary {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .rating-overview {
        text-align: center;
    }

    .overall-rating {
        font-size: 3rem;
        font-weight: 700;
        color: #6366f1;
    }

    .rating-breakdown {
        margin-top: 1rem;
    }

    .rating-row {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 0.5rem;
    }

    .rating-bar {
        flex: 1;
        height: 8px;
        background: #e5e7eb;
        border-radius: 4px;
        overflow: hidden;
    }

    .rating-fill {
        height: 100%;
        background: #fbbf24;
        transition: width 0.3s;
    }

    .review-item {
        border-bottom: 1px solid #e5e7eb;
        padding: 1.5rem 0;
    }

    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .reviewer-name {
        font-weight: 600;
    }

    .review-date {
        color: #6b7280;
        font-size: 0.9rem;
    }

    .review-text {
        color: #4b5563;
        line-height: 1.6;
    }

    /* FAQ Section */
    .faq-item {
        border-bottom: 1px solid #e5e7eb;
        margin-bottom: 1rem;
    }

    .faq-question {
        background: none;
        border: none;
        width: 100%;
        text-align: left;
        padding: 1rem 0;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .faq-answer {
        padding: 0 0 1rem 0;
        color: #6b7280;
        display: none;
    }

    .faq-answer.active {
        display: block;
    }

    /* Comparison Table */
    .comparison-table {
        overflow-x: auto;
    }

    .comparison-table table {
        width: 100%;
        border-collapse: collapse;
    }

    .comparison-table th,
    .comparison-table td {
        padding: 1rem;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
    }

    .comparison-table th {
        background: #f8fafc;
        font-weight: 600;
    }

    .feature-check {
        color: #10b981;
    }

    .feature-cross {
        color: #ef4444;
    }

    /* Related Products */
    .related-products {
        margin-top: 4rem;
    }

    .section-title {
        font-size: 2rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 2rem;
        text-align: center;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
    }

    .product-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    .card-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .card-content {
        padding: 1.5rem;
    }

    .card-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 0.5rem;
    }

    .card-price {
        font-size: 1.5rem;
        font-weight: 700;
        color: #6366f1;
        margin-bottom: 1rem;
    }

    .card-description {
        color: #6b7280;
        font-size: 0.9rem;
        margin-bottom: 1rem;
    }

    .card-button {
        width: 100%;
        background: #6366f1;
        color: white;
        padding: 0.75rem;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s;
    }

    .card-button:hover {
        background: #5855eb;
    }

    /* Sticky CTA */
    .sticky-cta {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: white;
        box-shadow: 0 -4px 20px rgba(0,0,0,0.1);
        padding: 1rem;
        z-index: 1000;
        transform: translateY(100%);
        transition: transform 0.3s;
    }

    .sticky-cta.visible {
        transform: translateY(0);
    }

    .sticky-content {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .sticky-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .sticky-image {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        object-fit: cover;
    }

    /* Toast Notifications */
    .toast {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #10b981;
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        transform: translateX(400px);
        transition: transform 0.3s;
        z-index: 1001;
    }

    .toast.visible {
        transform: translateX(0);
    }

    /* Live Chat Widget */
    .chat-widget {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 60px;
        height: 60px;
        background: #6366f1;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        box-shadow: 0 4px 20px rgba(99, 102, 241, 0.3);
        transition: all 0.3s;
        z-index: 1000;
    }

    .chat-widget:hover {
        transform: scale(1.1);
    }

    /* Video Modal */
    .video-modal {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.9);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1002;
    }

    .video-modal.active {
        display: flex;
    }

    .video-container {
        position: relative;
        max-width: 90%;
        max-height: 90%;
    }

    .close-video {
        position: absolute;
        top: -40px;
        right: 0;
        background: none;
        border: none;
        color: white;
        font-size: 2rem;
        cursor: pointer;
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .product-main {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .product-info {
            padding-left: 0;
        }

        .product-title {
            font-size: 2rem;
        }

        .current-price {
            font-size: 2.5rem;
        }

        .action-buttons {
            flex-direction: column;
        }

        .plan-options {
            flex-direction: column;
        }

        .reviews-summary {
            grid-template-columns: 1fr;
        }

        .products-grid {
            grid-template-columns: 1fr;
        }

        .sticky-content {
            flex-direction: column;
            gap: 1rem;
        }

        .tab-buttons {
            justify-content: flex-start;
        }

        .breadcrumb-content {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }
    }

    /* Animations */
    .fade-in {
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.6s ease;
    }

    .fade-in.visible {
        opacity: 1;
        transform: translateY(0);
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .pulse {
        animation: pulse 2s infinite;
    }

    /* Loading States */
    .loading {
        opacity: 0.6;
        pointer-events: none;
    }

    .spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 2px solid #ffffff;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 1s ease-in-out infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Page wrapper to ensure proper spacing */
    .page-wrapper {
        min-height: 100vh;
        padding-top: 2rem;
    }
</style>

<!-- Page Wrapper -->
<div class="page-wrapper">
    <!-- Breadcrumb Section -->
    <div class="breadcrumb-section">
        <div class="container">
            <div class="breadcrumb-content">
                <div class="breadcrumb">
                    <a href="{{ url('/') }}">Home</a> / 
                    <a href="#">Products</a> / 
                    <span>{{ $product->product_title }}</span>
                </div>
                <div class="header-actions">
                    <button class="wishlist-btn" id="wishlistBtn">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Detail -->
    <div class="container">
        <div class="product-detail fade-in">
            <div class="product-main">
                <!-- Product Image -->
                <div class="product-image">
                    <div class="image-container">
                        <img src="{{ asset($product->product_images[0]) }}" 
                             alt="{{ $product->product_title }}" 
                             class="main-image" id="mainImage">
                        <div class="zoom-overlay">
                            <i class="fas fa-search-plus"></i> Click to zoom
                        </div>
                    </div>
                    <div class="image-gallery">
                        @foreach($product->product_images as $img)
                            <img src="{{ asset($img) }}" 
                                 alt="{{ $product->product_title }}" 
                                 class="thumbnail {{ $loop->first ? 'active' : '' }}" 
                                 onclick="changeImage(this, 'image{{ $loop->index }}')">
                        @endforeach

                        @if($product->product_video)
                        <div class="video-thumbnail thumbnail" onclick="openVideoModal()">
                            <img src="https://via.placeholder.com/300x200?text=Video+Demo" alt="Video Demo">
                            <div class="play-icon"><i class="fas fa-play"></i></div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Product Info -->
                <div class="product-info">
                    <div class="product-category">{{ $product->product_category }}</div>
                    <h1 class="product-title">{{ $product->product_title }}</h1>

                    <div class="product-price">
                        @if($product->discount)
                            <span class="current-price">
                                ${{ $product->price - ($product->price * $product->discount / 100) }}
                            </span>
                            <span class="original-price">${{ $product->price ?? 0 }}</span>
                            <span class="discount-badge">{{ $product->discount }}% OFF</span>
                        @else
                            <span class="current-price">${{ $product->price ?? 0 }}</span>
                        @endif
                    </div>

                    <p class="product-description">
                        {{ $product->product_description }}
                    </p>

                    <!-- Plan Selection -->
                    <div class="plan-selection">
                        <div class="plan-title">Choose Your Plan:</div>
                        <div class="plan-options">
                            <div class="plan-options">
    @if($product->monthly_price || $product->yearly_price || $product->lifetime_price)
        @if($product->monthly_price)
            <div class="plan-option" onclick="selectPlan('monthly', {{ $product->monthly_price }})">
                <div class="plan-name">Monthly</div>
                <div class="plan-price-small">${{ $product->monthly_price }}/month</div>
            </div>
        @endif

        @if($product->yearly_price)
            <div class="plan-option selected" onclick="selectPlan('annual', {{ $product->yearly_price }})">
                <div class="plan-name">Annual</div>
                <div class="plan-price-small">${{ $product->yearly_price }}/year</div>
            </div>
        @endif

        @if($product->lifetime_price)
            <div class="plan-option" onclick="selectPlan('lifetime', {{ $product->lifetime_price }})">
                <div class="plan-name">Lifetime</div>
                <div class="plan-price-small">${{ $product->lifetime_price }} once</div>
            </div>
        @endif
    @else
        <div class="plan-option disabled">
            <div class="plan-name">Free Access</div>
            <div class="plan-price-small text-success">This product is free</div>
        </div>
    @endif
</div>

<style>
.plan-option.disabled {
    background: #f9f9f9;
    border: 1px dashed #ccc;
    text-align: center;
    padding: 12px;
    border-radius: 8px;
    color: #555;
}
.plan-option.disabled .plan-price-small {
    font-weight: bold;
    color: #28a745;
}
</style>

                        </div>
                    </div>

                    <!-- Features -->
                    <ul class="features-list">
                        @foreach(json_decode($product->plan_details ?? '[]', true) ?? [] as $detail)
                            <li><i class="fas fa-check"></i> {{ $detail }}</li>
                        @endforeach


                    </ul>

                    <!-- Action Buttons -->
                    <div class="action-buttons">
                        <form id="subscribeForm" action="{{ route('stripe.checkout') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="plan" id="selectedPlan" value="annual">
                            <input type="hidden" name="amount" id="selectedAmount" value="{{ $product->yearly_price }}">
                            
                            <button type="submit" class="btn-primary">
                                <i class="fas fa-credit-card"></i>
                                Subscribe Now
                            </button>
                        </form>
                        <form id="subscribeForm" action="{{ route('stripe.checkout') }}" method="POST" style="display:none;">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="plan" id="selectedPlan" value="annual">
                            <input type="hidden" name="amount" id="selectedAmount" value="{{ $product->yearly_price }}">
                            
                            <button type="submit" class="btn-primary" id="subscribeBtn">
                                <i class="fas fa-credit-card"></i>
                                Subscribe Now
                            </button>
                        </form>
                    
                        <a href="{{ $product->product_link }}" target="_blank" class="btn-secondary" id="livePreviewBtn">
                            <i class="fas fa-play"></i>
                            Live Preview
                        </a>
                    </div>


                    <!-- Guarantee -->
                    @if($product->moneyback_guarantee)
                    <div class="guarantee">
                        <div class="guarantee-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="guarantee-text">
                            <strong>{{ $product->moneyback_guarantee }}</strong>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Product Tabs -->
            <div class="product-tabs">
                <div class="tab-buttons">
                    <button class="tab-button active" onclick="switchTab('specifications')">Specifications</button>
                    @if($product->faqs)<button class="tab-button" onclick="switchTab('faq')">FAQ</button>@endif
                    @if($product->compare)<button class="tab-button" onclick="switchTab('comparison')">Compare</button>@endif
                </div>

                <!-- Specifications -->
                <div class="tab-content active" id="specifications">
                    <div class="specs-grid">
                        <div class="spec-item"><span class="spec-label">Platforms</span><span class="spec-value">{{ implode(', ', $product->platforms ?? []) }}</span></div>
                        <div class="spec-item"><span class="spec-label">Team Size</span><span class="spec-value">{{ $product->team_size }}</span></div>
                        <div class="spec-item"><span class="spec-label">Storage</span><span class="spec-value">{{ $product->storage }}</span></div>
                        <div class="spec-item"><span class="spec-label">Support</span><span class="spec-value">{{ $product->support }}</span></div>
                    </div>
                </div>

                <!-- FAQ -->
                @if($product->faqs)
                <div class="tab-content" id="faq">
                    @foreach(json_decode($product->faqs ?? '[]', true) as $faq)
                        <div class="faq-item">
                            <button class="faq-question" onclick="toggleFAQ(this)">
                                {{ $faq['question'] }} <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="faq-answer">{{ $faq['answer'] }}</div>
                        </div>
                    @endforeach

                </div>
                @endif

                <!-- Comparison -->
                @if($product->compare)
                <div class="tab-content" id="comparison">
                    {!! $product->compare !!}
                </div>
                @endif
            </div>
        </div>

        <!-- Related Products -->
<section class="related-products fade-in">
    <h2 class="section-title">Related Products</h2>
    <div class="products-grid-test">
        @if(isset($relatedProducts) && $relatedProducts->count())
            @foreach($relatedProducts as $related)
                <div class="product-card-test">
                    <div class="product-image-test">
                        <img src="{{ asset($related->product_images[0]) }}" alt="{{ $related->product_title }}">
                    </div>
                    <div class="product-content-test">
                        <h3>{{ $related->product_title }}</h3>
                        <p>{{ Str::limit($related->product_description, 100) }}</p>
                        <div class="product-meta-test">
                            <span>${{ $related->monthly_price }}/mo</span>
                        </div>
                    </div>
                    <div class="product-actions-test">
                        <a href="{{ route('product', $related->id) }}" class="btn btn-primary btn-sm">View Details</a>
                    </div>
                </div>
            @endforeach
        @else
            <p>No related products found.</p>
        @endif
    </div>
</section>

<style>
/* Grid layout: 3 cards per row */
.products-grid-test {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

/* Card base */
.product-card-test {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 15px;
    height: 100%;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

/* Image area same size */
.product-image-test {
    width: 100%;
    height: 180px;
    overflow: hidden;
    border-radius: 8px;
}
.product-image-test img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Content */
.product-content-test {
    flex: 1;
    margin: 10px 0;
}
.product-content-test h3 {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 5px;
}
.product-content-test p {
    font-size: 14px;
    color: #666;
}

/* Price meta */
.product-meta-test {
    font-weight: bold;
    margin-top: 5px;
    color: #333;
}

/* Button always at bottom */
.product-actions-test {
    margin-top: auto;
    text-align: center;
}
.product-actions-test .btn {
    display: inline-block;
    width: 100%;
}
</style>

    </div>
</div>


<script>
    function selectPlan(plan, price) {
    const planOptions = document.querySelectorAll('.plan-option');
    planOptions.forEach(option => option.classList.remove('selected'));
    event.target.closest('.plan-option').classList.add('selected');

    // Update hidden fields
    document.getElementById('selectedPlan').value = plan;
    document.getElementById('selectedAmount').value = price;
}


    // Global variables
    let currentPlan = 'annual';
    let currentPrice = 29;
    let isWishlisted = false;

    // Image gallery functionality
    function changeImage(thumbnail, type) {
        const mainImage = document.getElementById('mainImage');
        const thumbnails = document.querySelectorAll('.thumbnail:not(.video-thumbnail)');
        
        // Remove active class from all thumbnails
        thumbnails.forEach(thumb => thumb.classList.remove('active'));
        
        // Add active class to clicked thumbnail
        thumbnail.classList.add('active');
        
        // Change main image source based on type
        const imageMap = {
            'dashboard': 'https://colorlib.com/wp/wp-content/uploads/sites/2/adminty-free-admin-dashboard-template.jpg',
            'tasks': 'https://adminlte.io/wp-content/uploads/2021/06/adminty-html-dashboard-template.jpg',
            'team': 'https://colorlib.com/wp/wp-content/uploads/sites/2/free-dashboard-templates-1.jpg',
            'analytics': 'https://images.ctfassets.net/dfcvkz6j859j/6xUYZgU6rauICnFjMwP8RF/1d5d7252fbfa0ab35de35ca4ecceb37d/google-analytics-custom-report-builder.webp'
        };
        
        mainImage.src = imageMap[type] || thumbnail.src.replace('height=60&width=80', 'height=500&width=600');
    }

    // Plan selection
    function selectPlan(plan, price) {
        const planOptions = document.querySelectorAll('.plan-option');
        const currentPriceEl = document.getElementById('currentPrice');
        
        planOptions.forEach(option => option.classList.remove('selected'));
        event.target.closest('.plan-option').classList.add('selected');
        
        currentPlan = plan;
        currentPrice = price;
        
        if (plan === 'lifetime') {
            currentPriceEl.textContent = `$${price}`;
        } else {
            currentPriceEl.textContent = `$${price}`;
        }
    }

    // Tab switching
    function switchTab(tabName) {
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabContents = document.querySelectorAll('.tab-content');
        
        tabButtons.forEach(btn => btn.classList.remove('active'));
        tabContents.forEach(content => content.classList.remove('active'));
        
        event.target.classList.add('active');
        document.getElementById(tabName).classList.add('active');
    }

    // FAQ toggle
    function toggleFAQ(button) {
        const answer = button.nextElementSibling;
        const icon = button.querySelector('i');
        
        answer.classList.toggle('active');
        icon.style.transform = answer.classList.contains('active') ? 'rotate(180deg)' : 'rotate(0deg)';
    }

    // Video modal
    function openVideoModal() {
        document.getElementById('videoModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeVideoModal() {
        const modal = document.getElementById('videoModal');
        const video = modal.querySelector('video');
        
        modal.classList.remove('active');
        video.pause();
        document.body.style.overflow = 'auto';
    }

    // Social sharing
    function shareProduct(platform) {
        const url = encodeURIComponent(window.location.href);
        const title = encodeURIComponent('Check out TaskFlow Pro - Amazing Project Management Tool!');
        
        const shareUrls = {
            'facebook': `https://www.facebook.com/sharer/sharer.php?u=${url}`,
            'twitter': `https://twitter.com/intent/tweet?url=${url}&text=${title}`,
            'linkedin': `https://www.linkedin.com/sharing/share-offsite/?url=${url}`
        };
        
        if (shareUrls[platform]) {
            window.open(shareUrls[platform], '_blank', 'width=600,height=400');
        }
    }

    function copyProductLink() {
        navigator.clipboard.writeText(window.location.href).then(() => {
            showToast('Product link copied to clipboard!');
        });
    }

    // Toast notifications
    function showToast(message) {
        const toast = document.getElementById('toast');
        const toastMessage = document.getElementById('toastMessage');
        
        toastMessage.textContent = message;
        toast.classList.add('visible');
        
        setTimeout(() => {
            toast.classList.remove('visible');
        }, 3000);
    }

    // Wishlist functionality
    function toggleWishlist() {
        const wishlistBtn = document.getElementById('wishlistBtn');
        const icon = wishlistBtn.querySelector('i');
        
        isWishlisted = !isWishlisted;
        
        if (isWishlisted) {
            icon.className = 'fas fa-heart';
            wishlistBtn.classList.add('active');
            showToast('Added to wishlist!');
        } else {
            icon.className = 'far fa-heart';
            wishlistBtn.classList.remove('active');
            showToast('Removed from wishlist!');
        }
    }

    // Sticky CTA
    function handleStickyBar() {
        const stickyCTA = document.getElementById('stickyCTA');
        const productDetail = document.querySelector('.product-detail');
        const rect = productDetail.getBoundingClientRect();
        
        if (rect.bottom < 0) {
            stickyCTA.classList.add('visible');
        } else {
            stickyCTA.classList.remove('visible');
        }
    }

    function scrollToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Product navigation
    function viewProduct(productId) {
        showToast(`Navigating to ${productId}...`);
        // Here you would typically navigate to the product page
    }

    // Live chat
    function openChat() {
        showToast('Opening live chat...');
        // Here you would typically open a chat widget
    }

    // Button click handlers
    document.getElementById('subscribeBtn').addEventListener('click', function() {
        const btn = this;
        const originalText = btn.innerHTML;
        
        btn.classList.add('loading');
        btn.innerHTML = '<div class="spinner"></div> Processing...';
        btn.disabled = true;
        
        setTimeout(() => {
            btn.innerHTML = '<i class="fas fa-check"></i> Subscribed!';
            btn.style.background = '#10b981';
            showToast('Successfully subscribed to TaskFlow Pro!');
            
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.style.background = '#6366f1';
                btn.disabled = false;
                btn.classList.remove('loading');
            }, 2000);
        }, 2000);
    });

    

    document.getElementById('wishlistBtn').addEventListener('click', toggleWishlist);

    // Fade in animation on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        // Observe all fade-in elements
        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });

        // Handle sticky bar on scroll
        window.addEventListener('scroll', handleStickyBar);

        // Close video modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeVideoModal();
            }
        });

        // Initialize page with fade effect
        document.body.style.opacity = '0';
        document.body.style.transition = 'opacity 0.5s';
        setTimeout(() => {
            document.body.style.opacity = '1';
        }, 100);

        // Animate rating bars
        setTimeout(() => {
            document.querySelectorAll('.rating-fill').forEach(fill => {
                const width = fill.style.width;
                fill.style.width = '0%';
                setTimeout(() => {
                    fill.style.width = width;
                }, 500);
            });
        }, 1000);
    });

    // Close modal when clicking outside
    document.getElementById('videoModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeVideoModal();
        }
    });
</script>
@endsection