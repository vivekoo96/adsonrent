@extends('layouts.admin')

@section('title', 'Listing: ' . $listing->title)

@section('content')
@php
    $imgs = is_array($listing->images) ? $listing->images : (json_decode($listing->images, true) ?? []);
    $tags = is_array($listing->tags) ? $listing->tags : (json_decode($listing->tags, true) ?? []);
    $contactMethods = is_array($listing->contact_methods) ? $listing->contact_methods : (json_decode($listing->contact_methods, true) ?? []);
@endphp
<div class="content-header">
    <div>
        <div style="font-size:.875rem;color:#64748b;margin-bottom:.375rem;">
            <a href="{{ route('admin.listings.index') }}" style="color:#3b82f6;text-decoration:none;">Listings</a>
            <span style="margin:0 .375rem;">›</span>
            <span>{{ Str::limit($listing->title, 50) }}</span>
        </div>
        <div class="content-title">{{ $listing->title }}</div>
        <div style="display:flex;gap:.5rem;margin-top:.5rem;flex-wrap:wrap;">
            @if($listing->status === 'active')        <span class="badge badge-success">Active</span>
            @elseif($listing->status === 'pending')   <span class="badge badge-warning">Pending Review</span>
            @elseif($listing->status === 'rejected')  <span class="badge badge-danger">Rejected</span>
            @elseif($listing->status === 'expired')   <span class="badge badge-gray">Expired</span>
            @elseif($listing->status === 'suspended') <span class="badge badge-danger">Suspended</span>
            @endif
            @if($listing->is_featured)
                <span class="badge badge-warning"><i class="fas fa-star"></i> Featured</span>
            @endif
            <span class="badge badge-info">{{ ucfirst($listing->type ?? 'listing') }}</span>
        </div>
    </div>
    <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
        <a href="{{ route('admin.listings.edit', $listing) }}" class="btn btn-secondary">
            <i class="fas fa-pencil-alt"></i> Edit
        </a>
        @if($listing->status === 'pending')
            <form method="POST" action="{{ route('admin.listings.approve', $listing) }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-success"><i class="fas fa-check-circle"></i> Approve</button>
            </form>
            <button type="button" class="btn btn-danger"
                onclick="document.getElementById('reject-modal').style.display='flex'">
                <i class="fas fa-times-circle"></i> Reject
            </button>
        @endif
        @if($listing->is_featured)
            <form method="POST" action="{{ route('admin.listings.unfeature', $listing) }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-secondary"><i class="fas fa-star"></i> Remove Featured</button>
            </form>
        @else
            <form method="POST" action="{{ route('admin.listings.feature', $listing) }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-warning"><i class="fas fa-star"></i> Mark Featured</button>
            </form>
        @endif
        <form method="POST" action="{{ route('admin.listings.destroy', $listing) }}" style="display:inline;"
            onsubmit="return confirm('Permanently delete this listing?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Delete</button>
        </form>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;align-items:start;">

    {{-- Main Details --}}
    <div>

        {{-- Core Info --}}
        <div class="card" style="margin-bottom:1.5rem;">
            <div class="card-header">
                <div style="font-weight:700;color:#1e293b;">Listing Details</div>
            </div>
            <div class="card-body">
                <div class="detail-grid" style="margin-bottom:1.25rem;">
                    <div class="detail-item">
                        <div class="detail-label">Title</div>
                        <div class="detail-value">{{ $listing->title }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Category</div>
                        <div class="detail-value">{{ $listing->category->name ?? '—' }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Price</div>
                        <div class="detail-value">
                            @if($listing->price)
                                &#8377;{{ number_format($listing->price, 2) }}
                                @if($listing->price_type)
                                    <span style="font-size:.8125rem;color:#94a3b8;">/ {{ $listing->price_type }}</span>
                                @endif
                            @else
                                <span style="color:#94a3b8;">Not set</span>
                            @endif
                        </div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Type</div>
                        <div class="detail-value">{{ ucfirst($listing->type ?? '—') }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Location</div>
                        <div class="detail-value">
                            {{ collect([$listing->location_city, $listing->location_state, $listing->location_country])->filter()->implode(', ') ?: '—' }}
                        </div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Views</div>
                        <div class="detail-value">{{ number_format($listing->views_count ?? 0) }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Created</div>
                        <div class="detail-value">{{ $listing->created_at->format('d M Y, h:i A') }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Last Updated</div>
                        <div class="detail-value">{{ $listing->updated_at->format('d M Y, h:i A') }}</div>
                    </div>
                    @if($listing->expires_at)
                    <div class="detail-item">
                        <div class="detail-label">Expires At</div>
                        <div class="detail-value" style="{{ $listing->expires_at->isPast() ? 'color:#ef4444;' : '' }}">
                            {{ $listing->expires_at->format('d M Y') }}
                            @if($listing->expires_at->isPast())
                                <span class="badge badge-danger" style="margin-left:.375rem;">Expired</span>
                            @endif
                        </div>
                    </div>
                    @endif
                    @if($listing->approved_at)
                    <div class="detail-item">
                        <div class="detail-label">Approved At</div>
                        <div class="detail-value">{{ $listing->approved_at->format('d M Y, h:i A') }}</div>
                    </div>
                    @endif
                </div>

                {{-- Description --}}
                <div>
                    <div class="detail-label">Description</div>
                    <div style="margin-top:.5rem;font-size:.9375rem;color:#374151;line-height:1.6;white-space:pre-wrap;">{{ $listing->description }}</div>
                </div>

                {{-- Rejection reason --}}
                @if($listing->status === 'rejected' && $listing->rejection_reason)
                <div style="margin-top:1.25rem;padding:1rem;background:#fee2e2;border-radius:8px;border:1px solid #fecaca;">
                    <div style="font-weight:700;color:#991b1b;margin-bottom:.375rem;"><i class="fas fa-times-circle"></i> Rejection Reason</div>
                    <div style="color:#991b1b;font-size:.9rem;">{{ $listing->rejection_reason }}</div>
                </div>
                @endif

                {{-- Tags --}}
                @if(count($tags) > 0)
                <div style="margin-top:1.25rem;">
                    <div class="detail-label">Tags</div>
                    <div style="display:flex;gap:.375rem;flex-wrap:wrap;margin-top:.5rem;">
                        @foreach($tags as $tag)
                            <span style="background:#f1f5f9;color:#475569;padding:.2rem .6rem;border-radius:9999px;font-size:.8125rem;">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Images --}}
        @if(count($imgs) > 0)
        <div class="card" style="margin-bottom:1.5rem;">
            <div class="card-header">
                <div style="font-weight:700;color:#1e293b;"><i class="fas fa-images" style="color:#8b5cf6;margin-right:.5rem;"></i>Images ({{ count($imgs) }})</div>
            </div>
            <div class="card-body">
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:.75rem;">
                    @foreach($imgs as $image)
                        <div style="border-radius:8px;overflow:hidden;border:1px solid #e2e8f0;aspect-ratio:1;background:#f8fafc;">
                            <img src="{{ asset('storage/' . $image) }}" alt="Listing image"
                                style="width:100%;height:100%;object-fit:cover;"
                                onerror="this.parentElement.innerHTML='<div style=\'display:flex;align-items:center;justify-content:center;height:100%;color:#94a3b8;\'><i class=\'fas fa-image fa-2x\'></i></div>'">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

    </div>

    {{-- Sidebar --}}
    <div>

        {{-- Owner --}}
        <div class="card" style="margin-bottom:1.5rem;">
            <div class="card-header">
                <div style="font-weight:700;color:#1e293b;"><i class="fas fa-user" style="color:#3b82f6;margin-right:.5rem;"></i>Listing Owner</div>
            </div>
            <div class="card-body">
                @if($listing->user)
                    <div style="font-weight:700;color:#1e293b;margin-bottom:.25rem;">{{ $listing->user->name }}</div>
                    <div style="font-size:.875rem;color:#64748b;margin-bottom:.25rem;">{{ $listing->user->email }}</div>
                    @if($listing->user->phone)
                        <div style="font-size:.875rem;color:#64748b;margin-bottom:.75rem;">{{ $listing->user->phone }}</div>
                    @endif
                    <div style="margin-bottom:.75rem;">
                        @if($listing->user->membership_type === 'premium')
                            <span class="badge badge-purple">Premium</span>
                        @elseif($listing->user->membership_type === 'lifetime')
                            <span class="badge badge-warning">Lifetime</span>
                        @else
                            <span class="badge badge-gray">Free</span>
                        @endif
                        @if($listing->user->account_status === 'active')
                            <span class="badge badge-success" style="margin-left:.25rem;">Active</span>
                        @elseif($listing->user->account_status === 'suspended')
                            <span class="badge badge-danger" style="margin-left:.25rem;">Suspended</span>
                        @endif
                    </div>
                    <a href="{{ route('admin.users.show', $listing->user) }}" class="btn btn-secondary btn-sm" style="width:100%;justify-content:center;">
                        <i class="fas fa-external-link-alt"></i> View User Profile
                    </a>
                @else
                    <div style="color:#94a3b8;font-size:.875rem;">No owner linked</div>
                @endif
            </div>
        </div>

        {{-- Business Profile --}}
        <div class="card" style="margin-bottom:1.5rem;">
            <div class="card-header">
                <div style="font-weight:700;color:#1e293b;"><i class="fas fa-building" style="color:#10b981;margin-right:.5rem;"></i>Business Profile</div>
            </div>
            <div class="card-body">
                @if($listing->businessProfile)
                    <div style="font-weight:700;color:#1e293b;margin-bottom:.25rem;">{{ $listing->businessProfile->business_name }}</div>
                    @if($listing->businessProfile->city)
                        <div style="font-size:.875rem;color:#64748b;margin-bottom:.25rem;">
                            <i class="fas fa-map-marker-alt" style="width:14px;"></i>
                            {{ collect([$listing->businessProfile->city, $listing->businessProfile->state])->filter()->implode(', ') }}
                        </div>
                    @endif
                    <div style="margin-bottom:.75rem;">
                        @if($listing->businessProfile->status === 'active')
                            <span class="badge badge-success">Active</span>
                        @elseif($listing->businessProfile->status === 'pending')
                            <span class="badge badge-warning">Pending</span>
                        @else
                            <span class="badge badge-gray">{{ ucfirst($listing->businessProfile->status) }}</span>
                        @endif
                        @if($listing->businessProfile->is_verified)
                            <span class="badge badge-info" style="margin-left:.25rem;"><i class="fas fa-check-circle"></i> Verified</span>
                        @endif
                    </div>
                    <a href="{{ route('admin.business-profiles.show', $listing->businessProfile) }}" class="btn btn-secondary btn-sm" style="width:100%;justify-content:center;">
                        <i class="fas fa-external-link-alt"></i> View Business
                    </a>
                @else
                    <div style="color:#94a3b8;font-size:.875rem;">No business profile linked</div>
                @endif
            </div>
        </div>

        {{-- Slug --}}
        <div class="card">
            <div class="card-header">
                <div style="font-weight:700;color:#1e293b;font-size:.875rem;">Technical Info</div>
            </div>
            <div class="card-body">
                <div class="detail-item" style="margin-bottom:.875rem;">
                    <div class="detail-label">Listing ID</div>
                    <div class="detail-value" style="font-family:monospace;">{{ $listing->id }}</div>
                </div>
                <div class="detail-item" style="margin-bottom:.875rem;">
                    <div class="detail-label">Slug</div>
                    <div class="detail-value" style="font-family:monospace;font-size:.8125rem;word-break:break-all;">{{ $listing->slug }}</div>
                </div>
                @if(count($contactMethods) > 0)
                <div class="detail-item">
                    <div class="detail-label">Contact Methods</div>
                    <div style="display:flex;gap:.375rem;flex-wrap:wrap;margin-top:.375rem;">
                        @foreach($contactMethods as $method)
                            <span class="badge badge-info">{{ $method }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>

    </div>
</div>

{{-- Reject Modal --}}
<div id="reject-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:500;align-items:center;justify-content:center;">
    <div style="background:white;border-radius:12px;padding:1.5rem;width:100%;max-width:480px;margin:1rem;">
        <div style="font-weight:700;font-size:1rem;color:#1e293b;margin-bottom:.5rem;display:flex;align-items:center;gap:.5rem;">
            <i class="fas fa-times-circle" style="color:#ef4444;"></i> Reject Listing
        </div>
        <div style="font-size:.875rem;color:#64748b;margin-bottom:1rem;">{{ $listing->title }}</div>
        <form method="POST" action="{{ route('admin.listings.reject', $listing) }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Reason for rejection</label>
                <textarea name="reason" class="form-control" rows="4" placeholder="Does not meet our content guidelines..."></textarea>
                <div class="form-hint">This message will be sent to the listing owner via notification.</div>
            </div>
            <div style="display:flex;gap:.75rem;justify-content:flex-end;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('reject-modal').style.display='none'">
                    Cancel
                </button>
                <button type="submit" class="btn btn-danger"><i class="fas fa-times-circle"></i> Reject Listing</button>
            </div>
        </form>
    </div>
</div>
@endsection
