<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');
        $search = $request->input('q');

        $listings = Listing::with('businessProfile', 'user', 'category')
            ->when($status, function($q) use ($status) {
                return $q->where('status', $status);
            })
            ->when($search, function($q) use ($search) {
                return $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15);
            
        return view('admin.listings.index', compact('listings', 'status', 'search'));
    }

    public function show(Listing $listing)
    {
        $listing->load('user', 'businessProfile', 'category');
        return view('admin.listings.show', compact('listing'));
    }

    public function edit(Listing $listing)
    {
        $listing->load('user', 'businessProfile', 'category');
        return view('admin.listings.edit', compact('listing'));
    }

    public function update(Request $request, Listing $listing)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:pending,active,rejected,expired',
            'is_featured' => 'boolean',
        ]);

        $listing->update($validated);

        return redirect()->route('admin.listings.show', $listing)
            ->with('success', 'Listing updated successfully');
    }

    public function approve(Listing $listing)
    {
        $listing->update([
            'status'      => 'active',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        // Notify owner
        $listing->user->notifications()->create([
            'title'      => 'Listing Approved',
            'message'    => "Your listing \"{$listing->title}\" has been approved and is now live.",
            'type'       => 'success',
            'data'       => json_encode(['url' => route('public.listing.show', $listing->slug)]),
            'created_at' => now(),
        ]);

        return back()->with('success', 'Listing approved successfully.');
    }

    public function reject(Request $request, Listing $listing)
    {
        $reason = $request->input('reason', 'Does not meet our content guidelines.');

        $listing->update([
            'status'           => 'rejected',
            'rejection_reason' => $reason,
        ]);

        // Notify owner
        $listing->user->notifications()->create([
            'title'      => 'Listing Rejected',
            'message'    => "Your listing \"{$listing->title}\" was not approved. Reason: {$reason}",
            'type'       => 'error',
            'data'       => json_encode(['url' => route('listings.edit', $listing)]),
            'created_at' => now(),
        ]);

        return back()->with('success', 'Listing rejected.');
    }

    public function feature(Listing $listing)
    {
        $listing->update(['is_featured' => true]);
        return back()->with('success', 'Listing marked as featured.');
    }

    public function unfeature(Listing $listing)
    {
        $listing->update(['is_featured' => false]);
        return back()->with('success', 'Listing removed from featured.');
    }

    public function destroy(Listing $listing)
    {
        $listing->delete();
        return back()->with('success', 'Listing deleted successfully');
    }
}
