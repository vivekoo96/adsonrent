@extends('layouts.admin')

@section('title', 'Payment #' . $payment->id)

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Payment #{{ $payment->id }}</h1>
            <p class="text-muted small mb-0">Transaction details</p>
        </div>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Payments
        </a>
    </div>

    <div class="row g-4">

        {{-- Payment Details Card --}}
        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">
                    <i class="fas fa-receipt me-2 text-primary"></i>Payment Details
                </div>
                <div class="card-body">
                    <dl class="row mb-0">

                        <dt class="col-sm-4 text-muted">Transaction ID</dt>
                        <dd class="col-sm-8 font-monospace">{{ $payment->transaction_id ?? '—' }}</dd>

                        <dt class="col-sm-4 text-muted">Amount</dt>
                        <dd class="col-sm-8 fw-bold fs-5 text-success">
                            &#8377;{{ number_format($payment->amount, 2) }}
                        </dd>

                        <dt class="col-sm-4 text-muted">Status</dt>
                        <dd class="col-sm-8">
                            @php
                                $statusColors = [
                                    'completed' => 'success',
                                    'pending'   => 'warning',
                                    'failed'    => 'danger',
                                ];
                                $color = $statusColors[$payment->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $color }} text-capitalize fs-6">
                                {{ $payment->status }}
                            </span>
                        </dd>

                        <dt class="col-sm-4 text-muted">Payment Gateway</dt>
                        <dd class="col-sm-8 text-capitalize">{{ $payment->gateway ?? '—' }}</dd>

                        <dt class="col-sm-4 text-muted">Gateway Order ID</dt>
                        <dd class="col-sm-8 font-monospace small">{{ $payment->gateway_order_id ?? '—' }}</dd>

                        <dt class="col-sm-4 text-muted">Gateway Payment ID</dt>
                        <dd class="col-sm-8 font-monospace small">{{ $payment->gateway_payment_id ?? '—' }}</dd>

                        <dt class="col-sm-4 text-muted">Currency</dt>
                        <dd class="col-sm-8">{{ strtoupper($payment->currency ?? 'INR') }}</dd>

                        <dt class="col-sm-4 text-muted">Date &amp; Time</dt>
                        <dd class="col-sm-8">{{ $payment->created_at->format('d M Y, H:i:s') }}</dd>

                        @if($payment->updated_at && $payment->updated_at != $payment->created_at)
                            <dt class="col-sm-4 text-muted">Last Updated</dt>
                            <dd class="col-sm-8">{{ $payment->updated_at->format('d M Y, H:i:s') }}</dd>
                        @endif

                        @if($payment->notes)
                            <dt class="col-sm-4 text-muted">Notes</dt>
                            <dd class="col-sm-8">{{ $payment->notes }}</dd>
                        @endif

                    </dl>
                </div>
            </div>
        </div>

        {{-- User & Plan Summary --}}
        <div class="col-lg-5">

            {{-- User Card --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">
                    <i class="fas fa-user me-2 text-secondary"></i>Customer
                </div>
                <div class="card-body">
                    @if($payment->user)
                        <dl class="row mb-0">
                            <dt class="col-sm-4 text-muted">Name</dt>
                            <dd class="col-sm-8">
                                <a href="{{ route('admin.users.show', $payment->user) }}">
                                    {{ $payment->user->name }}
                                </a>
                            </dd>

                            <dt class="col-sm-4 text-muted">Email</dt>
                            <dd class="col-sm-8">
                                <a href="mailto:{{ $payment->user->email }}">
                                    {{ $payment->user->email }}
                                </a>
                            </dd>

                            <dt class="col-sm-4 text-muted">Phone</dt>
                            <dd class="col-sm-8">{{ $payment->user->phone ?? '—' }}</dd>

                            <dt class="col-sm-4 text-muted">Joined</dt>
                            <dd class="col-sm-8 small">
                                {{ $payment->user->created_at->format('d M Y') }}
                            </dd>
                        </dl>
                    @else
                        <p class="text-muted mb-0">User not found (may have been deleted).</p>
                    @endif
                </div>
            </div>

            {{-- Plan Card --}}
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-semibold">
                    <i class="fas fa-layer-group me-2 text-secondary"></i>Membership Plan
                </div>
                <div class="card-body">
                    @if($payment->membershipPlan)
                        <dl class="row mb-0">
                            <dt class="col-sm-4 text-muted">Plan Name</dt>
                            <dd class="col-sm-8 fw-semibold">{{ $payment->membershipPlan->name }}</dd>

                            <dt class="col-sm-4 text-muted">Price</dt>
                            <dd class="col-sm-8">&#8377;{{ number_format($payment->membershipPlan->price, 2) }}</dd>

                            <dt class="col-sm-4 text-muted">Duration</dt>
                            <dd class="col-sm-8">
                                @if($payment->membershipPlan->is_lifetime)
                                    <span class="badge bg-info text-dark">Lifetime</span>
                                @elseif($payment->membershipPlan->duration_days)
                                    {{ $payment->membershipPlan->duration_days }} days
                                @else
                                    —
                                @endif
                            </dd>

                            <dt class="col-sm-4 text-muted">Max Listings</dt>
                            <dd class="col-sm-8">
                                {{ $payment->membershipPlan->max_listings
                                    ? number_format($payment->membershipPlan->max_listings)
                                    : 'Unlimited' }}
                            </dd>
                        </dl>
                    @else
                        <p class="text-muted mb-0">Plan not found (may have been deleted).</p>
                    @endif
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
