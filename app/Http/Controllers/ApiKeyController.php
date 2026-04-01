<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\ApiKey;
use Illuminate\Support\Str;

class ApiKeyController extends Controller
{
    public function index()
    {
        $apiKeys = ApiKey::all();
        return view('developer.api_keys', compact('apiKeys'));
    }
    public function create(){
         $apiKeys = ApiKey::all();
        return view('developer.api_keys', compact('apiKeys'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'key_name' => 'required|string',
            'permissions' => 'required|in:read,write,admin'
        ]);

        ApiKey::create([
            'key_name' => $request->key_name,
            'permissions' => $request->permissions,
            'api_key' => strtoupper(Str::uuid()),
        ]);

        return redirect()->back()->with('success', 'API key generated successfully.');
    }

    public function destroy($id)
    {
        $apiKey = ApiKey::findOrFail($id);
        $apiKey->delete();

        return redirect()->back()->with('success', 'API key deleted successfully.');
    }
}
