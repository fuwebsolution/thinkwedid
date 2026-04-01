<?php

namespace App\Http\Controllers;

use App\Models\AppCatalog;
use Illuminate\Http\Request;

class AppCatalogController extends Controller
{
    public function index() {
        $apps = AppCatalog::all();
        return view('developer.manage_apps', compact('apps'));
    }

    public function create() {
        return view('developer.app_catalog_add');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'pricing_tier' => 'required|string',
            'logo' => 'nullable|image',
            'screenshots.*' => 'nullable|image'
        ]);

        // Handle file uploads
        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        if ($request->hasFile('screenshots')) {
            $screenshots = [];
            foreach ($request->file('screenshots') as $screenshot) {
                $screenshots[] = $screenshot->store('screenshots', 'public');
            }
            $validated['screenshots'] = json_encode($screenshots);
        }

        AppCatalog::create($validated);

        return redirect()->route('apps.index')->with('success', 'App added successfully!');
    }

    public function edit(AppCatalog $app) {
        return view('developer.app_catalog_edit', compact('app'));
    }

    public function update(Request $request, AppCatalog $app) {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'category' => 'required|string',
            'pricing_tier' => 'required|string',
            'logo' => 'nullable|image',
            'screenshots.*' => 'nullable|image'
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        if ($request->hasFile('screenshots')) {
            $screenshots = [];
            foreach ($request->file('screenshots') as $screenshot) {
                $screenshots[] = $screenshot->store('screenshots', 'public');
            }
            $validated['screenshots'] = json_encode($screenshots);
        }

        $app->update($validated);

        return redirect()->route('apps.index')->with('success', 'App updated successfully!');
    }

    public function destroy(AppCatalog $app) {
        $app->delete();
        return redirect()->route('apps.index')->with('success', 'App deleted!');
    }
}

