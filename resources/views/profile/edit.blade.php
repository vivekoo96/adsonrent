@extends('layouts.dashboard')

@section('title', 'Profile Settings')

@section('content')

@php $user = auth()->user(); @endphp

<style>
    .page-header { margin-bottom: 28px; }
    .page-header h1 { font-size: 1.4rem; font-weight: 700; color: var(--dark); }
    .page-header p { font-size: .875rem; color: var(--gray); margin-top: 4px; }

    .settings-layout {
        display: grid;
        grid-template-columns: 220px 1fr;
        gap: 24px;
        align-items: start;
    }

    /* Side nav */
    .settings-nav {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        position: sticky;
        top: 80px;
    }
    .settings-nav-header {
        padding: 16px 18px;
        background: var(--gradient);
        color: #fff;
    }
    .settings-nav-avatar {
        width: 44px; height: 44px;
        border-radius: 50%;
        background: rgba(255,255,255,.25);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem; font-weight: 700; margin-bottom: 8px;
    }
    .settings-nav-name { font-size: .875rem; font-weight: 600; }
    .settings-nav-email { font-size: .75rem; opacity: .8; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 170px; }
    .settings-nav ul { padding: 8px; }
    .settings-nav ul li { margin-bottom: 2px; }
    .settings-nav ul li a {
        display: flex; align-items: center; gap: 10px;
        padding: 9px 12px; border-radius: var(--radius-md);
        font-size: .875rem; color: var(--dark-600);
        transition: background var(--transition), color var(--transition);
        text-decoration: none;
    }
    .settings-nav ul li a:hover { background: var(--primary-50); color: var(--primary); }
    .settings-nav ul li a.active { background: var(--primary-50); color: var(--primary); font-weight: 600; }
    .settings-nav ul li a i { width: 16px; text-align: center; opacity: .7; }

    /* Form cards */
    .form-card {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        margin-bottom: 20px;
    }
    .form-card:last-child { margin-bottom: 0; }
    .form-card-header {
        padding: 18px 24px;
        border-bottom: 1px solid var(--gray-100);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .form-card-header-icon {
        width: 36px; height: 36px;
        border-radius: var(--radius-md);
        background: var(--primary-50);
        color: var(--primary);
        display: flex; align-items: center; justify-content: center;
        font-size: .9rem; flex-shrink: 0;
    }
    .form-card-header-icon.danger { background: #fef2f2; color: var(--danger); }
    .form-card-header h2 { font-size: .9375rem; font-weight: 600; color: var(--dark); }
    .form-card-header p { font-size: .8rem; color: var(--gray); margin-top: 2px; }
    .form-card-body { padding: 24px; }

    .form-group { margin-bottom: 18px; }
    .form-group:last-child { margin-bottom: 0; }
    .form-label {
        display: block;
        font-size: .8375rem;
        font-weight: 600;
        color: var(--dark-600);
        margin-bottom: 6px;
    }
    .form-label .req { color: var(--danger); margin-left: 2px; }
    .form-input {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid var(--gray-300);
        border-radius: var(--radius-md);
        font-size: .875rem;
        font-family: var(--font);
        color: var(--dark);
        background: #fff;
        transition: border-color var(--transition), box-shadow var(--transition);
        outline: none;
    }
    .form-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    }
    .form-hint { font-size: .78rem; color: var(--gray); margin-top: 5px; }
    .field-error { font-size: .78rem; color: var(--danger); margin-top: 4px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    /* Password strength */
    .password-strength { margin-top: 6px; }
    .strength-bar { height: 4px; background: var(--gray-200); border-radius: 999px; overflow: hidden; }
    .strength-fill { height: 100%; border-radius: 999px; transition: width .3s, background .3s; width: 0; }
    .strength-label { font-size: .75rem; margin-top: 4px; }

    /* Buttons */
    .btn-save {
        padding: 10px 22px;
        background: var(--gradient);
        color: #fff;
        border: none;
        border-radius: var(--radius-md);
        font-size: .875rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: opacity var(--transition);
    }
    .btn-save:hover { opacity: .9; }
    .btn-danger-outline {
        padding: 10px 22px;
        background: transparent;
        color: var(--danger);
        border: 1.5px solid var(--danger);
        border-radius: var(--radius-md);
        font-size: .875rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background var(--transition), color var(--transition);
    }
    .btn-danger-outline:hover { background: var(--danger); color: #fff; }

    /* Danger zone */
    .danger-zone-box {
        background: #fef2f2;
        border: 1.5px solid #fecaca;
        border-radius: var(--radius-lg);
        padding: 20px;
    }
    .danger-zone-box p { font-size: .875rem; color: #991b1b; line-height: 1.65; margin-bottom: 16px; }

    /* Avatar upload */
    .avatar-upload {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 24px;
    }
    .avatar-preview {
        width: 72px; height: 72px;
        border-radius: 50%;
        background: var(--gradient);
        color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.75rem; font-weight: 700;
        flex-shrink: 0;
        overflow: hidden;
    }
    .avatar-preview img { width: 100%; height: 100%; object-fit: cover; }
    .avatar-upload-btn {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 7px 16px;
        border: 1.5px solid var(--gray-300);
        border-radius: var(--radius-md);
        font-size: .8rem;
        font-weight: 600;
        color: var(--dark-600);
        background: #fff;
        cursor: pointer;
        transition: border-color var(--transition), background var(--transition);
    }
    .avatar-upload-btn:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-50); }

    @media (max-width: 860px) {
        .settings-layout { grid-template-columns: 1fr; }
        .settings-nav { position: static; }
        .form-row { grid-template-columns: 1fr; }
    }
</style>

<div class="page-header">
    <h1>Profile Settings</h1>
    <p>Manage your account details, security, and preferences.</p>
</div>

<div class="settings-layout">
    {{-- Side nav --}}
    <div class="settings-nav">
        <div class="settings-nav-header">
            <div class="settings-nav-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            <div class="settings-nav-name">{{ $user->name }}</div>
            <div class="settings-nav-email">{{ $user->email }}</div>
        </div>
        <ul>
            <li><a href="#profile-info" class="active"><i class="fas fa-user"></i> Profile Info</a></li>
            <li><a href="#change-password"><i class="fas fa-lock"></i> Password</a></li>
            <li><a href="#notifications"><i class="fas fa-bell"></i> Notifications</a></li>
            <li><a href="#delete-account"><i class="fas fa-trash"></i> Delete Account</a></li>
        </ul>
    </div>

    {{-- Forms --}}
    <div>

        {{-- ── Profile Info ── --}}
        <div class="form-card" id="profile-info">
            <div class="form-card-header">
                <div class="form-card-header-icon"><i class="fas fa-user"></i></div>
                <div>
                    <h2>Profile Information</h2>
                    <p>Update your name, email, and contact details.</p>
                </div>
            </div>
            <div class="form-card-body">
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="avatar-upload">
                        <div class="avatar-preview" id="avatarPreview">
                            @if($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" id="avatarImg">
                            @else
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            @endif
                        </div>
                        <div>
                            <label for="avatarInput" class="avatar-upload-btn">
                                <i class="fas fa-camera"></i> Change Photo
                            </label>
                            <input type="file" id="avatarInput" name="avatar" accept="image/*" style="display:none;" onchange="previewAvatar(this)">
                            <p style="font-size:.75rem; color:var(--gray); margin-top:6px;">JPG, PNG — Max 1MB</p>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="name">Full Name <span class="req">*</span></label>
                            <input type="text" id="name" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
                            @error('name')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="email">Email Address <span class="req">*</span></label>
                            <input type="email" id="email" name="email" class="form-input" value="{{ old('email', $user->email) }}" required>
                            @error('email')<p class="field-error">{{ $message }}</p>@enderror
                            @if($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                                <p class="form-hint" style="color:var(--warning);">
                                    <i class="fas fa-triangle-exclamation"></i> Email not verified.
                                    <a href="{{ route('verification.send') }}" style="color:var(--primary);" onclick="event.preventDefault(); document.getElementById('send-verification').submit();">Resend verification</a>
                                </p>
                                <form id="send-verification" method="POST" action="{{ route('verification.send') }}">@csrf</form>
                            @endif
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" class="form-input" value="{{ old('phone', $user->phone ?? '') }}" placeholder="+91 98765 43210">
                        <p class="form-hint">Used for business enquiry notifications. Not shown publicly.</p>
                        @error('phone')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="bio">Short Bio</label>
                        <textarea id="bio" name="bio" class="form-input" rows="3" style="resize:vertical;" placeholder="Tell people a little about yourself or your business...">{{ old('bio', $user->bio ?? '') }}</textarea>
                        @error('bio')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div style="display:flex; align-items:center; gap:10px; padding-top:4px;">
                        <button type="submit" class="btn-save">
                            <i class="fas fa-check"></i> Save Changes
                        </button>
                        @if(session('profile_updated'))
                            <span style="color:var(--success); font-size:.875rem; display:flex; align-items:center; gap:6px;">
                                <i class="fas fa-circle-check"></i> Profile updated!
                            </span>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        {{-- ── Change Password ── --}}
        <div class="form-card" id="change-password">
            <div class="form-card-header">
                <div class="form-card-header-icon"><i class="fas fa-lock"></i></div>
                <div>
                    <h2>Change Password</h2>
                    <p>Use a strong password that you don't use elsewhere.</p>
                </div>
            </div>
            <div class="form-card-body">
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label class="form-label" for="current_password">Current Password <span class="req">*</span></label>
                        <input type="password" id="current_password" name="current_password" class="form-input" autocomplete="current-password" required>
                        @error('current_password')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">New Password <span class="req">*</span></label>
                        <input type="password" id="password" name="password" class="form-input" autocomplete="new-password" required oninput="checkStrength(this.value)">
                        <div class="password-strength">
                            <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                            <div class="strength-label" id="strengthLabel" style="color:var(--gray);"></div>
                        </div>
                        @error('password')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Confirm New Password <span class="req">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" autocomplete="new-password" required>
                        @error('password_confirmation')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div style="display:flex; align-items:center; gap:10px;">
                        <button type="submit" class="btn-save">
                            <i class="fas fa-key"></i> Update Password
                        </button>
                        @if(session('password_updated'))
                            <span style="color:var(--success); font-size:.875rem; display:flex; align-items:center; gap:6px;">
                                <i class="fas fa-circle-check"></i> Password updated!
                            </span>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        {{-- ── Notification Preferences ── --}}
        <div class="form-card" id="notifications">
            <div class="form-card-header">
                <div class="form-card-header-icon"><i class="fas fa-bell"></i></div>
                <div>
                    <h2>Notification Preferences</h2>
                    <p>Choose what emails you'd like to receive from Adsonrent.</p>
                </div>
            </div>
            <div class="form-card-body">
                <form method="POST" action="{{ route('profile.notifications') ?? '#' }}">
                    @csrf
                    @method('PATCH')

                    @php
                        $notifPrefs = $user->notification_preferences ?? [];
                    @endphp

                    @foreach([
                        ['key' => 'listing_approved', 'label' => 'Listing Approved', 'desc' => 'When one of your listings is approved or goes live.'],
                        ['key' => 'new_enquiry', 'label' => 'New Enquiry Received', 'desc' => 'When someone sends an enquiry through your listing.'],
                        ['key' => 'subscription_renewal', 'label' => 'Subscription Renewal Reminder', 'desc' => 'Reminder 3 days before your plan renews.'],
                        ['key' => 'platform_updates', 'label' => 'Platform Updates', 'desc' => 'New features, improvements, and important announcements.'],
                        ['key' => 'marketing', 'label' => 'Tips &amp; Promotions', 'desc' => 'Business tips, promotional offers, and guides.'],
                    ] as $notif)
                        <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:16px; padding:12px 0; border-bottom:1px solid var(--gray-100);">
                            <div>
                                <strong style="font-size:.875rem; color:var(--dark); display:block; margin-bottom:2px;">{!! $notif['label'] !!}</strong>
                                <span style="font-size:.8rem; color:var(--gray);">{{ $notif['desc'] }}</span>
                            </div>
                            <label style="position:relative; width:44px; height:24px; flex-shrink:0; cursor:pointer;">
                                <input type="checkbox" name="notifications[{{ $notif['key'] }}]" value="1" style="opacity:0; width:0; height:0;" {{ in_array($notif['key'], $notifPrefs) ? 'checked' : '' }} onchange="this.closest('label').querySelector('.track').style.background = this.checked ? 'var(--primary)' : 'var(--gray-300)'; this.closest('label').querySelector('.thumb').style.transform = this.checked ? 'translateX(20px)' : 'none';">
                                <span class="track" style="position:absolute; inset:0; border-radius:999px; background:{{ in_array($notif['key'], $notifPrefs) ? 'var(--primary)' : 'var(--gray-300)' }}; transition:background .2s;"></span>
                                <span class="thumb" style="position:absolute; width:18px; height:18px; background:#fff; border-radius:50%; top:3px; left:3px; box-shadow:0 1px 3px rgba(0,0,0,.2); transition:transform .2s; transform:{{ in_array($notif['key'], $notifPrefs) ? 'translateX(20px)' : 'none' }};"></span>
                            </label>
                        </div>
                    @endforeach

                    <div style="margin-top:18px;">
                        <button type="submit" class="btn-save">
                            <i class="fas fa-check"></i> Save Preferences
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ── Delete Account ── --}}
        <div class="form-card" id="delete-account">
            <div class="form-card-header">
                <div class="form-card-header-icon danger"><i class="fas fa-trash"></i></div>
                <div>
                    <h2>Delete Account</h2>
                    <p>Permanently delete your account and all associated data.</p>
                </div>
            </div>
            <div class="form-card-body">
                <div class="danger-zone-box">
                    <p>
                        <strong>Warning:</strong> Deleting your account is permanent and cannot be undone. All your listings, business profiles, messages, and data will be erased immediately. Active subscriptions will not be refunded.
                    </p>
                    <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Are you absolutely sure? This will permanently delete your account and all your data. This cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <div class="form-group" style="margin-bottom:16px;">
                            <label class="form-label" for="delete_password">Confirm your password to proceed <span class="req">*</span></label>
                            <input type="password" id="delete_password" name="password" class="form-input" style="max-width:320px;" placeholder="Enter your current password" required>
                            @error('password', 'userDeletion')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                        <button type="submit" class="btn-danger-outline">
                            <i class="fas fa-trash"></i> Delete My Account Permanently
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
    function previewAvatar(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var preview = document.getElementById('avatarPreview');
                preview.innerHTML = '<img src="' + e.target.result + '" style="width:100%; height:100%; object-fit:cover;" alt="Avatar">';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function checkStrength(val) {
        var fill = document.getElementById('strengthFill');
        var label = document.getElementById('strengthLabel');
        if (!fill || !label) return;

        var strength = 0;
        if (val.length >= 8) strength++;
        if (val.length >= 12) strength++;
        if (/[A-Z]/.test(val)) strength++;
        if (/[0-9]/.test(val)) strength++;
        if (/[^A-Za-z0-9]/.test(val)) strength++;

        var colors = ['#ef4444', '#f59e0b', '#f59e0b', '#10b981', '#10b981'];
        var labels = ['', 'Weak', 'Fair', 'Good', 'Strong', 'Very Strong'];
        fill.style.width = (strength * 20) + '%';
        fill.style.background = colors[Math.max(0, strength - 1)] || '#ef4444';
        label.textContent = labels[strength] || '';
        label.style.color = colors[Math.max(0, strength - 1)] || '#ef4444';
    }

    // Side nav smooth scroll
    document.querySelectorAll('.settings-nav a[href^="#"]').forEach(function(a) {
        a.addEventListener('click', function(e) {
            e.preventDefault();
            var target = document.querySelector(a.getAttribute('href'));
            if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            document.querySelectorAll('.settings-nav a').forEach(function(l) { l.classList.remove('active'); });
            a.classList.add('active');
        });
    });
</script>
@endpush

@endsection
