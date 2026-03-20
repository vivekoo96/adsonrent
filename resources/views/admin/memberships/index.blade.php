@extends('layouts.admin')

@section('title', 'Membership Plans')

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Membership Plans</h1>
            <p class="text-muted small mb-0">Manage subscription plans for Adsonrent</p>
        </div>
        <a href="{{ route('admin.memberships.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Create Plan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Plan Name</th>
                            <th>Price (&#8377;)</th>
                            <th>Duration</th>
                            <th>Max Listings</th>
                            <th>Features</th>
                            <th>Status</th>
                            <th>Sort Order</th>
                            <th class="text-end pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($plans as $plan)
                            <tr>
                                <td class="ps-3 text-muted small">{{ $plan->id }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $plan->name }}</div>
                                    <div class="text-muted small font-monospace">{{ $plan->slug }}</div>
                                </td>
                                <td class="fw-semibold">&#8377;{{ number_format($plan->price, 2) }}</td>
                                <td>
                                    @if($plan->is_lifetime)
                                        <span class="badge bg-info text-dark">Lifetime</span>
                                    @elseif($plan->duration_days)
                                        {{ $plan->duration_days }} days
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($plan->max_listings)
                                        {{ number_format($plan->max_listings) }}
                                    @else
                                        <span class="text-muted">Unlimited</span>
                                    @endif
                                </td>
                                <td style="max-width:200px;">
                                    @if($plan->features && count($plan->features))
                                        <ul class="list-unstyled mb-0 small">
                                            @foreach(array_slice($plan->features, 0, 3) as $feature)
                                                <li><i class="fas fa-check text-success me-1"></i>{{ $feature }}</li>
                                            @endforeach
                                            @if(count($plan->features) > 3)
                                                <li class="text-muted">+{{ count($plan->features) - 3 }} more&hellip;</li>
                                            @endif
                                        </ul>
                                    @else
                                        <span class="text-muted small">None</span>
                                    @endif
                                </td>
                                <td>
                                    @if($plan->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>{{ $plan->sort_order ?? 0 }}</td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('admin.memberships.edit', $plan) }}"
                                       class="btn btn-sm btn-outline-primary me-1">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.memberships.destroy', $plan) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Delete this plan? This cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="fas fa-layer-group fa-2x mb-2 d-block"></i>
                                    No membership plans yet.
                                    <a href="{{ route('admin.memberships.create') }}">Create the first plan.</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($plans->hasPages())
            <div class="card-footer bg-white d-flex justify-content-end">
                {{ $plans->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
