@extends('layouts.user-app')
@section('title', 'Product Discovery User Dashboard | ThinkWeDid')
@section('content')
<div class="main-content">
    <!-- Breadcrumb -->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Dashboard</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Product Discovery</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <div class="row">
        <div class="col-12">
            <div class="text-center mb-4">
                <h5 class="mb-0 text-uppercase" style="font-size: 40px;">Product Discovery</h5>
                <hr>
            </div>

            <!-- Personalized Recommendations -->
            <h4>Personalized Recommendations</h4>
            <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
                @forelse($recommended as $product)
                    <div class="col">
                        <div class="card h-100">
                            <img src="{{ asset($product->product_images[0]) ?? 'https://placehold.co/400x300/png' }}" 
                                 class="card-img-top" style="height:300px; width:100%; object-fit:cover; border-radius:8px;" alt="{{ $product->product_title }}">
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->product_title }}</h5>
                                <p class="card-text">{{ Str::limit($product->product_description, 100) }}</p>
                                <p><strong>Price:</strong> 
                                    @if($product->monthly_price)
                                        ${{ $product->monthly_price }}/mo
                                    @elseif($product->yearly_price)
                                        ${{ $product->yearly_price }}/yr
                                    @elseif($product->lifetime_price)
                                        ${{ $product->lifetime_price }} lifetime
                                    @endif
                                </p>
                                <a href="{{ $product->product_link }}" target="_blank" class="btn btn-primary btn-sm">View</a>
                                <a href="{{ route('product', $product->id) }}" class="btn btn-outline-primary btn-sm">Subscribe</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p>No recommendations available.</p>
                @endforelse
            </div>

            <!-- Trending / New Arrivals -->
            <h4>Trending & New Arrivals</h4>
            <div class="row row-cols-1 row-cols-md-3 g-4">
                @forelse($trending as $product)
                    <div class="col">
                        <div class="card h-100">
                            <img src="{{ asset($product->product_images[0]) }}" 
                                 class="card-img-top" style="height:300px; width:100%; object-fit:cover; border-radius:8px;" alt="{{ $product->product_title }}">
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->product_title }}</h5>
                                <p class="card-text">{{ Str::limit($product->product_description, 100) }}</p>
                                <p><strong>Price:</strong> 
                                    @if($product->monthly_price)
                                        ${{ $product->monthly_price }}/mo
                                    @elseif($product->yearly_price)
                                        ${{ $product->yearly_price }}/yr
                                    @elseif($product->lifetime_price)
                                        ${{ $product->lifetime_price }} lifetime
                                    @endif
                                </p>
                                <a href="{{ $product->product_link }}" target="_blank" class="btn btn-primary btn-sm">View</a>
                                <a href="{{ route('product', $product->id) }}" class="btn btn-outline-primary btn-sm">Subscribe</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p>No trending products found.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
