@extends('layouts.user-app')
@section('title', 'My Reviews | ThinkWeDid')

@section('content')

<!-- FontAwesome for stars -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Custom CSS -->
@push('styles')
<style>
:root{
    --star-active: #f5b301;  /* gold */
    --star-inactive: #cbd5e1;/* grey */
}
.product-card { transition: transform 0.2s ease, box-shadow 0.2s ease; }
.product-card:hover { transform: translateY(-6px); box-shadow: 0 6px 18px rgba(0,0,0,0.12); }

.review-box { background: #f9f9f9; border-left: 4px solid #ffc107; border-radius: 8px; padding: 12px; }

.star-rating label { cursor: pointer; transition: transform 0.15s ease; }
.star-rating label:hover { transform: scale(1.2); }

.star-icon {
    font-size: 1.9rem;
    color: var(--star-inactive);
    transition: transform .12s ease, color .12s ease, opacity .12s ease;
    opacity: .9;
}
.star-icon.filled {
    color: var(--star-active) !important;
    opacity: 1;
}
</style>
@endpush

<div class="container py-5">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="fw-bold text-primary">
            <i class="fas fa-star-half-alt me-2"></i> My Subscribed Products
        </h2>
        <span class="text-muted">Manage and review your subscriptions</span>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2 shadow-sm">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger d-flex align-items-center gap-2 shadow-sm">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100 product-card">
                    <div class="position-relative">
                        <img src="{{ asset($product->product_images[0]) ?? asset('default.jpg') }}" 
                             class="card-img-top rounded-top"
                             alt="{{ $product->product_title }}"
                             style="height:220px; object-fit:cover;">
                        <span class="badge bg-primary position-absolute top-0 end-0 m-2 px-3 py-2 shadow-sm">
                            <i class="fas fa-check-circle me-1"></i> Subscribed
                        </span>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">{{ $product->product_title }}</h5>
                        <p class="text-muted small">{{ Str::limit($product->product_description, 100) }}</p>

                        @php
                            $userReview = $product->reviews->where('user_id', auth()->id())->first();
                        @endphp

                        @if($userReview)
                            <!-- Review Section -->
                            <div class="review-box mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-semibold text-dark">Your Review</span>
                                    <small class="text-muted">{{ $userReview->created_at->format('M d, Y') }}</small>
                                </div>
                                <p class="mb-2 fst-italic">"{{ $userReview->review }}"</p>
                                <div class="stars">
                                    @for($i=1; $i<=5; $i++)
                                        <i class="fas fa-star {{ $i <= $userReview->rating ? 'text-warning' : 'text-secondary' }}"></i>
                                    @endfor
                                </div>
                            </div>
                        @else
                            <!-- Review Button -->
                            <button class="btn btn-outline-primary btn-sm mt-auto align-self-start" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#reviewModal{{ $product->id }}">
                                <i class="fas fa-pen me-1"></i> Add Review
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Review Modal -->
            <div class="modal fade" id="reviewModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <form method="POST" action="{{ route('user.reviews.store') }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="modal-content border-0 shadow-lg">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title fw-bold">
                                    <i class="fas fa-pen me-2"></i> Add Review - {{ $product->product_title }}
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <!-- Review Text -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Your Review</label>
                                    <textarea name="review" class="form-control" rows="3" placeholder="Write your experience..." required></textarea>
                                </div>
                                <!-- Rating -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Rating</label>
                                    <div class="star-rating d-flex align-items-center gap-2" data-group="rating-{{ $product->id }}">
                                        @for($i=1; $i<=5; $i++)
                                            <input
                                                type="radio"
                                                class="d-none"
                                                name="rating"
                                                value="{{ $i }}"
                                                id="star{{ $i }}-{{ $product->id }}"
                                                @if($i===1) required @endif
                                            >
                                            <label class="m-0 star-label" for="star{{ $i }}-{{ $product->id }}" data-value="{{ $i }}">
                                                <i class="fa-regular fa-star star-icon"></i>
                                            </label>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="fas fa-paper-plane me-1"></i> Submit
                                </button>
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-1"></i> Cancel
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                <h5 class="fw-bold">No Subscribed Products</h5>
                <p class="text-muted">You haven’t subscribed to any products yet.</p>
                <a href="{{ route('user.productDiscovery') }}" class="btn btn-lg btn-primary shadow-sm">
                    <i class="fas fa-search me-2"></i> Discover Products
                </a>
            </div>
        @endforelse
    </div>
</div>

<!-- Rating Script -->
@push('scripts')
<script>
(function () {
    function bindStarGroup(group){
        const inputs = group.querySelectorAll('input[type="radio"]');
        const labels = group.querySelectorAll('label');
        const icons  = group.querySelectorAll('.star-icon');

        function paint(n){
            icons.forEach((icon, i) => {
                const filled = i < n;
                icon.classList.toggle('filled', filled);
                icon.classList.toggle('fa-solid', filled);
                icon.classList.toggle('fa-regular', !filled);
            });
        }

        labels.forEach((label, idx) => {
            label.addEventListener('mouseenter', () => paint(idx + 1));
            label.addEventListener('click', () => {
                inputs[idx].checked = true;
                paint(idx + 1);
            });
        });

        group.addEventListener('mouseleave', () => {
            const checked = group.querySelector('input[type="radio"]:checked');
            paint(checked ? parseInt(checked.value, 10) : 0);
        });

        const checked = group.querySelector('input[type="radio"]:checked');
        paint(checked ? parseInt(checked.value, 10) : 0);
    }

    document.querySelectorAll('.star-rating').forEach(bindStarGroup);

    document.addEventListener('shown.bs.modal', (e) => {
        e.target.querySelectorAll('.star-rating').forEach(bindStarGroup);
    });
})();
</script>
@endpush

@endsection
