<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Subscription;
use App\Models\Product;

class UserController extends Controller
{
    public function index(){
        return view('home');
    }
    public function dashboard(){
        return view('user.index');
    }
    public function integration(){
        return view('user.integration');
    }
    public function pricingTable(){
        return view('user.pricing-table');
    }
    public function productDiscovery(){
        $recommended = Product::inRandomOrder()->take(6)->get();

        // Example: trending / new arrivals - fetch latest products
        $trending = Product::latest()->take(6)->get();

        return view('user.product-discovery', compact('recommended', 'trending'));
    }
   
    public function subscriptions()
    {
        $subscriptions = Subscription::where('user_id', Auth::id())
            ->orderBy('date_subscribed', 'desc')
            ->get();

        return view('user.subscriptions', compact('subscriptions'));
    }
    public function userProfile(){
        $user = Auth::user();
        return view('user.user-profile', compact('user'));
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
}
