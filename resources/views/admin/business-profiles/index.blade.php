@extends('layouts.admin')

@section('title', 'Business Profiles')

@section('content')
<div class="content-header">
    <div>
        <div class="content-title">Business Profiles</div>
        <div class="content-subtitle">Manage all business profiles &mdash; {{ $profiles->total() }} total</div>
    </div>
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('admin.business-profiles.index') }}" class="filter-bar">
    <div style="flex:1;min-width:220px;position:relative;">
        <i class="fas fa-search" style="position:absolute;left:.75rem;top:50%;transform:translateY(-50%);color:#94a3b8;pointer-events:none;"></i>
        <input type="text" name="q" value="{{ $search }}" placeholder="Search name, email or owner..." class="form-control" style="padding-left:2.25rem;">
    </div>
    <select name="status" class="form-control" style="width:auto;min-width:160px;">
        <option value="">All Statuses</option>
        <option value="pending"   {{ $status === 'pending'   ? 'selected' : '' }}>Pending</option>
        <option value="active"    {{ $status === 'active'    ? 'selected' : '' }}>Active</option>
        <option value="suspended" {{ $status === 'suspended' ? 'selected' : '' }}>Suspended</option>
        <option value="rejected"  {{ $status === 'rejected'  ? 'selected' : '' }}>Rejected</option>
    </select>
    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
    @if($search || $status)
        <a href="{{ route('admin.business-profiles.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Clear</a>
    @endif
</form>

<div class="card">
    <div style="overflow-x:auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Business Name</th>
                    <th>Owner</th>
                    <th>Status</th>
                    <th>Verified</th>
                    <th>Categories</th>
                    <th>Location</th>
                    <th style="text-align:center;">Listings</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($profiles as $profile)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:.75rem;">
                            @if($profile->logo)
                                <img src="{{ asset('storage/' . $profile->logo) }}" alt=""
                                    style="width:36px;height:36px;border-radius:8px;object-fit:cover;border:1px solid #e2e8f0;flex-shrink:0;"
                                    onerror="this.style.display='none'">
                            @else
                                <div style="width:36px;height:36px;border-radius:8px;background:linear-gradient(135deg,#10b981,#3b82f6);display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:.875rem;flex-shrink:0;">
                                    {{ strtoupper(substr($profile->business_name, 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <div style="font-weight:600;color:#1e293b;">{{ $profile->business_name }}</div>
                                @if($profile->business_type)
                                    <div style="font-size:.8125rem;color:#94a3b8;">{{ $profile->business_type }}</div>
                                @endif
                                @if($profile->email)
                                    <div style="font-size:.8125rem;color:#94a3b8;">{{ $profile->email }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($profile->user)
                            <a href="{{ route('admin.users.show', $profile->user) }}" style="color:#3b82f6;text-decoration:none;font-weight:500;">
                                {{ $profile->user->name }}
                            </a>
                            <div style="font-size:.8125rem;color:#94a3b8;">{{ $profile->user->email }}</div>
                        @else
                            <span style="color:#94a3b8;">—</span>
                        @endif
                    </td>
                    <td>
                        @if($profile->status === 'active')
                            <span class="badge badge-success">Active</span>
                        @elseif($profile->status === 'pending')
                            <span class="badge badge-warning">Pending</span>
                        @elseif($profile->status === 'suspended')
                            <span class="badge badge-danger">Suspended</span>
                        @elseif($profile->status === 'rejected')
                            <span class="badge badge-danger">Rejected</span>
                        @else
                            <span class="badge badge-gray">{{ ucfirst($profile->status) }}</span>
                        @endif
                    </td>
                    <td>
                        @if($profile->is_verified)
                            <span class="badge badge-info"><i class="fas fa-check-circle"></i> Verified</span>
                        @else
                            <span style="color:#94a3b8;font-size:.875rem;">Unverified</span>
                        @endif
                    </td>
                    <td>
                        @if($profile->categories && $profile->categories->count() > 0)
                            <div style="display:flex;gap:.25rem;flex-wrap:wrap;max-width:160px;">
                                @foreach($profile->categories->take(3) as $cat)
                                    <span style="background:#f1f5f9;color:#475569;padding:.15rem .5rem;border-radius:9999px;font-size:.75rem;">{{ $cat->name }}</span>
                                @endforeach
                                @if($profile->categories->count() > 3)
                                    <span style="color:#94a3b8;font-size:.75rem;">+{{ $profile->categories->count() - 3 }}</span>
                                @endif
                            </div>
                        @else
                            <span style="color:#94a3b8;font-size:.875rem;">—</span>
                        @endif
                    </td>
                    <td style="color:#64748b;font-size:.875rem;white-space:nowrap;">
                        {{ collect([$profile->city, $profile->country])->filter()->implode(', ') ?: '—' }}
                    </td>
                    <td style="text-align:center;font-weight:700;color:#1e293b;">
                        {{ $profile->listings_count ?? $profile->listings()->count() }}
                    </td>
                    <td>
                        <div style="display:flex;gap:.375rem;flex-wrap:wrap;">
                            <a href="{{ route('admin.business-profiles.show', $profile) }}" class="btn btn-info btn-sm" title="View">
                                <i class="fas fa-eye"></i>
                            </a>

                            @if($profile->is_verified)
                                <form method="POST" action="{{ route('admin.business-profiles.unverify', $profile) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary btn-sm" title="Remove Verification">
                                        <i class="fas fa-times-circle"></i>
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.business-profiles.verify', $profile) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-info btn-sm" title="Verify Business">
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                </form>
                            @endif

                            @if($profile->status === 'suspended')
                                <form method="POST" action="{{ route('admin.business-profiles.activate', $profile) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" title="Activate">
                                        <i class="fas fa-play"></i>
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.business-profiles.suspend', $profile) }}" style="display:inline;"
                                    onsubmit="return confirm('Suspend {{ addslashes($profile->business_name) }}?')">
                                    @csrf
                                    <button type="submit" class="btn btn-warning btn-sm" title="Suspend">
                                        <i class="fas fa-pause"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;padding:3rem;color:#94a3b8;">
                        <i class="fas fa-building" style="font-size:2rem;display:block;margin-bottom:.75rem;"></i>
                        No business profiles found@if($search || $status) — try adjusting your filters@endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($profiles->hasPages())
    <div style="padding:1rem 1.5rem;border-top:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.75rem;">
        <div style="font-size:.875rem;color:#64748b;">
            Showing {{ $profiles->firstItem() }}–{{ $profiles->lastItem() }} of {{ $profiles->total() }} profiles
        </div>
        <ul class="pagination">
            <li class="page-item {{ $profiles->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $profiles->previousPageUrl() }}">&lsaquo;</a>
            </li>
            @foreach($profiles->getUrlRange(max(1, $profiles->currentPage() - 2), min($profiles->lastPage(), $profiles->currentPage() + 2)) as $page => $url)
                <li class="page-item {{ $profiles->currentPage() === $page ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach
            <li class="page-item {{ !$profiles->hasMorePages() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $profiles->nextPageUrl() }}">&rsaquo;</a>
            </li>
        </ul>
    </div>
    @endif
</div>
@endsection
