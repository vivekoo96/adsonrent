<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ?? 'Dashboard' }} — Adsonrent</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Inter',sans-serif;background:#f8fafc;color:#1e293b;display:flex;min-height:100vh}
.dash-sidebar{width:240px;background:#1e293b;color:#94a3b8;flex-shrink:0;position:fixed;top:0;left:0;height:100vh;overflow-y:auto;z-index:100;display:flex;flex-direction:column}
.dash-brand{padding:1.25rem 1.5rem;border-bottom:1px solid #334155;font-size:1.125rem;font-weight:800;background:linear-gradient(135deg,#3b82f6,#8b5cf6);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
.dash-nav{flex:1;padding:.75rem 0}
.dash-link{display:flex;align-items:center;gap:.75rem;padding:.625rem 1.25rem;color:#94a3b8;font-size:.875rem;font-weight:500;text-decoration:none;transition:all .15s}
.dash-link:hover{background:#334155;color:white}
.dash-link.active{background:rgba(59,130,246,.15);color:#60a5fa;border-left:3px solid #3b82f6}
.dash-link i{width:16px;text-align:center}
.dash-divider{padding:.625rem 1.25rem .25rem;font-size:.65rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#475569}
.dash-main{margin-left:240px;flex:1;display:flex;flex-direction:column}
.dash-topbar{background:white;padding:.875rem 1.5rem;border-bottom:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center}
.dash-content{padding:1.5rem;flex:1}
.alert-success{background:#dcfce7;color:#166534;padding:.75rem 1rem;border-radius:10px;margin-bottom:1.25rem;font-size:.875rem}
.alert-error{background:#fee2e2;color:#991b1b;padding:.75rem 1rem;border-radius:10px;margin-bottom:1.25rem;font-size:.875rem}
</style>
@stack('styles')
</head>
<body>
<aside class="dash-sidebar">
<div class="dash-brand">Adsonrent</div>
<nav class="dash-nav">
<a href="{{ route('dashboard') }}" class="dash-link {{ request()->is('dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> Dashboard</a>
<div class="dash-divider">Business</div>
<a href="{{ route('business-profiles.index') }}" class="dash-link {{ request()->routeIs('business-profiles.*') ? 'active' : '' }}"><i class="fas fa-building"></i> My Businesses</a>
<a href="{{ route('listings.index') }}" class="dash-link {{ request()->routeIs('listings.*') ? 'active' : '' }}"><i class="fas fa-list"></i> My Listings</a>
<a href="{{ route('ads.index') }}" class="dash-link {{ request()->routeIs('ads.*') ? 'active' : '' }}"><i class="fas fa-ad"></i> My Ads</a>
<div class="dash-divider">Account</div>
<a href="{{ route('dashboard.payments') }}" class="dash-link {{ request()->routeIs('dashboard.payments') ? 'active' : '' }}"><i class="fas fa-credit-card"></i> Payments</a>
<a href="{{ route('dashboard.membership') }}" class="dash-link {{ request()->routeIs('dashboard.membership') ? 'active' : '' }}"><i class="fas fa-crown"></i> Membership</a>
<a href="{{ route('dashboard.notifications') }}" class="dash-link {{ request()->routeIs('dashboard.notifications') ? 'active' : '' }}"><i class="fas fa-bell"></i> Notifications</a>
<a href="{{ route('dashboard.profile') }}" class="dash-link {{ request()->routeIs('dashboard.profile') ? 'active' : '' }}"><i class="fas fa-user-cog"></i> Profile</a>
<div class="dash-divider">Site</div>
<a href="{{ route('home') }}" class="dash-link"><i class="fas fa-globe"></i> Back to Site</a>
@if(auth()->user()?->is_admin)
<a href="{{ route('admin.dashboard') }}" class="dash-link"><i class="fas fa-shield-alt"></i> Admin Panel</a>
@endif
</nav>
<div style="padding:1rem;border-top:1px solid #334155;">
<form method="POST" action="{{ route('logout') }}">@csrf
<button type="submit" style="background:none;border:none;color:#94a3b8;font-size:.875rem;cursor:pointer;font-family:inherit;width:100%;text-align:left;padding:.5rem;"><i class="fas fa-sign-out-alt" style="margin-right:.5rem;"></i> Sign Out</button>
</form>
</div>
</aside>
<div class="dash-main">
<div class="dash-topbar">
<div style="font-size:.9375rem;font-weight:600;">{{ $title ?? 'Dashboard' }}</div>
<div style="display:flex;align-items:center;gap:.75rem;font-size:.875rem;">
<i class="fas fa-user-circle" style="color:#3b82f6;font-size:1.25rem;"></i>
<span>{{ auth()->user()->name ?? '' }}</span>
<span style="background:#eff6ff;color:#1d4ed8;font-size:.7rem;font-weight:700;padding:.15rem .5rem;border-radius:9999px;text-transform:uppercase;">{{ ucfirst(auth()->user()->membership_type ?? 'Free') }}</span>
</div>
</div>
<div class="dash-content">
@if(session('success'))<div class="alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif
@if(session('error'))<div class="alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>@endif
{{ $slot }}
</div>
</div>
@stack('scripts')
</body>
</html>
