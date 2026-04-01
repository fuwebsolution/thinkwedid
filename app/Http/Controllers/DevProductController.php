<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\DevProduct;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class DevProductController extends Controller
{
    // Show all products
    public function index()
    {
        $products = DevProduct::latest()->get();
        return view('developer.manage_product', compact('products'));
    }

    // Show form to add new product
    public function create()
    {
        
        $categories = Category::all();
        return view('developer.add_product', compact('categories'));
    }

    // Store new product
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_title'         => 'required|string|max:255',
            'product_category'      => 'nullable|string|max:255',
            'product_images.*'      => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'product_video'         => 'nullable|file|mimes:mp4,mov,avi,webm|max:51200', // 50MB
            'ssl_secured'           => 'nullable',
            'award_winner'          => 'nullable',
            'price'                 => 'nullable|numeric',
            'discount'              => 'nullable|numeric',
            'product_description'   => 'nullable|string',
            'pricing_type'          => 'nullable|in:freemium,premium',
            'monthly_price'         => 'nullable|numeric',
            'yearly_price'          => 'nullable|numeric',
            'lifetime_price'        => 'nullable|numeric',
            'plan_details'          => 'nullable|string',
            'moneyback_guarantee'   => 'nullable|in:7,14,30',
            'platforms'             => 'nullable|array',
            'platforms.*'           => 'string|max:50',
            'team_size'             => 'nullable|string|max:50',
            'storage'               => 'nullable|string|max:50',
            'support'               => 'nullable|string|max:100',
            'free_trial'            => 'nullable|string|max:50',
            'setup_time'            => 'nullable|string|max:50',
            'api_access'            => 'nullable|string|max:50',
            'integration'           => 'nullable|string|max:50',
            'faq_question'          => 'nullable|array',
            'faq_answer'            => 'nullable|array',
            'compare'               => 'nullable|string|max:255',
            'feature_competitions'  => 'nullable|string|max:255',
            'product_link'          => 'nullable|url',
        ]);

        // Normalize badges (checkboxes)
        $data['ssl_secured'] = $request->has('ssl_secured') ? 1 : 0;
        $data['award_winner'] = $request->has('award_winner') ? 1 : 0;

        // Handle product images (multiple)
        if ($request->hasFile('product_images')) {
            $images = [];
            foreach ($request->file('product_images') as $image) {
                $path = $image->store('storage/products/images', 'public');
                $images[] = $path;
            }
            $data['product_images'] = json_encode($images);
        } else {
            $data['product_images'] = null;
        }

        // Handle product video (file)
        if ($request->hasFile('product_video')) {
            $videoPath = $request->file('product_video')->store('products/videos', 'public');
            $data['product_video'] = $videoPath;
        } else {
            $data['product_video'] = null;
        }

        // Platforms -> JSON
        if (!empty($data['platforms'])) {
            $data['platforms'] = json_encode($data['platforms']);
        } else {
            $data['platforms'] = null;
        }

        // FAQs -> pair questions and answers into array of objects
        $faqs = [];
        $questions = $request->input('faq_question', []);
        $answers = $request->input('faq_answer', []);
        $countFaqs = max(count($questions), count($answers));
        for ($i = 0; $i < $countFaqs; $i++) {
            $q = isset($questions[$i]) ? trim($questions[$i]) : null;
            $a = isset($answers[$i]) ? trim($answers[$i]) : null;
            if ($q || $a) {
                $faqs[] = [
                    'question' => $q,
                    'answer'   => $a,
                ];
            }
        }
        $data['faqs'] = !empty($faqs) ? json_encode($faqs) : null;

        // Create slug (optional)
        $data['slug'] = isset($data['product_title']) ? Str::slug($data['product_title']).'-'.Str::random(6) : null;
                // Assign developer_id and default status
        $data['developer_id'] = auth()->id(); // currently logged-in developer
        $data['status'] = 0; // default = pending
                // Save product
        DevProduct::create($data);

        return redirect()->route('dev.products')->with('success', 'Product added successfully!');
    }

    // Edit product
    public function edit($id)
    {
        $product = DevProduct::findOrFail($id);
        $categories = Category::all();
        return view('developer.edit_product', compact('product', 'categories'));
    }

    // Update product
    public function update(Request $request, $id)
    {
        $product = DevProduct::findOrFail($id);

        $data = $request->validate([
            'product_title'         => 'required|string|max:255',
            'product_category'      => 'nullable|string|max:255',
            'product_images.*'      => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'product_video'         => 'nullable|file|mimes:mp4,mov,avi,webm|max:51200',
            'ssl_secured'           => 'nullable',
            'award_winner'          => 'nullable',
            'price'                 => 'nullable|numeric',
            'discount'              => 'nullable|numeric',
            'product_description'   => 'nullable|string',
            'pricing_type'          => 'nullable|in:freemium,premium',
            'monthly_price'         => 'nullable|numeric',
            'yearly_price'          => 'nullable|numeric',
            'lifetime_price'        => 'nullable|numeric',
            'plan_details'          => 'nullable|string',
            'moneyback_guarantee'   => 'nullable|in:7,14,30',
            'platforms'             => 'nullable|array',
            'platforms.*'           => 'string|max:50',
            'team_size'             => 'nullable|string|max:50',
            'storage'               => 'nullable|string|max:50',
            'support'               => 'nullable|string|max:100',
            'free_trial'            => 'nullable|string|max:50',
            'setup_time'            => 'nullable|string|max:50',
            'api_access'            => 'nullable|string|max:50',
            'integration'           => 'nullable|string|max:50',
            'faq_question'          => 'nullable|array',
            'faq_answer'            => 'nullable|array',
            'compare'               => 'nullable|string|max:255',
            'feature_competitions'  => 'nullable|string|max:255',
            'product_link'          => 'nullable|url',
        ]);

        // Normalize badges (checkboxes)
        $data['ssl_secured'] = $request->has('ssl_secured') ? 1 : 0;
        $data['award_winner'] = $request->has('award_winner') ? 1 : 0;

        // Handle product images (if new uploaded replace stored paths)
        if ($request->hasFile('product_images')) {
            $images = [];
            foreach ($request->file('product_images') as $image) {
                $path = $image->store('products/images', 'public');
                $images[] = $path;
            }
            $data['product_images'] = json_encode($images);
        } else {
            // keep existing images if none uploaded
            $data['product_images'] = $product->product_images;
        }

        // Handle product video (replace if new uploaded)
        if ($request->hasFile('product_video')) {
            // optional: delete old video file if you want
            if (!empty($product->product_video) && Storage::disk('public')->exists($product->product_video)) {
                Storage::disk('public')->delete($product->product_video);
            }
            $videoPath = $request->file('product_video')->store('products/videos', 'public');
            $data['product_video'] = $videoPath;
        } else {
            $data['product_video'] = $product->product_video;
        }

        // Platforms -> JSON
        if (!empty($data['platforms'])) {
            $data['platforms'] = json_encode($data['platforms']);
        } else {
            $data['platforms'] = $product->platforms;
        }

        // FAQs -> pair
        $faqs = [];
        $questions = $request->input('faq_question', []);
        $answers = $request->input('faq_answer', []);
        $countFaqs = max(count($questions), count($answers));
        for ($i = 0; $i < $countFaqs; $i++) {
            $q = isset($questions[$i]) ? trim($questions[$i]) : null;
            $a = isset($answers[$i]) ? trim($answers[$i]) : null;
            if ($q || $a) {
                $faqs[] = [
                    'question' => $q,
                    'answer'   => $a,
                ];
            }
        }
        $data['faqs'] = !empty($faqs) ? json_encode($faqs) : $product->faqs;

        $product->update($data);

        return redirect()->route('dev.products')->with('success', 'Product updated successfully!');
    }

    // Delete product
    public function destroy($id)
    {
        $product = DevProduct::findOrFail($id);

        // optional: delete stored files
        if (!empty($product->product_images)) {
            $images = json_decode($product->product_images, true);
            if (is_array($images)) {
                foreach ($images as $img) {
                    if (Storage::disk('public')->exists($img)) {
                        Storage::disk('public')->delete($img);
                    }
                }
            }
        }

        if (!empty($product->product_video) && Storage::disk('public')->exists($product->product_video)) {
            Storage::disk('public')->delete($product->product_video);
        }

        $product->delete();

        return back()->with('success', 'Product deleted successfully!');
    }
}
