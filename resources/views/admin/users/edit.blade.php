@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
<div class="content-header">
    <div>
        <div style="font-size:.875rem;color:#64748b;margin-bottom:.375rem;">
            <a href="{{ route('admin.users.index') }}" style="color:#3b82f6;text-decoration:none;">Users</a>
            <span style="margin:0 .375rem;">›</span>
            <a href="{{ route('admin.users.show', $user) }}" style="color:#3b82f6;text-decoration:none;">{{ $user->name }}</a>
            <span style="margin:0 .375rem;">›</span>
            <span>Edit</span>
        </div>
        <div class="content-title">Edit User</div>
    </div>
    <a href="{{ route('admin.users.show', $user) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Profile
    </a>
</div>

<div style="max-width:700px;">
    <div class="card">
        <div class="card-header">
            <div>
                <div style="font-weight:700;color:#1e293b;">{{ $user->name }}</div>
                <div style="font-size:.8125rem;color:#94a3b8;">ID #{{ $user->id }} &bull; Joined {{ $user->created_at->format('d M Y') }}</div>
            </div>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">
                    <div class="form-group">
                        <label class="form-label" for="name">Full Name <span style="color:#ef4444;">*</span></label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            class="form-control"
                            required
                            maxlength="255"
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email Address <span style="color:#ef4444;">*</span></label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            class="form-control"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="phone">Phone Number</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $user->phone) }}"
                        class="form-control"
                        maxlength="20"
                        placeholder="+91 XXXXX XXXXX"
                    >
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">
                    <div class="form-group">
                        <label class="form-label" for="membership_type">Membership Type <span style="color:#ef4444;">*</span></label>
                        <select id="membership_type" name="membership_type" class="form-control" required>
                            <option value="free"     {{ old('membership_type', $user->membership_type) === 'free'     ? 'selected' : '' }}>Free</option>
                            <option value="premium"  {{ old('membership_type', $user->membership_type) === 'premium'  ? 'selected' : '' }}>Premium</option>
                            <option value="lifetime" {{ old('membership_type', $user->membership_type) === 'lifetime' ? 'selected' : '' }}>Lifetime</option>
                        </select>
                        <div class="form-hint">Changing to premium/lifetime will not create a payment record.</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="account_status">Account Status <span style="color:#ef4444;">*</span></label>
                        <select id="account_status" name="account_status" class="form-control" required>
                            <option value="active"    {{ old('account_status', $user->account_status) === 'active'    ? 'selected' : '' }}>Active</option>
                            <option value="inactive"  {{ old('account_status', $user->account_status) === 'inactive'  ? 'selected' : '' }}>Inactive</option>
                            <option value="suspended" {{ old('account_status', $user->account_status) === 'suspended' ? 'selected' : '' }}>Suspended</option>
                        </select>
                    </div>
                </div>

                {{-- Admin toggle --}}
                <div class="form-group">
                    <label class="form-label">Admin Privileges</label>
                    <div style="padding:.875rem;background:#fffbeb;border:1.5px solid #fde68a;border-radius:8px;">
                        <div style="display:flex;align-items:center;gap:.75rem;">
                            <input
                                type="hidden"
                                name="is_admin"
                                value="0"
                            >
                            <input
                                type="checkbox"
                                id="is_admin"
                                name="is_admin"
                                value="1"
                                {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}
                                style="width:18px;height:18px;cursor:pointer;"
                            >
                            <label for="is_admin" style="font-size:.875rem;color:#92400e;cursor:pointer;margin:0;font-weight:600;">
                                <i class="fas fa-shield-alt"></i> Grant Admin Privileges
                            </label>
                        </div>
                        <div style="font-size:.8125rem;color:#a16207;margin-top:.5rem;margin-left:1.625rem;">
                            Warning: Admin users have full access to this panel and all management features.
                        </div>
                    </div>
                </div>

                {{-- Info box --}}
                <div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:8px;padding:1rem;margin-bottom:1.25rem;font-size:.875rem;color:#0c4a6e;">
                    <i class="fas fa-info-circle" style="margin-right:.375rem;"></i>
                    Password changes are not done here. Users reset their own passwords via the forgot password flow.
                    Listings and business profiles are not affected by editing this user.
                </div>

                <div style="display:flex;gap:.75rem;justify-content:flex-end;padding-top:.5rem;border-top:1px solid #e2e8f0;">
                    <a href="{{ route('admin.users.show', $user) }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
