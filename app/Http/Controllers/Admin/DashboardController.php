<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Listing;
use App\Models\Ad;
use App\Models\Payment;
use App\Models\Report;
use App\Models\Review;
use App\Models\BusinessProfile;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'        => User::count(),
            'new_users_today'    => User::whereDate('created_at', today())->count(),
            'active_listings'    => Listing::where('status', 'active')->count(),
            'pending_listings'   => Listing::where('status', 'pending')->count(),
            'active_ads'         => Ad::active()->count(),
            'pending_ads'        => Ad::where('status', 'pending')->count(),
            'total_revenue'      => Payment::where('status', 'completed')->sum('amount'),
            'pending_reports'    => Report::where('status', 'pending')->count(),
            'pending_reviews'    => Review::where('is_approved', false)->count(),
            'total_businesses'   => BusinessProfile::where('status', 'active')->count(),
            'pending_businesses' => BusinessProfile::where('status', 'pending')->count(),
        ];

        $recent_users       = User::latest()->take(5)->get();
        $recent_transaction = Payment::with('user')->latest()->where('status', 'completed')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_users', 'recent_transaction'));
    }
}
