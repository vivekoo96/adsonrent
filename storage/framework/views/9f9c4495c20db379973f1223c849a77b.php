<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<title><?php echo $__env->yieldContent('title', 'Admin'); ?> — Adsonrent Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
* { box-sizing: border-box; margin:0; padding:0; }
body { font-family: 'Inter', sans-serif; background: #f1f5f9; display: flex; min-height: 100vh; }
.sidebar { width: 260px; background: #1e293b; color: #cbd5e1; flex-shrink: 0; display: flex; flex-direction: column; position: fixed; top:0; left:0; height:100vh; overflow-y:auto; z-index:100; }
.sidebar-header { padding: 1.5rem; border-bottom: 1px solid #334155; }
.sidebar-brand { font-size: 1.25rem; font-weight: 800; color: white; }
.sidebar-brand span { background: linear-gradient(135deg,#3b82f6,#8b5cf6); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
.sidebar-user { padding: 1rem 1.5rem; border-bottom: 1px solid #334155; font-size:.8125rem; color:#94a3b8; }
.sidebar-user strong { color:white; display:block; font-size:.9rem; }
nav { flex:1; padding: 1rem 0; }
.menu-item { display:flex; align-items:center; gap:.75rem; padding: .75rem 1.5rem; color:#94a3b8; font-size:.875rem; font-weight:500; transition: all .15s; text-decoration:none; }
.menu-item:hover { background:#334155; color:white; }
.menu-item.active { background: linear-gradient(135deg,rgba(59,130,246,.2),rgba(139,92,246,.2)); color:white; border-left:3px solid #3b82f6; }
.menu-item i { width:16px; text-align:center; }
.menu-divider { padding: .75rem 1.5rem .375rem; font-size:.6875rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:#475569; }
.main-content { margin-left: 260px; flex:1; display:flex; flex-direction:column; min-height:100vh; }
.top-bar { background:white; padding: 1rem 1.5rem; border-bottom:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; z-index:50; }
.top-bar-title { font-size:1rem; font-weight:600; color:#1e293b; }
.top-bar-actions { display:flex; align-items:center; gap:1rem; font-size:.875rem; }
.content-area { padding: 1.5rem; flex:1; }
.content-header { margin-bottom: 1.5rem; display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:1rem; }
.content-title { font-size: 1.375rem; font-weight:700; color:#1e293b; }
.content-subtitle { font-size:.875rem; color:#64748b; margin-top:.25rem; }
.card { background:white; border-radius:12px; border:1px solid #e2e8f0; box-shadow:0 1px 3px rgba(0,0,0,.04); overflow:hidden; }
.card-header { padding:1rem 1.5rem; border-bottom:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center; }
.card-body { padding:1.5rem; }
.table { width:100%; border-collapse:collapse; font-size:.875rem; }
.table th { padding:.75rem 1rem; text-align:left; font-size:.75rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; color:#64748b; border-bottom:2px solid #e2e8f0; background:#f8fafc; white-space:nowrap; }
.table td { padding:1rem; border-bottom:1px solid #f1f5f9; vertical-align:middle; }
.table tr:last-child td { border-bottom:none; }
.table tr:hover td { background:#f8fafc; }
.badge { display:inline-block; padding:.2rem .6rem; border-radius:9999px; font-size:.75rem; font-weight:700; }
.badge-success { background:#dcfce7; color:#166534; }
.badge-warning { background:#fef9c3; color:#713f12; }
.badge-danger  { background:#fee2e2; color:#991b1b; }
.badge-info    { background:#dbeafe; color:#1e40af; }
.badge-gray    { background:#f1f5f9; color:#475569; }
.badge-purple  { background:#f3e8ff; color:#7e22ce; }
.btn { display:inline-flex; align-items:center; gap:.375rem; padding:.5rem 1rem; border-radius:8px; font-size:.875rem; font-weight:600; cursor:pointer; border:none; font-family:inherit; transition:all .2s; text-decoration:none; white-space:nowrap; }
.btn-primary { background:linear-gradient(135deg,#3b82f6,#8b5cf6); color:white; }
.btn-primary:hover { transform:translateY(-1px); box-shadow:0 4px 12px rgba(59,130,246,.35); }
.btn-success { background:#10b981; color:white; }
.btn-success:hover { background:#059669; }
.btn-danger  { background:#ef4444; color:white; }
.btn-danger:hover  { background:#dc2626; }
.btn-secondary { background:#f1f5f9; color:#475569; border:1px solid #e2e8f0; }
.btn-secondary:hover { background:#e2e8f0; }
.btn-sm { padding:.3rem .75rem; font-size:.8125rem; }
.btn-warning { background:#f59e0b; color:white; }
.btn-warning:hover { background:#d97706; }
.btn-info { background:#0ea5e9; color:white; }
.btn-info:hover { background:#0284c7; }
.form-control { width:100%; padding:.625rem .875rem; border:1.5px solid #e2e8f0; border-radius:8px; font-size:.875rem; font-family:inherit; outline:none; color:#1e293b; background:white; }
.form-control:focus { border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.1); }
.form-group { margin-bottom:1.25rem; }
.form-label { display:block; font-size:.875rem; font-weight:600; color:#374151; margin-bottom:.375rem; }
.form-hint { font-size:.8125rem; color:#94a3b8; margin-top:.25rem; }
.alert { padding:.875rem 1rem; border-radius:10px; margin-bottom:1.25rem; font-size:.875rem; display:flex; align-items:center; gap:.5rem; }
.alert-success { background:#dcfce7; color:#166534; border:1px solid #bbf7d0; }
.alert-error, .alert-danger { background:#fee2e2; color:#991b1b; border:1px solid #fecaca; }
.stat-card { background:white; border-radius:12px; padding:1.5rem; border:1px solid #e2e8f0; box-shadow:0 1px 3px rgba(0,0,0,.04); }
.stat-value { font-size:2rem; font-weight:800; margin:.5rem 0 .25rem; }
.stat-label { font-size:.8125rem; color:#64748b; }
.stat-icon { width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.125rem; }
.pagination { display:flex; list-style:none; gap:.25rem; flex-wrap:wrap; }
.pagination .page-item .page-link { display:flex; align-items:center; justify-content:center; min-width:36px; height:36px; padding:0 .5rem; border-radius:8px; border:1px solid #e2e8f0; font-size:.875rem; color:#475569; background:white; text-decoration:none; transition:all .15s; }
.pagination .page-item.active .page-link { background:#3b82f6; color:white; border-color:#3b82f6; }
.pagination .page-item.disabled .page-link { opacity:.5; pointer-events:none; }
.pagination .page-item .page-link:hover { background:#f1f5f9; }
.pagination .page-item.active .page-link:hover { background:#3b82f6; }
.filter-bar { background:white; border-radius:12px; border:1px solid #e2e8f0; padding:1rem 1.5rem; margin-bottom:1.5rem; display:flex; gap:1rem; flex-wrap:wrap; align-items:center; }
.detail-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:1.25rem; }
.detail-item { }
.detail-label { font-size:.75rem; font-weight:700; text-transform:uppercase; letter-spacing:.05em; color:#94a3b8; margin-bottom:.25rem; }
.detail-value { font-size:.9375rem; color:#1e293b; font-weight:500; }
.section-title { font-size:1rem; font-weight:700; color:#1e293b; margin-bottom:1rem; padding-bottom:.5rem; border-bottom:2px solid #e2e8f0; display:flex; align-items:center; gap:.5rem; }
.two-col { display:grid; grid-template-columns:1fr 1fr; gap:1.5rem; }
@media(max-width:900px){ .two-col { grid-template-columns:1fr; } }
</style>
<?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-brand"><span>Adsonrent</span></div>
        <div style="font-size:.75rem;color:#64748b;margin-top:.25rem;">Admin Panel</div>
    </div>
    <div class="sidebar-user">
        <strong><?php echo e(auth()->user()->name ?? 'Admin'); ?></strong>
        <?php echo e(auth()->user()->email ?? ''); ?>

    </div>
    <nav>
        <div class="menu-divider">Overview</div>
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="menu-item <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
            <i class="fas fa-chart-pie"></i> Dashboard
        </a>

        <div class="menu-divider">Content</div>
        <a href="<?php echo e(route('admin.listings.index')); ?>" class="menu-item <?php echo e(request()->routeIs('admin.listings.*') ? 'active' : ''); ?>">
            <i class="fas fa-list"></i> Listings
            <?php $sidebarPendingListings = \App\Models\Listing::where('status','pending')->count(); ?>
            <?php if($sidebarPendingListings > 0): ?>
                <span style="background:#ef4444;color:white;font-size:.65rem;font-weight:700;padding:.1rem .45rem;border-radius:9999px;margin-left:auto;"><?php echo e($sidebarPendingListings); ?></span>
            <?php endif; ?>
        </a>
        <a href="<?php echo e(route('admin.business-profiles.index')); ?>" class="menu-item <?php echo e(request()->routeIs('admin.business-profiles.*') ? 'active' : ''); ?>">
            <i class="fas fa-building"></i> Businesses
        </a>
        <a href="<?php echo e(route('admin.ads.index')); ?>" class="menu-item <?php echo e(request()->routeIs('admin.ads.*') ? 'active' : ''); ?>">
            <i class="fas fa-ad"></i> Ads
        </a>
        <a href="<?php echo e(route('admin.categories.index')); ?>" class="menu-item <?php echo e(request()->routeIs('admin.categories.*') ? 'active' : ''); ?>">
            <i class="fas fa-tags"></i> Categories
        </a>

        <div class="menu-divider">Users &amp; Plans</div>
        <a href="<?php echo e(route('admin.users.index')); ?>" class="menu-item <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>">
            <i class="fas fa-users"></i> Users
        </a>
        <a href="<?php echo e(route('admin.memberships.index')); ?>" class="menu-item <?php echo e(request()->routeIs('admin.memberships.*') ? 'active' : ''); ?>">
            <i class="fas fa-crown"></i> Membership Plans
        </a>
        <a href="<?php echo e(route('admin.payments.index')); ?>" class="menu-item <?php echo e(request()->routeIs('admin.payments.*') ? 'active' : ''); ?>">
            <i class="fas fa-credit-card"></i> Payments
        </a>
        <a href="<?php echo e(route('admin.reports.index')); ?>" class="menu-item <?php echo e(request()->routeIs('admin.reports.*') ? 'active' : ''); ?>">
            <i class="fas fa-flag"></i> Reports &amp; Spam
            <?php
                $sidebarPendingReports = 0;
                try {
                    $sidebarPendingReports = \App\Models\Report::where('status','pending')->count();
                } catch(\Exception $e) {}
            ?>
            <?php if($sidebarPendingReports > 0): ?>
                <span style="background:#ef4444;color:white;font-size:.65rem;font-weight:700;padding:.1rem .45rem;border-radius:9999px;margin-left:auto;"><?php echo e($sidebarPendingReports); ?></span>
            <?php endif; ?>
        </a>

        <div class="menu-divider">Settings</div>
        <a href="<?php echo e(route('admin.settings.index')); ?>" class="menu-item <?php echo e(request()->routeIs('admin.settings.*') ? 'active' : ''); ?>">
            <i class="fas fa-cog"></i> Site Settings
        </a>
    </nav>
    <div style="padding:1rem;border-top:1px solid #334155;">
        <a href="<?php echo e(route('dashboard')); ?>" class="menu-item"><i class="fas fa-arrow-left"></i> Back to Site</a>
    </div>
</aside>

<div class="main-content">
    <div class="top-bar">
        <div class="top-bar-title"><?php echo $__env->yieldContent('title', 'Dashboard'); ?></div>
        <div class="top-bar-actions">
            <a href="<?php echo e(route('home')); ?>" target="_blank" style="color:#64748b;font-size:.875rem;text-decoration:none;"><i class="fas fa-external-link-alt"></i> View Site</a>
            <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline;">
                <?php echo csrf_field(); ?>
                <button type="submit" style="background:none;border:none;color:#64748b;font-size:.875rem;cursor:pointer;font-family:inherit;display:flex;align-items:center;gap:.375rem;"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>
    </div>
    <div class="content-area">
        <?php if(session('success')): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?></div>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</div>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/layouts/admin.blade.php ENDPATH**/ ?>