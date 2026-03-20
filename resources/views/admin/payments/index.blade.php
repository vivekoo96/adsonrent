@extends('layouts.admin')

@section('title', 'Payments')

@section('content')

<div class="content-header">
    <div>
        <div class="content-title">Payments</div>
        <div class="content-subtitle">All payment transactions on Adsonrent</div>
    </div>
</div>

{{-- Stats Row --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;margin-bottom:1.5rem;">

    <div class="stat-card">
        <div style="display:flex;align-items:center;gap:1rem;">
            <div class="stat-icon" style="background:#dcfce7;color:#16a34a;">
                <i class="fas fa-rupee-sign"></i>
            </div>
            <div>
                <div class="stat-label">Total Revenue</div>
                <div class="stat-value" style="font-size:1.375rem;">&#8377;{{ number_format($stats['total_revenue'], 2) }}</div>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div style="display:flex;align-items:center;gap:1rem;">
            <div class="stat-icon" style="background:#dbeafe;color:#2563eb;">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <div class="stat-label">Completed</div>
                <div class="stat-value" style="font-size:1.375rem;">{{ number_format($stats['completed_payments']) }}</div>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div style="display:flex;align-items:center;gap:1rem;">
            <div class="stat-icon" style="background:#fef9c3;color:#b45309;">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <div class="stat-label">Pending</div>
                <div class="stat-value" style="font-size:1.375rem;">{{ number_format($stats['pending_payments']) }}</div>
            </div>
        </div>
    </div>

    <div class="stat-card">
        <div style="display:flex;align-items:center;gap:1rem;">
            <div class="stat-icon" style="background:#fee2e2;color:#dc2626;">
                <i class="fas fa-times-circle"></i>
            </div>
            <div>
                <div class="stat-label">Failed</div>
                <div class="stat-value" style="font-size:1.375rem;">{{ number_format($stats['failed_payments']) }}</div>
            </div>
        </div>
    </div>

</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('admin.payments.index') }}">
    <div class="filter-bar">
        <input type="text"
               name="q"
               class="form-control"
               style="flex:1;min-width:220px;max-width:380px;"
               placeholder="Search by user name, email or transaction ID…"
               value="{{ $search ?? '' }}">

        <select name="status" class="form-control" style="width:180px;">
            <option value="">All Statuses</option>
            <option value="completed" {{ ($status ?? '') === 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="pending"   {{ ($status ?? '') === 'pending'   ? 'selected' : '' }}>Pending</option>
            <option value="failed"    {{ ($status ?? '') === 'failed'    ? 'selected' : '' }}>Failed</option>
        </select>

        <button type="submit" class="btn btn-primary btn-sm">
            <i class="fas fa-search"></i> Filter
        </button>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary btn-sm">
            Clear
        </a>
    </div>
</form>

{{-- Table --}}
<div class="card">
    <div class="card-body" style="padding:0;">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Plan</th>
                    <th>Amount (&#8377;)</th>
                    <th>Gateway</th>
                    <th>Transaction ID</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td style="color:#94a3b8;font-size:.8125rem;">{{ $payment->id }}</td>
                        <td>
                            @if($payment->user)
                                <div style="font-weight:600;">{{ $payment->user->name }}</div>
                                <div style="font-size:.8125rem;color:#64748b;">{{ $payment->user->email }}</div>
                            @else
                                <span style="color:#94a3b8;">—</span>
                            @endif
                        </td>
                        <td>
                            @if($payment->membershipPlan)
                                {{ $payment->membershipPlan->name }}
                            @else
                                <span style="color:#94a3b8;">—</span>
                            @endif
                        </td>
                        <td style="font-weight:600;">&#8377;{{ number_format($payment->amount, 2) }}</td>
                        <td>
                            <span class="badge badge-gray" style="text-transform:capitalize;">
                                {{ $payment->gateway ?? 'N/A' }}
                            </span>
                        </td>
                        <td style="font-family:monospace;font-size:.8125rem;color:#64748b;">
                            {{ $payment->transaction_id ?? '—' }}
                        </td>
                        <td>
                            @php
                                $statusBadge = [
                                    'completed' => 'badge-success',
                                    'pending'   => 'badge-warning',
                                    'failed'    => 'badge-danger',
                                ];
                                $badgeClass = $statusBadge[$payment->status] ?? 'badge-gray';
                            @endphp
                            <span class="badge {{ $badgeClass }}" style="text-transform:capitalize;">
                                {{ $payment->status }}
                            </span>
                        </td>
                        <td style="font-size:.8125rem;color:#64748b;">
                            {{ $payment->created_at->format('d M Y, H:i') }}
                        </td>
                        <td style="text-align:right;">
                            <a href="{{ route('admin.payments.show', $payment) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center;padding:3rem 1rem;color:#94a3b8;">
                            <i class="fas fa-receipt" style="font-size:2rem;display:block;margin-bottom:.75rem;"></i>
                            No payments found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($payments->hasPages())
        <div style="padding:1rem 1.5rem;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;">
            {{ $payments->links() }}
        </div>
    @endif
</div>

@endsection
