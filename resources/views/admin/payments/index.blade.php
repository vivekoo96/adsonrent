@extends('layouts.admin')

@section('title', 'Payments')

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Payments</h1>
            <p class="text-muted small mb-0">All payment transactions on Adsonrent</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Stats Row --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success bg-opacity-10 p-3">
                        <i class="fas fa-rupee-sign fa-lg text-success"></i>
                    </div>
                    <div>
                        <div class="small text-muted">Total Revenue</div>
                        <div class="fs-5 fw-bold">&#8377;{{ number_format($stats['total_revenue'], 2) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary bg-opacity-10 p-3">
                        <i class="fas fa-check-circle fa-lg text-primary"></i>
                    </div>
                    <div>
                        <div class="small text-muted">Completed</div>
                        <div class="fs-5 fw-bold">{{ number_format($stats['completed_payments']) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-warning bg-opacity-10 p-3">
                        <i class="fas fa-clock fa-lg text-warning"></i>
                    </div>
                    <div>
                        <div class="small text-muted">Pending</div>
                        <div class="fs-5 fw-bold">{{ number_format($stats['pending_payments']) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-danger bg-opacity-10 p-3">
                        <i class="fas fa-times-circle fa-lg text-danger"></i>
                    </div>
                    <div>
                        <div class="small text-muted">Failed</div>
                        <div class="fs-5 fw-bold">{{ number_format($stats['failed_payments']) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body py-2">
            <form method="GET" action="{{ route('admin.payments.index') }}" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <input type="text" name="q" class="form-control form-control-sm"
                           placeholder="Search by user name, email or transaction ID…"
                           value="{{ $search ?? '' }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All Statuses</option>
                        <option value="completed" {{ ($status ?? '') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="pending"   {{ ($status ?? '') === 'pending'   ? 'selected' : '' }}>Pending</option>
                        <option value="failed"    {{ ($status ?? '') === 'failed'    ? 'selected' : '' }}>Failed</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="fas fa-search me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-secondary ms-1">
                        Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>User</th>
                            <th>Plan</th>
                            <th>Amount (&#8377;)</th>
                            <th>Gateway</th>
                            <th>Transaction ID</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-end pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                            <tr>
                                <td class="ps-3 text-muted small">{{ $payment->id }}</td>
                                <td>
                                    @if($payment->user)
                                        <div class="fw-semibold">{{ $payment->user->name }}</div>
                                        <div class="text-muted small">{{ $payment->user->email }}</div>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($payment->membershipPlan)
                                        {{ $payment->membershipPlan->name }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">&#8377;{{ number_format($payment->amount, 2) }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border text-capitalize">
                                        {{ $payment->gateway ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="font-monospace small text-muted">
                                        {{ $payment->transaction_id ?? '—' }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'completed' => 'success',
                                            'pending'   => 'warning',
                                            'failed'    => 'danger',
                                        ];
                                        $color = $statusColors[$payment->status] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $color }} text-capitalize">
                                        {{ $payment->status }}
                                    </span>
                                </td>
                                <td class="small text-muted">
                                    {{ $payment->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('admin.payments.show', $payment) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="fas fa-receipt fa-2x mb-2 d-block"></i>
                                    No payments found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($payments->hasPages())
            <div class="card-footer bg-white d-flex justify-content-end">
                {{ $payments->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
