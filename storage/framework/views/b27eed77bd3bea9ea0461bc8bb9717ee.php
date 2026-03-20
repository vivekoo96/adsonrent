<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> — <?php echo e(settings('site_name', 'Adsonrent')); ?></title>

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer">

    <style>
        :root {
            --primary: <?php echo e(settings('primary_color', '#2563eb')); ?>;
            --primary-dark: <?php echo e(settings('primary_dark_color', '#1d4ed8')); ?>;
            --primary-light: <?php echo e(settings('primary_light_color', '#93c5fd')); ?>;
            --primary-50: #eff6ff;
            --primary-100: #dbeafe;
            --secondary: <?php echo e(settings('secondary_color', '#7c3aed')); ?>;
            --success: <?php echo e(settings('success_color', '#10b981')); ?>;
            --warning: <?php echo e(settings('warning_color', '#f59e0b')); ?>;
            --danger: <?php echo e(settings('danger_color', '#ef4444')); ?>;
            --dark: <?php echo e(settings('dark_color', '#1f2937')); ?>;
            --dark-600: #374151;
            --dark-700: #111827;
            --gray: <?php echo e(settings('gray_color', '#6b7280')); ?>;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --light: <?php echo e(settings('light_gray_color', '#f9fafb')); ?>;
            --gradient: linear-gradient(135deg, <?php echo e(settings('gradient_start_color','#2563eb')); ?>, <?php echo e(settings('gradient_end_color','#7c3aed')); ?>);
            --sidebar-w: 260px;
            --header-h: 64px;
            --radius-sm: 4px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --radius-xl: 16px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,.06);
            --shadow-md: 0 4px 12px rgba(0,0,0,.08);
            --shadow-lg: 0 8px 24px rgba(0,0,0,.12);
            --transition: .2s ease;
            --font: 'Inter', 'Plus Jakarta Sans', sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: var(--font);
            color: var(--dark);
            background: var(--gray-100);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        a { text-decoration: none; color: inherit; }
        img { max-width: 100%; display: block; }
        h1, h2, h3, h4, h5 { font-family: 'Plus Jakarta Sans', sans-serif; line-height: 1.3; }
        ul { list-style: none; }
        button { cursor: pointer; font-family: var(--font); }

        /* ── Dashboard Layout ─────────────────────────────────── */
        .db-wrap {
            display: flex;
            min-height: 100vh;
        }

        /* ── Sidebar ─────────────────────────────────────────── */
        .db-sidebar {
            width: var(--sidebar-w);
            background: #fff;
            border-right: 1px solid var(--gray-200);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 200;
            transition: transform var(--transition);
            overflow-y: auto;
        }

        .db-sidebar::-webkit-scrollbar { width: 4px; }
        .db-sidebar::-webkit-scrollbar-track { background: transparent; }
        .db-sidebar::-webkit-scrollbar-thumb { background: var(--gray-200); border-radius: 2px; }

        .db-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 20px 20px 18px;
            border-bottom: 1px solid var(--gray-100);
            flex-shrink: 0;
        }

        .db-logo-text {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.25rem;
            font-weight: 800;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .db-nav {
            flex: 1;
            padding: 16px 12px;
        }

        .db-nav-section {
            margin-bottom: 24px;
        }

        .db-nav-label {
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--gray-400);
            padding: 0 8px;
            margin-bottom: 6px;
        }

        .db-nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: var(--radius-md);
            font-size: .875rem;
            font-weight: 500;
            color: var(--dark-600);
            transition: background var(--transition), color var(--transition);
            margin-bottom: 2px;
        }

        .db-nav-link i {
            width: 18px;
            text-align: center;
            opacity: .65;
            font-size: .9rem;
            flex-shrink: 0;
        }

        .db-nav-link:hover,
        .db-nav-link.active {
            background: var(--primary-50);
            color: var(--primary);
        }

        .db-nav-link.active i,
        .db-nav-link:hover i {
            opacity: 1;
        }

        .db-nav-link.db-nav-back {
            color: var(--gray);
            border: 1px solid var(--gray-200);
            margin-top: 4px;
        }

        .db-nav-link.db-nav-back:hover {
            background: var(--gray-100);
            color: var(--dark);
        }

        .db-sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid var(--gray-100);
            flex-shrink: 0;
        }

        .db-user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: var(--radius-md);
            background: var(--gray-100);
            margin-bottom: 10px;
        }

        .db-user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: .875rem;
            font-weight: 700;
            flex-shrink: 0;
            overflow: hidden;
        }

        .db-user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .db-user-name {
            font-size: .875rem;
            font-weight: 600;
            color: var(--dark);
            line-height: 1.2;
        }

        .db-user-plan {
            font-size: .75rem;
            color: var(--gray);
        }

        .db-logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 9px 12px;
            border-radius: var(--radius-md);
            font-size: .875rem;
            font-weight: 500;
            color: var(--danger);
            background: none;
            border: 1px solid #fecaca;
            transition: background var(--transition), border-color var(--transition);
        }

        .db-logout-btn:hover {
            background: #fef2f2;
            border-color: var(--danger);
        }

        /* ── Main Area ──────────────────────────────────────────── */
        .db-main {
            flex: 1;
            margin-left: var(--sidebar-w);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ── Top Header ─────────────────────────────────────────── */
        .db-header {
            position: sticky;
            top: 0;
            z-index: 100;
            height: var(--header-h);
            background: #fff;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            gap: 16px;
            box-shadow: var(--shadow-sm);
        }

        .db-header-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .db-mobile-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.1rem;
            color: var(--dark);
            padding: 6px;
            border-radius: var(--radius-md);
            transition: background var(--transition);
        }

        .db-mobile-toggle:hover { background: var(--gray-100); }

        .db-page-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--dark);
        }

        .db-header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .db-header-badge {
            position: relative;
        }

        .db-header-icon-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid var(--gray-200);
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .875rem;
            color: var(--gray);
            transition: border-color var(--transition), color var(--transition);
        }

        .db-header-icon-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .db-badge-dot {
            position: absolute;
            top: 0;
            right: 0;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--danger);
            border: 2px solid #fff;
        }

        /* ── Content ────────────────────────────────────────────── */
        .db-content {
            flex: 1;
            padding: 28px;
        }

        /* ── Flash Messages ─────────────────────────────────────── */
        .db-flash {
            margin-bottom: 20px;
        }

        .db-flash-alert {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px;
            border-radius: var(--radius-md);
            font-size: .875rem;
            font-weight: 500;
            border: 1px solid transparent;
        }

        .db-flash-inner { display: flex; align-items: center; gap: 10px; }

        .db-flash-success {
            background: #ecfdf5;
            color: #065f46;
            border-color: #a7f3d0;
        }

        .db-flash-error {
            background: #fef2f2;
            color: #991b1b;
            border-color: #fecaca;
        }

        .db-flash-warning {
            background: #fffbeb;
            color: #92400e;
            border-color: #fde68a;
        }

        .db-flash-close {
            background: none;
            border: none;
            font-size: 1rem;
            cursor: pointer;
            opacity: .5;
            color: inherit;
            transition: opacity var(--transition);
            padding: 0 2px;
        }

        .db-flash-close:hover { opacity: 1; }

        /* ── Sidebar Overlay (mobile) ──────────────────────────── */
        .db-sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.45);
            z-index: 190;
        }

        /* ── Responsive ─────────────────────────────────────────── */
        @media (max-width: 1024px) {
            .db-sidebar {
                transform: translateX(-100%);
            }

            .db-sidebar.open {
                transform: translateX(0);
                box-shadow: var(--shadow-xl, 0 16px 40px rgba(0,0,0,.15));
            }

            .db-sidebar-overlay.open { display: block; }

            .db-main {
                margin-left: 0;
            }

            .db-mobile-toggle { display: flex; }
        }

        @media (max-width: 640px) {
            .db-content { padding: 16px; }
            .db-header { padding: 0 16px; }
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<div class="db-wrap">

    
    <aside class="db-sidebar" id="dbSidebar" aria-label="Dashboard navigation">
        
        <div class="db-logo">
            <span class="db-logo-text"><?php echo e(settings('site_name', 'Adsonrent')); ?></span>
        </div>

        
        <nav class="db-nav">
            <div class="db-nav-section">
                <div class="db-nav-label">Overview</div>
                <a href="<?php echo e(route('dashboard')); ?>"
                   class="db-nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                    <i class="fas fa-gauge-high"></i> Dashboard
                </a>
            </div>

            <div class="db-nav-section">
                <div class="db-nav-label">My Business</div>
                <a href="<?php echo e(route('business-profiles.index')); ?>"
                   class="db-nav-link <?php echo e(request()->routeIs('business-profiles*') ? 'active' : ''); ?>">
                    <i class="fas fa-building"></i> Business Profiles
                </a>
                <a href="<?php echo e(route('listings.index')); ?>"
                   class="db-nav-link <?php echo e(request()->routeIs('listings*') ? 'active' : ''); ?>">
                    <i class="fas fa-list-ul"></i> My Listings
                </a>
                <a href="<?php echo e(route('ads.index')); ?>"
                   class="db-nav-link <?php echo e(request()->routeIs('ads*') ? 'active' : ''); ?>">
                    <i class="fas fa-rectangle-ad"></i> My Ads
                </a>
            </div>

            <div class="db-nav-section">
                <div class="db-nav-label">Account</div>
                <a href="<?php echo e(route('dashboard.payments')); ?>"
                   class="db-nav-link <?php echo e(request()->routeIs('dashboard.payments') ? 'active' : ''); ?>">
                    <i class="fas fa-receipt"></i> Payments
                </a>
                <a href="<?php echo e(route('dashboard.membership')); ?>"
                   class="db-nav-link <?php echo e(request()->routeIs('dashboard.membership') ? 'active' : ''); ?>">
                    <i class="fas fa-crown"></i> Membership
                </a>
                <a href="<?php echo e(route('dashboard.notifications')); ?>"
                   class="db-nav-link <?php echo e(request()->routeIs('dashboard.notifications') ? 'active' : ''); ?>">
                    <i class="fas fa-bell"></i> Notifications
                </a>
                <a href="<?php echo e(route('dashboard.profile')); ?>"
                   class="db-nav-link <?php echo e(request()->routeIs('dashboard.profile') ? 'active' : ''); ?>">
                    <i class="fas fa-user-gear"></i> Profile Settings
                </a>
            </div>

            <div class="db-nav-section">
                <a href="<?php echo e(route('home')); ?>" class="db-nav-link db-nav-back">
                    <i class="fas fa-arrow-left"></i> Back to Site
                </a>
            </div>
        </nav>

        
        <div class="db-sidebar-footer">
            <div class="db-user-card">
                <div class="db-user-avatar">
                    <?php if(auth()->user()->avatar): ?>
                        <img src="<?php echo e(Storage::url(auth()->user()->avatar)); ?>" alt="<?php echo e(auth()->user()->name); ?>">
                    <?php else: ?>
                        <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                    <?php endif; ?>
                </div>
                <div>
                    <div class="db-user-name"><?php echo e(auth()->user()->name); ?></div>
                    <div class="db-user-plan"><?php echo e(ucfirst(auth()->user()->membership_type ?? 'free')); ?> Plan</div>
                </div>
            </div>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="db-logout-btn">
                    <i class="fas fa-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    
    <div class="db-sidebar-overlay" id="dbSidebarOverlay"></div>

    
    <div class="db-main">

        
        <header class="db-header">
            <div class="db-header-left">
                <button class="db-mobile-toggle" id="dbMobileToggle" aria-label="Open sidebar" aria-expanded="false">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="db-page-title"><?php echo $__env->yieldContent('title', 'Dashboard'); ?></span>
            </div>
            <div class="db-header-right">
                <div class="db-header-badge">
                    <a href="<?php echo e(route('dashboard.notifications')); ?>" class="db-header-icon-btn" aria-label="Notifications">
                        <i class="fas fa-bell"></i>
                    </a>
                    <?php
                        $unreadCount = auth()->user()->notifications()->whereNull('read_at')->count();
                    ?>
                    <?php if($unreadCount > 0): ?>
                        <span class="db-badge-dot"></span>
                    <?php endif; ?>
                </div>
                <a href="<?php echo e(route('dashboard.profile')); ?>" class="db-header-icon-btn" aria-label="Profile settings">
                    <i class="fas fa-user-gear"></i>
                </a>
            </div>
        </header>

        
        <main class="db-content">

            
            <div class="db-flash">
                <?php if(session('success')): ?>
                    <div class="db-flash-alert db-flash-success" id="dbFlashSuccess">
                        <div class="db-flash-inner">
                            <i class="fas fa-circle-check"></i>
                            <span><?php echo e(session('success')); ?></span>
                        </div>
                        <button class="db-flash-close" onclick="this.closest('.db-flash-alert').remove()">&times;</button>
                    </div>
                <?php endif; ?>
                <?php if(session('error')): ?>
                    <div class="db-flash-alert db-flash-error" id="dbFlashError">
                        <div class="db-flash-inner">
                            <i class="fas fa-circle-exclamation"></i>
                            <span><?php echo e(session('error')); ?></span>
                        </div>
                        <button class="db-flash-close" onclick="this.closest('.db-flash-alert').remove()">&times;</button>
                    </div>
                <?php endif; ?>
                <?php if($errors->any()): ?>
                    <div class="db-flash-alert db-flash-error" id="dbFlashValidation">
                        <div class="db-flash-inner">
                            <i class="fas fa-triangle-exclamation"></i>
                            <span><?php echo e($errors->first()); ?></span>
                        </div>
                        <button class="db-flash-close" onclick="this.closest('.db-flash-alert').remove()">&times;</button>
                    </div>
                <?php endif; ?>
                <?php if(session('warning')): ?>
                    <div class="db-flash-alert db-flash-warning" id="dbFlashWarning">
                        <div class="db-flash-inner">
                            <i class="fas fa-triangle-exclamation"></i>
                            <span><?php echo e(session('warning')); ?></span>
                        </div>
                        <button class="db-flash-close" onclick="this.closest('.db-flash-alert').remove()">&times;</button>
                    </div>
                <?php endif; ?>
            </div>

            <?php echo $__env->yieldContent('content'); ?>

        </main>
    </div>
</div>

<script>
    // Sidebar toggle (mobile)
    (function () {
        const sidebar  = document.getElementById('dbSidebar');
        const overlay  = document.getElementById('dbSidebarOverlay');
        const toggle   = document.getElementById('dbMobileToggle');

        if (!sidebar || !toggle) return;

        function openSidebar() {
            sidebar.classList.add('open');
            overlay.classList.add('open');
            toggle.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
            toggle.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        }

        toggle.addEventListener('click', function () {
            sidebar.classList.contains('open') ? closeSidebar() : openSidebar();
        });

        overlay.addEventListener('click', closeSidebar);

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeSidebar();
        });
    })();

    // Auto-dismiss flash messages
    (function () {
        ['dbFlashSuccess', 'dbFlashWarning'].forEach(function (id) {
            var el = document.getElementById(id);
            if (el) setTimeout(function () { el.remove(); }, 5000);
        });
    })();
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/layouts/dashboard.blade.php ENDPATH**/ ?>