@extends('layouts.dashboard')

@section('title', 'My Business Profiles')

@section('content')

@php
    $profiles = auth()->user()->businessProfiles()->with('categories')->latest()->get();
    $hasActive = $profiles->where('status', 'active')->count() > 0;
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
        cursor: pointer;
        text-decoration: none;
        transition: opacity var(--transition), transform var(--transition);
        white-space: nowrap;
    }

    .btn-primary:hover { opacity: .9; transform: translateY(-1px); }

    .warn-banner {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 18px;
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: var(--radius-md);
        font-size: .875rem;
        color: #92400e;
        margin-bottom: 20px;
    }

    .profiles-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 16px;
    }

    .profile-card {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        padding: 20px;
        box-shadow: var(--shadow-sm);
        display: flex;
        align-items: flex-start;
        gap: 14px;
        transition: box-shadow var(--transition), transform var(--transition);
    }

    .profile-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    .profile-logo {
        width: 56px;
        height: 56px;
        border-radius: var(--radius-md);
        background: var(--primary-50);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--primary);
        flex-shrink: 0;
        overflow: hidden;
    }

    .profile-logo img { width: 100%; height: 100%; object-fit: cover; }

    .profile-info { flex: 1; min-width: 0; }

    .profile-name {
        font-size: .95rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 3px;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .profile-type { font-size: .78rem; color: var(--gray); text-transform: capitalize; margin-bottom: 10px; }

    .profile-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }

    .profile-meta-tag {
        font-size: .75rem;
        color: var(--dark-600);
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .profile-actions { display: flex; gap: 8px; flex-wrap: wrap; }

    .btn-sm {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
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
    .btn-sm-view:hover  { background: #ecfdf5; border-color: var(--success); color: var(--success); }
    .btn-sm-del:hover   { background: #fef2f2; border-color: var(--danger); color: var(--danger); }

    .badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 9px;
        border-radius: 99px;
        font-size: .72rem;
        font-weight: 600;
    }

    .badge-active     { background: #ecfdf5; color: #065f46; }
    .badge-pending    { background: #fffbeb; color: #92400e; }
    .badge-draft      { background: var(--gray-100); color: var(--gray); }
    .badge-suspended  { background: #fef2f2; color: #991b1b; }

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

    .empty-state h2 { font-size: 1.2rem; font-weight: 700; color: var(--dark); margin-bottom: 8px; }
    .empty-state p  { font-size: .875rem; color: var(--gray); margin-bottom: 24px; }

    @media (max-width: 600px) { .profiles-grid { grid-template-columns: 1fr; } }
</style>

<div class="page-header">
    <div>
        <h1>My Business Profiles</h1>
        <p>{{ $profiles->count() }} {{ Str::plural('profile', $profiles->count()) }} registered</p>
    </div>
    <a href="{{ route('dashboard/business-profiles.create') }}" class="btn-primary">
        <i class="fas fa-plus"></i> Add Profile
    </a>
</div>

@if(!$hasActive && $profiles->count() > 0)
    <div class="warn-banner">
        <i class="fas fa-triangle-exclamation"></i>
        <div>
            <strong>No active business profile.</strong>
            You need at least one active (approved) business profile before you can create listings.
        </div>
    </div>
@endif

@if($profiles->isEmpty())
    <div class="empty-state">
        <div class="empty-icon"><i class="fas fa-building"></i></div>
        <h2>No Business Profiles Yet</h2>
        <p>Get started by creating your first business profile. It will be reviewed and approved within 24–48 hours.</p>
        <a href="{{ route('dashboard/business-profiles.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i> Create Business Profile
        </a>
    </div>
@else
    <div class="profiles-grid">
        @foreach($profiles as $profile)
        <div class="profile-card">
            <div class="profile-logo">
                @if($profile->logo)
                    <img src="{{ Storage::url($profile->logo) }}" alt="{{ $profile->business_name }}">
                @else
                    {{ strtoupper(substr($profile->business_name, 0, 1)) }}
                @endif
            </div>
            <div class="profile-info">
                <div class="profile-name">
                    {{ $profile->business_name }}
                    @php
                        $st = $profile->status;
                        $bc = match($st) {
                            'active'    => 'badge-active',
                            'pending'   => 'badge-pending',
                            'suspended' => 'badge-suspended',
                            default     => 'badge-draft',
                        };
                    @endphp
                    <span class="badge {{ $bc }}">{{ ucfirst($st) }}</span>
                    @if($profile->is_verified)
                        <span class="badge" style="background:var(--primary-50); color:var(--primary);"><i class="fas fa-circle-check"></i> Verified</span>
                    @endif
                </div>
                <div class="profile-type">{{ str_replace('_', ' ', $profile->business_type ?? 'Business') }}</div>

                <div class="profile-meta">
                    @if($profile->city)
                        <span class="profile-meta-tag"><i class="fas fa-location-dot" style="opacity:.6;"></i> {{ $profile->city }}{{ $profile->state ? ', '.$profile->state : '' }}</span>
                    @endif
                    <span class="profile-meta-tag"><i class="fas fa-list-ul" style="opacity:.6;"></i> {{ $profile->listings()->count() }} listings</span>
                    <span class="profile-meta-tag" style="color:var(--primary);"><i class="fas fa-chart-line" style="opacity:.8;"></i> {{ $profile->completeness_score ?? 0 }}% complete</span>
                </div>

                <div class="profile-actions">
                    <a href="{{ route('dashboard/business-profiles.edit', $profile) }}" class="btn-sm btn-sm-edit">
                        <i class="fas fa-pen"></i> Edit
                    </a>
                    @if($profile->status === 'active')
                        <a href="{{ route('public.business.show', $profile->slug) }}" target="_blank" class="btn-sm btn-sm-view">
                            <i class="fas fa-eye"></i> View
                        </a>
                    @endif
                    <form method="POST" action="{{ route('dashboard/business-profiles.destroy', $profile) }}"
                          onsubmit="return confirm('Delete {{ addslashes($profile->business_name) }}?');"
                          style="display:contents;">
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
