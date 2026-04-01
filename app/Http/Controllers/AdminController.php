<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\UserSubscription;
use App\Models\User;
use App\Models\Developer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\DevProduct;


class AdminController extends Controller
{
    public function index(){
        return view('home');
    }
    public function dashboard()
    {
        $totalUsers = User::count();
        $activeUsers = User::where('status', 'active')->count();
    
        $monthlyRegistrations = User::selectRaw('MONTHNAME(created_at) as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderByRaw('MIN(created_at)')
            ->pluck('count', 'month');
    
        $months = collect();
        $data = collect();
    
        for ($i = 8; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i)->format('F');
            $months->push(substr($month, 0, 3));
            $data->push($monthlyRegistrations[$month] ?? 0);
        }
    
        // Get latest 7 registered users
        $newUsers = User::latest()->take(6)->get();
    
        return view('admin.index', [
            'totalUsers' => $totalUsers,
            'activeUsers' => $activeUsers,
            'months' => $months,
            'chartData' => $data,
            'newUsers' => $newUsers,
        ]);
    }
    public function userProfile(){
        $user = Auth::user();
        return view('admin.user-profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone'    => 'nullable|string',
            'password' => 'nullable|min:6',
            'country'  => 'nullable|string',
            'state'    => 'nullable|string',
            'city'     => 'nullable|string',
            'zip'      => 'nullable|string',
            'address'  => 'nullable|string',
        ]);

        $user->update([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
            'country'  => $request->country,
            'state'    => $request->state,
            'city'     => $request->city,
            'zip'      => $request->zip,
            'address'  => $request->address,
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);
    
        $user = Auth::user();
    
        // Define destination path
        $destinationPath = public_path('assets/admin/images/');
    
        // Generate unique file name
        $file = $request->file('avatar');
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
    
        // Delete old avatar if exists
        if ($user->avatar && file_exists(public_path($user->avatar))) {
            unlink(public_path($user->avatar));
        }
    
        // Move new image to the directory
        $file->move($destinationPath, $filename);
    
        // Save relative path to DB
        $user->avatar = 'assets/admin/images/' . $filename;
        $user->save();
    
        return back()->with('success', 'Profile picture updated!');
    }

    public function addUser(){
        return view('admin.add-user');
    }
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        // Handle file upload
        $imageName = null;
        if ($request->hasFile('profile_image')) {
            $imageName = time() . '.' . $request->profile_image->extension();
            $request->profile_image->move(public_path('uploads/users'), $imageName);
        }
    
