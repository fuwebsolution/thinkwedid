<?php

namespace App\Http\Controllers;

use App\Models\MediaAndPricing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaAndPricingController extends Controller
{
    public function create()
    {
        return view('developer.media_and_pricing_add');
    }

    public function store(Request $request)
    {
        $data = new MediaAndPricing();

        // App logo
        if ($request->hasFile('appLogo')) {
            $logo = $request->file('appLogo')->store('logos', 'public');
            $data->app_logo = $logo;
        }

        // Screenshots
        $screenshots = [];
        if ($request->hasFile('screenshots')) {
            foreach ($request->file('screenshots') as $screenshot) {
                $screenshots[] = $screenshot->store('screenshots', 'public');
            }
            $data->screenshots = json_encode($screenshots);
        }

        $data->video_url = $request->videoUrl;
        $data->starter_price = $request->starterPrice;
        $data->pro_price = $request->proPrice;
        $data->enterprise_price = $request->enterprisePrice;

        $data->save();

        return redirect()->route('media.index')->with('success', 'Saved successfully');
    }

    public function index()
    {
        $all = MediaAndPricing::all();
        return view('developer.media_and_pricing_manage', compact('all'));
    }

    public function edit($id)
    {
        $data = MediaAndPricing::findOrFail($id);
        return view('developer.media_and_pricing_edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = MediaAndPricing::findOrFail($id);

        if ($request->hasFile('appLogo')) {
            $logo = $request->file('appLogo')->store('logos', 'public');
            $data->app_logo = $logo;
        }

        if ($request->hasFile('screenshots')) {
            $screenshots = [];
            foreach ($request->file('screenshots') as $screenshot) {
                $screenshots[] = $screenshot->store('screenshots', 'public');
            }
            $data->screenshots = json_encode($screenshots);
        }

        $data->video_url = $request->videoUrl;
        $data->starter_price = $request->starterPrice;
        $data->pro_price = $request->proPrice;
        $data->enterprise_price = $request->enterprisePrice;

        $data->save();

        return redirect()->route('media.index')->with('success', 'Updated successfully');
    }

    public function destroy($id)
    {
        $data = MediaAndPricing::findOrFail($id);
        $data->delete();

        return redirect()->route('media.index')->with('success', 'Deleted successfully');
    }
}

