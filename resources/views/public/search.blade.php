<x-layouts.app title="{{ $query ? 'Search: ' . $query : 'Browse Listings' }} – {{ settings('site_name', 'Adsonrent') }}">

    @push('styles')
    <style>
        /* ── Hero ────────────────────────────────────────────────── */
        .search-hero {
            background: var(--gradient);
            padding: 40px 24px 56px;
            clip-path: ellipse(120% 100% at 50% 0%);
        }

        .search-hero h1 {
            font-size: clamp(1.4rem, 3vw, 2rem);
            font-weight: 800;
            color: #fff;
            margin-bottom: 20px;
            text-align: center;
        }

        .search-bar-wrap {
            max-width: 680px;
            margin: 0 auto;
            display: flex;
            background: #fff;
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-xl);
            overflow: hidden;
        }

        .search-bar-wrap input[name="q"] {
            flex: 1;
            padding: 14px 20px;
            border: none;
            outline: none;
            font-size: .95rem;
            font-family: var(--font);
            color: var(--dark);
        }

        .search-bar-wrap input[name="q"]::placeholder { color: var(--gray-400); }

        .search-bar-wrap select {
            padding: 14px 12px;
            border: none;
            border-left: 1px solid var(--gray-200);
            outline: none;
            font-size: .875rem;
            font-family: var(--font);
            color: var(--dark-600);
            background: var(--gray-100);
            cursor: pointer;
        }

        .search-bar-wrap button[type="submit"] {
            padding: 14px 24px;
            background: var(--gradient);
            color: #fff;
            border: none;
            font-size: .9rem;
            font-weight: 600;
            font-family: var(--font);
            cursor: pointer;
            white-space: nowrap;
            transition: opacity var(--transition);
        }

        .search-bar-wrap button[type="submit"]:hover { opacity: .9; }

        /* ── Layout ──────────────────────────────────────────────── */
        .search-layout {
            max-width: 1280px;
            margin: 0 auto;
            padding: 40px 24px;
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 28px;
            align-items: start;
        }

        /* ── Sidebar ─────────────────────────────────────────────── */
        .sidebar {
            position: sticky;
            top: calc(var(--header-h) + 16px);
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-xl);
            overflow: hidden;
        }

        .sidebar-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sidebar-header h3 {
            font-size: .9rem;
            font-weight: 700;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sidebar-body {
            padding: 20px;
        }

        .filter-group {
            margin-bottom: 20px;
        }

        .filter-group:last-of-type { margin-bottom: 0; }

        .filter-label {
            display: block;
            font-size: .78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--gray);
            margin-bottom: 8px;
        }

        .filter-group select,
        .filter-group input[type="text"],
        .filter-group input[type="number"] {
            width: 100%;
            padding: 9px 12px;
            border: 1.5px solid var(--gray-200);
            border-radius: var(--radius-md);
            font-size: .875rem;
            font-family: var(--font);
            color: var(--dark);
            background: #fff;
            outline: none;
            transition: border-color var(--transition);
        }

        .filter-group select:focus,
        .filter-group input:focus {
            border-color: var(--primary);
        }

        .type-toggle {
            display: flex;
            border: 1.5px solid var(--gray-200);
            border-radius: var(--radius-md);
            overflow: hidden;
        }

        .type-toggle-btn {
            flex: 1;
            padding: 9px;
            text-align: center;
            font-size: .8rem;
            font-weight: 600;
            color: var(--gray);
            background: #fff;
            border: none;
            cursor: pointer;
            transition: background var(--transition), color var(--transition);
        }

        .type-toggle-btn.active {
            background: var(--primary);
            color: #fff;
        }

        .price-range {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .price-range input {
            flex: 1;
        }

        .price-range span {
            font-size: .75rem;
            color: var(--gray);
            flex-shrink: 0;
        }

        .sidebar-divider {
            height: 1px;
            background: var(--gray-200);
            margin: 16px 0;
        }

        .btn-apply {
            width: 100%;
            padding: 11px;
            background: var(--gradient);
            color: #fff;
            border: none;
            border-radius: var(--radius-md);
            font-size: .875rem;
            font-weight: 700;
            font-family: var(--font);
            cursor: pointer;
            transition: opacity var(--transition);
            margin-bottom: 8px;
        }

        .btn-apply:hover { opacity: .9; }

        .btn-clear {
            width: 100%;
            padding: 11px;
            background: #fff;
            color: var(--gray);
            border: 1.5px solid var(--gray-200);
            border-radius: var(--radius-md);
            font-size: .875rem;
            font-weight: 600;
            font-family: var(--font);
            cursor: pointer;
            transition: border-color var(--transition), color var(--transition);
        }

        .btn-clear:hover { border-color: var(--danger); color: var(--danger); }

        /* ── Results ─────────────────────────────────────────────── */
        .results-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            gap: 12px;
            flex-wrap: wrap;
        }

        .results-count {
            font-size: .9rem;
            font-weight: 600;
            color: var(--dark-600);
        }

        .results-count span {
            color: var(--primary);
            font-weight: 700;
        }

        /* ── Listing cards ───────────────────────────────────────── */
        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 18px;
        }

        .listing-card {
            background: #fff;
            border-radius: var(--radius-xl);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
            transition: transform var(--transition-slow), box-shadow var(--transition-slow);
            display: flex;
            flex-direction: column;
        }

        .listing-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .listing-card-img {
            height: 170px;
            background: var(--gray-100);
            overflow: hidden;
            position: relative;
            flex-shrink: 0;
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
            font-size: 2rem;
            color: var(--primary-light);
        }

        .listing-badges {
            position: absolute;
            top: 8px;
            left: 8px;
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .badge-featured {
            background: var(--warning);
            color: #fff;
            font-size: .65rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 999px;
            text-transform: uppercase;
        }

        .badge-verified {
            background: var(--success);
            color: #fff;
            font-size: .65rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 999px;
        }

        .listing-card-body {
            padding: 14px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .listing-card-business {
            font-size: .72rem;
            color: var(--gray);
            font-weight: 500;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .listing-card-title {
            font-size: .9rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: auto;
            padding-bottom: 12px;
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
            padding-top: 10px;
            border-top: 1px solid var(--gray-100);
            margin-top: 0;
        }

        .listing-price {
            font-size: .975rem;
            font-weight: 800;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--primary);
        }

        .listing-meta {
            font-size: .72rem;
            color: var(--gray-400);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* ── Business card ───────────────────────────────────────── */
        .business-card {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-xl);
            padding: 20px;
            transition: transform var(--transition-slow), box-shadow var(--transition-slow);
        }

        .business-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .business-card-header {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .business-logo {
            width: 52px;
            height: 52px;
            border-radius: var(--radius-lg);
            object-fit: cover;
            flex-shrink: 0;
            border: 1px solid var(--gray-200);
        }

        .business-logo-placeholder {
            width: 52px;
            height: 52px;
            border-radius: var(--radius-lg);
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.1rem;
            font-weight: 800;
            flex-shrink: 0;
        }

        .business-card-info {}

        .business-name {
            font-size: .975rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .verified-icon {
            color: var(--success);
            font-size: .8rem;
        }

        .business-location {
            font-size: .78rem;
            color: var(--gray);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .business-description {
            font-size: .82rem;
            color: var(--gray);
            line-height: 1.5;
            margin-bottom: 12px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .business-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 10px;
            border-top: 1px solid var(--gray-100);
        }

        .listings-count-badge {
            font-size: .75rem;
            color: var(--primary);
            font-weight: 600;
            background: var(--primary-50);
            padding: 3px 10px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* ── Empty state ─────────────────────────────────────────── */
        .empty-state {
            text-align: center;
            padding: 80px 24px;
            background: #fff;
            border-radius: var(--radius-xl);
            border: 1px solid var(--gray-200);
        }

        .empty-icon {
            font-size: 3rem;
            color: var(--gray-300);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--gray);
            font-size: .9rem;
            margin-bottom: 24px;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 24px;
            background: var(--gradient);
            color: #fff;
            border-radius: var(--radius-lg);
            font-size: .9rem;
            font-weight: 600;
            border: none;
            transition: opacity var(--transition);
        }

        .btn-primary:hover { opacity: .9; }

        /* ── Pagination ──────────────────────────────────────────── */
        .pagination-wrap {
            display: flex;
            justify-content: center;
            margin-top: 40px;
        }

        /* ── Responsive ──────────────────────────────────────────── */
        @media (max-width: 900px) {
            .search-layout { grid-template-columns: 1fr; }
            .sidebar { position: static; }
        }

        @media (max-width: 640px) {
            .search-hero { padding: 28px 16px 48px; }
            .search-layout { padding: 24px 16px; }
            .results-grid { grid-template-columns: 1fr; }
            .search-bar-wrap { flex-direction: column; border-radius: var(--radius-lg); }
            .search-bar-wrap select { border-left: none; border-top: 1px solid var(--gray-200); }
            .search-bar-wrap button[type="submit"] { border-radius: 0 0 var(--radius-lg) var(--radius-lg); }
        }
    </style>
    @endpush

    {{-- Search hero --}}
    <div class="search-hero">
        <h1>
            @if($query)
                Results for "<em style="font-style:italic;">{{ $query }}</em>"
            @else
                Browse All Listings
            @endif
        </h1>
        <form class="search-bar-wrap" action="{{ route('search') }}" method="GET">
            <input type="text" name="q" value="{{ $query }}" placeholder="Search listings, businesses…" autocomplete="off">
            <select name="type">
                <option value="listings" {{ $type === 'listings' ? 'selected' : '' }}>Listings</option>
                <option value="businesses" {{ $type === 'businesses' ? 'selected' : '' }}>Businesses</option>
            </select>
            @if($categoryId)<input type="hidden" name="category" value="{{ $categoryId }}">@endif
            @if($location)<input type="hidden" name="location" value="{{ $location }}">@endif
            @if($sort && $sort !== 'latest')<input type="hidden" name="sort" value="{{ $sort }}">@endif
            <button type="submit"><i class="fas fa-magnifying-glass"></i> Search</button>
        </form>
    </div>

    <div class="search-layout">

        {{-- ── Sidebar filters ─────────────────────────────────── --}}
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-sliders"></i> Filters</h3>
                @if($query || $categoryId || $minPrice || $maxPrice || $location || ($sort && $sort !== 'latest'))
                    <a href="{{ route('search') }}" style="font-size:.75rem; color:var(--danger); font-weight:600;">
                        <i class="fas fa-xmark"></i> Clear all
                    </a>
                @endif
            </div>

            <form class="sidebar-body" action="{{ route('search') }}" method="GET">
                @if($query)<input type="hidden" name="q" value="{{ $query }}">@endif

                {{-- Type --}}
                <div class="filter-group">
                    <span class="filter-label">Search type</span>
                    <div class="type-toggle">
                        <button type="submit" name="type" value="listings" class="type-toggle-btn {{ $type === 'listings' ? 'active' : '' }}">
                            <i class="fas fa-list"></i> Listings
                        </button>
                        <button type="submit" name="type" value="businesses" class="type-toggle-btn {{ $type === 'businesses' ? 'active' : '' }}">
                            <i class="fas fa-building"></i> Businesses
                        </button>
                    </div>
                </div>
                <input type="hidden" name="type" value="{{ $type }}" id="typeHidden">

                <div class="sidebar-divider"></div>

                {{-- Category --}}
                <div class="filter-group">
                    <label for="cat-filter" class="filter-label">Category</label>
                    <select name="category" id="cat-filter">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Price range (listings only) --}}
                @if($type === 'listings')
                <div class="filter-group">
                    <label class="filter-label">Price Range (₹)</label>
                    <div class="price-range">
                        <input type="number" name="min_price" placeholder="Min" value="{{ $minPrice }}" min="0">
                        <span>–</span>
                        <input type="number" name="max_price" placeholder="Max" value="{{ $maxPrice }}" min="0">
                    </div>
                </div>
                @endif

                {{-- Location --}}
                <div class="filter-group">
                    <label for="loc-filter" class="filter-label">Location</label>
                    <input type="text" name="location" id="loc-filter" placeholder="City or Country" value="{{ $location }}">
                </div>

                {{-- Sort --}}
                <div class="filter-group">
                    <label for="sort-filter" class="filter-label">Sort By</label>
                    <select name="sort" id="sort-filter">
                        <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Latest First</option>
                        @if($type === 'listings')
                            <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        @endif
                    </select>
                </div>

                <div class="sidebar-divider"></div>

                <button type="submit" class="btn-apply"><i class="fas fa-check"></i> Apply Filters</button>
                <a href="{{ route('search') }}" class="btn-clear" style="display:block; text-align:center; text-decoration:none;">
                    <i class="fas fa-rotate-left"></i> Clear Filters
                </a>
            </form>
        </aside>

        {{-- ── Results ──────────────────────────────────────────── --}}
        <div>
            <div class="results-header">
                <p class="results-count">
                    <span>{{ $results->total() }}</span>
                    {{ $type === 'businesses' ? 'businesses' : 'listings' }} found
                    @if($query) for "<strong>{{ $query }}</strong>"@endif
                </p>
            </div>

            @if($results->count())

                @if($type === 'businesses')
                    {{-- Business cards --}}
                    <div class="results-grid">
                        @foreach($results as $business)
                        <a href="{{ route('public.business.show', $business->slug) }}" class="business-card">
                            <div class="business-card-header">
                                @if($business->logo)
                                    <img src="{{ asset('storage/' . $business->logo) }}" alt="{{ $business->business_name }}" class="business-logo" loading="lazy">
                                @else
                                    <div class="business-logo-placeholder">
                                        {{ strtoupper(substr($business->business_name, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="business-card-info">
                                    <div class="business-name">
                                        {{ $business->business_name }}
                                        @if($business->is_verified)
                                            <i class="fas fa-circle-check verified-icon" title="Verified Business"></i>
                                        @endif
                                    </div>
                                    <div class="business-location">
                                        <i class="fas fa-location-dot"></i>
                                        {{ collect([$business->city, $business->country])->filter()->implode(', ') ?: 'India' }}
                                    </div>
                                </div>
                            </div>
                            @if($business->description)
                                <p class="business-description">{{ $business->description }}</p>
                            @endif
                            <div class="business-card-footer">
                                <span class="listings-count-badge">
                                    <i class="fas fa-list"></i>
                                    {{ $business->listings()->where('status','active')->count() }} listings
                                </span>
                                <span style="font-size:.75rem; color:var(--primary); font-weight:600;">
                                    View Profile <i class="fas fa-arrow-right"></i>
                                </span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                @else
                    {{-- Listing cards --}}
                    <div class="results-grid">
                        @foreach($results as $listing)
                        <a href="{{ route('public.listing.show', $listing->slug) }}" class="listing-card">
                            <div class="listing-card-img">
                                @php $sImgs = is_array($listing->images) ? $listing->images : (json_decode($listing->images, true) ?? []); @endphp
                                @if(count($sImgs) > 0)
                                    <img src="{{ asset('storage/' . $sImgs[0]) }}" alt="{{ $listing->title }}" loading="lazy">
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
                                        @else
                                            <span style="color:var(--success); font-size:.82rem; font-weight:600;">Enquire</span>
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
                @endif

                {{-- Pagination --}}
                @if($results->hasPages())
                    <div class="pagination-wrap">
                        {{ $results->appends(request()->query())->links() }}
                    </div>
                @endif

            @else
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-magnifying-glass"></i></div>
                    <h3>No Results Found</h3>
                    <p>
                        @if($query)
                            No {{ $type === 'businesses' ? 'businesses' : 'listings' }} matched "<strong>{{ $query }}</strong>". Try different keywords or clear your filters.
                        @else
                            No {{ $type === 'businesses' ? 'businesses' : 'listings' }} match the selected filters.
                        @endif
                    </p>
                    <a href="{{ route($type === 'businesses' ? 'search' : 'listings') }}" class="btn-primary">
                        <i class="fas fa-rotate-left"></i> Clear & Browse All
                    </a>
                </div>
            @endif
        </div>
    </div>

</x-layouts.app>
