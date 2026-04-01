<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    // public function index()
    // {
    //     $subscriptions = Subscription::where('user_id', Auth::id())
    //         ->orderBy('date_subscribed', 'desc')
    //         ->get();

    //     return view('user.subscriptions', compact('subscriptions'));
    // }


    public function store(Request $request)
    {
        $product = Product::findOrFail($request->product_id);

        Subscription::create([
            'product_id'        => $product->id,
            'product_name'      => $product->product_name,
            'product_link'      => $product->product_link,
            'product_price'     => $request->amount,
            'date_subscribed'   => now(),
            'subscription_type' => $request->plan,
            'user_id'           => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Subscription saved successfully!');
    }
}
