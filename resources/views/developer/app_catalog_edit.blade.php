@extends('layouts.developer-app')
@section('title', 'Edit App | ThinkWeDid')

@section('content')
<div class="col-12 col-xl-8 m-auto">
    <div class="card">
        <div class="card-body p-4">
            <h5 class="mb-4">Edit App</h5>
            <form class="row g-3" method="POST" action="{{ route('apps.update', $app->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="appName" class="form-label">App Name</label>
                    <input type="text" class="form-control" id="appName" name="name" value="{{ old('name', $app->name) }}" placeholder="Enter app name">
                </div>

                <div class="mb-3">
                    <label for="appDescription" class="form-label">Description</label>
                    <textarea class="form-control" id="appDescription" name="description" rows="4" placeholder="Enter app description">{{ old('description', $app->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="appCategory" class="form-label">Category</label>
                    <select class="form-select" id="appCategory" name="category">
                        <option disabled>Select category</option>
                        <option value="productivity" {{ $app->category == 'productivity' ? 'selected' : '' }}>Productivity</option>
                        <option value="marketing" {{ $app->category == 'marketing' ? 'selected' : '' }}>Marketing</option>
                        <option value="analytics" {{ $app->category == 'analytics' ? 'selected' : '' }}>Analytics</option>
                        <option value="communication" {{ $app->category == 'communication' ? 'selected' : '' }}>Communication</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="pricingTier" class="form-label">Pricing Tier</label>
                    <select class="form-select" id="pricingTier" name="pricing_tier">
                        <option disabled>Select pricing tier</option>
                        <option value="starter" {{ $app->pricing_tier == 'starter' ? 'selected' : '' }}>Starter</option>
                        <option value="pro" {{ $app->pricing_tier == 'pro' ? 'selected' : '' }}>Pro</option>
                        <option value="enterprise" {{ $app->pricing_tier == 'enterprise' ? 'selected' : '' }}>Enterprise</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="appLogo" class="form-label">App Logo</label>
                    @if($app->logo)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $app->logo) }}" alt="App Logo" width="60">
                        </div>
                    @endif
                    <input class="form-control" type="file" id="appLogo" name="logo">
                </div>

                <div class="mb-3">
                    <label for="screenshots" class="form-label">Screenshots</label>
                    @if($app->screenshots)
                        <div class="mb-2">
                            @foreach(json_decode($app->screenshots, true) as $screenshot)
                                <img src="{{ asset('storage/' . $screenshot) }}" alt="Screenshot" width="60" class="me-2 mb-2">
                            @endforeach
                        </div>
                    @endif
                    <input class="form-control" type="file" id="screenshots" name="screenshots[]" multiple>
                </div>

                <div class="col-md-12">
                    <div class="d-md-flex d-grid align-items-center gap-3">
                        <button type="submit" class="btn btn-grd-primary px-4">Update</button>
                        <a href="{{ route('apps.index') }}" class="btn btn-secondary px-4">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
