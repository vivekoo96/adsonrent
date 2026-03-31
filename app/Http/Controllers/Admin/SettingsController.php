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
        $request->validate([
            'settings'   => 'array',
            'settings.*' => 'nullable|string|max:5000',
        ]);

        $submitted = $request->input('settings', []);

        // All boolean keys — merge in '0' for any that were not submitted (unchecked)
        $booleanKeys = ['enable_ads', 'enable_subscription', 'enable_reviews'];
        foreach ($booleanKeys as $bk) {
            if (!array_key_exists($bk, $submitted)) {
                $submitted[$bk] = '0';
            }
        }

        foreach ($submitted as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value ?? '']
            );
        }

        return back()->with('success', 'Settings saved successfully.');
    }
}
