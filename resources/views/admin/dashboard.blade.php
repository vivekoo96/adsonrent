@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="content-header">
    <div>
        <div class="content-title">Dashboard</div>
        <div class="content-subtitle">Welcome back, {{ auth()->user()->name }}. Here's what's happening today.</div>
    </div>
    <div style="font-size:.875rem;color:#64748b;background:white;padding:.5rem 1rem;border-radius:8px;border:1px solid #e2e8f0;">
        <i class="fas fa-calendar-alt" style="margin-right:.375rem;"></i>
        {{ now()->format('D, d M Y') }}
    </div>
</div>

{{-- Stats Grid --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem;">

    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div class="stat-label">Total Users</div>
                <div class="stat-value" style="color:#3b82f6;">{{ number_format($stats['total_users']) }}</div>
                <div style="font-size:.8125rem;color:#10b981;font-weight:600;">
                    <i class="fas fa-arrow-up" style="font-size:.7rem;"></i>
                    {{ $stats['new_users_today'] }} today
                </div>
            </div>
            <div class="stat-icon" style="background:#dbeafe;color:#3b82f6;">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div class="stat-label">Active Listings</div>
                <div class="stat-value" style="color:#10b981;">{{ number_format($stats['active_listings']) }}</div>
                @if($stats['pending_listings'] > 0)
                    <div style="font-size:.8125rem;color:#f59e0b;font-weight:600;">
                        <i class="fas fa-clock" style="font-size:.7rem;"></i>
                        {{ $stats['pending_listings'] }} pending
                    </div>
                @else
                    <div style="font-size:.8125rem;color:#94a3b8;">No pending</div>
                @endif
            </div>
            <div class="stat-icon" style="background:#dcfce7;color:#10b981;">
                <i class="fas fa-list-alt"></i>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div class="stat-label">Active Ads</div>
                <div class="stat-value" style="color:#8b5cf6;">{{ number_format($stats['active_ads']) }}</div>
                @if($stats['pending_ads'] > 0)
                    <div style="font-size:.8125rem;color:#f59e0b;font-weight:600;">
                        <i class="fas fa-clock" style="font-size:.7rem;"></i>
                        {{ $stats['pending_ads'] }} pending
                    </div>
                @else
                    <div style="font-size:.8125rem;color:#94a3b8;">No pending</div>
                @endif
            </div>
            <div class="stat-icon" style="background:#f3e8ff;color:#8b5cf6;">
                <i class="fas fa-ad"></i>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div class="stat-label">Total Revenue</div>
                <div class="stat-value" style="color:#f59e0b;">&#8377;{{ number_format($stats['total_revenue'], 2) }}</div>
                <div style="font-size:.8125rem;color:#94a3b8;">Completed payments</div>
            </div>
            <div class="stat-icon" style="background:#fef9c3;color:#d97706;">
                <i class="fas fa-rupee-sign"></i>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div class="stat-label">Businesses</div>
                <div class="stat-value" style="color:#0ea5e9;">{{ number_format($stats['total_businesses']) }}</div>
                @if($stats['pending_businesses'] > 0)
                    <div style="font-size:.8125rem;color:#f59e0b;font-weight:600;">
                        <i class="fas fa-clock" style="font-size:.7rem;"></i>
                        {{ $stats['pending_businesses'] }} pending
                    </div>
                @else
                    <div style="font-size:.8125rem;color:#94a3b8;">All approved</div>
                @endif
            </div>
            <div class="stat-icon" style="background:#e0f2fe;color:#0ea5e9;">
                <i class="fas fa-building"></i>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div class="stat-label">Pending Reports</div>
                <div class="stat-value" style="color:#ef4444;">{{ number_format($stats['pending_reports']) }}</div>
                <a href="{{ route('admin.reports.index') }}" style="font-size:.8125rem;color:#3b82f6;text-decoration:none;">View all &rarr;</a>
            </div>
            <div class="stat-icon" style="background:#fee2e2;color:#ef4444;">
                <i class="fas fa-flag"></i>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div class="stat-label">Pending Reviews</div>
                <div class="stat-value" style="color:#f97316;">{{ number_format($stats['pending_reviews']) }}</div>
                <div style="font-size:.8125rem;color:#94a3b8;">Awaiting moderation</div>
            </div>
            <div class="stat-icon" style="background:#ffedd5;color:#f97316;">
                <i class="fas fa-star"></i>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
            <div>
                <div class="stat-label">New Users Today</div>
                <div class="stat-value" style="color:#14b8a6;">{{ number_format($stats['new_users_today']) }}</div>
                <a href="{{ route('admin.users.index') }}" style="font-size:.8125rem;color:#3b82f6;text-decoration:none;">Manage users &rarr;</a>
            </div>
            <div class="stat-icon" style="background:#ccfbf1;color:#14b8a6;">
                <i class="fas fa-user-plus"></i>
            </div>
        </div>
    </div>

</div>

{{-- Quick Action Alerts --}}
@if($stats['pending_listings'] > 0 || $stats['pending_businesses'] > 0)
<div style="background:#fffbeb;border:1px solid #fde68a;border-radius:10px;padding:1rem 1.25rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
    <i class="fas fa-exclamation-triangle" style="color:#d97706;font-size:1.125rem;"></i>
    <span style="color:#92400e;font-size:.875rem;font-weight:600;">Action required:</span>
    @if($stats['pending_listings'] > 0)
        <a href="{{ route('admin.listings.index', ['status' => 'pending']) }}" style="color:#92400e;font-size:.875rem;text-decoration:underline;">
            {{ $stats['pending_listings'] }} listing(s) awaiting approval
        </a>
    @endif
    @if($stats['pending_businesses'] > 0)
        <a href="{{ route('admin.business-profiles.index', ['status' => 'pending']) }}" style="color:#92400e;font-size:.875rem;text-decoration:underline;">
            {{ $stats['pending_businesses'] }} business profile(s) awaiting approval
        </a>
    @endif
</div>
@endif

{{-- Two column tables --}}
<div class="two-col">

    {{-- Recent Users --}}
    <div class="card">
        <div class="card-header">
            <div style="font-weight:700;color:#1e293b;font-size:.9375rem;"><i class="fas fa-users" style="color:#3b82f6;margin-right:.5rem;"></i>Recent Users</div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">View All</a>
        </div>
        <div style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Membership</th>
                        <th>Status</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_users as $user)
                    <tr>
                        <td>
                            <div style="font-weight:600;color:#1e293b;">{{ $user->name }}</div>
                            <div style="font-size:.8125rem;color:#94a3b8;">{{ $user->email }}</div>
                        </td>
                        <td>
                            @if($user->membership_type === 'premium')
                                <span class="badge badge-purple">Premium</span>
                            @elseif($user->membership_type === 'lifetime')
                                <span class="badge badge-warning">Lifetime</span>
                            @else
                                <span class="badge badge-gray">Free</span>
                            @endif
                        </td>
                        <td>
                            @if($user->account_status === 'active')
                                <span class="badge badge-success">Active</span>
                            @elseif($user->account_status === 'suspended')
                                <span class="badge badge-danger">Suspended</span>
                            @else
                                <span class="badge badge-gray">{{ ucfirst($user->account_status) }}</span>
                            @endif
                        </td>
                        <td style="color:#64748b;font-size:.8125rem;">{{ $user->created_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align:center;color:#94a3b8;padding:2rem;">No users found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Transactions --}}
    <div class="card">
        <div class="card-header">
            <div style="font-weight:700;color:#1e293b;font-size:.9375rem;"><i class="fas fa-credit-card" style="color:#10b981;margin-right:.5rem;"></i>Recent Transactions</div>
            <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary btn-sm">View All</a>
        </div>
        <div style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Amount</th>
                        <th>Plan</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_transaction as $payment)
                    <tr>
                        <td>
                            <div style="font-weight:600;color:#1e293b;">{{ $payment->user->name ?? 'N/A' }}</div>
                            <div style="font-size:.8125rem;color:#94a3b8;">{{ $payment->user->email ?? '' }}</div>
                        </td>
                        <td style="font-weight:700;color:#10b981;">&#8377;{{ number_format($payment->amount, 2) }}</td>
                        <td>
                            <span class="badge badge-info">{{ ucfirst($payment->plan ?? $payment->type ?? 'Plan') }}</span>
                        </td>
                        <td style="color:#64748b;font-size:.8125rem;">{{ $payment->created_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align:center;color:#94a3b8;padding:2rem;">No transactions yet</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
