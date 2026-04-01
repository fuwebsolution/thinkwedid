@extends('layouts.app')
@section('title', 'Categories - thinkwedid SaaS Platform')
@section('content')

<link rel="stylesheet" href="{{ asset('assets/style/category-style.css') }}">
<!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">-->

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Explore SaaS Categories</h1>
        <p>Discover the perfect tools for your business across our comprehensive range of categories</p>
    </div>
    <div class="shape-divider">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
        </svg>
    </div>
</section>

<!-- Category Filters -->
<section class="category-filters">
    <div class="container">
        <div class="filter-container">
            <div class="search-filter">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search categories...">
            </div>
            <div class="tag-filters">
                <button class="filter-tag active">All</button>
                <button class="filter-tag">Popular</button>
                <button class="filter-tag">New</button>
                <button class="filter-tag">Enterprise</button>
                <button class="filter-tag">Startups</button>
            </div>
            <div class="sort-filter">
                <label for="sort">Sort by:</label>
                <select id="sort">
                    <option value="popular">Popularity</option>
                    <option value="az">A-Z</option>
                    <option value="za">Z-A</option>
                    <option value="newest">Newest</option>
                </select>
            </div>
        </div>
    </div>
</section>

<!-- Categories Grid -->
<section class="categories-expanded">
    <div class="container">
        @foreach($categories as $category)
            <div class="category-section">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="category-info">
                        <h2>{{ $category->title }}</h2>
                        <p>{{ $category->description }}</p>
                    </div>
                    <a href="{{ route('category.products', ['id' => $category->id]) }}" class="btn btn-outline">
                        View All <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                {{-- Latest Products --}}
                @php
                    $latestProducts = $category->products->sortByDesc('created_at')->take(3);
                @endphp

                @if($latestProducts->count())
                    <div class="product-grid">
                        @foreach($latestProducts as $product)
                            <div class="product-card">
                                @if($loop->first)
                                    <div class="product-badge">Popular</div>
                                @endif

                                @php
                                    $images = is_array($product->product_images) ? $product->product_images : json_decode($product->product_images ?? '[]', true);
                                @endphp

                                @if(count($images) > 1)
                                    <div id="productCarousel{{ $product->id }}" class="carousel slide" data-bs-ride="carousel">
                                        <div class="carousel-inner">
                                            @foreach($images as $key => $image)
                                                <div class="carousel-item {{ $key === 0 ? 'active' : '' }}">
                                                    <img src="{{ asset($image) }}" alt="{{ $product->product_title }}" class="d-block w-100">
                                                </div>
                                            @endforeach
                                        </div>
                                        <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel{{ $product->id }}" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon"></span>
                                        </button>
                                        <button class="carousel-control-next" type="button" data-bs-target="#productCarousel{{ $product->id }}" data-bs-slide="next">
                                            <span class="carousel-control-next-icon"></span>
                                        </button>
                                    </div>
                                @elseif(count($images) === 1)
                                    <img src="{{ asset($images[0]) }}" alt="{{ $product->product_title }}" style="width:100%;">
                                @else
                                    <img src="{{ asset('assets/images/no-image.jpg') }}" alt="No image available" style="width:100%;">
                                @endif

                                <h3>{{ $product->product_title }}</h3>
                                <p>{{ $product->product_description }}</p>
                                <div class="product-meta">
                                    <div class="rating">
                                        <i class="fas fa-star"></i>
                                        <span>4.8 (230)</span>
                                    </div>
                                    <div class="price">
                                        <span>From ${{ $product->monthly_price ?? '0' }}/mo</span>
                                    </div>
                                </div>
                                 <a href="{{ route('product', $product->id) }}" class="btn btn-primary btn-sm">View Details</a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p>No products available under this category.</p>
                @endif

               {{-- Developer Products --}}
@php
    
    $developerProducts = $category->developerProducts
        ->where('status', '1')
        ->sortByDesc('created_at')
        ->take(3);
@endphp

@if($developerProducts->count())
    <div class="product-grid">
        @foreach($developerProducts as $product)
            <div class="product-card">
                <div class="product-badge">Dev</div>
                
                @php
                    $devImages = json_decode($product->product_images ?? '[]', true);
                @endphp

                @if(count($devImages) > 1)
                    <div id="devProductCarousel{{ $product->id }}" class="carousel slide" data-bs-ride="carousel">
                       <div class="carousel-inner">
    @foreach($devImages as $key => $image)
        <div class="carousel-item {{ $key === 0 ? 'active' : '' }}">
            <img src="{{ asset($image) }}" alt="{{ $product->product_title }}" class="d-block w-100">
        </div>
    @endforeach
</div>


                        <button class="carousel-control-prev" type="button" data-bs-target="#devProductCarousel{{ $product->id }}" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#devProductCarousel{{ $product->id }}" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                @elseif(count($devImages) === 1)
                    <img src="{{ asset(str_replace('\\', '', $devImages[0])) }}" alt="{{ $product->product_title }}" style="width:100%;">
                @else
                    <img src="{{ asset('assets/images/no-image.jpg') }}" alt="No image available" style="width:100%;">
                @endif

                <h3>{{ $product->product_title }}</h3>
                <p>{{ $product->product_description }}</p>
                <div class="product-meta">
                    <div class="rating">
                        <i class="fas fa-star"></i>
                        <span>4.7 (Dev)</span>
                    </div>
                    <div class="price">
                        <span>From ${{ $product->monthly_price ?? '0' }}/mo</span>
                    </div>
                </div>
                <a href="{{ route('product', $product->id) }}" class="btn btn-primary btn-sm">View Details</a>
            </div>
        @endforeach
    </div>
@endif
            </div>
        @endforeach
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter">
    <div class="container">
        <div class="newsletter-content">
            <h2>Stay Updated with New SaaS Products</h2>
            <p>Subscribe to our newsletter to receive updates on new products, exclusive deals, and industry insights</p>
            <form class="newsletter-form">
                <input type="email" placeholder="Enter your email address">
                <button type="submit" class="btn btn-primary">Subscribe</button>
            </form>
            <div class="newsletter-privacy">
                <i class="fas fa-lock"></i>
                <span>We respect your privacy. Unsubscribe at any time.</span>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/script/category-script.js') }}"></script>
@endsection
