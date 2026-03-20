<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Notifications\AdApprovedNotification;
use Illuminate\Http\Request;

class AdController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');
        $search = $request->input('q');

        $ads = Ad::with('user', 'listing')
            ->when($status, function($q) use ($status) {
                return $q->where('status', $status);
            })
            ->when($search, function($q) use ($search) {
                return $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('user', function($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(15);
            
        return view('admin.ads.index', compact('ads', 'status', 'search'));
    }

    public function show(Ad $ad)
    {
        $ad->load('user', 'listing', 'approvedBy');
        return view('admin.ads.show', compact('ad'));
    }

    public function edit(Ad $ad)
    {
        $ad->load('user', 'listing');
        return view('admin.ads.edit', compact('ad'));
    }

    public function update(Request $request, Ad $ad)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'ad_type' => 'required|in:featured,banner,homepage,category',
            'status' => 'required|in:pending,active,rejected,expired',
        ]);

        $ad->update($validated);

        return redirect()->route('admin.ads.show', $ad)
            ->with('success', 'Ad updated successfully');
    }

    public function approve(Ad $ad)
    {
        $ad->update([
            'status' => 'active',
            'approved_at' => now(),
            'approved_by' => auth()->id()
        ]);
        
        // Notify user
        $ad->user->notify(new AdApprovedNotification($ad));
        
        return back()->with('success', 'Ad approved successfully.');
    }

    public function reject(Request $request, Ad $ad)
    {
        $reason = $request->input('reason', 'Does not meet guidelines');
        
        $ad->update([
            'status' => 'rejected',
            'rejection_reason' => $reason
        ]);
        
        // TODO: Notify user of rejection
        
        return back()->with('success', 'Ad rejected.');
    }

    public function destroy(Ad $ad)
    {
        $ad->delete();

        return back()->with('success', 'Ad deleted successfully');
    }
}
