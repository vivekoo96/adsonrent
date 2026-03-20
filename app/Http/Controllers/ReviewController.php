<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\BusinessProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'business_profile_id' => 'required|exists:business_profiles,id',
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'comment' => 'required|string|min:20|max:1000',
        ]);

        $business = BusinessProfile::findOrFail($request->business_profile_id);

        // Check if business is approved
        if ($business->status !== 'approved') {
            return back()->with('error', 'Cannot review this business.');
        }

        // Check if user already reviewed this business
        $existingReview = Review::where('user_id', Auth::id())
            ->where('business_profile_id', $business->id)
            ->first();

        if ($existingReview) {
            return back()->with('error', 'You have already reviewed this business.');
        }

        $review = Review::create([
            'business_profile_id' => $business->id,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'title' => $request->title,
            'comment' => $request->comment,
            'is_approved' => true, // Auto-approve for now, can be changed to require moderation
            'is_verified_purchase' => false, // Can be set based on actual purchase history
        ]);

        return back()->with('success', 'Thank you for your review!');
    }

    public function update(Request $request, Review $review)
    {
        // Check ownership
        if ($review->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'comment' => 'required|string|min:20|max:1000',
        ]);

        $review->update([
            'rating' => $request->rating,
            'title' => $request->title,
            'comment' => $request->comment,
            'is_approved' => true, // Re-approve after edit
        ]);

        return back()->with('success', 'Review updated successfully!');
    }

    public function destroy(Review $review)
    {
        // Check ownership or admin
        if ($review->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $review->delete();

        return back()->with('success', 'Review deleted successfully!');
    }
}
