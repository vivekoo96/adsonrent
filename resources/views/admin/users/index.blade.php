@extends('layouts.admin')

@section('title', 'Users')

@section('content')
<div class="content-header">
    <div>
        <div class="content-title">Users</div>
        <div class="content-subtitle">Manage registered users &mdash; {{ $users->total() }} total</div>
    </div>
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('admin.users.index') }}" class="filter-bar">
    <div style="flex:1;min-width:220px;position:relative;">
        <i class="fas fa-search" style="position:absolute;left:.75rem;top:50%;transform:translateY(-50%);color:#94a3b8;pointer-events:none;"></i>
        <input type="text" name="q" value="{{ $search }}" placeholder="Search name, email or phone..." class="form-control" style="padding-left:2.25rem;">
    </div>
    <select name="status" class="form-control" style="width:auto;min-width:160px;">
        <option value="">All Statuses</option>
        <option value="active"    {{ $status === 'active'    ? 'selected' : '' }}>Active</option>
        <option value="inactive"  {{ $status === 'inactive'  ? 'selected' : '' }}>Inactive</option>
        <option value="suspended" {{ $status === 'suspended' ? 'selected' : '' }}>Suspended</option>
    </select>
    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
    @if($search || $status)
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Clear</a>
    @endif
</form>

<div class="card">
    <div style="overflow-x:auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Membership</th>
                    <th>Account Status</th>
                    <th style="text-align:center;">Listings</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:.75rem;">
                            <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#8b5cf6);display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:.875rem;flex-shrink:0;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-weight:600;color:#1e293b;">{{ $user->name }}</div>
                                <div style="font-size:.8125rem;color:#94a3b8;">{{ $user->email }}</div>
                                @if($user->phone)
                                    <div style="font-size:.8125rem;color:#94a3b8;">{{ $user->phone }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($user->is_admin)
                            <span class="badge badge-purple"><i class="fas fa-shield-alt"></i> Admin</span>
                        @else
                            <span class="badge badge-gray">User</span>
                        @endif
                    </td>
                    <td>
                        @if($user->membership_type === 'premium')
                            <span class="badge badge-purple">Premium</span>
                        @elseif($user->membership_type === 'lifetime')
                            <span class="badge badge-warning"><i class="fas fa-crown"></i> Lifetime</span>
                        @else
                            <span class="badge badge-gray">Free</span>
                        @endif
                        @if($user->membership_expires_at && $user->membership_type !== 'lifetime')
                            <div style="font-size:.75rem;color:#94a3b8;margin-top:.25rem;">
                                Exp: {{ $user->membership_expires_at->format('d M Y') }}
                            </div>
                        @endif
                    </td>
                    <td>
                        @if($user->account_status === 'active')
                            <span class="badge badge-success">Active</span>
                        @elseif($user->account_status === 'suspended')
                            <span class="badge badge-danger">Suspended</span>
                        @elseif($user->account_status === 'inactive')
                            <span class="badge badge-gray">Inactive</span>
                        @else
                            <span class="badge badge-gray">{{ ucfirst($user->account_status) }}</span>
                        @endif
                        @if($user->isLocked())
                            <span class="badge badge-danger" style="margin-left:.25rem;"><i class="fas fa-lock"></i> Locked</span>
                        @endif
                    </td>
                    <td style="text-align:center;">
                        <span style="font-weight:700;color:#1e293b;">{{ $user->listings_count ?? $user->listings()->count() }}</span>
                    </td>
                    <td style="color:#64748b;font-size:.8125rem;white-space:nowrap;">
                        {{ $user->created_at->format('d M Y') }}<br>
                        <span style="color:#94a3b8;">{{ $user->created_at->format('h:i A') }}</span>
                    </td>
                    <td>
                        <div style="display:flex;gap:.375rem;flex-wrap:wrap;">
                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-info btn-sm" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-secondary btn-sm" title="Edit">
                                <i class="fas fa-pencil-alt"></i>
                            </a>

                            @if($user->account_status === 'suspended')
                                <form method="POST" action="{{ route('admin.users.activate', $user) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" title="Activate">
                                        <i class="fas fa-user-check"></i>
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.users.suspend', $user) }}" style="display:inline;"
                                    onsubmit="return confirm('Suspend {{ addslashes($user->name) }}?')">
                                    @csrf
                                    <button type="submit" class="btn btn-warning btn-sm" title="Suspend">
                                        <i class="fas fa-user-slash"></i>
                                    </button>
                                </form>
                            @endif

                            @if($user->locked_until && $user->locked_until->isFuture())
                                <form method="POST" action="{{ route('admin.users.unlock', $user) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-warning btn-sm" title="Unlock Account">
                                        <i class="fas fa-unlock"></i>
                                    </button>
                                </form>
                            @endif

                            @if(!$user->is_admin)
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" style="display:inline;"
                                    onsubmit="return confirm('Permanently delete {{ addslashes($user->name) }}? All their data will be removed.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:3rem;color:#94a3b8;">
                        <i class="fas fa-users" style="font-size:2rem;display:block;margin-bottom:.75rem;"></i>
                        No users found@if($search || $status) — try adjusting your filters@endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div style="padding:1rem 1.5rem;border-top:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.75rem;">
        <div style="font-size:.875rem;color:#64748b;">
            Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }} users
        </div>
        <ul class="pagination">
            <li class="page-item {{ $users->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $users->previousPageUrl() }}">&lsaquo;</a>
            </li>
            @foreach($users->getUrlRange(max(1, $users->currentPage() - 2), min($users->lastPage(), $users->currentPage() + 2)) as $page => $url)
                <li class="page-item {{ $users->currentPage() === $page ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach
            <li class="page-item {{ !$users->hasMorePages() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $users->nextPageUrl() }}">&rsaquo;</a>
            </li>
        </ul>
    </div>
    @endif
</div>
@endsection
