<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
   public function index()
    {
        // Get products user subscribed to, with reviews by this user
        $products = Auth::user()
            ->subscriptions()
            ->with(['product.reviews' => function ($q) {
                $q->where('user_id', Auth::id());
            }])
            ->get()
            ->pluck('product');
        // dd($products);

        return view('user.review-form', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'review' => 'required|string|max:1000',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);

        // Prevent multiple reviews for the same product
        $exists = Review::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'You have already reviewed this product.');
        }

        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'review' => $request->review,
            'rating' => $request->rating ?? 0,
        ]);

        return back()->with('success', 'Review submitted successfully!');
    }
}
