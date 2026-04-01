<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DeveloperController extends Controller
{
    public function index(){
        return view('home');
    }
    public function dashboard(){
        return view('developer.index');
    }
    public function showSubscriptions()
{
    $subscriptions = DB::table('user_subscriptions')->get(); // or use a model if exists

    return view('developer.customer_list', compact('subscriptions'));
}
public function userProfile(){
        $user = Auth::user();
        return view('developer.user-profile', compact('user'));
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
