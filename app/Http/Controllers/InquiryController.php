<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\BusinessProfile;
use App\Models\Listing;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'business_profile_id' => 'required|exists:business_profiles,id',
            'listing_id' => 'nullable|exists:listings,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10|max:2000',
        ]);

        $business = BusinessProfile::findOrFail($request->business_profile_id);

        // Check if business is approved
        if ($business->status !== 'approved') {
            return back()->with('error', 'Cannot send inquiry to this business.');
        }

        // Rate limiting - max 5 inquiries per hour per IP
        $recentInquiries = Inquiry::where('ip_address', $request->ip())
            ->where('created_at', '>', now()->subHour())
            ->count();

        if ($recentInquiries >= 5) {
            return back()->with('error', 'Too many inquiries. Please try again later.');
        }

        $inquiry = Inquiry::create([
            'business_profile_id' => $business->id,
            'listing_id' => $request->listing_id,
            'user_id' => auth()->id(),
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
            'ip_address' => $request->ip(),
            'status' => 'new',
        ]);

        // TODO: Send notification to business owner

        return back()->with('success', 'Your inquiry has been sent! The business will respond shortly.');
    }
}
