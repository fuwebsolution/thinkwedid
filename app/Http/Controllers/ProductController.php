<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function store(Request $request)
    {
        
        $request->validate([
            'product_title' => 'required|string|max:255',
            'product_link' => 'nullable|url',
            'product_description' => 'nullable|string',
            'subscription_type' => 'required|in:free,premium',
            'monthly_price' => 'nullable|required_if:subscription_type,premium',
            'yearly_price' => 'nullable|required_if:subscription_type,premium',
            'product_video' => 'nullable|url',
            'product_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'product_category' => 'required|string',
        ]);

        $imagePaths = [];

        if ($request->hasFile('product_images')) {
            foreach ($request->file('product_images') as $image) {
                $name = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('assets/images/products'), $name);
                $imagePaths[] = $name;
            }
        }

        Product::create([
            'product_title' => $request->product_title,
            'product_link' => $request->product_link,
            'product_description' => $request->product_description,
            'subscription_type' => $request->subscription_type,
            'monthly_price' => $request->monthly_price,
            'yearly_price' => $request->yearly_price,
            'product_video' => $request->product_video,
            'product_images' => $imagePaths,
            'product_category' => $request->product_category,
        ]);

        return redirect()->back()->with('success', 'Product submitted successfully!');
    }
}
