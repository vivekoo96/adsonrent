<?php

use Illuminate\Support\Facades\Route;

// ── Public Routes ──────────────────────────────────────────────────────────
Route::get('/', [\App\Http\Controllers\PublicController::class, 'home'])->name('home');
Route::get('/listings',   [\App\Http\Controllers\PublicController::class, 'listings'])->name('listings');
Route::get('/categories', [\App\Http\Controllers\PublicController::class, 'allCategories'])->name('categories');
Route::get('/search',     [\App\Http\Controllers\PublicController::class, 'search'])->name('search');

// Listing & Business detail pages
Route::get('/listing/{listing:slug}',       [\App\Http\Controllers\PublicController::class, 'listingDetails'])->name('public.listing.show');
Route::get('/business/{business:slug}',     [\App\Http\Controllers\PublicController::class, 'businessProfile'])->name('public.business.show');
Route::get('/business/{business:slug}/{city}', [\App\Http\Controllers\PublicController::class, 'businessProfileByCity'])->name('public.business.city');

// Public Pricing (must be before wildcard category routes)
Route::get('/pricing', [\App\Http\Controllers\SubscriptionController::class, 'index'])->name('subscription.plans');

// Static Pages (must be before wildcard category routes)
Route::get('/about',   fn() => view('pages.about'))->name('about');
Route::get('/contact', fn() => view('pages.contact'))->name('contact');
Route::post('/contact', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'first_name' => 'required|string|max:100',
        'last_name'  => 'required|string|max:100',
        'email'      => 'required|email|max:255',
        'message'    => 'required|string|max:5000',
    ]);
    return back()->with('contact_success', true);
})->name('contact.submit');
Route::get('/privacy',  fn() => view('pages.privacy'))->name('privacy');
Route::get('/terms',    fn() => view('pages.terms'))->name('terms');
Route::get('/cookies',  fn() => view('pages.cookies'))->name('cookies');
Route::get('/gdpr',     fn() => view('pages.gdpr'))->name('gdpr');
Route::get('/blog',     fn() => view('pages.blog'))->name('blog');
Route::get('/careers',  fn() => view('pages.careers'))->name('careers');

// Inquiry / Reviews / Reports
Route::post('/inquiry', [\App\Http\Controllers\InquiryController::class, 'store'])->name('inquiry.store');
Route::post('/report',  [\App\Http\Controllers\ReportController::class, 'store'])->name('report.store');

// Review submission (auth required)
Route::middleware('auth')->group(function () {
    Route::post('/reviews', [\App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');
});

// Auth routes (must be before wildcard)
require __DIR__.'/auth.php';

// SEO-friendly category routes (wildcard — must be LAST)


// ── Auth Routes (Dashboard) ────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/dashboard/profile', function () {
        return view('dashboard.profile');
    })->name('dashboard.profile');

    Route::patch('/dashboard/profile', [\App\Http\Controllers\ProfileController::class, 'updateDashboard'])->name('profile.update');

    // Full profile edit (used by profile partials)
    Route::get('/profile',   [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update']);
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard/payments', function () {
        $payments = auth()->user()->payments()->latest()->get();
        return view('dashboard.payments', compact('payments'));
    })->name('dashboard.payments');

    Route::get('/dashboard/membership', function () {
        $currentPlan = \App\Models\MembershipPlan::where('slug', auth()->user()->membership_type)->first();
        $plans = \App\Models\MembershipPlan::where('is_active', true)->get();
        return view('dashboard.membership', compact('currentPlan', 'plans'));
    })->name('dashboard.membership');

    Route::get('/dashboard/notifications', function () {
        return view('dashboard.notifications');
    })->name('dashboard.notifications');

    // Resource routes
    Route::resource('dashboard/business-profiles', \App\Http\Controllers\BusinessProfileController::class)->names('business-profiles');
    Route::resource('dashboard/listings',          \App\Http\Controllers\ListingController::class)->names('listings');
    Route::resource('dashboard/ads',               \App\Http\Controllers\AdController::class)->names('ads');

    // Checkout (auth required)
    Route::get('/checkout/{plan}',     [\App\Http\Controllers\SubscriptionController::class, 'checkout'])->name('subscription.checkout');
    Route::post('/payment/process',    [\App\Http\Controllers\SubscriptionController::class, 'process'])->name('payment.process');
});

