<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except('_token');
        
        // Handle file uploads
        if ($request->hasFile('site_logo')) {
            $path = $request->file('site_logo')->store('branding', 'public');
            Setting::updateOrCreate(['key' => 'site_logo'], ['value' => $path]);
        }
        
        if ($request->hasFile('about_image')) {
            $path = $request->file('about_image')->store('branding', 'public');
            Setting::updateOrCreate(['key' => 'about_image'], ['value' => $path]);
        }

        foreach ($data as $key => $value) {
            if ($key !== 'site_logo' && $key !== 'about_image') { // Handled separately
                Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            }
        }

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }
}
