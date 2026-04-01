@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8">
    <h2 class="text-2xl font-bold mb-6">Reviews for {{ $product->product_title }}</h2>

    @if($reviews->count())
        <div class="space-y-4">
            @foreach($reviews as $review)
                <div class="bg-white shadow-md rounded p-4">
                    <div class="flex items-center justify-between">
                        <p class="font-semibold">{{ $review->user->name }}</p>
                        <p>
                            @for($i = 1; $i <= $review->rating; $i++)
                                ⭐
                            @endfor
                        </p>
                    </div>
                    <p class="mt-2 text-gray-700">{{ $review->review }}</p>
                    <small class="text-gray-500">{{ $review->created_at->diffForHumans() }}</small>
                </div>
            @endforeach
        </div>
    @else
        <p>No reviews yet for this product.</p>
    @endif
</div>
@endsection