// ── Admin Routes ───────────────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Users
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::post('users/{user}/suspend',  [\App\Http\Controllers\Admin\UserController::class, 'suspend'])->name('users.suspend');
    Route::post('users/{user}/activate', [\App\Http\Controllers\Admin\UserController::class, 'activate'])->name('users.activate');
    Route::post('users/{user}/unlock',   [\App\Http\Controllers\Admin\UserController::class, 'unlock'])->name('users.unlock');
    Route::delete('users/{user}/delete', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');

    // Listings
    Route::resource('listings', \App\Http\Controllers\Admin\ListingController::class);
    Route::post('listings/{listing}/approve', [\App\Http\Controllers\Admin\ListingController::class, 'approve'])->name('listings.approve');
    Route::post('listings/{listing}/reject',  [\App\Http\Controllers\Admin\ListingController::class, 'reject'])->name('listings.reject');
    Route::delete('listings/{listing}/delete', [\App\Http\Controllers\Admin\ListingController::class, 'destroy'])->name('listings.destroy');

    // Ads
    Route::resource('ads', \App\Http\Controllers\Admin\AdController::class);
    Route::post('ads/{ad}/approve', [\App\Http\Controllers\Admin\AdController::class, 'approve'])->name('ads.approve');
    Route::post('ads/{ad}/reject',  [\App\Http\Controllers\Admin\AdController::class, 'reject'])->name('ads.reject');
    Route::delete('ads/{ad}/delete', [\App\Http\Controllers\Admin\AdController::class, 'destroy'])->name('ads.destroy');

    // Categories
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);

    // Business Profiles
    Route::resource('business-profiles', \App\Http\Controllers\Admin\BusinessProfileController::class);
    Route::post('business-profiles/{businessProfile}/suspend',  [\App\Http\Controllers\Admin\BusinessProfileController::class, 'suspend'])->name('business-profiles.suspend');
    Route::post('business-profiles/{businessProfile}/activate', [\App\Http\Controllers\Admin\BusinessProfileController::class, 'activate'])->name('business-profiles.activate');

    // Membership Plans
    Route::resource('memberships', \App\Http\Controllers\Admin\MembershipController::class);

    // Payments
    Route::resource('payments', \App\Http\Controllers\Admin\PaymentController::class, ['only' => ['index', 'show']]);

    // Settings
    Route::resource('settings', \App\Http\Controllers\Admin\SettingsController::class, ['only' => ['index', 'store']]);

    // Reports / Spam
    Route::get('reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    Route::post('reports/{report}/resolve',  [\App\Http\Controllers\Admin\ReportController::class, 'resolve'])->name('reports.resolve');
    Route::post('reports/{report}/dismiss',  [\App\Http\Controllers\Admin\ReportController::class, 'dismiss'])->name('reports.dismiss');

    // Feature / unfeature listing
    Route::post('listings/{listing}/feature',   [\App\Http\Controllers\Admin\ListingController::class, 'feature'])->name('listings.feature');
    Route::post('listings/{listing}/unfeature', [\App\Http\Controllers\Admin\ListingController::class, 'unfeature'])->name('listings.unfeature');

    // Verify / unverify business
    Route::post('business-profiles/{businessProfile}/verify',   [\App\Http\Controllers\Admin\BusinessProfileController::class, 'verify'])->name('business-profiles.verify');
    Route::post('business-profiles/{businessProfile}/unverify', [\App\Http\Controllers\Admin\BusinessProfileController::class, 'unverify'])->name('business-profiles.unverify');
});


Route::get('/{category:slug}',               [\App\Http\Controllers\PublicController::class, 'category'])->name('category.show');
Route::get('/{category:slug}/{country}',     [\App\Http\Controllers\PublicController::class, 'categoryByCountry'])->name('category.country');
Route::get('/{category:slug}/{country}/{city}', [\App\Http\Controllers\PublicController::class, 'categoryByCity'])->name('category.city');
