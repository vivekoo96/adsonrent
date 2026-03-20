@extends('layouts.admin')

@section('title', 'Payment #' . $payment->id)

@section('content')

<div class="content-header">
    <div>
        <div class="content-title">Payment #{{ $payment->id }}</div>
        <div class="content-subtitle">Transaction details</div>
    </div>
    <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Payments
    </a>
</div>

<div class="two-col">

    {{-- Left: Payment Details --}}
    <div class="card">
        <div class="card-header">
            <span class="section-title" style="margin:0;border:none;padding:0;">
                <i class="fas fa-receipt" style="color:#3b82f6;"></i> Payment Details
            </span>
        </div>
        <div class="card-body">
            <div class="detail-grid" style="grid-template-columns:1fr;">

                <div class="detail-item">
                    <div class="detail-label">Transaction ID</div>
                    <div class="detail-value" style="font-family:monospace;">{{ $payment->transaction_id ?? '—' }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Amount</div>
                    <div class="detail-value" style="font-size:1.375rem;font-weight:800;color:#16a34a;">
                        &#8377;{{ number_format($payment->amount, 2) }}
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        @php
                            $statusBadge = [
                                'completed' => 'badge-success',
                                'pending'   => 'badge-warning',
                                'failed'    => 'badge-danger',
                            ];
                            $badgeClass = $statusBadge[$payment->status] ?? 'badge-gray';
                        @endphp
                        <span class="badge {{ $badgeClass }}" style="text-transform:capitalize;font-size:.875rem;">
                            {{ $payment->status }}
                        </span>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Payment Gateway</div>
                    <div class="detail-value" style="text-transform:capitalize;">{{ $payment->gateway ?? '—' }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Gateway Order ID</div>
                    <div class="detail-value" style="font-family:monospace;font-size:.875rem;">{{ $payment->gateway_order_id ?? '—' }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Gateway Payment ID</div>
                    <div class="detail-value" style="font-family:monospace;font-size:.875rem;">{{ $payment->gateway_payment_id ?? '—' }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Currency</div>
                    <div class="detail-value">{{ strtoupper($payment->currency ?? 'INR') }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Date &amp; Time</div>
                    <div class="detail-value">{{ $payment->created_at->format('d M Y, H:i:s') }}</div>
                </div>

                @if($payment->updated_at && $payment->updated_at != $payment->created_at)
                    <div class="detail-item">
                        <div class="detail-label">Last Updated</div>
                        <div class="detail-value">{{ $payment->updated_at->format('d M Y, H:i:s') }}</div>
                    </div>
                @endif

                @if($payment->notes)
                    <div class="detail-item">
                        <div class="detail-label">Notes</div>
                        <div class="detail-value">{{ $payment->notes }}</div>
                    </div>
                @endif

            </div>
        </div>
    </div>

    {{-- Right: Customer + Plan --}}
    <div style="display:flex;flex-direction:column;gap:1.5rem;">

        {{-- Customer Card --}}
        <div class="card">
            <div class="card-header">
                <span class="section-title" style="margin:0;border:none;padding:0;">
                    <i class="fas fa-user" style="color:#64748b;"></i> Customer
                </span>
            </div>
            <div class="card-body">
                @if($payment->user)
                    <div class="detail-grid" style="grid-template-columns:1fr;">

                        <div class="detail-item">
                            <div class="detail-label">Name</div>
                            <div class="detail-value">
                                <a href="{{ route('admin.users.show', $payment->user) }}" style="color:#3b82f6;text-decoration:none;">
                                    {{ $payment->user->name }}
                                </a>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Email</div>
                            <div class="detail-value">
                                <a href="mailto:{{ $payment->user->email }}" style="color:#3b82f6;text-decoration:none;">
                                    {{ $payment->user->email }}
                                </a>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Phone</div>
                            <div class="detail-value">{{ $payment->user->phone ?? '—' }}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Joined</div>
                            <div class="detail-value">{{ $payment->user->created_at->format('d M Y') }}</div>
                        </div>

                    </div>
                @else
                    <p style="color:#94a3b8;margin:0;">User not found (may have been deleted).</p>
                @endif
            </div>
        </div>

        {{-- Membership Plan Card --}}
        <div class="card">
            <div class="card-header">
                <span class="section-title" style="margin:0;border:none;padding:0;">
                    <i class="fas fa-layer-group" style="color:#64748b;"></i> Membership Plan
                </span>
            </div>
            <div class="card-body">
                @if($payment->membershipPlan)
                    <div class="detail-grid" style="grid-template-columns:1fr;">

                        <div class="detail-item">
                            <div class="detail-label">Plan Name</div>
                            <div class="detail-value" style="font-weight:700;">{{ $payment->membershipPlan->name }}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Price</div>
                            <div class="detail-value">&#8377;{{ number_format($payment->membershipPlan->price, 2) }}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Duration</div>
                            <div class="detail-value">
                                @if($payment->membershipPlan->is_lifetime)
                                    <span class="badge badge-info">Lifetime</span>
                                @elseif($payment->membershipPlan->duration_days)
                                    {{ $payment->membershipPlan->duration_days }} days
                                @else
                                    —
                                @endif
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Max Listings</div>
                            <div class="detail-value">
                                {{ $payment->membershipPlan->max_listings
                                    ? number_format($payment->membershipPlan->max_listings)
                                    : 'Unlimited' }}
                            </div>
                        </div>

                    </div>
                @else
                    <p style="color:#94a3b8;margin:0;">Plan not found (may have been deleted).</p>
                @endif
            </div>
        </div>

    </div>

</div>

@endsection
