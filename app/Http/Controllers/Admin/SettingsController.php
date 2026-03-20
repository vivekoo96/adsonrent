<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::all()->keyBy('key');
        
        $groupedSettings = [
            'general' => ['site_name', 'site_email', 'site_phone', 'site_address', 'site_description'],
            'payment' => ['stripe_key', 'stripe_secret', 'razorpay_key', 'razorpay_secret'],
            'security' => ['max_otp_attempts', 'otp_expiry_minutes', 'password_min_length'],
            'features' => ['enable_ads', 'enable_subscription', 'enable_reviews'],
        ];

        return view('admin.settings.index', compact('settings', 'groupedSettings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'settings' => 'required|array',
            'settings.*' => 'string|max:5000',
        ]);

        foreach ($validated['settings'] as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'Settings updated successfully');
    }
}
