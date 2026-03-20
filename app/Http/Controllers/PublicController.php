<?php

namespace App\Http\Controllers;

use App\Models\BusinessProfile;
use App\Models\Listing;
use App\Models\Category;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Show the homepage with dynamic data.
     */
    public function home()
    {
        // Get featured/latest active listings
        $latestListings = Listing::with('businessProfile')
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->latest()
            ->take(8)
            ->get();
            
        // Get popular categories
        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->take(12)
            ->get();
            
        // Get Homepage Promoted Ads (Random 3)
        // First try to get active ads, if none exist show any homepage_promoted ads for demo
        $promotedAds = \App\Models\Ad::where('ad_type', 'homepage_promoted')
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('welcome', compact('latestListings', 'categories', 'promotedAds'));
    }

    /**
     * Show all active listings.
     */
    public function listings(Request $request)
    {
        $page = $request->input('page', 1);
        $perPage = 12;
        
        $results = Listing::with('businessProfile')
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->latest()
            ->paginate($perPage);
            
        $categories = Category::whereNull('parent_id')->where('is_active', true)->get();
        
        return view('public.search', [
            'results' => $results,
            'query' => '',
            'categoryId' => null,
            'type' => 'listings',
            'categories' => $categories,
            'minPrice' => null,
            'maxPrice' => null,
            'location' => null,
            'sort' => 'latest'
        ]);
    }

    /**
     * Search listings and businesses.
     */
    public function search(Request $request)
    {
        $query = $request->input('q');
        $categoryId = $request->input('category');
        $type = $request->input('type', 'listings'); // listings or businesses
        
        // Filters
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $location = $request->input('location');
        $sort = $request->input('sort', 'latest'); // latest, price_asc, price_desc
        
        if ($type === 'businesses') {
            $results = BusinessProfile::where('status', 'approved')
                ->where(function($q) use ($query) {
                    $q->where('business_name', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%");
                })
                ->when($categoryId, function($q) use ($categoryId) {
                    $q->whereHas('categories', function($dq) use ($categoryId) {
                        $dq->where('categories.id', $categoryId);
                    });
                })
                ->when($location, function($q) use ($location) {
                    $q->where(function($dq) use ($location) {
                        $dq->where('city', 'like', "%{$location}%")
                           ->orWhere('country', 'like', "%{$location}%");
                    });
                })
                ->latest()
                ->paginate(12)
                ->withQueryString();
        } else {
            // Listings
            $results = Listing::with('businessProfile')
                ->where('status', 'active')
                ->where('expires_at', '>', now())
                ->where(function($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%");
                })
                ->when($categoryId, function($q) use ($categoryId) {
                    $q->whereHas('businessProfile.categories', function($dq) use ($categoryId) {
                        $dq->where('categories.id', $categoryId);
                    });
                })
                ->when($minPrice, function($q) use ($minPrice) {
                    $q->where('price', '>=', $minPrice);
                })
                ->when($maxPrice, function($q) use ($maxPrice) {
                    $q->where('price', '<=', $maxPrice);
                })
                ->when($location, function($q) use ($location) {
                    $q->whereHas('businessProfile', function($dq) use ($location) {
                        $dq->where('city', 'like', "%{$location}%")
                           ->orWhere('country', 'like', "%{$location}%");
                    });
                })
                ->when($sort, function($q) use ($sort) {
                    if ($sort === 'price_asc') {
                        $q->orderBy('price', 'asc');
                    } elseif ($sort === 'price_desc') {
                        $q->orderBy('price', 'desc');
                    } else {
                        $q->latest();
                    }
                })
                ->paginate(12)
                ->withQueryString();
        }
        
        $categories = Category::whereNull('parent_id')->where('is_active', true)->get();
        
        return view('public.search', compact(
            'results', 'query', 'categoryId', 'type', 'categories', 
            'minPrice', 'maxPrice', 'location', 'sort'
        ));
    }

    /**
     * Show all categories.
     */
    public function allCategories()
    {
        $categories = Category::where('is_active', true)
            ->withCount(['listings' => function($q) {
                $q->where('status', 'active');
            }])
            ->orderBy('sort_order')
            ->paginate(24);
        
        return view('public.categories', compact('categories'));
    }

    /**
     * Show listings in a specific category.
     */
    public function category(Category $category)
    {
        $listings = Listing::with('businessProfile')
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->whereHas('businessProfile.categories', function($q) use ($category) {
                $q->where('categories.id', $category->id);
            })
            ->latest()
            ->paginate(12);
            
        // Get businesses in this category
        $businesses = \App\Models\BusinessProfile::where('status', 'approved')
            ->whereHas('categories', function($q) use ($category) {
                $q->where('categories.id', $category->id);
            })
            ->latest()
            ->take(10)
            ->get();
        
        return view('public.category', [
            'category' => $category,
            'listings' => $listings,
            'businesses' => $businesses,
            'categories' => Category::whereNull('parent_id')->where('is_active', true)->get(),
        ]);
    }

    /**
     * Show listings in a category filtered by country.
     */
    public function categoryByCountry(Category $category, $country)
    {
        $listings = Listing::with('businessProfile')
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->whereHas('businessProfile.categories', function($q) use ($category) {
                $q->where('categories.id', $category->id);
            })
            ->whereHas('businessProfile', function($q) use ($country) {
                $q->where('country', $country);
            })
            ->latest()
            ->paginate(12);

        $businesses = \App\Models\BusinessProfile::where('status', 'approved')
            ->whereHas('categories', function($q) use ($category) {
                $q->where('categories.id', $category->id);
            })
            ->where('country', $country)
            ->latest()
            ->take(10)
            ->get();

        return view('public.category', [
            'category' => $category,
            'listings' => $listings,
            'businesses' => $businesses,
            'country' => $country,
            'categories' => Category::whereNull('parent_id')->where('is_active', true)->get(),
        ]);
    }

    /**
     * Show listings in a category filtered by city.
     */
    public function categoryByCity(Category $category, $country, $city)
    {
        $listings = Listing::with('businessProfile')
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->whereHas('businessProfile.categories', function($q) use ($category) {
                $q->where('categories.id', $category->id);
            })
            ->whereHas('businessProfile', function($q) use ($country, $city) {
                $q->where('country', $country)->where('city', $city);
            })
            ->latest()
            ->paginate(12);

        $businesses = \App\Models\BusinessProfile::where('status', 'approved')
            ->whereHas('categories', function($q) use ($category) {
                $q->where('categories.id', $category->id);
            })
            ->where('country', $country)
            ->where('city', $city)
            ->latest()
            ->take(10)
            ->get();

        return view('public.category', [
            'category' => $category,
            'listings' => $listings,
            'businesses' => $businesses,
            'country' => $country,
            'city' => $city,
            'categories' => Category::whereNull('parent_id')->where('is_active', true)->get(),
        ]);
    }

    /**
     * Show business profile details.
     */
    public function businessProfile(BusinessProfile $business)
    {
        if ($business->status !== 'approved') {
            abort(404);
        }
        
        $business->load(['categories', 'user']);
        
        // Track view
        $business->increment('views_count');
        
        $activeListings = $business->listings()
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->latest()
            ->paginate(9);
        
        // Get reviews
        $reviews = $business->reviews()
            ->where('is_approved', true)
            ->latest()
            ->paginate(5);
        
        // Generate schema markup
        $schemaService = app(\App\Services\SchemaMarkupService::class);
        $localBusinessSchema = $schemaService->localBusiness($business);
        $faqSchema = $schemaService->faq($schemaService->generateBusinessFaqs($business));
        $breadcrumbSchema = $schemaService->breadcrumb([
            ['name' => 'Home', 'url' => url('/')],
            ['name' => $business->categories->first()?->name ?? 'Categories', 'url' => url('/' . $business->categories->first()?->slug)],
            ['name' => $business->business_name],
        ]);
        
        return view('public.business-profile', compact('business', 'activeListings', 'reviews', 'localBusinessSchema', 'faqSchema', 'breadcrumbSchema'));
    }

    /**
     * Show business profile by city (alternative URL).
     */
    public function businessProfileByCity(BusinessProfile $business, $city)
    {
        return $this->businessProfile($business);
    }

    /**
     * Show listing details.
     */
    public function listingDetails(Listing $listing)
    {
        if ($listing->status !== 'active') {
            abort(404);
        }
        
        if ($listing->expires_at && $listing->expires_at->isPast()) {
            abort(404);
        }
        
        $listing->load(['businessProfile.categories', 'businessProfile.user']);
        
        // Track view
        $listing->increment('views_count');
        
        $relatedListings = Listing::where('id', '!=', $listing->id)
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->where('business_profile_id', $listing->business_profile_id)
            ->take(3)
            ->get();
        
        // Generate schema markup
        $schemaService = app(\App\Services\SchemaMarkupService::class);
        $serviceSchema = $schemaService->service($listing);
        $faqSchema = $schemaService->faq($schemaService->generateListingFaqs($listing));
        $breadcrumbSchema = $schemaService->breadcrumb([
            ['name' => 'Home', 'url' => url('/')],
            ['name' => $listing->businessProfile?->categories->first()?->name ?? 'Listings', 'url' => url('/' . $listing->businessProfile?->categories->first()?->slug)],
            ['name' => $listing->title],
        ]);
        
        return view('public.listing-details', compact('listing', 'relatedListings', 'serviceSchema', 'faqSchema', 'breadcrumbSchema'));
    }
}
