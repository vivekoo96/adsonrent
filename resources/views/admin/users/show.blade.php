@extends('layouts.admin')

@section('title', 'User: ' . $user->name)

@section('content')
<div class="content-header">
    <div>
        <div style="font-size:.875rem;color:#64748b;margin-bottom:.375rem;">
            <a href="{{ route('admin.users.index') }}" style="color:#3b82f6;text-decoration:none;">Users</a>
            <span style="margin:0 .375rem;">›</span>
            <span>{{ $user->name }}</span>
        </div>
        <div class="content-title">{{ $user->name }}</div>
        <div style="display:flex;gap:.5rem;margin-top:.5rem;flex-wrap:wrap;">
            @if($user->is_admin)
                <span class="badge badge-purple"><i class="fas fa-shield-alt"></i> Admin</span>
            @endif
            @if($user->membership_type === 'premium')
                <span class="badge badge-purple">Premium Member</span>
            @elseif($user->membership_type === 'lifetime')
                <span class="badge badge-warning"><i class="fas fa-crown"></i> Lifetime Member</span>
            @else
                <span class="badge badge-gray">Free Member</span>
            @endif
            @if($user->account_status === 'active')
                <span class="badge badge-success">Active Account</span>
            @elseif($user->account_status === 'suspended')
                <span class="badge badge-danger">Suspended</span>
            @else
                <span class="badge badge-gray">{{ ucfirst($user->account_status) }}</span>
            @endif
        </div>
    </div>
    <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-secondary">
            <i class="fas fa-pencil-alt"></i> Edit User
        </a>
        @if($user->account_status === 'suspended')
            <form method="POST" action="{{ route('admin.users.activate', $user) }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-success"><i class="fas fa-user-check"></i> Activate Account</button>
            </form>
        @else
            <form method="POST" action="{{ route('admin.users.suspend', $user) }}" style="display:inline;"
                onsubmit="return confirm('Suspend {{ addslashes($user->name) }}? They will lose access to the platform.')">
                @csrf
                <button type="submit" class="btn btn-warning"><i class="fas fa-user-slash"></i> Suspend Account</button>
            </form>
        @endif
        @if(!$user->is_admin)
            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" style="display:inline;"
                onsubmit="return confirm('Permanently delete {{ addslashes($user->name) }}? All data including listings and business profiles will be removed. This cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Delete User</button>
            </form>
        @endif
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;align-items:start;">

    {{-- Left Column --}}
    <div>

        {{-- Profile Info --}}
        <div class="card" style="margin-bottom:1.5rem;">
            <div class="card-header">
                <div style="font-weight:700;color:#1e293b;"><i class="fas fa-user" style="color:#3b82f6;margin-right:.5rem;"></i>Profile Information</div>
            </div>
            <div class="card-body">
                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-label">Full Name</div>
                        <div class="detail-value">{{ $user->name }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Email Address</div>
                        <div class="detail-value">
                            {{ $user->email }}
                            @if($user->email_verified_at)
                                <span class="badge badge-success" style="margin-left:.375rem;"><i class="fas fa-check"></i> Verified</span>
                            @else
                                <span class="badge badge-warning" style="margin-left:.375rem;">Unverified</span>
                            @endif
                        </div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Phone Number</div>
                        <div class="detail-value">
                            {{ $user->phone ?? '—' }}
                            @if($user->phone_verified_at)
                                <span class="badge badge-success" style="margin-left:.375rem;"><i class="fas fa-check"></i> Verified</span>
                            @endif
                        </div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Membership</div>
                        <div class="detail-value">
                            {{ ucfirst($user->membership_type) }}
                            @if($user->membership_expires_at && $user->membership_type !== 'lifetime')
                                <div style="font-size:.8125rem;color:#94a3b8;">Expires: {{ $user->membership_expires_at->format('d M Y') }}</div>
                            @endif
                        </div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Account Status</div>
                        <div class="detail-value">{{ ucfirst($user->account_status) }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Admin Privileges</div>
                        <div class="detail-value">{{ $user->is_admin ? 'Yes' : 'No' }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Joined</div>
                        <div class="detail-value">{{ $user->created_at->format('d M Y, h:i A') }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Last Updated</div>
                        <div class="detail-value">{{ $user->updated_at->format('d M Y, h:i A') }}</div>
                    </div>
                    @if($user->ip_address)
                    <div class="detail-item">
                        <div class="detail-label">Last IP Address</div>
                        <div class="detail-value" style="font-family:monospace;">{{ $user->ip_address }}</div>
                    </div>
                    @endif
                    @if($user->isLocked())
                    <div class="detail-item">
                        <div class="detail-label">Account Locked Until</div>
                        <div class="detail-value" style="color:#ef4444;">{{ $user->locked_until->format('d M Y, h:i A') }}</div>
                    </div>
                    @endif
                </div>

                {{-- Profile Completeness --}}
                @if($user->completeness_score !== null)
                <div style="margin-top:1.25rem;padding-top:1.25rem;border-top:1px solid #e2e8f0;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.5rem;">
                        <div style="font-size:.875rem;font-weight:600;color:#374151;">Profile Completeness</div>
                        <div style="font-weight:800;color:#3b82f6;">{{ $user->completeness_score }}%</div>
                    </div>
                    <div style="background:#f1f5f9;border-radius:9999px;height:8px;overflow:hidden;">
                        <div style="background:linear-gradient(135deg,#3b82f6,#8b5cf6);height:100%;width:{{ $user->completeness_score }}%;border-radius:9999px;transition:width .3s;"></div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Business Profiles --}}
        <div class="card" style="margin-bottom:1.5rem;">
            <div class="card-header">
                <div style="font-weight:700;color:#1e293b;"><i class="fas fa-building" style="color:#10b981;margin-right:.5rem;"></i>Business Profiles ({{ $user->businessProfiles->count() }})</div>
            </div>
            @if($user->businessProfiles->count() > 0)
            <div style="overflow-x:auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Business Name</th>
                            <th>Status</th>
                            <th>Verified</th>
                            <th>City</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($user->businessProfiles as $bp)
                        <tr>
                            <td>
                                <div style="font-weight:600;color:#1e293b;">{{ $bp->business_name }}</div>
                                @if($bp->business_type)
                                    <div style="font-size:.8125rem;color:#94a3b8;">{{ $bp->business_type }}</div>
                                @endif
                            </td>
                            <td>
                                @if($bp->status === 'active')     <span class="badge badge-success">Active</span>
                                @elseif($bp->status === 'pending') <span class="badge badge-warning">Pending</span>
                                @else <span class="badge badge-gray">{{ ucfirst($bp->status) }}</span>
                                @endif
                            </td>
                            <td>
                                @if($bp->is_verified)
                                    <span class="badge badge-info"><i class="fas fa-check-circle"></i> Verified</span>
                                @else
                                    <span style="color:#94a3b8;font-size:.875rem;">—</span>
                                @endif
                            </td>
                            <td style="color:#64748b;font-size:.875rem;">{{ $bp->city ?? '—' }}</td>
                            <td>
                                <a href="{{ route('admin.business-profiles.show', $bp) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="card-body" style="color:#94a3b8;font-size:.875rem;">No business profiles yet.</div>
            @endif
        </div>

        {{-- Listings --}}
        <div class="card" style="margin-bottom:1.5rem;">
            <div class="card-header">
                <div style="font-weight:700;color:#1e293b;"><i class="fas fa-list" style="color:#8b5cf6;margin-right:.5rem;"></i>Listings ({{ $user->listings->count() }})</div>
                @if($user->listings->count() > 0)
                    <a href="{{ route('admin.listings.index', ['q' => $user->email]) }}" class="btn btn-secondary btn-sm">View All</a>
                @endif
            </div>
            @if($user->listings->count() > 0)
            <div style="overflow-x:auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Featured</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($user->listings->take(10) as $listing)
                        <tr>
                            <td style="font-weight:500;color:#1e293b;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $listing->title }}</td>
                            <td>
                                @if($listing->status === 'active')       <span class="badge badge-success">Active</span>
                                @elseif($listing->status === 'pending')  <span class="badge badge-warning">Pending</span>
                                @elseif($listing->status === 'rejected') <span class="badge badge-danger">Rejected</span>
                                @else <span class="badge badge-gray">{{ ucfirst($listing->status) }}</span>
                                @endif
                            </td>
                            <td style="text-align:center;">{{ $listing->is_featured ? '⭐' : '—' }}</td>
                            <td style="white-space:nowrap;">{{ $listing->price ? '₹' . number_format($listing->price, 2) : '—' }}</td>
                            <td>
                                <a href="{{ route('admin.listings.show', $listing) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                        @if($user->listings->count() > 10)
                        <tr>
                            <td colspan="5" style="text-align:center;padding:.75rem;color:#64748b;font-size:.875rem;">
                                And {{ $user->listings->count() - 10 }} more...
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            @else
            <div class="card-body" style="color:#94a3b8;font-size:.875rem;">No listings yet.</div>
            @endif
        </div>

    </div>

    {{-- Right Column - Payments --}}
    <div>
        <div class="card" style="margin-bottom:1.5rem;">
            <div class="card-header">
                <div style="font-weight:700;color:#1e293b;"><i class="fas fa-credit-card" style="color:#f59e0b;margin-right:.5rem;"></i>Payment History ({{ $user->payments->count() }})</div>
            </div>
            @if($user->payments->count() > 0)
            <div>
                @foreach($user->payments->take(10) as $payment)
                <div style="padding:1rem;border-bottom:1px solid #f1f5f9;">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                        <div>
                            <div style="font-weight:600;color:#1e293b;font-size:.9rem;">&#8377;{{ number_format($payment->amount, 2) }}</div>
                            <div style="font-size:.8125rem;color:#64748b;">{{ ucfirst($payment->plan ?? $payment->type ?? 'Payment') }}</div>
                            <div style="font-size:.75rem;color:#94a3b8;margin-top:.25rem;">{{ $payment->created_at->format('d M Y') }}</div>
                        </div>
                        @if($payment->status === 'completed')
                            <span class="badge badge-success">Paid</span>
                        @elseif($payment->status === 'pending')
                            <span class="badge badge-warning">Pending</span>
                        @elseif($payment->status === 'failed')
                            <span class="badge badge-danger">Failed</span>
                        @else
                            <span class="badge badge-gray">{{ ucfirst($payment->status) }}</span>
                        @endif
                    </div>
                    @if($payment->transaction_id ?? $payment->razorpay_payment_id ?? null)
                        <div style="font-size:.75rem;color:#94a3b8;font-family:monospace;margin-top:.25rem;">
                            {{ $payment->transaction_id ?? $payment->razorpay_payment_id }}
                        </div>
                    @endif
                </div>
                @endforeach
                @if($user->payments->count() > 10)
                    <div style="padding:.75rem;text-align:center;font-size:.875rem;color:#64748b;">
                        And {{ $user->payments->count() - 10 }} more payments...
                    </div>
                @endif
                <div style="padding:1rem;background:#f8fafc;border-top:2px solid #e2e8f0;">
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span style="font-weight:700;font-size:.875rem;color:#374151;">Total Paid</span>
                        <span style="font-weight:800;color:#10b981;">&#8377;{{ number_format($user->payments->where('status', 'completed')->sum('amount'), 2) }}</span>
                    </div>
                </div>
            </div>
            @else
            <div class="card-body" style="color:#94a3b8;font-size:.875rem;">No payments yet.</div>
            @endif
        </div>

        {{-- Security Info --}}
        <div class="card">
            <div class="card-header">
                <div style="font-weight:700;color:#1e293b;font-size:.875rem;"><i class="fas fa-shield-alt" style="color:#64748b;margin-right:.5rem;"></i>Security</div>
            </div>
            <div class="card-body">
                <div style="display:flex;flex-direction:column;gap:.875rem;font-size:.875rem;">
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:#64748b;">Login Attempts</span>
                        <span style="font-weight:600;color:{{ ($user->login_attempts ?? 0) >= 3 ? '#ef4444' : '#1e293b' }};">{{ $user->login_attempts ?? 0 }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:#64748b;">Account Locked</span>
                        <span style="font-weight:600;color:{{ $user->isLocked() ? '#ef4444' : '#10b981' }};">{{ $user->isLocked() ? 'Yes' : 'No' }}</span>
                    </div>
                    @if($user->isLocked())
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:#64748b;">Locked Until</span>
                        <span style="font-weight:600;color:#ef4444;">{{ $user->locked_until->format('h:i A') }}</span>
                    </div>
                    @endif
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:#64748b;">Email Verified</span>
                        <span style="font-weight:600;color:{{ $user->email_verified_at ? '#10b981' : '#f59e0b' }};">{{ $user->email_verified_at ? 'Yes' : 'No' }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:#64748b;">Phone Verified</span>
                        <span style="font-weight:600;color:{{ $user->phone_verified_at ? '#10b981' : '#f59e0b' }};">{{ $user->phone_verified_at ? 'Yes' : 'No' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
