<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DeveloperRegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.developer_register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:users',
            'phone'            => 'required|string|max:20',
            'password'         => 'required|confirmed|min:6',
            'profile_image'    => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'portfolio_link'   => 'required|url',
            'skills'           => 'required|string',
            'experience'       => 'required|in:beginner,intermediate,expert',
            'network_type'     => 'required|in:individual,agency,team',
            'github_link'      => 'nullable|url',
            'payment_method'   => 'required|string',
            'payment_details'  => 'required|string',
            'about'            => 'nullable|string',
        ]);

        // Store profile image
        $profileImagePath = $request->file('profile_image')->store('profile_images', 'public');

        // Create user
        $user = User::create([
            'name'             => $request->name,
            'email'            => $request->email,
            'phone'            => $request->phone,
            'password'         => Hash::make($request->password),
            'role'             => 'developer',
            'profile_image'    => $profileImagePath,
            'portfolio_link'   => $request->portfolio_link,
            'skills'           => $request->skills,
            'experience'       => $request->experience,
            'network_type'     => $request->network_type,
            'github_link'      => $request->github_link,
            'payment_method'   => $request->payment_method,
            'payment_details'  => $request->payment_details,
            'about'            => $request->about,
        ]);

        auth()->login($user);

        return redirect()->route('dashboard')->with('success', 'Developer account created successfully.');
    }
}
