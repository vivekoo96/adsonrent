<x-layouts.app title="{{ settings('meta_title', 'Adsonrent - Professional Business Directory India') }}">

    @push('styles')
    <style>
        /* ── Hero ────────────────────────────────────────────────── */
        .hero {
            background: var(--gradient);
            padding: 80px 24px 120px;
            text-align: center;
            position: relative;
            overflow: hidden;
            clip-path: ellipse(120% 100% at 50% 0%);
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            max-width: 780px;
            margin: 0 auto;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255,255,255,.18);
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 999px;
            padding: 6px 16px;
            font-size: .8rem;
            font-weight: 600;
            color: rgba(255,255,255,.95);
            margin-bottom: 24px;
            letter-spacing: .02em;
        }

        .hero h1 {
            font-size: clamp(2rem, 5vw, 3.25rem);
            font-weight: 800;
            color: #fff;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero-sub {
            font-size: 1.1rem;
            color: rgba(255,255,255,.85);
            max-width: 600px;
            margin: 0 auto 36px;
            line-height: 1.7;
        }

        .hero-search {
            display: flex;
            max-width: 580px;
            margin: 0 auto;
            background: #fff;
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-xl);
            overflow: hidden;
        }

        .hero-search input {
            flex: 1;
            padding: 16px 20px;
            border: none;
            outline: none;
            font-size: 1rem;
            font-family: var(--font);
            color: var(--dark);
        }

        .hero-search input::placeholder { color: var(--gray-400); }

        .hero-search button {
            padding: 16px 28px;
            background: var(--gradient);
            color: #fff;
            border: none;
            font-size: .95rem;
            font-weight: 600;
            font-family: var(--font);
            cursor: pointer;
            transition: opacity var(--transition);
            white-space: nowrap;
        }

        .hero-search button:hover { opacity: .9; }

        /* ── Stats bar ───────────────────────────────────────────── */
        .stats-bar {
            background: #fff;
            border-bottom: 1px solid var(--gray-200);
            padding: 0;
        }

        .stats-bar-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            align-items: stretch;
            justify-content: center;
            flex-wrap: wrap;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 40px;
            border-right: 1px solid var(--gray-200);
        }

        .stat-item:last-child { border-right: none; }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: var(--radius-lg);
            background: var(--primary-50);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .stat-label {
            font-size: .75rem;
            color: var(--gray);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 800;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--dark);
            line-height: 1.2;
        }

        /* ── Section wrapper ─────────────────────────────────────── */
        .section {
            max-width: 1280px;
            margin: 0 auto;
            padding: 64px 24px;
        }

        .section-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 32px;
            gap: 16px;
            flex-wrap: wrap;
        }

        .section-header-left {}

        .section-label {
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: var(--primary);
            margin-bottom: 6px;
        }

        .section-title {
            font-size: clamp(1.4rem, 3vw, 1.875rem);
            font-weight: 800;
            color: var(--dark);
        }

        .section-title span { color: var(--primary); }

        .section-sub {
            font-size: .9rem;
            color: var(--gray);
            margin-top: 6px;
        }

        .view-all {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: .875rem;
            font-weight: 600;
            color: var(--primary);
            padding: 8px 16px;
            border: 1.5px solid var(--primary);
            border-radius: var(--radius-md);
            transition: background var(--transition), color var(--transition);
            white-space: nowrap;
        }

        .view-all:hover { background: var(--primary); color: #fff; }

        /* ── Listing cards ───────────────────────────────────────── */
        .listings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
        }

        .listing-card {
            background: #fff;
            border-radius: var(--radius-xl);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
            transition: transform var(--transition-slow), box-shadow var(--transition-slow);
        }

        .listing-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        .listing-card-img {
            height: 180px;
            background: var(--gray-100);
            overflow: hidden;
            position: relative;
        }

        .listing-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .listing-card:hover .listing-card-img img { transform: scale(1.05); }

        .listing-card-img-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--primary-50), var(--primary-100));
            font-size: 2.5rem;
            color: var(--primary-light);
        }

        .listing-badges {
            position: absolute;
            top: 10px;
            left: 10px;
            display: flex;
            gap: 6px;
        }

        .badge-featured {
            background: var(--warning);
            color: #fff;
            font-size: .7rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .badge-verified {
            background: var(--success);
            color: #fff;
            font-size: .7rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 999px;
        }

        .listing-card-body {
            padding: 16px;
        }

        .listing-card-business {
            font-size: .75rem;
            color: var(--gray);
            font-weight: 500;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .listing-card-title {
            font-size: .975rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 12px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .listing-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 12px;
            border-top: 1px solid var(--gray-100);
        }

        .listing-price {
            font-size: 1rem;
            font-weight: 800;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--primary);
        }

        .listing-meta {
            font-size: .75rem;
            color: var(--gray-400);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* ── Category grid ───────────────────────────────────────── */
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 16px;
        }

        .category-card {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-xl);
            padding: 24px 16px;
            text-align: center;
            cursor: pointer;
            transition: transform var(--transition-slow), box-shadow var(--transition-slow), border-color var(--transition);
        }

        .category-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
            border-color: var(--primary-light);
        }

        .category-icon {
            width: 52px;
            height: 52px;
            margin: 0 auto 12px;
            border-radius: var(--radius-lg);
            background: var(--primary-50);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: var(--primary);
            transition: background var(--transition), color var(--transition);
        }

        .category-card:hover .category-icon {
            background: var(--gradient);
            color: #fff;
        }

        .category-name {
            font-size: .85rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .category-count {
            font-size: .75rem;
            color: var(--gray);
        }

        /* ── CTA Banner ──────────────────────────────────────────── */
        .cta-section {
            background: var(--gradient);
            padding: 80px 24px;
            text-align: center;
            margin-top: 0;
        }

        .cta-section h2 {
            font-size: clamp(1.75rem, 4vw, 2.5rem);
            font-weight: 800;
            color: #fff;
            margin-bottom: 16px;
        }

        .cta-section p {
            color: rgba(255,255,255,.85);
            font-size: 1.05rem;
            margin-bottom: 36px;
            max-width: 540px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-buttons {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .btn-white {
            padding: 14px 32px;
            background: #fff;
            color: var(--primary);
            border-radius: var(--radius-lg);
            font-size: 1rem;
            font-weight: 700;
            border: none;
            transition: transform var(--transition), box-shadow var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-white:hover { transform: translateY(-2px); box-shadow: var(--shadow-lg); }

        .btn-outline-white {
            padding: 14px 32px;
            background: transparent;
            color: #fff;
            border: 2px solid rgba(255,255,255,.6);
            border-radius: var(--radius-lg);
            font-size: 1rem;
            font-weight: 600;
            transition: background var(--transition), border-color var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-outline-white:hover { background: rgba(255,255,255,.12); border-color: #fff; }

        /* ── Promoted Ads ────────────────────────────────────────── */
        .promoted-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .promoted-card {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-xl);
            overflow: hidden;
            position: relative;
        }

        .promoted-label {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--secondary);
            color: #fff;
            font-size: .65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            padding: 3px 8px;
            border-radius: 999px;
        }

        .promoted-card-img {
            height: 160px;
            background: var(--gray-100);
            overflow: hidden;
        }

        .promoted-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .promoted-card-body { padding: 14px 16px; }

        .promoted-card-body h4 {
            font-size: .9rem;
            font-weight: 700;
            margin-bottom: 4px;
            color: var(--dark);
        }

        .promoted-card-body p {
            font-size: .8rem;
            color: var(--gray);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        @media (max-width: 640px) {
            .hero { padding: 56px 16px 100px; }
            .hero-search { flex-direction: column; border-radius: var(--radius-lg); }
            .hero-search button { border-radius: 0 0 var(--radius-lg) var(--radius-lg); }
            .stat-item { padding: 16px 20px; border-right: none; border-bottom: 1px solid var(--gray-200); width: 100%; }
            .stat-item:last-child { border-bottom: none; }
            .section { padding: 40px 16px; }
        }
    </style>
    @endpush

    @push('meta')
        @php
            $orgSchema = [
                '@context'    => 'https://schema.org',
                '@type'       => 'Organization',
                'name'        => 'Adsonrent',
                'url'         => url('/'),
                'logo'        => asset('images/logo.png'),
                'description' => 'India\'s Business Marketplace. Discover verified businesses, local services, and professional B2B listings across India.',
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    {{-- ── Hero ────────────────────────────────────────────────── --}}
    <section class="hero">
        <div class="hero-content">
            <span class="hero-badge">
                <i class="fas fa-fire"></i> India's Business Marketplace
            </span>
            <h1>Find Any Business. Anywhere in India.</h1>
            <p class="hero-sub">List your services • Find verified businesses • Grow faster</p>

            <form class="hero-search" action="{{ route('search') }}" method="GET">
                <input type="text" name="q" placeholder="Search listings, businesses, categories…" value="{{ request('q') }}" autocomplete="off">
                <button type="submit"><i class="fas fa-magnifying-glass"></i> Search</button>
            </form>
        </div>
    </section>

    {{-- ── Stats bar ────────────────────────────────────────────── --}}
    <div class="stats-bar">
        <div class="stats-bar-inner">
            <div class="stat-item">
                <div class="stat-icon"><i class="fas fa-building"></i></div>
                <div>
                    <div class="stat-label">Businesses</div>
                    @php $bCount = \App\Models\BusinessProfile::where('status','approved')->count(); @endphp
                    <div class="stat-value">{{ $bCount > 0 ? number_format($bCount) . '+' : 'Growing Fast' }}</div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon"><i class="fas fa-list-check"></i></div>
                <div>
                    <div class="stat-label">Active Listings</div>
                    @php $lCount = \App\Models\Listing::where('status','active')->count(); @endphp
                    <div class="stat-value">{{ $lCount > 0 ? number_format($lCount) . '+' : 'Growing Fast' }}</div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon"><i class="fas fa-grid-2"></i></div>
                <div>
                    <div class="stat-label">Categories</div>
                    @php $cCount = \App\Models\Category::where('is_active',true)->count(); @endphp
                    <div class="stat-value">{{ $cCount > 0 ? number_format($cCount) . '+' : 'Growing Fast' }}</div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon"><i class="fas fa-map-location-dot"></i></div>
                <div>
                    <div class="stat-label">Cities</div>
                    <div class="stat-value">500+</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Featured / Latest Listings ───────────────────────────── --}}
    @if($latestListings->count())
    <div class="section">
        <div class="section-header">
            <div class="section-header-left">
                <div class="section-label"><i class="fas fa-bolt"></i> Fresh & Active</div>
                <h2 class="section-title">Latest <span>Listings</span></h2>
                <p class="section-sub">Browse the most recent listings from verified businesses across India.</p>
            </div>
            <a href="{{ route('listings') }}" class="view-all">View All <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="listings-grid">
            @foreach($latestListings as $listing)
            <a href="{{ route('public.listing.show', $listing->slug) }}" class="listing-card">
                <div class="listing-card-img">
                    @php $imgs = is_array($listing->images) ? $listing->images : (json_decode($listing->images, true) ?? []); @endphp
                    @if(count($imgs) > 0)
                        <img src="{{ asset('storage/' . $imgs[0]) }}" alt="{{ $listing->title }}" loading="lazy">
                    @else
                        <div class="listing-card-img-placeholder">
                            <i class="fas fa-image"></i>
                        </div>
                    @endif
                    <div class="listing-badges">
                        @if($listing->is_featured)
                            <span class="badge-featured"><i class="fas fa-star"></i> Featured</span>
                        @endif
                        @if($listing->businessProfile?->is_verified)
                            <span class="badge-verified"><i class="fas fa-circle-check"></i> Verified</span>
                        @endif
                    </div>
                </div>
                <div class="listing-card-body">
                    @if($listing->businessProfile)
                        <div class="listing-card-business">
                            <i class="fas fa-building"></i>
                            {{ $listing->businessProfile->business_name }}
                        </div>
                    @endif
                    <h3 class="listing-card-title">{{ $listing->title }}</h3>
                    <div class="listing-card-footer">
                        <span class="listing-price">
                            @if($listing->price)
                                ₹{{ number_format($listing->price) }}
                                @if($listing->price_type === 'per_month') <small style="font-size:.7rem; font-weight:500; color:var(--gray);">/mo</small>@endif
                                @if($listing->price_type === 'per_year') <small style="font-size:.7rem; font-weight:500; color:var(--gray);">/yr</small>@endif
                            @else
                                <span style="color:var(--success); font-size:.85rem;">Contact for Price</span>
                            @endif
                        </span>
                        <span class="listing-meta">
                            <i class="fas fa-clock"></i>
                            {{ $listing->created_at->diffForHumans() }}
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ── Top Categories ───────────────────────────────────────── --}}
    @if($categories->count())
    <div style="background: #fff; border-top: 1px solid var(--gray-200); border-bottom: 1px solid var(--gray-200);">
        <div class="section">
            <div class="section-header">
                <div class="section-header-left">
                    <div class="section-label"><i class="fas fa-grid-2"></i> Browse by Industry</div>
                    <h2 class="section-title">Top <span>Categories</span></h2>
                    <p class="section-sub">Find businesses and listings in your industry.</p>
                </div>
                <a href="{{ route('categories') }}" class="view-all">All Categories <i class="fas fa-arrow-right"></i></a>
            </div>

            <div class="categories-grid">
                @foreach($categories as $cat)
                <a href="{{ route('category.show', $cat->slug) }}" class="category-card">
                    <div class="category-icon">
                        @if($cat->icon)
                            <i class="{{ str_starts_with($cat->icon, 'fa') ? $cat->icon : 'fas fa-'.$cat->icon }}"></i>
                        @else
                            <i class="fas fa-briefcase"></i>
                        @endif
                    </div>
                    <div class="category-name">{{ $cat->name }}</div>
                    @if(isset($cat->listings_count))
                        <div class="category-count">{{ number_format($cat->listings_count) }} listings</div>
                    @endif
                </a>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- ── Promoted Ads ─────────────────────────────────────────── --}}
    @if(isset($promotedAds) && $promotedAds->count())
    <div class="section">
        <div class="section-header">
            <div class="section-header-left">
                <div class="section-label"><i class="fas fa-bullhorn"></i> Sponsored</div>
                <h2 class="section-title">Featured <span>Businesses</span></h2>
            </div>
        </div>
        <div class="promoted-grid">
            @foreach($promotedAds as $ad)
            <div class="promoted-card">
                <span class="promoted-label">Sponsored</span>
                @if($ad->image)
                    <div class="promoted-card-img">
                        <img src="{{ asset('storage/' . $ad->image) }}" alt="{{ $ad->title }}" loading="lazy">
                    </div>
                @endif
                <div class="promoted-card-body">
                    <h4>{{ $ad->title }}</h4>
                    @if($ad->description)
                        <p>{{ $ad->description }}</p>
                    @endif
                    @if($ad->target_url)
                        <a href="{{ $ad->target_url }}" target="_blank" rel="noopener sponsored" style="display:inline-flex; align-items:center; gap:6px; margin-top:10px; font-size:.8rem; font-weight:600; color:var(--primary);">
                            Visit <i class="fas fa-arrow-up-right-from-square"></i>
                        </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ── CTA Banner ───────────────────────────────────────────── --}}
    <section class="cta-section">
        <h2>Ready to Grow Your Business?</h2>
        <p>Join thousands of Indian businesses already on Adsonrent. Create your profile, post listings, and start connecting with buyers today — it's free to get started.</p>
        <div class="cta-buttons">
            <a href="{{ route('register') }}" class="btn-white">
                <i class="fas fa-rocket"></i> List Your Business Free
            </a>
            <a href="{{ route('listings') }}" class="btn-outline-white">
                <i class="fas fa-magnifying-glass"></i> Browse Listings
            </a>
        </div>
    </section>

</x-layouts.app>
