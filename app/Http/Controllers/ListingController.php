<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\BusinessProfile;
use App\Models\Category;
use App\Http\Requests\StoreListingRequest;
use App\Http\Requests\UpdateListingRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use Carbon\Carbon;

class ListingController extends Controller
{
    public function index()
    {
        $listings = auth()->user()->listings()
            ->with('businessProfile')
            ->latest()
            ->get();
            
        $user = auth()->user();
        $canCreateMore = !$user->isFreeMember() || $user->listings()->where('status', 'active')->count() < 1;
        
        return view('listings.index', compact('listings', 'canCreateMore'));
    }

    public function create()
    {
        // Check if user has active business profiles
        $businessProfiles = auth()->user()->businessProfiles()
            ->where('status', 'active')
            ->get();
            
        if ($businessProfiles->isEmpty()) {
            return redirect()
                ->route('business-profiles.index')
                ->with('error', 'You need at least one active business profile to create a listing.');
        }
        
        // Check membership limits for free users
        $user = auth()->user();
        if ($user->isFreeMember()) {
            $activeListings = $user->listings()->where('status', 'active')->count();
            if ($activeListings >= 1) {
                return redirect()
                    ->route('listings.index')
                    ->with('error', 'Free members can only have 1 active listing. Please upgrade your membership to create more listings.');
            }
        }
        
        // Get all categories
        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        
        return view('listings.create', compact('businessProfiles', 'categories'));
    }

    public function store(StoreListingRequest $request)
    {
        $data = $request->validated();
        
        // Set user_id and slug
        $data['user_id'] = auth()->id();
        $data['slug'] = Str::slug($data['title']);
        $data['status'] = 'pending'; // Requires admin approval
        
        // Set expiry date for free members
        if (auth()->user()->isFreeMember()) {
            $data['expires_at'] = Carbon::now()->addDays(30);
        }
        
        // Handle images
        $images = [];
        if ($request->hasFile('images')) {
            // Create listing first to get ID
            $listing = Listing::create(Arr::except($data, 'images'));
            
            foreach ($request->file('images') as $image) {
                $images[] = $this->uploadImage($image, $listing->id);
            }
            
            $listing->update(['images' => json_encode($images)]);
        } else {
            $listing = Listing::create($data);
        }
        
        return redirect()
            ->route('listings.index')
            ->with('success', 'Listing created successfully! It will be visible after admin approval.');
    }

    public function edit(Listing $listing)
    {
        // Check ownership
        if ($listing->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $businessProfiles = auth()->user()->businessProfiles()
            ->where('status', 'active')
            ->get();
        
        // Get all categories
        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        
        $currentImages = json_decode($listing->images, true) ?? [];
        
        return view('listings.edit', compact('listing', 'businessProfiles', 'categories', 'currentImages'));
    }

    public function update(UpdateListingRequest $request, Listing $listing)
    {
        $data = $request->validated();
        
        // Update slug if title changed
        if ($data['title'] !== $listing->title) {
            $data['slug'] = Str::slug($data['title']);
        }
        
        // Handle image removal
        $currentImages = json_decode($listing->images, true) ?? [];
        $removeImages = $request->input('remove_images', []);
        
        foreach ($removeImages as $imagePath) {
            if (in_array($imagePath, $currentImages)) {
                Storage::disk('public')->delete($imagePath);
                $currentImages = array_diff($currentImages, [$imagePath]);
            }
        }
        
        // Handle new images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                if (count($currentImages) < 5) {
                    $currentImages[] = $this->uploadImage($image, $listing->id);
                }
            }
        }
        
        $data['images'] = json_encode(array_values($currentImages));
        unset($data['remove_images']);

        // Re-submit for admin approval on every edit
        $data['status']      = 'pending';
        $data['approved_at'] = null;
        $data['approved_by'] = null;

        $listing->update($data);

        return redirect()
            ->route('listings.index')
            ->with('success', 'Listing updated! It will be visible again after admin re-approval.');
    }

    public function destroy(Listing $listing)
    {
        // Check ownership
        if ($listing->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        
        // Delete images
        $images = json_decode($listing->images, true) ?? [];
        foreach ($images as $imagePath) {
            Storage::disk('public')->delete($imagePath);
        }
        
        // Soft delete
        $listing->delete();
        
        return redirect()
            ->route('listings.index')
            ->with('success', 'Listing deleted successfully!');
    }
    
    /**
     * Upload image and return path
     */
    private function uploadImage($file, $listingId)
    {
        $filename = 'listing_' . time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs("listings/{$listingId}", $filename, 'public');
        
        return $path;
    }
}
