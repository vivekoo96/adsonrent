@extends('layouts.admin')

@section('title', 'Membership Plans')

@section('content')

<div class="content-header">
    <div>
        <div class="content-title">Membership Plans</div>
        <div class="content-subtitle">Manage subscription plans for Adsonrent</div>
    </div>
    <a href="{{ route('admin.memberships.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Create Plan
    </a>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Plan Name</th>
                    <th>Price (&#8377;)</th>
                    <th>Duration</th>
                    <th>Max Listings</th>
                    <th>Features</th>
                    <th>Status</th>
                    <th>Sort Order</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($plans as $plan)
                    <tr>
                        <td style="color:#94a3b8;font-size:.8125rem;">{{ $plan->id }}</td>
                        <td>
                            <div style="font-weight:600;">{{ $plan->name }}</div>
                            <div style="font-size:.8125rem;color:#64748b;font-family:monospace;">{{ $plan->slug }}</div>
                        </td>
                        <td style="font-weight:600;">&#8377;{{ number_format($plan->price, 2) }}</td>
                        <td>
                            @if($plan->is_lifetime)
                                <span class="badge badge-info">Lifetime</span>
                            @elseif($plan->duration_days)
                                {{ $plan->duration_days }} days
                            @else
                                <span style="color:#94a3b8;">—</span>
                            @endif
                        </td>
                        <td>
                            @if($plan->max_listings)
                                {{ number_format($plan->max_listings) }}
                            @else
                                <span style="color:#94a3b8;">Unlimited</span>
                            @endif
                        </td>
                        <td style="max-width:200px;">
                            @if($plan->features && count($plan->features))
                                <ul style="list-style:none;margin:0;padding:0;font-size:.8125rem;">
                                    @foreach(array_slice($plan->features, 0, 3) as $feature)
                                        <li style="display:flex;align-items:center;gap:.375rem;">
                                            <i class="fas fa-check" style="color:#16a34a;font-size:.75rem;"></i>
                                            {{ $feature }}
                                        </li>
                                    @endforeach
                                    @if(count($plan->features) > 3)
                                        <li style="color:#94a3b8;">+{{ count($plan->features) - 3 }} more&hellip;</li>
                                    @endif
                                </ul>
                            @else
                                <span style="font-size:.8125rem;color:#94a3b8;">None</span>
                            @endif
                        </td>
                        <td>
                            @if($plan->is_active)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-gray">Inactive</span>
                            @endif
                        </td>
                        <td>{{ $plan->sort_order ?? 0 }}</td>
                        <td style="text-align:right;">
                            <div style="display:inline-flex;gap:.5rem;align-items:center;">
                                <a href="{{ route('admin.memberships.edit', $plan) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.memberships.destroy', $plan) }}"
                                      method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Delete this plan? This cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center;padding:3rem 1rem;color:#94a3b8;">
                            <i class="fas fa-layer-group" style="font-size:2rem;display:block;margin-bottom:.75rem;"></i>
                            No membership plans yet.
                            <a href="{{ route('admin.memberships.create') }}" style="color:#3b82f6;">Create the first plan.</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($plans->hasPages())
        <div style="padding:1rem 1.5rem;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;">
            {{ $plans->links() }}
        </div>
    @endif
</div>

@endsection
