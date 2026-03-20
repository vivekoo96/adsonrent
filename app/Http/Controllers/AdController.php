<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\Listing;
use App\Models\User;
use App\Notifications\AdSubmittedNotification;
use App\Services\Payment\MockGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Payment;

class AdController extends Controller
{
    protected $gateway;

    public function __construct()
    {
        $this->gateway = new MockGateway();
    }

    public function index()
    {
        $ads = Auth::user()->ads()->latest()->get();
        return view('ads.index', compact('ads'));
    }

    public function create()
    {
        // For featured listings, user needs to have active listings
        $listings = Auth::user()->listings()->where('status', 'active')->get();
        return view('ads.create', compact('listings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ad_type' => 'required|in:featured_listing,banner,homepage_promoted,category_promoted',
            'title' => 'required|string|max:100',
            'duration_days' => 'required|integer|in:7,30,90',
            // Featured Listing specifics
            'listing_id' => 'required_if:ad_type,featured_listing|nullable|exists:listings,id',
            // Banner specifics
            'image' => 'required_if:ad_type,banner,homepage_promoted|nullable|image|max:2048',
            'target_url' => 'required_if:ad_type,banner,homepage_promoted|nullable|url',
        ]);

        // Calculate Price (Hardcoded logic for now)
        $prices = [
            'featured_listing' => [7 => 10, 30 => 35, 90 => 90],
            'banner' => [7 => 20, 30 => 70, 90 => 150],
            'homepage_promoted' => [7 => 50, 30 => 180, 90 => 400],
            'category_promoted' => [7 => 15, 30 => 50, 90 => 120],
        ];

        $price = $prices[$request->ad_type][$request->duration_days] ?? 0;

        // Handle Image Upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('ads', 'public');
        }

        // Create Pending Ad
        $ad = Ad::create([
            'user_id' => Auth::id(),
            'listing_id' => $request->listing_id,
            'ad_type' => $request->ad_type,
            'title' => $request->title,
            'image' => $imagePath,
            'target_url' => $request->target_url ?? route('public.listing.show', Listing::find($request->listing_id)->slug ?? '#'),
            'status' => 'pending', // Waiting for payment
            'starts_at' => now(),
            'expires_at' => now()->addDays((int)$request->duration_days),
        ]);

        // --- PAYMENT FLOW (Simplified: Payment -> Activate) ---
        // In a real app, we'd redirect to payment page like Subscription
        // Here we'll simulate the payment process immediately for "Mock Payment"
        
        $transactionId = 'ad_txn_' . time() . '_' . rand(1000, 9999);
        
        $payment = Payment::create([
            'user_id' => Auth::id(),
            'ad_id' => $ad->id,
            'payment_type' => 'ad',
            'amount' => $price,
            'currency' => 'USD',
            'gateway' => 'mock',
            'transaction_id' => $transactionId,
            'status' => 'completed', // Auto-complete for now
            'paid_at' => now(),
        ]);

        // Notify Admin
        // Optimization: Find first admin user
        $admin = User::where('is_admin', true)->first();
        if ($admin) {
            $admin->notify(new AdSubmittedNotification($ad));
        }

        return redirect()->route('ads.index')->with('success', "Ad request submitted! Payment of \${$price} received. Waiting for admin approval.");
    }

    public function destroy(Ad $ad)
    {
        if ($ad->user_id !== Auth::id()) {
            abort(403);
        }
        
        $ad->delete();
        return back()->with('success', 'Ad deleted successfully.');
    }
}
