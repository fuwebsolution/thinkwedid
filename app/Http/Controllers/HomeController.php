<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\DevProduct;
use App\Models\Review;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::take(6)->get();
        return view('index', compact('categories'));
    }
    
  public function categories()
  {
        
        $categories = Category::all();
    
        foreach ($categories as $category) {
            $category->products = Product::where('product_category', $category->title)->get();
            // Load developer products via relationship
            $category->developerProducts = $category->devProducts()->get();
    
    
        }
    
        return view('category', compact('categories'));
}
// public function categories()
// {
//     $categories = Category::with(['products', 'devProducts'])->get();
//     return view('category', compact('categories'));
// }


public function categoryProducts($id)
{
    $category = Category::findOrFail($id);

    // Manually fetch products by matching category title
    $products = Product::where('product_category', $category->title)->get();

    // Attach products manually
    $category->setRelation('products', $products);

    return view('products', compact('category'));
}



    public function products()
    {
        return view('products');
    }
    // public function product()
    // {
    //     return view('product');
    // }
    public function product($id)
    {
        $product = Product::findOrFail($id);
        
    
        $relatedProducts = Product::where('product_category', $product->product_category)
                            ->where('id', '!=', $id)
                            ->take(4)
                            ->get();
    
        return view('product', compact('product', 'relatedProducts'));
    }

    public function features()
    {
        return view('features');
    }
    public function pricing()
    {
        return view('pricing');
    }

    public function testimonial()
    {
        $reviews = Review::with('user') // Load user relationship
                         ->latest()
                         ->take(6) // Get latest 6 reviews
                         ->get();
    
        return view('testimonials', compact('reviews'));
    }
    public function faq()
    {
        return view('faq');
    }
    public function termsOfService()
    {
        return view('termsOfService');
    }
    public function privacyPolicy()
    {
        return view('privacyPolicy');
    }
    public function cookiePolicy()
    {
        return view('cookiePolicy');
    }
    public function gdprCompliance()
    {
        return view('gdprCompliance');
    }
    public function security()
    {
        return view('security');
    }
public function embedGrid($id)
{
    $category = Category::findOrFail($id);

    // Normal products
    $products = Product::where('product_category', $category->title)->get();
    $category->setRelation('products', $products);

    // Developer products
    $developerProducts = Product::where('product_category', $category->title)
                                ->get();
    $category->setRelation('developerProducts', $developerProducts);

    // iframe ke andar embed view render hoga
    return view('categories.embed', compact('category'));
}

}
