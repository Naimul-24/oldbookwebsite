<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
     public function index()
    {
        $setting = Setting::first();
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'nullable|string|max:255',
            'favicon'   => 'nullable|image|mimes:ico,png,jpg,jpeg|max:1024',
            'logo'      => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'payment_active'=> 'nullable|boolean',
            'footer_text' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'contact_location' => 'nullable|string|max:255',
        ]);

        $setting = Setting::first();

        if (!$setting) {
            $setting = new Setting();
        }

        $setting->site_name = $request->site_name;
        $setting->payment_on = $request->has('payment_on') ? true : false;
        $setting->footer_text = $request->footer_text;
        $setting->contact_email = $request->contact_email;
        $setting->contact_phone = $request->contact_phone;
        $setting->contact_location = $request->contact_location;

        // Favicon
        if ($request->hasFile('favicon')) {
            if ($setting->favicon) {
                Storage::disk('public')->delete($setting->favicon);
            }
            $setting->favicon = $request->file('favicon')->store('settings','public');
        }

        // Logo
        if ($request->hasFile('logo')) {
            if ($setting->logo) {
                Storage::disk('public')->delete($setting->logo);
            }
            $setting->logo = $request->file('logo')->store('settings','public');
        }

        $setting->save();

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }
}
