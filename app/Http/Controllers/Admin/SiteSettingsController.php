<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteSettingsController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = Setting::first() ?? new Setting();

        $request->validate([
            'site_name'        => 'required|string|max:255',
            'logo'             => 'nullable|file|image|mimes:jpg,jpeg,png,gif,svg|max:2048',
            'favicon'          => 'nullable|file|image|mimes:png,ico|max:1024',
            'payment_on'       => 'sometimes',
            'footer_text'      => 'nullable|string|max:255',
            'contact_email'    => 'nullable|email|max:100',
            'contact_phone'    => 'nullable|string|max:50',
            'contact_location' => 'nullable|string|max:255',
        ]);

        // Logo upload
        if ($request->hasFile('logo')) {
            if ($setting->logo) {
                Storage::disk('public')->delete($setting->logo);
            }
            $setting->logo = $request->file('logo')->store('settings', 'public');
        }

        // Favicon upload
        if ($request->hasFile('favicon')) {
            if ($setting->favicon) {
                Storage::disk('public')->delete($setting->favicon);
            }
            $setting->favicon = $request->file('favicon')->store('settings', 'public');
        }

        // Update fields
        $setting->site_name        = $request->site_name;
        $setting->payment_active   = $request->has('payment_on');
        $setting->footer_text      = $request->footer_text;
        $setting->contact_email    = $request->contact_email;
        $setting->contact_phone    = $request->contact_phone;
        $setting->contact_location = $request->contact_location;

        $setting->save();

        return redirect()->back()->with('success', 'Settings updated successfully ✅');
    }
}