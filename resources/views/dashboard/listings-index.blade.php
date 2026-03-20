@extends('layouts.dashboard')

@section('title', 'My Listings')

@section('content')

@php
    $user           = auth()->user();
    $listings       = $user->listings()->with('businessProfile', 'category')->latest()->get();
    $canCreateMore  = !$user->isFreeMember() || $user->listings()->where('status', 'active')->count() < 1;
@endphp

<style>
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
    }

    .page-header h1 { font-size: 1.4rem; font-weight: 700; color: var(--dark); }
    .page-header p  { font-size: .875rem; color: var(--gray); margin-top: 2px; }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: var(--gradient);
        color: #fff;
        border: none;
        border-radius: var(--radius-md);
        font-size: .875rem;
        font-weight: 600;
        text-decoration: none;
        transition: opacity var(--transition), transform var(--transition);
        white-space: nowrap;
    }

    .btn-primary:hover { opacity: .9; transform: translateY(-1px); }

    .upgrade-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 18px;
        background: linear-gradient(135deg, #fffbeb, #fef3c7);
        border: 1px solid #fde68a;
        border-radius: var(--radius-md);
        font-size: .875rem;
        color: #92400e;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .upgrade-banner-left { display: flex; align-items: center; gap: 10px; }

    .listing-cards {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 16px;
    }

    .listing-card {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        transition: box-shadow var(--transition), transform var(--transition);
    }

    .listing-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    .listing-card-img {
        height: 140px;
        background: var(--gray-100);
        position: relative;
        overflow: hidden;
    }

    .listing-card-img img { width: 100%; height: 100%; object-fit: cover; }

    .listing-card-img-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--primary-50), #f5f3ff);
        color: var(--primary);
        font-size: 2rem;
        opacity: .5;
    }

    .listing-card-badges {
        position: absolute;
        top: 10px;
        left: 10px;
        display: flex;
        gap: 6px;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 99px;
        font-size: .72rem;
        font-weight: 600;
    }

    .badge-active   { background: #ecfdf5; color: #065f46; }
    .badge-pending  { background: #fffbeb; color: #92400e; }
    .badge-draft    { background: rgba(255,255,255,.85); color: var(--gray); }
    .badge-rejected { background: #fef2f2; color: #991b1b; }
    .badge-expired  { background: #f5f3ff; color: #5b21b6; }
    .badge-featured { background: rgba(245,158,11,.9); color: #fff; }
    .badge-service  { background: rgba(37,99,235,.9); color: #fff; }
    .badge-product  { background: rgba(16,185,129,.9); color: #fff; }

    .listing-card-body { padding: 16px; }

    .listing-card-title {
        font-size: .9rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 4px;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .listing-card-business {
        font-size: .78rem;
        color: var(--gray);
        margin-bottom: 10px;
    }

    .listing-card-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 12px;
    }

    .listing-card-price {
        font-size: .9rem;
        font-weight: 700;
        color: var(--dark);
    }

    .listing-card-views {
        font-size: .78rem;
        color: var(--gray);
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .listing-card-actions {
        display: flex;
        gap: 8px;
        border-top: 1px solid var(--gray-100);
        padding-top: 12px;
    }

    .btn-sm {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 7px 10px;
        border-radius: var(--radius-md);
        font-size: .78rem;
        font-weight: 600;
        border: 1.5px solid var(--gray-200);
        background: #fff;
        color: var(--dark-600);
        cursor: pointer;
        text-decoration: none;
        transition: background var(--transition), border-color var(--transition), color var(--transition);
    }

    .btn-sm:hover { background: var(--gray-100); }
    .btn-sm-edit:hover  { background: var(--primary-50); border-color: var(--primary); color: var(--primary); }
    .btn-sm-del:hover   { background: #fef2f2; border-color: var(--danger); color: var(--danger); }
    .btn-sm-view:hover  { background: #ecfdf5; border-color: var(--success); color: var(--success); }

    .empty-state {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        padding: 56px 32px;
        text-align: center;
        box-shadow: var(--shadow-sm);
    }

    .empty-icon {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: var(--primary-50);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        color: var(--primary);
        margin: 0 auto 20px;
    }

    .empty-state h2 { font-size: 1.1rem; font-weight: 700; color: var(--dark); margin-bottom: 8px; }
    .empty-state p  { font-size: .875rem; color: var(--gray); margin-bottom: 20px; }

    @media (max-width: 600px) { .listing-cards { grid-template-columns: 1fr; } }
</style>

<div class="page-header">
    <div>
        <h1>My Listings</h1>
        <p>{{ $listings->count() }} total {{ Str::plural('listing', $listings->count()) }}</p>
    </div>
    @if($canCreateMore)
        <a href="{{ route('dashboard/listings.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i> Create Listing
        </a>
    @endif
</div>

@if(!$canCreateMore)
    <div class="upgrade-banner">
        <div class="upgrade-banner-left">
            <i class="fas fa-crown" style="font-size:1.2rem;"></i>
            <div>
                <strong>Free plan limit reached.</strong>
                Upgrade to create unlimited listings.
            </div>
        </div>
        <a href="{{ route('dashboard.membership') }}" style="display:inline-flex; align-items:center; gap:6px; padding:8px 16px; background:#f59e0b; color:#fff; border-radius:var(--radius-md); font-size:.8rem; font-weight:600; text-decoration:none; white-space:nowrap;">
            <i class="fas fa-crown"></i> Upgrade Plan
        </a>
    </div>
@endif

@if($listings->isEmpty())
    <div class="empty-state">
        <div class="empty-icon"><i class="fas fa-list-ul"></i></div>
        <h2>No Listings Yet</h2>
        <p>Create your first listing to showcase your products or services.</p>
        @if($canCreateMore)
            <a href="{{ route('dashboard/listings.create') }}" class="btn-primary" style="width:fit-content; margin:0 auto;">
                <i class="fas fa-plus"></i> Create Listing
            </a>
        @endif
    </div>
@else
    <div class="listing-cards">
        @foreach($listings as $listing)
        @php
            $images = is_array($listing->images) ? $listing->images : (json_decode($listing->images, true) ?? []);
            $thumb  = count($images) > 0 ? $images[0] : null;
            $st     = $listing->status;
            $bc     = match($st) {
                'active'   => 'badge-active',
                'pending'  => 'badge-pending',
                'rejected' => 'badge-rejected',
                'expired'  => 'badge-expired',
                default    => 'badge-draft',
            };
        @endphp
        <div class="listing-card">
            <div class="listing-card-img">
                @if($thumb)
                    <img src="{{ Storage::url($thumb) }}" alt="{{ $listing->title }}">
                @else
                    <div class="listing-card-img-placeholder">
                        <i class="fas fa-{{ $listing->type === 'product' ? 'box' : 'briefcase' }}"></i>
                    </div>
                @endif
                <div class="listing-card-badges">
                    <span class="badge {{ $listing->type === 'product' ? 'badge-product' : 'badge-service' }}">
                        {{ ucfirst($listing->type) }}
                    </span>
                    @if($listing->is_featured)
                        <span class="badge badge-featured"><i class="fas fa-star" style="font-size:.65rem;"></i> Featured</span>
                    @endif
                </div>
            </div>
            <div class="listing-card-body">
                <div class="listing-card-title">{{ $listing->title }}</div>
                <div class="listing-card-business">
                    <i class="fas fa-building" style="opacity:.5; font-size:.7rem; margin-right:3px;"></i>
                    {{ optional($listing->businessProfile)->business_name ?? '—' }}
                </div>
                <div style="margin-bottom:10px;">
                    <span class="badge {{ $bc }}">{{ ucfirst($st) }}</span>
                </div>
                <div class="listing-card-meta">
                    <div class="listing-card-price">
                        @if($listing->price)
                            &#8377;{{ number_format($listing->price, 2) }}
                            @if($listing->price_type && $listing->price_type !== 'fixed')
                                <span style="font-size:.72rem; color:var(--gray); font-weight:400;">({{ $listing->price_type }})</span>
                            @endif
                        @else
                            <span style="color:var(--gray); font-weight:400; font-size:.8rem;">Price on request</span>
                        @endif
                    </div>
                    <div class="listing-card-views">
                        <i class="fas fa-eye" style="font-size:.7rem;"></i> {{ number_format($listing->views_count ?? 0) }}
                    </div>
                </div>
                <div class="listing-card-actions">
                    <a href="{{ route('dashboard/listings.edit', $listing) }}" class="btn-sm btn-sm-edit">
                        <i class="fas fa-pen"></i> Edit
                    </a>
                    @if($listing->status === 'active')
                        <a href="{{ route('public.listing.show', $listing->slug) }}" target="_blank" class="btn-sm btn-sm-view">
                            <i class="fas fa-eye"></i>
                        </a>
                    @endif
                    <form method="POST" action="{{ route('dashboard/listings.destroy', $listing) }}"
                          onsubmit="return confirm('Delete this listing?');" style="display:contents;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-sm btn-sm-del">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif

@endsection
