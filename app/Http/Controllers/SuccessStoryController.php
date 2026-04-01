<?php

namespace App\Http\Controllers;

use App\Models\SuccessStory;
use Illuminate\Http\Request;

class SuccessStoryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'email'   => 'required|email|max:255',
            'story'   => 'required|string',
            'results' => 'nullable|string|max:255',
        ]);

        SuccessStory::create($request->all());

        return back()->with('success', 'Thank you! Your story has been submitted.');
    }
}