        // Create new user
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'avatar' => $imageName,
            'password' => Hash::make($request->password),
            'role_id' => 1, // Default user role, change if needed
        ]);
    
        return redirect()->back()->with('success', 'User created successfully.');
    }
    public function manageUser()
    {
        $users = User::where('role_id', 1)->get();
        return view('admin.manage-user', compact('users'));
    }
    public function updateUser(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'nullable',
            'avatar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);
    
        $user = User::findOrFail($id);
    
        if ($request->hasFile('avatar')) {
            // Delete old image
            if ($user->avatar && File::exists(public_path('uploads/users/' . $user->avatar))) {
                File::delete(public_path('uploads/users/' . $user->avatar));
            }
    
            $imageName = time() . '.' . $request->avatar->extension();
            $request->avatar->move(public_path('uploads/users'), $imageName);
            $user->avatar = $imageName;
        }
    
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'avatar' => $user->avatar
        ]);
    
        return redirect()->back()->with('success', 'User updated successfully!');
    }
    
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
    
        // Delete image
        if ($user->avatar && File::exists(public_path('uploads/users/' . $user->avatar))) {
            File::delete(public_path('uploads/users/' . $user->avatar));
        }
    
        $user->delete();
    
        return redirect()->back()->with('success', 'User deleted successfully!');
    }
    public function addDeveloper(){
        return view('admin.add-developer');
    }
    
    public function manageDeveloper() {
        $developers = Developer::latest()->get();
        return view('admin.manage-developer', compact('developers'));
    }
    
    public function storeDeveloper(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required',
            'password' => 'required|min:6',
            'profile_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'portfolio_link' => 'required|url',
            'skills' => 'required',
            'experience' => 'required',
            'network_type' => 'required',
            'payment_method' => 'required',
            'payment_details' => 'required',
            'github_link' => 'nullable|url',
            'about' => 'nullable|string'
        ]);
    
        // Upload avatar
        $imageName = null;
        if ($request->hasFile('profile_image')) {
            $imageName = time() . '.' . $request->profile_image->extension();
            $request->profile_image->move(public_path('uploads/users'), $imageName);
        }
    
        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'avatar' => $imageName,
            'password' => Hash::make($request->password),
            'role_id' => 3, // Example: 3 = Developer
            'phone' => $request->phone
        ]);
    
        // Create developer profile
        Developer::create([
            'user_id' => $user->id,
            'portfolio_link' => $request->portfolio_link,
            'skills' => $request->skills,
            'experience' => $request->experience,
            'network_type' => $request->network_type,
            'github_link' => $request->github_link,
            'payment_method' => $request->payment_method,
            'payment_details' => $request->payment_details,
            'about' => $request->about
        ]);
    
        return redirect()->back()->with('success', 'Developer created successfully.');
    }
    public function manageProduct() {
        $products = Product::latest()->get();
        return view('admin.manage-products', compact('products'));
    }
    
    public function updateProduct(Request $request, $id) {
        $product = Product::findOrFail($id);
    
        $data = $request->only([
            'product_title', 'product_link', 'product_description', 'subscription_type',
            'monthly_price', 'yearly_price', 'product_video', 'product_category'
        ]);
    
        // Optional image update
        if ($request->hasFile('product_images')) {
            $imageNames = [];
            foreach ($request->file('product_images') as $image) {
                $name = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('uploads/products'), $name);
                $imageNames[] = $name;
            }
            $data['product_images'] = json_encode($imageNames);
        }
    
        $product->update($data);
        return redirect()->route('manageProduct')->with('success', 'Product updated!');
    }
    
    public function deleteProduct($id) {
        $product = Product::findOrFail($id);
        $product->delete();
        return back()->with('success', 'Product deleted successfully.');
    }
    public function updateDeveloper(Request $request, $id)
    {
        $developer = Developer::findOrFail($id);
        $user = $developer->user;
    
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'nullable',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'portfolio_link' => 'nullable|url',
            'skills' => 'nullable|string',
            'experience' => 'nullable|string',
            'network_type' => 'nullable|string',
            'github_link' => 'nullable|url',
            'payment_method' => 'nullable|string',
            'payment_details' => 'nullable|string',
            'about' => 'nullable|string',
        ]);
    
        // Handle Avatar Upload
        if ($request->hasFile('avatar')) {
            if ($user->avatar && File::exists(public_path('uploads/users/' . $user->avatar))) {
                File::delete(public_path('uploads/users/' . $user->avatar));
            }
    
            $filename = time() . '.' . $request->avatar->extension();
            $request->avatar->move(public_path('uploads/users'), $filename);
            $user->avatar = $filename;
        }
    
        // Update User table
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->save();
    
        // Update Developer table
        $developer->update([
            'portfolio_link' => $request->portfolio_link,
            'skills' => $request->skills,
            'experience' => $request->experience,
            'network_type' => $request->network_type,
            'github_link' => $request->github_link,
            'payment_method' => $request->payment_method,
            'payment_details' => $request->payment_details,
            'about' => $request->about,
        ]);
    
        return redirect()->back()->with('success', 'Developer updated successfully.');
    }
    
    public function deleteDeveloper($id)
    {
        $developer = Developer::findOrFail($id);
        $user = $developer->user;
    
        // Delete avatar if exists
        if ($user->avatar && File::exists(public_path('uploads/users/' . $user->avatar))) {
            File::delete(public_path('uploads/users/' . $user->avatar));
        }
    
        // Delete developer and user
        $developer->delete();
        $user->delete();
    
        return redirect()->back()->with('success', 'Developer deleted successfully.');
    }

    public function addProduct(){
        $categories = Category::all();
        return view('admin.add-product', compact('categories'));
    }
   public function storeProduct(Request $request)
    {
    // Merge checkbox fields to ensure boolean values are submitted
    $request->merge([
        'ssl_secured' => $request->has('ssl_secured'),
        'award_winner' => $request->has('award_winner'),
    ]);

    // Validate request
    $validated = $request->validate([
        'product_title'        => 'required|string|max:255',
        'product_link'         => 'nullable|url',
        'product_description'  => 'required|string',
        'pricing_type'         => 'required|in:freemium,premium',

        'monthly_price'        => 'nullable|numeric',
        'yearly_price'         => 'nullable|numeric',
        'lifetime_price'       => 'nullable|numeric',

        'product_video'        => 'nullable|file|mimes:mp4,mov,avi,wmv|max:51200', // 50MB
        'product_images.*'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

        'product_category'     => 'required|string',
        'plan_details'         => 'nullable|string',
        'moneyback_guarantee'  => 'nullable|string',
        'platforms'            => 'nullable|array',
        'platforms.*'          => 'string',
        'team_size'            => 'nullable|string',
        'storage'              => 'nullable|string',
        'support'              => 'nullable|string',
        'free_trial'           => 'nullable|string',
        'setup_time'           => 'nullable|string',
        'api_access'           => 'nullable|string',
        'integration'          => 'nullable|string',
        'ssl_secured'          => 'nullable|boolean',
        'award_winner'         => 'nullable|boolean',
        'price'                => 'nullable|numeric',
        'discount'             => 'nullable|numeric',
        'compare'              => 'nullable|string',
        'feature_competitions' => 'nullable|string',
        'faqs'                 => 'nullable|array',
        'faqs.*.question'      => 'nullable|string',
        'faqs.*.answer'        => 'nullable|string',
    ]);

    // Handle product images
    $imagePaths = [];
    if ($request->hasFile('product_images')) {
        foreach ($request->file('product_images') as $image) {
            if ($image->isValid()) {
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $destinationPath = public_path('assets/images/admin/product');
                $image->move($destinationPath, $filename);
                $imagePaths[] = 'assets/images/admin/product/' . $filename;
            }
        }
    }

    // Handle video upload
    $videoPath = null;
    if ($request->hasFile('product_video') && $request->file('product_video')->isValid()) {
        $video = $request->file('product_video');
        $filename = time() . '_' . uniqid() . '.' . $video->getClientOriginalExtension();
        $destinationPath = public_path('assets/videos/admin/product');
        $video->move($destinationPath, $filename);
        $videoPath = 'assets/videos/admin/product/' . $filename;
    }

    // Create product
    $product = Product::create([
        'product_title'         => $validated['product_title'],
        'product_link'          => $validated['product_link'] ?? null,
        'product_description'   => $validated['product_description'],
        'pricing_type'          => $validated['pricing_type'],

        'monthly_price'         => $validated['pricing_type'] === 'premium' ? ($validated['monthly_price'] ?? null) : null,
        'yearly_price'          => $validated['pricing_type'] === 'premium' ? ($validated['yearly_price'] ?? null) : null,
        'lifetime_price'        => $validated['pricing_type'] === 'premium' ? ($validated['lifetime_price'] ?? null) : null,

        'product_video'         => $videoPath,
        'product_images'        => $imagePaths,
        'product_category'      => $validated['product_category'],
        'plan_details'          => $validated['plan_details'] ?? null,
        'moneyback_guarantee'   => $validated['moneyback_guarantee'] ?? null,
        'platforms'             => $validated['platforms'] ?? [],
        'team_size'             => $validated['team_size'] ?? null,
        'storage'               => $validated['storage'] ?? null,
        'support'               => $validated['support'] ?? null,
        'free_trial'            => $validated['free_trial'] ?? null,
        'setup_time'            => $validated['setup_time'] ?? null,
        'api_access'            => $validated['api_access'] ?? null,
        'integration'           => $validated['integration'] ?? null,
        'ssl_secured'           => $validated['ssl_secured'] ?? false,
        'award_winner'          => $validated['award_winner'] ?? false,
        'price'                 => $validated['price'] ?? null,
        'discount'              => $validated['discount'] ?? null,
        'compare'               => $validated['compare'] ?? null,
        'feature_competitions'  => $validated['feature_competitions'] ?? null,
        'faqs'                  => json_encode($validated['faqs'] ?? []),
    ]);

    return redirect()->back()->with('success', 'Product submitted successfully.');
}



    public function manageRequests()
    {
        $products = DevProduct::with('developer')->latest()->get();
        return view('admin.product-request', compact('products'));
    }
    
    public function approve($id)
    {
        $product = DevProduct::findOrFail($id);
        $product->status = 1; // approved
        $product->save();
    
        return back()->with('success', 'Product approved successfully!');
    }



    // public function manageProduct() {
    //     $products = Product::latest()->get(); // or use pagination
    //     return view('admin.manage-products', compact('products'));
    // }

    public function addCategory(){
        return view('admin.add-category');
    }
    public function storeCategory(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('assets/images/admin'), $imageName);
        }

        Category::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imageName,
        ]);

        return redirect()->back()->with('success', 'Category created successfully!');
    }
    public function manageCategory(){
        $categories = Category::latest()->get();
        return view('admin.manage-categories', compact('categories'));
    }
    
    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);
    
        $request->validate([
            'type' => 'required|string',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    
        $data = $request->only(['type', 'title', 'description']);
    
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($category->image && file_exists(public_path('assets/images/admin/' . $category->image))) {
                unlink(public_path('assets/images/admin/' . $category->image));
            }
    
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('assets/images/admin'), $imageName);
    
            $data['image'] = $imageName;
        }
    
        $category->update($data);
    
        return redirect()->back()->with('success', 'Category updated successfully!');
    }
    
    
    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);
    
        // Delete associated image
        if ($category->image && file_exists(public_path('assets/images/admin/' . $category->image))) {
            unlink(public_path('assets/images/admin/' . $category->image));
        }
    
        $category->delete();
    
        return redirect()->back()->with('success', 'Category deleted successfully!');
    }


    public function addSubscription(){
        return view('admin.add-subscription');
    }
    public function storeSubscription(Request $request)
    {
        $validated = $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|email|unique:user_subscriptions,email',
            'phone'             => 'required|string|max:20',
            'password'          => 'required|string|min:6',
            'profile_image'     => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'subscription_plan' => 'required|in:free,monthly,yearly',
            'payment_method'    => 'required|string',
            'payment_details'   => 'required|string',
        ]);
    
        $imagePath = null;
        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('assets/images/admin/subscriptions');
    
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
    
            $image->move($destinationPath, $filename);
            $imagePath = 'assets/images/admin/subscriptions/' . $filename;
        }
    
        // Save subscription
        UserSubscription::create([
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'phone'             => $validated['phone'],
            'password'          => Hash::make($validated['password']),
            'profile_image'     => $imagePath,
            'subscription_plan' => $validated['subscription_plan'],
            'payment_method'    => $validated['payment_method'],
            'payment_details'   => $validated['payment_details'],
        ]);
    
        return redirect()->back()->with('success', 'User subscription created successfully.');
    }
    public function manageSubscription(){
        return view('admin.manageSubscription');
    }
    public function addFeature(){
        return view('admin.add-feature');
    }
    public function manageFeature(){
        return view('admin.manageFeature');
    }
    public function addPricing(){
        return view('admin.add-pricing');
    }
    public function managePricing(){
        return view('admin.managePricing');
    }
    public function addTestimonial(){
        return view('admin.add-testimonial');
    }
    public function manageTestimonial(){
        return view('admin.manageTestimonial');
    }
    public function addFaq(){
        return view('admin.add-faq');
    }
    public function manageFaq(){
        return view('admin.manageFaq');
    }
    public function generalSetting(){
        return view('admin.generalSetting');
    }
    public function paymentMethod(){
        return view('admin.paymentMethod');
    }
    public function contactDetail(){
        return view('admin.contactDetail');
    }
}
