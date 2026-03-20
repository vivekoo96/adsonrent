<x-layouts.app :title="$business->business_name . ' – ' . settings('site_name', 'Adsonrent')">

    @push('meta')
        <meta name="description" content="{{ Str::limit(strip_tags($business->description), 160) }}">
        <meta property="og:title" content="{{ $business->business_name }}">
        <meta property="og:description" content="{{ Str::limit(strip_tags($business->description), 160) }}">
        @if($business->logo)
            <meta property="og:image" content="{{ asset('storage/' . $business->logo) }}">
        @endif
    @endpush

    @push('meta')
        @if(!empty($localBusinessSchema))<script type="application/ld+json">{!! json_encode($localBusinessSchema, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) !!}</script>@endif
        @if(!empty($faqSchema))<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) !!}</script>@endif
        @if(!empty($breadcrumbSchema))<script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) !!}</script>@endif
    @endpush

    @push('styles')
    <style>
        /* ── Cover ───────────────────────────────────────────────── */
        .cover-section {
            position: relative;
            height: 300px;
            background: var(--gradient);
            overflow: hidden;
        }

        .cover-section img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cover-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, transparent 40%, rgba(0,0,0,.45));
        }

        /* ── Profile card ────────────────────────────────────────── */
        .profile-card-outer {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .profile-card {
            background: #fff;
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-xl);
            padding: 24px 28px;
            margin-top: -80px;
            position: relative;
            z-index: 10;
            border: 1px solid var(--gray-200);
        }

        .profile-card-inner {
            display: flex;
            align-items: flex-start;
            gap: 24px;
            flex-wrap: wrap;
        }

        .profile-logo-wrap {
            flex-shrink: 0;
        }

        .profile-logo {
            width: 88px;
            height: 88px;
            border-radius: var(--radius-xl);
            object-fit: cover;
            border: 3px solid #fff;
            box-shadow: var(--shadow-md);
        }

        .profile-logo-placeholder {
            width: 88px;
            height: 88px;
            border-radius: var(--radius-xl);
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 2.2rem;
            font-weight: 800;
            border: 3px solid #fff;
            box-shadow: var(--shadow-md);
        }

        .profile-info {
            flex: 1;
            min-width: 200px;
        }

        .profile-name-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 6px;
        }

        .profile-name {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--dark);
            line-height: 1.2;
        }

        .verified-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            border-radius: 999px;
            padding: 3px 10px;
            font-size: .75rem;
            font-weight: 700;
        }

        .profile-categories {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 12px;
        }

        .cat-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            background: var(--primary-50);
            color: var(--primary);
            border-radius: 999px;
            font-size: .75rem;
            font-weight: 600;
        }

        .profile-meta {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .profile-meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: .8rem;
            color: var(--gray);
        }

        .profile-meta-item i { color: var(--primary); }

        .profile-social {
            display: flex;
            gap: 8px;
            margin-left: auto;
            align-items: flex-start;
        }

        .social-btn {
            width: 36px;
            height: 36px;
            border-radius: var(--radius-md);
            border: 1.5px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .9rem;
            color: var(--gray);
            transition: border-color var(--transition), color var(--transition), background var(--transition);
        }

        .social-btn:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-50); }
        .social-btn.whatsapp:hover { border-color: #16a34a; color: #16a34a; background: #dcfce7; }

        /* ── Body layout ──────────────────────────────────────────── */
        .body-layout {
            max-width: 1280px;
            margin: 0 auto;
            padding: 32px 24px 64px;
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 28px;
            align-items: start;
        }

        /* ── Cards ───────────────────────────────────────────────── */
        .card {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-xl);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .card:last-child { margin-bottom: 0; }

        .card-header {
            padding: 14px 20px;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-header h2 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--dark);
        }

        .card-icon {
            width: 30px;
            height: 30px;
            border-radius: var(--radius-md);
            background: var(--primary-50);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: .8rem;
        }

        .card-body { padding: 20px; }

        /* About text */
        .about-text {
            font-size: .9rem;
            line-height: 1.8;
            color: var(--dark-600);
            white-space: pre-wrap;
        }

        /* ── Listing rows ────────────────────────────────────────── */
        .listing-row {
            display: flex;
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid var(--gray-100);
            align-items: flex-start;
            transition: background var(--transition);
        }

        .listing-row:first-child { padding-top: 0; }
        .listing-row:last-child { border-bottom: none; padding-bottom: 0; }
        .listing-row:hover { background: var(--gray-100); border-radius: var(--radius-md); padding-left: 8px; padding-right: 8px; margin: 0 -8px; }

        .listing-row-thumb {
            width: 72px;
            height: 60px;
            border-radius: var(--radius-md);
            overflow: hidden;
            flex-shrink: 0;
            background: var(--gray-100);
        }

        .listing-row-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .listing-row-thumb-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--primary-50), var(--primary-100));
            font-size: 1.1rem;
            color: var(--primary-light);
        }

        .listing-row-info { flex: 1; min-width: 0; }

        .listing-row-title {
            font-size: .9rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 4px;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .listing-row-desc {
            font-size: .78rem;
            color: var(--gray);
            margin-bottom: 6px;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .listing-row-price {
            font-size: .9rem;
            font-weight: 800;
            color: var(--primary);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .listing-row-arrow {
            color: var(--gray-300);
            font-size: .9rem;
            flex-shrink: 0;
            align-self: center;
            transition: color var(--transition), transform var(--transition);
        }

        .listing-row:hover .listing-row-arrow {
            color: var(--primary);
            transform: translateX(3px);
        }

        /* ── Sidebar ─────────────────────────────────────────────── */
        .contact-card {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-xl);
            overflow: hidden;
            margin-bottom: 20px;
            position: sticky;
            top: calc(var(--header-h) + 16px);
        }

        .contact-card-header {
            padding: 14px 20px;
            background: var(--primary-50);
            border-bottom: 1px solid var(--primary-100);
        }

        .contact-card-header h3 {
            font-size: .9rem;
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .contact-card-body { padding: 16px 20px; }

        .contact-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid var(--gray-100);
            font-size: .875rem;
        }

        .contact-row:last-of-type { border-bottom: none; }

        .contact-icon {
            width: 34px;
            height: 34px;
            border-radius: var(--radius-md);
            background: var(--primary-50);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: .8rem;
            flex-shrink: 0;
        }

        .contact-icon.green { background: #dcfce7; color: #16a34a; }

        .contact-row-text {
            color: var(--dark-600);
            font-weight: 500;
            word-break: break-all;
        }

        .contact-row-text a {
            color: var(--dark-600);
            transition: color var(--transition);
        }

        .contact-row-text a:hover { color: var(--primary); }

        .btn-inquiry {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 12px;
            background: var(--gradient);
            color: #fff;
            border: none;
            border-radius: var(--radius-md);
            font-size: .875rem;
            font-weight: 700;
            font-family: var(--font);
            cursor: pointer;
            margin-top: 16px;
            transition: opacity var(--transition), transform var(--transition);
            text-align: center;
        }

        .btn-inquiry:hover { opacity: .9; transform: translateY(-1px); }

        /* ── Reviews ─────────────────────────────────────────────── */
        .review-card {
            padding: 16px 0;
            border-bottom: 1px solid var(--gray-100);
        }

        .review-card:last-child { border-bottom: none; }

        .review-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 8px;
            gap: 12px;
        }

        .reviewer-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .reviewer-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: .875rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .reviewer-name {
            font-size: .875rem;
            font-weight: 700;
            color: var(--dark);
        }

        .review-date {
            font-size: .75rem;
            color: var(--gray);
        }

        .stars {
            color: var(--warning);
            font-size: .875rem;
            letter-spacing: 1px;
        }

        .review-title {
            font-size: .875rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .review-comment {
            font-size: .85rem;
            color: var(--dark-600);
            line-height: 1.6;
        }

        /* ── Pagination ──────────────────────────────────────────── */
        .pagination-wrap {
            display: flex;
            justify-content: center;
            margin-top: 24px;
        }

        /* ── Inquiry modal ───────────────────────────────────────── */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .modal-box {
            background: #fff;
            border-radius: var(--radius-2xl);
            max-width: 480px;
            width: 100%;
            padding: 28px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .modal-header h3 { font-size: 1.1rem; font-weight: 800; color: var(--dark); }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.25rem;
            color: var(--gray);
            cursor: pointer;
            padding: 4px;
            border-radius: var(--radius-sm);
            transition: color var(--transition);
        }

        .modal-close:hover { color: var(--danger); }

        .form-group { margin-bottom: 14px; }

        .form-label {
            display: block;
            font-size: .8rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid var(--gray-200);
            border-radius: var(--radius-md);
            font-size: .875rem;
            font-family: var(--font);
            color: var(--dark);
            outline: none;
            transition: border-color var(--transition);
        }

        .form-control:focus { border-color: var(--primary); }

        textarea.form-control { resize: vertical; min-height: 100px; }

        /* ── Review form ─────────────────────────────────────────── */
        .star-rating { display: flex; gap: 4px; margin-bottom: 4px; }
        .star-rating input[type="radio"] { display: none; }
        .star-rating label {
            font-size: 1.3rem;
            color: var(--gray-300);
            cursor: pointer;
            transition: color var(--transition);
        }
        .star-rating input:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label { color: var(--warning); }
        .star-rating { flex-direction: row-reverse; }
        .star-rating label:hover, .star-rating label:hover ~ label { color: var(--warning); }
        .star-rating input:checked ~ label { color: var(--warning); }

        @media (max-width: 900px) {
            .body-layout { grid-template-columns: 1fr; }
            .contact-card { position: static; }
            .profile-social { margin-left: 0; width: 100%; }
        }

        @media (max-width: 640px) {
            .cover-section { height: 200px; }
            .profile-card { padding: 16px; margin-top: -56px; }
            .profile-name { font-size: 1.2rem; }
            .body-layout { padding: 20px 16px 48px; }
            .profile-card-outer { padding: 0 16px; }
        }
    </style>
    @endpush

    {{-- ── Cover image ─────────────────────────────────────────── --}}
    <div class="cover-section">
        @if($business->cover_image)
            <img src="{{ asset('storage/' . $business->cover_image) }}" alt="{{ $business->business_name }} cover" loading="eager">
        @endif
        <div class="cover-overlay"></div>
    </div>

    {{-- ── Floating profile card ─────────────────────────────────── --}}
    <div class="profile-card-outer">
        <div class="profile-card">
            <div class="profile-card-inner">
                {{-- Logo --}}
                <div class="profile-logo-wrap">
                    @if($business->logo)
                        <img src="{{ asset('storage/' . $business->logo) }}" alt="{{ $business->business_name }}" class="profile-logo" loading="eager">
                    @else
                        <div class="profile-logo-placeholder">
                            {{ strtoupper(substr($business->business_name, 0, 1)) }}
                        </div>
                    @endif
                </div>

                {{-- Info --}}
                <div class="profile-info">
                    <div class="profile-name-row">
                        <span class="profile-name">{{ $business->business_name }}</span>
                        @if($business->is_verified)
                            <span class="verified-badge">
                                <i class="fas fa-circle-check"></i> Verified
                            </span>
                        @endif
                    </div>

                    @if($business->categories->count())
                    <div class="profile-categories">
                        @foreach($business->categories as $cat)
                            <a href="{{ route('category.show', $cat->slug) }}" class="cat-badge">
                                @if($cat->icon)<i class="{{ str_starts_with($cat->icon, 'fa') ? $cat->icon : 'fas fa-'.$cat->icon }}"></i>@endif
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                    @endif

                    <div class="profile-meta">
                        @if($business->city || $business->country)
                        <span class="profile-meta-item">
                            <i class="fas fa-location-dot"></i>
                            {{ collect([$business->city, $business->country])->filter()->implode(', ') }}
                        </span>
                        @endif

                        <span class="profile-meta-item">
                            <i class="fas fa-calendar-days"></i>
                            Member since {{ $business->created_at->format('Y') }}
                        </span>

                        <span class="profile-meta-item">
                            <i class="fas fa-eye"></i>
                            {{ number_format($business->views_count) }} views
                        </span>

                        @if($business->years_in_business)
                        <span class="profile-meta-item">
                            <i class="fas fa-building"></i>
                            {{ $business->years_in_business }} yrs in business
                        </span>
                        @endif
                    </div>
                </div>

                {{-- Social links --}}
                <div class="profile-social">
                    @if($business->website)
                        <a href="{{ $business->website }}" target="_blank" rel="noopener" class="social-btn" title="Website">
                            <i class="fas fa-globe"></i>
                        </a>
                    @endif
                    @if($business->whatsapp_link)
                        <a href="{{ $business->whatsapp_link }}" target="_blank" rel="noopener" class="social-btn whatsapp" title="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    @endif
                    @if($business->facebook_link)
                        <a href="{{ $business->facebook_link }}" target="_blank" rel="noopener" class="social-btn" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    @endif
                    @if($business->instagram_link)
                        <a href="{{ $business->instagram_link }}" target="_blank" rel="noopener" class="social-btn" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                    @endif
                    @if($business->linkedin_link)
                        <a href="{{ $business->linkedin_link }}" target="_blank" rel="noopener" class="social-btn" title="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    @endif
                    @if($business->twitter_link)
                        <a href="{{ $business->twitter_link }}" target="_blank" rel="noopener" class="social-btn" title="Twitter / X">
                            <i class="fab fa-x-twitter"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ── Body ──────────────────────────────────────────────────── --}}
    <div class="body-layout">

        {{-- ── Main column ─────────────────────────────────────── --}}
        <div>
            {{-- About --}}
            @if($business->description)
            <div class="card">
                <div class="card-header">
                    <div class="card-icon"><i class="fas fa-circle-info"></i></div>
                    <h2>About {{ $business->business_name }}</h2>
                </div>
                <div class="card-body">
                    <div class="about-text">{{ $business->description }}</div>
                </div>
            </div>
            @endif

            {{-- Products & Services (active listings) --}}
            @if($activeListings->count())
            <div class="card">
                <div class="card-header">
                    <div class="card-icon"><i class="fas fa-briefcase"></i></div>
                    <h2>Products &amp; Services</h2>
                    <span style="margin-left:auto; font-size:.75rem; color:var(--gray);">{{ $activeListings->total() }} total</span>
                </div>
                <div class="card-body" style="padding-top:8px; padding-bottom:8px;">
                    @foreach($activeListings as $listing)
                    <a href="{{ route('public.listing.show', $listing->slug) }}" class="listing-row">
                        <div class="listing-row-thumb">
                            @if($listing->images && count($listing->images) > 0)
                                <img src="{{ asset('storage/' . $listing->images[0]) }}" alt="{{ $listing->title }}" loading="lazy">
                            @else
                                <div class="listing-row-thumb-placeholder"><i class="fas fa-image"></i></div>
                            @endif
                        </div>
                        <div class="listing-row-info">
                            <div class="listing-row-title">{{ $listing->title }}</div>
                            @if($listing->description)
                                <div class="listing-row-desc">{{ Str::limit(strip_tags($listing->description), 80) }}</div>
                            @endif
                            <div class="listing-row-price">
                                @if($listing->price)
                                    ₹{{ number_format($listing->price) }}
                                    @if($listing->price_type && $listing->price_type !== 'fixed')
                                        <span style="font-size:.72rem; font-weight:500; color:var(--gray);">/ {{ str_replace('_', ' ', $listing->price_type) }}</span>
                                    @endif
                                @else
                                    <span style="color:var(--success); font-size:.82rem;">Contact for Price</span>
                                @endif
                            </div>
                        </div>
                        <i class="fas fa-arrow-right listing-row-arrow"></i>
                    </a>
                    @endforeach
                </div>

                @if($activeListings->hasPages())
                <div style="padding:12px 20px; border-top:1px solid var(--gray-100);">
                    <div class="pagination-wrap" style="margin:0;">
                        {{ $activeListings->links() }}
                    </div>
                </div>
                @endif
            </div>
            @endif

            {{-- Reviews --}}
            @if(isset($reviews) && $reviews->count())
            <div class="card">
                <div class="card-header">
                    <div class="card-icon"><i class="fas fa-star"></i></div>
                    <h2>Customer Reviews</h2>
                    <span style="margin-left:auto; display:flex; align-items:center; gap:6px;">
                        <span style="font-size:.875rem; font-weight:800; color:var(--warning);">{{ $business->getAverageRating() }}</span>
                        <span style="font-size:.75rem; color:var(--gray);">({{ $business->getReviewCount() }} reviews)</span>
                    </span>
                </div>
                <div class="card-body" style="padding-top:8px; padding-bottom:8px;">
                    @foreach($reviews as $review)
                    <div class="review-card">
                        <div class="review-header">
                            <div class="reviewer-info">
                                <div class="reviewer-avatar">
                                    {{ strtoupper(substr($review->user->name ?? 'A', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="reviewer-name">{{ $review->user->name ?? 'Anonymous' }}</div>
                                    <div class="review-date">{{ $review->created_at->format('d M Y') }}</div>
                                </div>
                            </div>
                            <div class="stars">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                        <i class="fas fa-star"></i>
                                    @else
                                        <i class="far fa-star"></i>
                                    @endif
                                @endfor
                            </div>
                        </div>
                        @if($review->title)
                            <div class="review-title">{{ $review->title }}</div>
                        @endif
                        @if($review->comment)
                            <p class="review-comment">{{ $review->comment }}</p>
                        @endif
                    </div>
                    @endforeach
                </div>

                @if($reviews->hasPages())
                <div style="padding:12px 20px; border-top:1px solid var(--gray-100);">
                    <div class="pagination-wrap" style="margin:0;">
                        {{ $reviews->links() }}
                    </div>
                </div>
                @endif
            </div>
            @endif

            {{-- Leave a review (auth users only) --}}
            @auth
            <div class="card">
                <div class="card-header">
                    <div class="card-icon"><i class="fas fa-pen"></i></div>
                    <h2>Write a Review</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('reviews.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="business_profile_id" value="{{ $business->id }}">
                        <div class="form-group">
                            <label class="form-label">Rating</label>
                            <div class="star-rating">
                                @for($i = 5; $i >= 1; $i--)
                                    <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}" {{ old('rating') == $i ? 'checked' : '' }}>
                                    <label for="star{{ $i }}" title="{{ $i }} stars"><i class="fas fa-star"></i></label>
                                @endfor
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="review-title">Review Title</label>
                            <input type="text" name="title" id="review-title" class="form-control" placeholder="Summarise your experience" value="{{ old('title') }}" maxlength="150">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="review-comment">Your Review</label>
                            <textarea name="comment" id="review-comment" class="form-control" rows="4" placeholder="Share your experience with this business…">{{ old('comment') }}</textarea>
                        </div>
                        <button type="submit" style="padding:11px 28px; background:var(--gradient); color:#fff; border:none; border-radius:var(--radius-md); font-size:.875rem; font-weight:700; font-family:var(--font); cursor:pointer;">
                            <i class="fas fa-paper-plane"></i> Submit Review
                        </button>
                    </form>
                </div>
            </div>
            @endauth
        </div>

        {{-- ── Sidebar ──────────────────────────────────────────── --}}
        <div>
            <div class="contact-card">
                <div class="contact-card-header">
                    <h3><i class="fas fa-address-card"></i> Contact Information</h3>
                </div>
                <div class="contact-card-body">
                    @if($business->phone)
                    <div class="contact-row">
                        <div class="contact-icon"><i class="fas fa-phone"></i></div>
                        <div class="contact-row-text">
                            <a href="tel:{{ $business->phone }}">{{ $business->phone }}</a>
                        </div>
                    </div>
                    @endif

                    @if($business->email)
                    <div class="contact-row">
                        <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                        <div class="contact-row-text">
                            <a href="mailto:{{ $business->email }}">{{ $business->email }}</a>
                        </div>
                    </div>
                    @endif

                    @if($business->website)
                    <div class="contact-row">
                        <div class="contact-icon"><i class="fas fa-globe"></i></div>
                        <div class="contact-row-text">
                            <a href="{{ $business->website }}" target="_blank" rel="noopener">
                                {{ parse_url($business->website, PHP_URL_HOST) ?? $business->website }}
                            </a>
                        </div>
                    </div>
                    @endif

                    @if($business->address || $business->city)
                    <div class="contact-row">
                        <div class="contact-icon"><i class="fas fa-location-dot"></i></div>
                        <div class="contact-row-text">
                            {{ collect([$business->address, $business->city, $business->state, $business->country])->filter()->implode(', ') }}
                        </div>
                    </div>
                    @endif

                    @if($business->whatsapp_link)
                    <div class="contact-row">
                        <div class="contact-icon green"><i class="fab fa-whatsapp"></i></div>
                        <div class="contact-row-text">
                            <a href="{{ $business->whatsapp_link }}" target="_blank" rel="noopener">Chat on WhatsApp</a>
                        </div>
                    </div>
                    @endif

                    <button class="btn-inquiry" onclick="document.getElementById('inquiryModal').style.display='flex'">
                        <i class="fas fa-paper-plane"></i> Send Inquiry
                    </button>
                </div>
            </div>

            {{-- Business details card --}}
            <div class="card">
                <div class="card-header">
                    <div class="card-icon"><i class="fas fa-info"></i></div>
                    <h2>Business Details</h2>
                </div>
                <div class="card-body" style="padding-top:10px; padding-bottom:10px;">
                    @if($business->business_type)
                    <div class="contact-row">
                        <div class="contact-icon"><i class="fas fa-tag"></i></div>
                        <div>
                            <div style="font-size:.72rem; color:var(--gray);">Business Type</div>
                            <div style="font-size:.85rem; font-weight:600; color:var(--dark); text-transform:capitalize;">{{ str_replace('_', ' ', $business->business_type) }}</div>
                        </div>
                    </div>
                    @endif
                    @if($business->years_in_business)
                    <div class="contact-row">
                        <div class="contact-icon"><i class="fas fa-clock-rotate-left"></i></div>
                        <div>
                            <div style="font-size:.72rem; color:var(--gray);">Years in Business</div>
                            <div style="font-size:.85rem; font-weight:600; color:var(--dark);">{{ $business->years_in_business }} years</div>
                        </div>
                    </div>
                    @endif
                    <div class="contact-row">
                        <div class="contact-icon"><i class="fas fa-list"></i></div>
                        <div>
                            <div style="font-size:.72rem; color:var(--gray);">Active Listings</div>
                            <div style="font-size:.85rem; font-weight:600; color:var(--dark);">{{ $activeListings->total() }}</div>
                        </div>
                    </div>
                    @if($business->is_verified)
                    <div class="contact-row" style="border-bottom:none;">
                        <div class="contact-icon" style="background:#ecfdf5; color:#065f46;"><i class="fas fa-shield-halved"></i></div>
                        <div style="font-size:.85rem; font-weight:700; color:#065f46;">Verified Business</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ── Inquiry Modal ─────────────────────────────────────────── --}}
    <div class="modal-overlay" id="inquiryModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3><i class="fas fa-paper-plane" style="color:var(--primary);"></i> Send Inquiry to {{ $business->business_name }}</h3>
                <button class="modal-close" onclick="document.getElementById('inquiryModal').style.display='none'">&times;</button>
            </div>
            <form action="{{ route('inquiry.store') }}" method="POST">
                @csrf
                <input type="hidden" name="business_profile_id" value="{{ $business->id }}">

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                    <div class="form-group">
                        <label class="form-label" for="inq-name">Your Name *</label>
                        <input type="text" name="name" id="inq-name" class="form-control" placeholder="Full name" required value="{{ auth()->user()->name ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="inq-phone">Phone</label>
                        <input type="tel" name="phone" id="inq-phone" class="form-control" placeholder="+91 XXXXX XXXXX">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="inq-email">Email Address *</label>
                    <input type="email" name="email" id="inq-email" class="form-control" placeholder="you@example.com" required value="{{ auth()->user()->email ?? '' }}">
                </div>

                <div class="form-group">
                    <label class="form-label" for="inq-subject">Subject</label>
                    <input type="text" name="subject" id="inq-subject" class="form-control" placeholder="What are you interested in?">
                </div>

                <div class="form-group">
                    <label class="form-label" for="inq-message">Message *</label>
                    <textarea name="message" id="inq-message" class="form-control" rows="4" required placeholder="Describe your requirement or question…"></textarea>
                </div>

                <button type="submit" class="btn-inquiry" style="margin-top:0;">
                    <i class="fas fa-paper-plane"></i> Send Inquiry
                </button>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        // Close modal on backdrop click
        document.getElementById('inquiryModal').addEventListener('click', function(e) {
            if (e.target === this) this.style.display = 'none';
        });

        // Close on Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.getElementById('inquiryModal').style.display = 'none';
            }
        });
    </script>
    @endpush

</x-layouts.app>
