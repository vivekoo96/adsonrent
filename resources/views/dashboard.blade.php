@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')

@php
    $user = auth()->user();
    $businessCount  = $user->businessProfiles()->count();
    $listingCount   = $user->listings()->count();
    $adCount        = $user->ads()->count();
    $totalViews     = $user->listings()->sum('views_count');
    $recentListings = $user->listings()->with('businessProfile')->latest()->take(5)->get();
    $completeness   = $user->completeness_score ?? 0;
@endphp

<style>
    .dash-grid { display: grid; gap: 20px; }
    .dash-grid-2 { grid-template-columns: 1fr 1fr; }
    .dash-grid-4 { grid-template-columns: repeat(4, 1fr); }

    .dash-card {
        background: #fff;
        border-radius: var(--radius-lg);
        border: 1px solid var(--gray-200);
        padding: 24px;
        box-shadow: var(--shadow-sm);
    }

    .dash-card-title {
        font-size: .8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: var(--gray-400);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* Welcome card */
    .welcome-card {
        background: var(--gradient);
        border: none;
        color: #fff;
        padding: 28px 32px;
        position: relative;
        overflow: hidden;
    }

    .welcome-card::after {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
    }

    .welcome-card::before {
        content: '';
        position: absolute;
        bottom: -60px;
        right: 80px;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: rgba(255,255,255,.05);
    }

    .welcome-title {
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 6px;
        position: relative;
        z-index: 1;
    }

    .welcome-sub {
        font-size: .9rem;
        opacity: .85;
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
    }

    .completeness-wrap { position: relative; z-index: 1; }

    .completeness-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: .8rem;
        opacity: .9;
        margin-bottom: 6px;
        font-weight: 500;
    }

    .completeness-bar {
        height: 8px;
        background: rgba(255,255,255,.25);
        border-radius: 99px;
        overflow: hidden;
    }

    .completeness-fill {
        height: 100%;
        background: #fff;
        border-radius: 99px;
        transition: width .6s ease;
    }

    /* Stat cards */
    .stat-card { display: flex; align-items: center; gap: 16px; }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .stat-icon-blue   { background: var(--primary-100); color: var(--primary); }
    .stat-icon-purple { background: #f5f3ff; color: var(--secondary); }
    .stat-icon-green  { background: #ecfdf5; color: var(--success); }
    .stat-icon-amber  { background: #fffbeb; color: var(--warning); }

    .stat-value { font-size: 1.75rem; font-weight: 800; color: var(--dark); line-height: 1; }
    .stat-label { font-size: .8rem; color: var(--gray); margin-top: 3px; }

    /* Quick links */
    .quick-links { display: flex; flex-wrap: wrap; gap: 12px; }

    .quick-link-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: var(--radius-md);
        font-size: .875rem;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: opacity var(--transition), transform var(--transition);
        text-decoration: none;
    }

    .quick-link-btn:hover { opacity: .88; transform: translateY(-1px); }

    .ql-primary { background: var(--gradient); color: #fff; }
    .ql-outline { background: #fff; color: var(--primary); border: 1.5px solid var(--primary); }
    .ql-success { background: var(--success); color: #fff; }

    /* Listings table */
    .listing-table { width: 100%; border-collapse: collapse; }

    .listing-table th {
        text-align: left;
        font-size: .75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: var(--gray-400);
        padding: 0 12px 12px;
        border-bottom: 1px solid var(--gray-100);
    }

    .listing-table td {
        padding: 12px;
        font-size: .875rem;
        border-bottom: 1px solid var(--gray-100);
        vertical-align: middle;
    }

    .listing-table tr:last-child td { border-bottom: none; }
    .listing-table tr:hover td { background: var(--gray-100); }

    /* Status badges */
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 99px;
        font-size: .75rem;
        font-weight: 600;
    }

    .badge-active   { background: #ecfdf5; color: #065f46; }
    .badge-pending  { background: #fffbeb; color: #92400e; }
    .badge-draft    { background: var(--gray-100); color: var(--gray); }
    .badge-rejected { background: #fef2f2; color: #991b1b; }
    .badge-expired  { background: #f5f3ff; color: #5b21b6; }

    /* Membership card */
    .plan-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 14px;
        border-radius: 99px;
        font-size: .8rem;
        font-weight: 700;
        background: var(--primary-50);
        color: var(--primary);
        margin-bottom: 12px;
    }

    .plan-badge.plan-free { background: var(--gray-100); color: var(--gray); }
    .plan-expiry { font-size: .875rem; color: var(--gray); margin-bottom: 16px; }

    .empty-state { text-align: center; padding: 32px 16px; color: var(--gray-400); }
    .empty-state i { font-size: 2rem; margin-bottom: 10px; opacity: .4; display: block; }
    .empty-state p { font-size: .875rem; }

    @media (max-width: 900px) {
        .dash-grid-4 { grid-template-columns: 1fr 1fr; }
        .dash-grid-2 { grid-template-columns: 1fr; }
    }
    @media (max-width: 480px) {
        .dash-grid-4 { grid-template-columns: 1fr; }
        .welcome-card { padding: 20px; }
        .welcome-title { font-size: 1.2rem; }
    }
</style>

{{-- Welcome Card --}}
<div class="dash-card welcome-card" style="margin-bottom: 20px;">
    <div class="welcome-title">Welcome back, {{ $user->name }}!</div>
    <div class="welcome-sub">
        {{ ucfirst($user->membership_type ?? 'free') }} Plan
        @if($user->membership_expires_at && !$user->isFreeMember())
            &nbsp;&middot;&nbsp; Expires {{ $user->membership_expires_at->format('d M Y') }}
        @endif
    </div>
    <div class="completeness-wrap">
        <div class="completeness-label">
            <span>Profile Completeness</span>
            <span>{{ $completeness }}%</span>
        </div>
        <div class="completeness-bar">
            <div class="completeness-fill" style="width: {{ $completeness }}%;"></div>
        </div>
    </div>
</div>

{{-- Stats Row --}}
<div class="dash-grid dash-grid-4" style="margin-bottom: 20px;">
    <div class="dash-card">
        <div class="stat-card">
            <div class="stat-icon stat-icon-blue"><i class="fas fa-building"></i></div>
            <div>
                <div class="stat-value">{{ $businessCount }}</div>
                <div class="stat-label">My Businesses</div>
            </div>
        </div>
    </div>
    <div class="dash-card">
        <div class="stat-card">
            <div class="stat-icon stat-icon-purple"><i class="fas fa-list-ul"></i></div>
            <div>
                <div class="stat-value">{{ $listingCount }}</div>
                <div class="stat-label">My Listings</div>
            </div>
        </div>
    </div>
    <div class="dash-card">
        <div class="stat-card">
            <div class="stat-icon stat-icon-amber"><i class="fas fa-rectangle-ad"></i></div>
            <div>
                <div class="stat-value">{{ $adCount }}</div>
                <div class="stat-label">My Ads</div>
            </div>
        </div>
    </div>
    <div class="dash-card">
        <div class="stat-card">
            <div class="stat-icon stat-icon-green"><i class="fas fa-eye"></i></div>
            <div>
                <div class="stat-value">{{ number_format($totalViews) }}</div>
                <div class="stat-label">Total Views</div>
            </div>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="dash-card" style="margin-bottom: 20px;">
    <div class="dash-card-title">Quick Actions</div>
    <div class="quick-links">
        <a href="{{ route('dashboard/business-profiles.create') }}" class="quick-link-btn ql-primary">
            <i class="fas fa-plus"></i> Create Business Profile
        </a>
        <a href="{{ route('dashboard/listings.create') }}" class="quick-link-btn ql-outline">
            <i class="fas fa-plus"></i> Create Listing
        </a>
        <a href="{{ route('dashboard.membership') }}" class="quick-link-btn ql-success">
            <i class="fas fa-crown"></i> Upgrade Plan
        </a>
    </div>
</div>

{{-- Bottom Grid --}}
<div class="dash-grid dash-grid-2">

    {{-- Recent Listings --}}
    <div class="dash-card">
        <div class="dash-card-title">
            Recent Listings
            <a href="{{ route('dashboard/listings.index') }}" style="font-size:.8rem; font-weight:500; color:var(--primary); text-transform:none; letter-spacing:normal;">View All</a>
        </div>

        @if($recentListings->isEmpty())
            <div class="empty-state">
                <i class="fas fa-list-ul"></i>
                <p>No listings yet. <a href="{{ route('dashboard/listings.create') }}" style="color:var(--primary);">Create your first listing</a>.</p>
            </div>
        @else
            <table class="listing-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Views</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentListings as $listing)
                    <tr>
                        <td>
                            <a href="{{ route('dashboard/listings.edit', $listing) }}" style="color:var(--dark); font-weight:500; font-size:.85rem;">
                                {{ Str::limit($listing->title, 36) }}
                            </a>
                            <div style="font-size:.75rem; color:var(--gray);">{{ optional($listing->businessProfile)->business_name ?? '—' }}</div>
                        </td>
                        <td>
                            @php
                                $st = $listing->status;
                                $bc = match($st) {
                                    'active'   => 'badge-active',
                                    'pending'  => 'badge-pending',
                                    'rejected' => 'badge-rejected',
                                    'expired'  => 'badge-expired',
                                    default    => 'badge-draft',
                                };
                            @endphp
                            <span class="badge {{ $bc }}">{{ ucfirst($st) }}</span>
                        </td>
                        <td style="color:var(--gray);">{{ number_format($listing->views_count ?? 0) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    {{-- Membership Status --}}
    <div class="dash-card">
        <div class="dash-card-title">Membership Status</div>
        @php $membershipType = $user->membership_type ?? 'free'; @endphp

        <div class="plan-badge {{ $membershipType === 'free' ? 'plan-free' : '' }}">
            <i class="fas fa-{{ $membershipType === 'free' ? 'user' : 'crown' }}"></i>
            {{ ucfirst($membershipType) }} Plan
        </div>

        @if($user->membership_expires_at && !$user->isFreeMember())
            <div class="plan-expiry">
                <i class="fas fa-calendar-alt" style="margin-right:4px; opacity:.6;"></i>
                Expires: {{ $user->membership_expires_at->format('d M Y') }}
                @if($user->membership_expires_at->isPast())
                    <span class="badge badge-rejected" style="margin-left:6px;">Expired</span>
                @elseif($user->membership_expires_at->diffInDays() < 14)
                    <span class="badge badge-pending" style="margin-left:6px;">Expiring Soon</span>
                @endif
            </div>
        @elseif($user->isFreeMember())
            <div class="plan-expiry">Free plan — 1 active listing included.</div>
        @else
            <div class="plan-expiry">Lifetime membership — never expires.</div>
        @endif

        <div style="display:flex; flex-direction:column; gap:6px; font-size:.875rem; color:var(--dark-600); margin-bottom:20px;">
            <div><i class="fas fa-check" style="color:var(--success); margin-right:6px; width:14px;"></i> {{ $businessCount }} Business {{ Str::plural('Profile', $businessCount) }}</div>
            <div><i class="fas fa-check" style="color:var(--success); margin-right:6px; width:14px;"></i> {{ $listingCount }} Active {{ Str::plural('Listing', $listingCount) }}</div>
            <div><i class="fas fa-check" style="color:var(--success); margin-right:6px; width:14px;"></i> Basic analytics</div>
            @if(!$user->isFreeMember())
                <div><i class="fas fa-check" style="color:var(--success); margin-right:6px; width:14px;"></i> Featured listing placement</div>
                <div><i class="fas fa-check" style="color:var(--success); margin-right:6px; width:14px;"></i> AI visibility boost</div>
            @endif
        </div>

        @if($user->isFreeMember())
            <a href="{{ route('dashboard.membership') }}" class="quick-link-btn ql-primary" style="width:100%; justify-content:center;">
                <i class="fas fa-crown"></i> Upgrade to Premium
            </a>
        @else
            <a href="{{ route('dashboard.membership') }}" class="quick-link-btn ql-outline" style="width:100%; justify-content:center;">
                <i class="fas fa-eye"></i> View Plans
            </a>
        @endif
    </div>

</div>

@endsection
