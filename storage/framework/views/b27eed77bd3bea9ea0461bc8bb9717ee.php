<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> - <?php echo e(settings('site_name', 'Adsonrent')); ?></title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Scripts & Styles -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    
    <!-- Styles -->
    <style>
        :root {
            --color-primary: <?php echo e(settings('primary_color', '#3b82f6')); ?>;
            --color-primary-dark: <?php echo e(settings('primary_dark_color', '#2563eb')); ?>;
            --color-primary-light: <?php echo e(settings('primary_light_color', '#93c5fd')); ?>;
            --color-secondary: <?php echo e(settings('secondary_color', '#8b5cf6')); ?>;
            --color-success: <?php echo e(settings('success_color', '#10b981')); ?>;
            --color-warning: <?php echo e(settings('warning_color', '#f59e0b')); ?>;
            --color-danger: <?php echo e(settings('danger_color', '#ef4444')); ?>;
            --color-dark: <?php echo e(settings('dark_color', '#1f2937')); ?>;
            --color-gray: <?php echo e(settings('gray_color', '#6b7280')); ?>;
            --color-light-gray: <?php echo e(settings('light_gray_color', '#f3f4f6')); ?>;
            --gradient-start: <?php echo e(settings('gradient_start_color', '#3b82f6')); ?>;
            --gradient-end: <?php echo e(settings('gradient_end_color', '#8b5cf6')); ?>;
            --font-primary: 'Inter', sans-serif;
            --font-heading: 'Poppins', sans-serif;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: var(--font-primary);
            background: var(--color-light-gray);
            color: var(--color-dark);
        }
        
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            width: 260px;
            background: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 10;
        }
        
        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid var(--color-light-gray);
        }
        
        .sidebar-logo {
            font-family: var(--font-heading);
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
        }
        
        .sidebar-menu {
            padding: 1rem 0;
        }
        
        .menu-item {
            display: flex;
            align-items: center;
            padding: 0.875rem 1.5rem;
            color: var(--color-dark);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
            margin-bottom: 2px;
        }
        
        .menu-item i {
            margin-right: 0.75rem;
            width: 24px;
            text-align: center;
        }
        
        .menu-item:hover, .menu-item.active {
            background: var(--color-light-gray);
            color: var(--color-primary);
            border-left-color: var(--color-primary);
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 260px;
            display: flex;
            flex-direction: column;
        }
        
        .topbar {
            background: white;
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .topbar h1 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--color-dark);
            margin: 0;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        .user-info > div:first-child {
            text-align: right;
            line-height: 1.4;
        }
        
        .user-info > div:first-child div:first-child {
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--color-dark);
        }
        
        .user-info > div:first-child div:last-child {
            font-size: 0.85rem;
            color: var(--color-gray);
        }
        
        .user-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .user-info form {
            margin: 0;
        }
        
        .user-info .btn {
            background: #ef4444;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.9rem;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }
        
        .user-info .btn:hover {
            background: #dc2626;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
        }
        
        .content {
            padding: 2rem;
            flex: 1;
        }
        
        /* Utility Classes & Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
        }
        
        .btn-primary {
            background-color: var(--color-primary);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--color-primary-dark);
        }

        .btn-gradient {
            background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
            color: white;
        }
        
        /* Cards */
        .card {
            background: white;
            border-radius: 0.75rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .card-header {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--color-dark);
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-left: 4px solid var(--color-primary);
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--color-primary);
        }
        
        .stat-label {
            font-size: 0.875rem;
            color: var(--color-gray);
            margin-top: 0.5rem;
        }
        
        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: var(--color-light-gray);
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid #e5e7eb;
        }
        
        td {
            padding: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }
        
        /* Badge */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-info { background: #e0f2fe; color: #0c4a6e; }
    </style>
    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="/" class="sidebar-logo"><?php echo e(settings('site_name', 'Adsonrent')); ?></a>
            </div>
            <nav class="sidebar-menu">
                <a href="/dashboard" class="menu-item <?php echo e(request()->is('dashboard') ? 'active' : ''); ?>">
                    <i class="fas fa-chart-line"></i> Dashboard
                </a>
                <a href="/dashboard/profile" class="menu-item <?php echo e(request()->is('dashboard/profile') ? 'active' : ''); ?>">
                    <i class="fas fa-user"></i> My Profile
                </a>
                <a href="/dashboard/listings" class="menu-item <?php echo e(request()->is('dashboard/listings*') ? 'active' : ''); ?>">
                    <i class="fas fa-list"></i> My Listings
                </a>
                <a href="/dashboard/business-profiles" class="menu-item <?php echo e(request()->is('dashboard/business-profiles*') ? 'active' : ''); ?>">
                    <i class="fas fa-briefcase"></i> Business Profiles
                </a>
                <a href="/dashboard/ads" class="menu-item <?php echo e(request()->is('dashboard/ads*') ? 'active' : ''); ?>">
                    <i class="fas fa-bullhorn"></i> My Ads
                </a>
                <a href="/dashboard/payments" class="menu-item <?php echo e(request()->is('dashboard/payments') ? 'active' : ''); ?>">
                    <i class="fas fa-credit-card"></i> Payments
                </a>
                <a href="/dashboard/membership" class="menu-item <?php echo e(request()->is('dashboard/membership') ? 'active' : ''); ?>">
                    <i class="fas fa-star"></i> Membership
                </a>
                <a href="/dashboard/notifications" class="menu-item <?php echo e(request()->is('dashboard/notifications') ? 'active' : ''); ?>">
                    <i class="fas fa-bell"></i> Notifications
                </a>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Topbar -->
            <div class="topbar">
                <h1><?php echo $__env->yieldContent('title', 'Dashboard'); ?></h1>
                <div class="user-info">
                    <div>
                        <div><?php echo e(auth()->user()->name); ?></div>
                        <div>
                            <?php echo e(ucfirst(str_replace('-', ' ', auth()->user()->membership_type))); ?> Member
                        </div>
                    </div>
                    <div class="user-avatar">
                        <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                    </div>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" style="margin: 0;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn" style="display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Content -->
            <div class="content">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </div>
    </div>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/layouts/dashboard.blade.php ENDPATH**/ ?>