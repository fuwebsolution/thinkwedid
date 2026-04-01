@extends('layouts.developer-app')
@section('title', 'Edit Product | ThinkWeDid')
@section('content')

<div class="main-content">
  <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Components</div>
    <div class="ps-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 p-0">
          <li class="breadcrumb-item"><a href="#"><i class="bx bx-home-alt"></i></a></li>
          <li class="breadcrumb-item active" aria-current="page">Edit Product</li>
        </ol>
      </nav>
    </div>
  </div>

  <div class="row">
    <div class="col-12 col-xl-12">
      <div class="card rounded-4 border-top border-4 border-primary">
        <div class="card-body p-4">
          <h5 class="mb-3 fw-bold">Edit Product</h5>

          <form class="row g-4" method="POST" action="{{ route('dev.products.update', $product->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="col-md-6">
              <label class="form-label">Product Title</label>
              <input type="text" class="form-control" name="product_title" value="{{ $product->product_title }}" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Product Live Link</label>
              <input type="url" class="form-control" name="product_link" value="{{ $product->product_link }}" required>
            </div>

            <div class="col-md-12">
              <label class="form-label">Product Description</label>
              <textarea class="form-control" name="product_description" required>{{ $product->product_description }}</textarea>
            </div>

            <div class="col-md-6">
              <label class="form-label">Subscription Type</label>
              <select class="form-select" name="subscription_type" onchange="toggleSubscriptionPricing(this.value)">
                <option value="free" {{ $product->subscription_type == 'free' ? 'selected' : '' }}>Free</option>
                <option value="premium" {{ $product->subscription_type == 'premium' ? 'selected' : '' }}>Premium</option>
              </select>
            </div>

            <div class="col-md-6 {{ $product->subscription_type == 'premium' ? '' : 'd-none' }}" id="subscriptionPricing">
              <label class="form-label">Pricing Details (Premium)</label>
              <div class="d-flex gap-2">
                <input type="text" class="form-control" name="monthly_price" placeholder="Monthly Price" value="{{ $product->monthly_price }}">
                <input type="text" class="form-control" name="yearly_price" placeholder="Yearly Price" value="{{ $product->yearly_price }}">
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Product Video</label>
              <input type="url" class="form-control" name="product_video" value="{{ $product->product_video }}">
            </div>

            <div class="col-md-6">
              <label class="form-label">Product Images</label>
              <input type="file" class="form-control" name="product_images[]" multiple>
              @php
                $images = is_array(json_decode($product->product_images)) 
                    ? json_decode($product->product_images) 
                    : [$product->product_images];
              @endphp
              <div class="d-flex flex-wrap mt-2">
                @foreach($images as $img)
                  <img src="{{ asset('storage/' . $img) }}" width="60" height="60" class="rounded me-2 mb-2">
                @endforeach
              </div>
            </div>

            <div class="col-md-12">
              <label class="form-label">Product Category</label>
              <select class="form-select" name="product_category">
                <option disabled>Select Product Category</option>
                @foreach($categories as $category)
                  <option value="{{ $category->title }}" {{ $product->product_category == $category->title ? 'selected' : '' }}>
                    {{ $category->title }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-12">
              <div class="d-md-flex d-grid align-items-center gap-3">
                <button type="submit" class="btn btn-primary">Update Product</button>
                <a href="{{ route('dev.products') }}" class="btn btn-light">Cancel</a>
              </div>
            </div>
          </form>

          <script>
            function toggleSubscriptionPricing(value) {
              const pricingFields = document.getElementById('subscriptionPricing');
              if (value === 'premium') {
                pricingFields.classList.remove('d-none');
              } else {
                pricingFields.classList.add('d-none');
              }
            }
          </script>

        </div>
      </div>
    </div>
  </div>
</div>

@endsection
