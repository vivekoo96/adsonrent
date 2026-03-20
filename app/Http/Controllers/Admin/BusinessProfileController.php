<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusinessProfile;
use Illuminate\Http\Request;

class BusinessProfileController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('q');
        $status = $request->input('status');

        $profiles = BusinessProfile::with('user', 'categories')
            ->when($search, function($q) use ($search) {
                return $q->where('business_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('user', function($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->when($status, function($q) use ($status) {
                return $q->where('status', $status);
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.business-profiles.index', compact('profiles', 'search', 'status'));
    }

    public function show(BusinessProfile $businessProfile)
    {
        $businessProfile->load('user', 'categories', 'listings');
        return view('admin.business-profiles.show', compact('businessProfile'));
    }

    public function suspend(BusinessProfile $businessProfile)
    {
        $businessProfile->update(['status' => 'suspended']);

        return back()->with('success', 'Business profile suspended successfully');
    }

    public function activate(BusinessProfile $businessProfile)
    {
        $businessProfile->update(['status' => 'active']);

        return back()->with('success', 'Business profile activated successfully');
    }

    public function verify(BusinessProfile $businessProfile)
    {
        $businessProfile->update(['is_verified' => true]);
        return back()->with('success', 'Business verified — badge is now showing.');
    }

    public function unverify(BusinessProfile $businessProfile)
    {
        $businessProfile->update(['is_verified' => false]);
        return back()->with('success', 'Verified badge removed.');
    }

    public function destroy(BusinessProfile $businessProfile)
    {
        $businessProfile->delete();
        return back()->with('success', 'Business profile deleted successfully');
    }
}
