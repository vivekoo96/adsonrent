@extends('layouts.admin')

@section('title', 'Listings')

@section('content')
<div class="content-header">
    <div>
        <div class="content-title">Listings</div>
        <div class="content-subtitle">Manage all listings &mdash; {{ $listings->total() }} total</div>
    </div>
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('admin.listings.index') }}" class="filter-bar">
    <div style="flex:1;min-width:220px;position:relative;">
        <i class="fas fa-search" style="position:absolute;left:.75rem;top:50%;transform:translateY(-50%);color:#94a3b8;pointer-events:none;"></i>
        <input type="text" name="q" value="{{ $search }}" placeholder="Search by title or description..." class="form-control" style="padding-left:2.25rem;">
    </div>
    <select name="status" class="form-control" style="width:auto;min-width:160px;">
        <option value="">All Statuses</option>
        <option value="pending"   {{ $status === 'pending'   ? 'selected' : '' }}>Pending</option>
        <option value="active"    {{ $status === 'active'    ? 'selected' : '' }}>Active</option>
        <option value="rejected"  {{ $status === 'rejected'  ? 'selected' : '' }}>Rejected</option>
        <option value="expired"   {{ $status === 'expired'   ? 'selected' : '' }}>Expired</option>
        <option value="suspended" {{ $status === 'suspended' ? 'selected' : '' }}>Suspended</option>
    </select>
    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
    @if($search || $status)
        <a href="{{ route('admin.listings.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Clear</a>
    @endif
</form>

