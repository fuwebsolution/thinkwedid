<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Subscription;


class StripeController extends Controller
{
    public function index()
    {
        return view('stripe');
    }
    
    public function checkout(Request $request)
{
    // Sanitize and convert amount
    $rawAmount = $request->amount;

    // Remove any commas or formatting characters (e.g., 1,000 => 1000)
    $cleanedAmount = preg_replace('/[^\d.]/', '', $rawAmount);

    // Convert to float (if decimals exist)
    $amount = (float) $cleanedAmount;

    $plan = $request->plan;
    $productId = $request->product_id;

    // FREE plan
    if ($amount <= 0) {
        $product = Product::findOrFail($productId);

        Subscription::create([
            'product_id'        => $product->id,
            'product_name'      => $product->product_title,
            'product_link'      => $product->product_link,
            'product_price'     => 0,
            'date_subscribed'   => now(),
            'subscription_type' => $plan,
            'user_id'           => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'You have successfully subscribed for free!');
    }

    // Stripe Checkout
    \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

    $session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'line_items' => [[
            'price_data' => [
                'currency' => 'usd',
                'product_data' => [
                    'name' => ucfirst($plan) . ' Plan',
                ],
                'unit_amount' => intval($amount * 100), // Stripe requires amount in cents
            ],
            'quantity' => 1,
        ]],
        'mode' => 'payment',
        'success_url' => route('stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url' => url('/?canceled=true'),

        // Extra metadata for success callback
        'metadata' => [
            'product_id' => $productId,
            'plan'       => $plan,
            'user_id'    => Auth::id(),
            'amount'     => $amount,
        ],
    ]);

    return redirect($session->url);
}


public function success(Request $request)
{
    \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

    $sessionId = $request->get('session_id');

    if (!$sessionId) {
        return redirect('/')->with('error', 'Session ID is missing');
    }

    $session = \Stripe\Checkout\Session::retrieve($sessionId);

    $productId = $session->metadata->product_id;
    $plan = $session->metadata->plan;
    $userId = $session->metadata->user_id;
    $amount = (float) $session->metadata->amount;

    $product = Product::findOrFail($productId);

    Subscription::create([
        'product_id'        => $product->id,
        'product_name'      => $product->product_title,
        'product_link'      => $product->product_link,
        'product_price'     => $amount,
        'date_subscribed'   => now(),
        'subscription_type' => $plan,
        'user_id'           => $userId,
    ]);

    return redirect('/')->with('success', 'Payment successful and subscription created!');
}





    // public function checkout(Request $request)
    // {
    //     Stripe::setApiKey(env('STRIPE_SECRET'));

    //     $session = Session::create([
    //         'payment_method_types' => ['card'],
    //         'line_items' => [[
    //             'price_data' => [
    //                 'currency' => 'usd',
    //                 'product_data' => [
    //                     'name' => 'Test Payment',
    //                 ],
    //                 'unit_amount' => 1000, // $10 in cents
    //             ],
    //             'quantity' => 1,
    //         ]],
    //         'mode' => 'payment',
    //         'success_url' => url('/?success=true'),
    //         'cancel_url' => url('/?canceled=true'),
    //     ]);

    //     return redirect($session->url);
    // }
}