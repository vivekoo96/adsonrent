<?php

namespace App\Http\Controllers;

use App\Models\BusinessProfile;
use App\Models\Category;
use App\Http\Requests\StoreBusinessProfileRequest;
use App\Http\Requests\UpdateBusinessProfileRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BusinessProfileController extends Controller
{
    public function index()
    {
        $profiles = auth()->user()->businessProfiles()
            ->with('categories')
            ->latest()
            ->get();
            
        return view('business-profiles.index', compact('profiles'));
    }

    public function create()
    {
        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
            
        return view('business-profiles.create', compact('categories'));
    }

    public function store(StoreBusinessProfileRequest $request)
    {
        $data = $request->validated();

        // Convert services textarea (one per line) to array
        if (!empty($data['services'])) {
            $data['services'] = array_values(array_filter(
                array_map('trim', explode("\n", $data['services']))
            ));
        } else {
            unset($data['services']);
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $data['logo'] = $this->uploadImage($request->file('logo'), 'logo');
        }
        
        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $this->uploadImage($request->file('cover_image'), 'cover');
        }
        
        // Generate slug
        $data['slug'] = Str::slug($data['business_name']);
        $data['user_id'] = auth()->id();
        $data['status'] = 'pending'; // Requires admin approval
        
        // Extract categories before creating profile
        $categories = $data['categories'];
        unset($data['categories']);
        
        // Create business profile
        $profile = BusinessProfile::create($data);
        
        // Attach categories
        $profile->categories()->attach($categories);
        
        return redirect()
            ->route('business-profiles.index')
            ->with('success', 'Business profile created successfully! It will be visible after admin approval.');
    }

    public function edit(BusinessProfile $businessProfile)
    {
        // Check ownership
        if ($businessProfile->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
            
        $selectedCategories = $businessProfile->categories->pluck('id')->toArray();
        
        return view('business-profiles.edit', compact('businessProfile', 'categories', 'selectedCategories'));
    }

    public function update(UpdateBusinessProfileRequest $request, BusinessProfile $businessProfile)
    {
        $data = $request->validated();
        
        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($businessProfile->logo) {
                Storage::disk('public')->delete($businessProfile->logo);
            }
            $data['logo'] = $this->uploadImage($request->file('logo'), 'logo');
        }
        
        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            // Delete old cover image
            if ($businessProfile->cover_image) {
                Storage::disk('public')->delete($businessProfile->cover_image);
            }
            $data['cover_image'] = $this->uploadImage($request->file('cover_image'), 'cover');
        }
        
        // Update slug if business name changed
        if ($data['business_name'] !== $businessProfile->business_name) {
            $data['slug'] = Str::slug($data['business_name']);
        }
        
        // Extract categories before updating
        $categories = $data['categories'];
        unset($data['categories']);
        
        // Update business profile
        $businessProfile->update($data);
        
        // Sync categories
        $businessProfile->categories()->sync($categories);
        
        return redirect()
            ->route('business-profiles.index')
            ->with('success', 'Business profile updated successfully!');
    }

    public function destroy(BusinessProfile $businessProfile)
    {
        // Check ownership
        if ($businessProfile->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        
        // Delete images
        if ($businessProfile->logo) {
            Storage::disk('public')->delete($businessProfile->logo);
        }
        if ($businessProfile->cover_image) {
            Storage::disk('public')->delete($businessProfile->cover_image);
        }
        
        // Detach categories
        $businessProfile->categories()->detach();
        
        // Soft delete
        $businessProfile->delete();
        
        return redirect()
            ->route('business-profiles.index')
            ->with('success', 'Business profile deleted successfully!');
    }
    
    /**
     * Upload image and return path
     */
    private function uploadImage($file, $type = 'logo')
    {
        $userId = auth()->id();
        $filename = $type . '_' . time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs("business-profiles/{$userId}", $filename, 'public');
        
        return $path;
    }
}
