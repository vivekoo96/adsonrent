<x-layouts.app :title="$category->name . ' Businesses & Listings - Adsonrent India'">
@push('meta')
<meta name="description" content="Find verified {{ $category->name }} businesses and listings in India. Browse {{ $listings->total() }} quality listings on Adsonrent.">
@endpush
@push('styles')
<style>
.cat-hero{background:var(--gradient);padding:3rem 1.5rem;color:white;text-align:center}
.cat-hero h1{font-size:2rem;font-weight:800;color:white;margin-bottom:.5rem}
.cat-hero p{color:rgba(255,255,255,.85);font-size:.9375rem;max-width:560px;margin:.5rem auto 0}
.cat-stats{display:flex;justify-content:center;gap:2.5rem;margin-top:1.5rem;flex-wrap:wrap}
.cat-stat-num{font-size:1.75rem;font-weight:800;color:white}
.cat-stat-label{font-size:.8125rem;color:rgba(255,255,255,.75)}
.cat-body{max-width:1400px;margin:0 auto;padding:2.5rem 1.5rem 4rem;display:flex;flex-direction:column;gap:2.5rem}
.section-hd{font-size:1.25rem;font-weight:700;margin-bottom:1.25rem;display:flex;align-items:center;gap:.5rem}
.section-hd i{color:var(--primary)}
.listing-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1.25rem}
.l-card{background:white;border:1px solid var(--gray-200);border-radius:var(--radius-2xl);overflow:hidden;transition:all var(--transition-slow);display:flex;flex-direction:column}
.l-card:hover{transform:translateY(-5px);box-shadow:var(--shadow-xl)}
.l-img{height:180px;width:100%;object-fit:cover;background:var(--gray-100)}
.l-img-ph{height:180px;background:linear-gradient(135deg,var(--primary-50),var(--gray-100));display:flex;align-items:center;justify-content:center;color:var(--gray-400);font-size:2.5rem}
.l-body{padding:1.25rem;flex:1;display:flex;flex-direction:column}
.l-biz{font-size:.6875rem;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:.08em;margin-bottom:.375rem}
.l-title{font-size:.9375rem;font-weight:600;color:var(--dark);text-decoration:none;margin-bottom:.375rem;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
a.l-title:hover{color:var(--primary)}
.l-desc{font-size:.8125rem;color:var(--gray);flex:1;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;margin-bottom:.75rem}
.l-foot{display:flex;justify-content:space-between;align-items:center;padding-top:.75rem;border-top:1px solid var(--gray-200)}
.l-price{font-size:1rem;font-weight:700;color:var(--primary)}
.l-date{font-size:.75rem;color:var(--gray-400)}
.feat-badge{display:inline-flex;align-items:center;gap:.25rem;background:linear-gradient(135deg,#f59e0b,#ef4444);color:white;font-size:.65rem;font-weight:700;padding:.15rem .5rem;border-radius:9999px;margin-bottom:.3rem}
.biz-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.25rem}
.biz-card{background:white;border:1px solid var(--gray-200);border-radius:var(--radius-2xl);padding:1.25rem;display:flex;gap:1rem;align-items:flex-start;transition:all var(--transition-slow);text-decoration:none;color:inherit}
.biz-card:hover{transform:translateY(-3px);box-shadow:var(--shadow-lg)}
.biz-logo-sm{width:52px;height:52px;border-radius:var(--radius-xl);background:var(--gray-100);display:flex;align-items:center;justify-content:center;color:var(--gray-400);font-size:1.25rem;flex-shrink:0;overflow:hidden}
.biz-logo-sm img{width:100%;height:100%;object-fit:cover}
.faq-section{background:white;border:1px solid var(--gray-200);border-radius:var(--radius-2xl);padding:2rem}
.faq-item{padding:1rem 0;border-bottom:1px solid var(--gray-200)}
.faq-item:last-child{border-bottom:none;padding-bottom:0}
.faq-q{font-size:.9375rem;font-weight:600;color:var(--dark);margin-bottom:.375rem}
.faq-a{font-size:.875rem;color:var(--gray);line-height:1.75}
</style>
@endpush

<div class="cat-hero">
    <div style="max-width:1400px;margin:0 auto;">
        @if(isset($country) || isset($city))
        <div style="font-size:.8125rem;color:rgba(255,255,255,.7);margin-bottom:.5rem;">
            <a href="{{ route('category.show', $category->slug) }}" style="color:rgba(255,255,255,.8);">{{ $category->name }}</a>
            @if(isset($country)) › <a href="{{ route('category.country', [$category->slug, $country]) }}" style="color:rgba(255,255,255,.8);">{{ $country }}</a>@endif
            @if(isset($city)) › {{ $city }}@endif
        </div>
        @endif
        <h1>
            @if(isset($city)){{ $category->name }} in {{ $city }}
            @elseif(isset($country)){{ $category->name }} in {{ $country }}
            @else{{ $category->name }}@endif
        </h1>
        <p>{{ $category->description ?? 'Browse verified businesses and quality listings in ' . $category->name . ' across India.' }}</p>
        <div class="cat-stats">
            <div class="cat-stat"><div class="cat-stat-num">{{ $listings->total() }}</div><div class="cat-stat-label">Listings</div></div>
            <div class="cat-stat"><div class="cat-stat-num">{{ $businesses->count() }}</div><div class="cat-stat-label">Verified Businesses</div></div>
        </div>
    </div>
</div>

<div class="cat-body">

    @if($businesses->count() > 0)
    <div>
        <h2 class="section-hd"><i class="fas fa-building"></i> Top Businesses in {{ $category->name }}</h2>
        <div class="biz-grid">
            @foreach($businesses as $biz)
            <a href="{{ route('public.business.show', $biz->slug) }}" class="biz-card">
                <div class="biz-logo-sm">
                    @if($biz->logo)<img src="{{ asset('storage/'.$biz->logo) }}" alt="{{ $biz->business_name }}" loading="lazy">
                    @else<i class="fas fa-building"></i>@endif
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:.9375rem;font-weight:700;color:var(--dark);margin-bottom:.25rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ $biz->business_name }}
                        @if($biz->is_verified)<i class="fas fa-check-circle" style="color:#10b981;font-size:.75rem;"></i>@endif
                    </div>
                    @if($biz->city)<div style="font-size:.8125rem;color:var(--gray);"><i class="fas fa-map-marker-alt" style="font-size:.7rem;color:var(--primary);"></i> {{ $biz->city }}{{ $biz->country ? ', '.$biz->country : '' }}</div>@endif
                    <div style="font-size:.75rem;color:var(--gray-400);margin-top:.25rem;">{{ $biz->listings()->where('status','active')->count() }} listing(s)</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    <div>
        <h2 class="section-hd"><i class="fas fa-list"></i>
            Listings @if(isset($city))in {{ $city }}@elseif(isset($country))in {{ $country }}@else in {{ $category->name }}@endif
        </h2>

        @if($listings->count() > 0)
        <div class="listing-grid">
            @foreach($listings as $listing)
            @php $imgs = json_decode($listing->images, true) ?? []; $img = $imgs[0] ?? null; @endphp
            <div class="l-card">
                <a href="{{ route('public.listing.show', $listing->slug) }}">
                    @if($img)<img src="{{ asset('storage/'.$img) }}" class="l-img" alt="{{ $listing->title }}" loading="lazy">
                    @else<div class="l-img-ph"><i class="fas fa-image"></i></div>@endif
                </a>
                <div class="l-body">
                    <div class="l-biz">{{ $listing->businessProfile->business_name ?? '' }}
                        @if($listing->businessProfile->is_verified ?? false)<i class="fas fa-check-circle" style="color:#10b981;font-size:.7rem;"></i>@endif
                    </div>
                    @if($listing->is_featured)<div class="feat-badge"><i class="fas fa-star" style="font-size:.6rem;"></i> Featured</div>@endif
                    <a href="{{ route('public.listing.show', $listing->slug) }}" class="l-title">{{ $listing->title }}</a>
                    <p class="l-desc">{{ Str::limit(strip_tags($listing->description), 90) }}</p>
                    <div class="l-foot">
                        <div class="l-price">{{ $listing->price ? '₹' . number_format($listing->price, 0) : 'Contact' }}</div>
                        <div class="l-date">{{ $listing->created_at->diffForHumans() }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @if($listings->hasPages())
        <div style="margin-top:2rem;display:flex;justify-content:center;">{{ $listings->withQueryString()->links() }}</div>
        @endif
        @else
        <div style="text-align:center;padding:3rem;background:white;border-radius:var(--radius-2xl);border:2px dashed var(--gray-300);">
            <i class="fas fa-search" style="font-size:2rem;color:var(--gray-400);display:block;margin-bottom:1rem;"></i>
            <p style="color:var(--gray);">No listings found in this category yet.</p>
            <a href="{{ route('listings.create') }}" style="display:inline-block;margin-top:1rem;background:var(--gradient);color:white;padding:.625rem 1.25rem;border-radius:var(--radius-lg);font-weight:700;font-size:.875rem;">Be the First to List</a>
        </div>
        @endif
    </div>

    <div class="faq-section">
        <h2 class="section-hd"><i class="fas fa-question-circle"></i> Frequently Asked Questions about {{ $category->name }}</h2>
        <div class="faq-item"><div class="faq-q">What types of {{ $category->name }} businesses are listed?</div><div class="faq-a">Adsonrent lists verified {{ $category->name }} businesses from across India — manufacturers, service providers, wholesalers, and more. All are manually reviewed before approval.</div></div>
        <div class="faq-item"><div class="faq-q">How do I contact a {{ $category->name }} business?</div><div class="faq-a">Click any listing to view full details. You can contact businesses via email, phone, or the inquiry form. Pro & Elite members see direct contact details.</div></div>
        <div class="faq-item"><div class="faq-q">Are these {{ $category->name }} businesses verified?</div><div class="faq-a">Businesses showing a green ✓ Verified badge have been manually verified by our team. All listings go through quality review before approval.</div></div>
        <div class="faq-item"><div class="faq-q">How do I list my {{ $category->name }} business on Adsonrent?</div><div class="faq-a">Register free, create your business profile, and submit your first listing. Free plan includes 1 listing. Upgrade to Pro or Elite for more listings and featured placement.</div></div>
        <div class="faq-item"><div class="faq-q">Is Adsonrent free for {{ $category->name }} businesses?</div><div class="faq-a">Yes! Adsonrent is free to join and includes 1 listing. Premium plans offer more listings, featured placement, and the Verified badge for better visibility.</div></div>
    </div>

</div>
</x-layouts.app>