<div class="card">
    <div style="overflow-x:auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Business / Owner</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th style="text-align:center;">Featured</th>
                    <th>Price</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($listings as $listing)
                <tr>
                    <td>
                        <div style="font-weight:600;color:#1e293b;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $listing->title }}">
                            {{ $listing->title }}
                        </div>
                        @if($listing->category)
                            <div style="font-size:.8125rem;color:#94a3b8;">{{ $listing->category->name }}</div>
                        @endif
                    </td>
                    <td>
                        @if($listing->businessProfile)
                            <a href="{{ route('admin.business-profiles.show', $listing->businessProfile) }}" style="color:#3b82f6;text-decoration:none;font-weight:500;">
                                {{ $listing->businessProfile->business_name }}
                            </a>
                        @else
                            <span style="color:#94a3b8;">—</span>
                        @endif
                        @if($listing->user)
                            <div style="font-size:.8125rem;color:#94a3b8;">{{ $listing->user->name }}</div>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-info">{{ ucfirst($listing->type ?? 'listing') }}</span>
                    </td>
                    <td>
                        @if($listing->status === 'active')
                            <span class="badge badge-success">Active</span>
                        @elseif($listing->status === 'pending')
                            <span class="badge badge-warning">Pending</span>
                        @elseif($listing->status === 'rejected')
                            <span class="badge badge-danger">Rejected</span>
                        @elseif($listing->status === 'expired')
                            <span class="badge badge-gray">Expired</span>
                        @elseif($listing->status === 'suspended')
                            <span class="badge badge-danger">Suspended</span>
                        @else
                            <span class="badge badge-gray">{{ ucfirst($listing->status) }}</span>
                        @endif
                    </td>
                    <td style="text-align:center;">
                        @if($listing->is_featured)
                            <span style="color:#f59e0b;font-size:1.2rem;" title="Featured">&#9733;</span>
                        @else
                            <span style="color:#e2e8f0;font-size:1.2rem;" title="Not featured">&#9733;</span>
                        @endif
                    </td>
                    <td style="font-weight:600;color:#1e293b;white-space:nowrap;">
                        @if($listing->price)
                            &#8377;{{ number_format($listing->price, 2) }}
                            @if($listing->price_type)
                                <div style="font-size:.75rem;color:#94a3b8;">{{ $listing->price_type }}</div>
                            @endif
                        @else
                            <span style="color:#94a3b8;">—</span>
                        @endif
                    </td>
                    <td style="color:#64748b;font-size:.8125rem;white-space:nowrap;">
                        {{ $listing->created_at->format('d M Y') }}<br>
                        <span style="color:#94a3b8;">{{ $listing->created_at->format('h:i A') }}</span>
                    </td>
                    <td>
                        <div style="display:flex;gap:.375rem;flex-wrap:wrap;">
                            <a href="{{ route('admin.listings.show', $listing) }}" class="btn btn-info btn-sm" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.listings.edit', $listing) }}" class="btn btn-secondary btn-sm" title="Edit">
                                <i class="fas fa-pencil-alt"></i>
                            </a>

                            @if($listing->status === 'pending')
                                <form method="POST" action="{{ route('admin.listings.approve', $listing) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" title="Approve">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                <button type="button" class="btn btn-danger btn-sm" title="Reject"
                                    onclick="document.getElementById('reject-modal-{{ $listing->id }}').style.display='flex'">
                                    <i class="fas fa-times"></i>
                                </button>
                            @endif

                            @if($listing->is_featured)
                                <form method="POST" action="{{ route('admin.listings.unfeature', $listing) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm" title="Remove Featured" style="background:#94a3b8;color:white;border:none;padding:.3rem .75rem;border-radius:8px;cursor:pointer;">
                                        <i class="fas fa-star-half-alt"></i>
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.listings.feature', $listing) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-warning btn-sm" title="Mark as Featured">
                                        <i class="fas fa-star"></i>
                                    </button>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('admin.listings.destroy', $listing) }}" style="display:inline;"
                                onsubmit="return confirm('Permanently delete this listing? This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

                {{-- Reject Modal --}}
                <div id="reject-modal-{{ $listing->id }}" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:500;align-items:center;justify-content:center;">
                    <div style="background:white;border-radius:12px;padding:1.5rem;width:100%;max-width:480px;margin:1rem;">
                        <div style="font-weight:700;font-size:1rem;color:#1e293b;margin-bottom:.5rem;display:flex;align-items:center;gap:.5rem;">
                            <i class="fas fa-times-circle" style="color:#ef4444;"></i> Reject Listing
                        </div>
                        <div style="font-size:.875rem;color:#64748b;margin-bottom:1rem;">{{ $listing->title }}</div>
                        <form method="POST" action="{{ route('admin.listings.reject', $listing) }}">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Reason for rejection</label>
                                <textarea name="reason" class="form-control" rows="3" placeholder="Does not meet our content guidelines..."></textarea>
                                <div class="form-hint">This message will be sent to the listing owner.</div>
                            </div>
                            <div style="display:flex;gap:.75rem;justify-content:flex-end;">
                                <button type="button" class="btn btn-secondary"
                                    onclick="document.getElementById('reject-modal-{{ $listing->id }}').style.display='none'">
                                    Cancel
                                </button>
                                <button type="submit" class="btn btn-danger"><i class="fas fa-times-circle"></i> Reject Listing</button>
                            </div>
                        </form>
                    </div>
                </div>

                @empty
                <tr>
                    <td colspan="8" style="text-align:center;padding:3rem;color:#94a3b8;">
                        <i class="fas fa-list" style="font-size:2rem;display:block;margin-bottom:.75rem;"></i>
                        No listings found@if($search || $status) — try adjusting your filters@endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($listings->hasPages())
    <div style="padding:1rem 1.5rem;border-top:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.75rem;">
        <div style="font-size:.875rem;color:#64748b;">
            Showing {{ $listings->firstItem() }}–{{ $listings->lastItem() }} of {{ $listings->total() }} listings
        </div>
        <ul class="pagination">
            <li class="page-item {{ $listings->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $listings->previousPageUrl() }}">&lsaquo;</a>
            </li>
            @foreach($listings->getUrlRange(max(1, $listings->currentPage() - 2), min($listings->lastPage(), $listings->currentPage() + 2)) as $page => $url)
                <li class="page-item {{ $listings->currentPage() === $page ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach
            <li class="page-item {{ !$listings->hasMorePages() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $listings->nextPageUrl() }}">&rsaquo;</a>
            </li>
        </ul>
    </div>
    @endif
</div>
@endsection
