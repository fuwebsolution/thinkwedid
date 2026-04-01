<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/style/category-style.css') }}">
  <style>
    html, body { margin:0; padding:0; background:transparent; }
  </style>
</head>
<body>

@php
    use App\Models\Category;
    $categories = Category::all();
@endphp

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
                    $latestProducts = $category->products ?? collect();
                    $latestProducts = $latestProducts->sortByDesc('created_at')->take(3);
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
                                <a href="{{ $product->product_link }}" class="btn btn-primary btn-sm">Live Demo</a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p>No products available under this category.</p>
                @endif

                {{-- Developer Products --}}
                @php
                    $developerProducts = $category->developerProducts ?? collect();
                    $developerProducts = $developerProducts->sortByDesc('created_at')->take(3);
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
                                                    <img src="{{ asset(str_replace('\\', '', $image)) }}" alt="{{ $product->product_title }}" class="d-block w-100">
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
                                <a href="{{ $product->product_link }}" class="btn btn-primary btn-sm">Live Demo</a>
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>
        @endforeach
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function sendHeight() {
        const h = document.body.scrollHeight;
        parent.postMessage({ type: 'catGridHeight', h }, '*');
    }
    window.addEventListener('load', sendHeight);
    new ResizeObserver(sendHeight).observe(document.body);
</script>
</body>
</html>
