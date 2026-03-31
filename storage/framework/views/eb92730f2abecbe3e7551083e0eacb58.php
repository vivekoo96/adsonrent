<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="robots" content="<?php echo e(settings('meta_robots', 'index, follow')); ?>">
    <link rel="canonical" href="<?php echo e(url()->current()); ?>">

    <title><?php echo e($title ?? settings('meta_title', 'Adsonrent - India\'s Business Marketplace')); ?></title>

    <meta name="description" content="<?php echo e($description ?? settings('meta_description', 'Contact businesses for services in India. View pricing, photos & enquire directly on Adsonrent — India\'s Business Marketplace.')); ?>">
    <meta name="keywords" content="<?php echo e(settings('meta_keywords', 'business marketplace India, local services, Indian businesses, verified sellers')); ?>">

    
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo e(url()->current()); ?>">
    <meta property="og:title" content="<?php echo e($title ?? settings('meta_title', 'Adsonrent - India\'s Business Marketplace')); ?>">
    <meta property="og:description" content="<?php echo e($description ?? settings('meta_description', 'Contact businesses for services in India. View pricing, photos & enquire directly on Adsonrent — India\'s Business Marketplace.')); ?>">
    <meta property="og:image" content="<?php echo e(settings('og_image', asset('images/og-default.jpg'))); ?>">
    <meta property="og:site_name" content="<?php echo e(settings('site_name', 'Adsonrent')); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo e($title ?? settings('meta_title', 'Adsonrent - India\'s Business Marketplace')); ?>">
    <meta name="twitter:description" content="<?php echo e($description ?? settings('meta_description', 'Contact businesses for services in India. View pricing, photos & enquire directly on Adsonrent — India\'s Business Marketplace.')); ?>">
    <meta name="twitter:image" content="<?php echo e(settings('og_image', asset('images/og-default.jpg'))); ?>">

    <?php echo $__env->yieldPushContent('meta'); ?>

    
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
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-100: #f3f4f6;
            --light: <?php echo e(settings('light_gray_color', '#f9fafb')); ?>;
            --gradient: linear-gradient(135deg, <?php echo e(settings('gradient_start_color','#2563eb')); ?>, <?php echo e(settings('gradient_end_color','#7c3aed')); ?>);
            --radius-sm: 4px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --radius-xl: 16px;
            --radius-2xl: 20px;
            --radius-3xl: 24px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,.06);
            --shadow-md: 0 4px 12px rgba(0,0,0,.08);
            --shadow-lg: 0 8px 24px rgba(0,0,0,.12);
            --shadow-xl: 0 16px 40px rgba(0,0,0,.15);
            --transition: .2s ease;
            --transition-slow: .3s ease;
            --header-h: 68px;
            --font: 'Inter', 'Plus Jakarta Sans', sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: var(--font);
            color: var(--dark);
            background: var(--light);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        a { text-decoration: none; color: inherit; }
        img { max-width: 100%; display: block; }
        h1, h2, h3, h4, h5 { font-family: 'Plus Jakarta Sans', sans-serif; line-height: 1.3; }
        ul { list-style: none; }
        button { cursor: pointer; font-family: var(--font); }

        /* ── Header ─────────────────────────────────────────────── */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            height: var(--header-h);
            background: #fff;
            border-bottom: 1px solid var(--gray-200);
            box-shadow: var(--shadow-sm);
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 100%;
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
            gap: 24px;
        }

        .site-logo {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.5rem;
            font-weight: 800;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .site-nav {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .site-nav a {
            padding: 8px 14px;
            border-radius: var(--radius-md);
            font-size: .9rem;
            font-weight: 500;
            color: var(--dark-600);
            transition: background var(--transition), color var(--transition);
        }

        .site-nav a:hover,
        .site-nav a.active {
            background: var(--primary-50);
            color: var(--primary);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .btn-login {
            padding: 8px 18px;
            border-radius: var(--radius-md);
            font-size: .875rem;
            font-weight: 500;
            color: var(--primary);
            border: 1.5px solid var(--primary);
            background: transparent;
            transition: background var(--transition), color var(--transition);
        }

        .btn-login:hover {
            background: var(--primary);
            color: #fff;
        }

        .btn-cta {
            padding: 8px 18px;
            border-radius: var(--radius-md);
            font-size: .875rem;
            font-weight: 600;
            color: #fff;
            background: var(--gradient);
            border: none;
            transition: opacity var(--transition), transform var(--transition);
            white-space: nowrap;
        }

        .btn-cta:hover {
            opacity: .92;
            transform: translateY(-1px);
        }

        /* User dropdown */
        .user-dropdown {
            position: relative;
        }

        .user-dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: var(--radius-md);
            border: 1.5px solid var(--gray-200);
            background: #fff;
            font-size: .875rem;
            font-weight: 500;
            color: var(--dark);
            transition: border-color var(--transition);
        }

        .user-dropdown-toggle:hover { border-color: var(--primary); }

        .user-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: .75rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .user-dropdown-menu {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            min-width: 200px;
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 6px;
            z-index: 200;
        }

        .user-dropdown:hover .user-dropdown-menu,
        .user-dropdown.open .user-dropdown-menu { display: block; }

        .user-dropdown-menu a,
        .user-dropdown-menu button {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 9px 12px;
            border-radius: var(--radius-md);
            font-size: .875rem;
            color: var(--dark-600);
            background: none;
            border: none;
            text-align: left;
            transition: background var(--transition);
        }

        .user-dropdown-menu a:hover,
        .user-dropdown-menu button:hover {
            background: var(--gray-100);
            color: var(--primary);
        }

        .user-dropdown-menu .divider {
            height: 1px;
            background: var(--gray-200);
            margin: 4px 0;
        }

        /* Mobile toggle */
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.25rem;
            color: var(--dark);
            padding: 6px;
            border-radius: var(--radius-md);
            transition: background var(--transition);
        }

        .mobile-toggle:hover { background: var(--gray-100); }

        /* Mobile nav */
        .mobile-nav {
            display: none;
            position: fixed;
            top: var(--header-h);
            left: 0;
            right: 0;
            background: #fff;
            border-bottom: 1px solid var(--gray-200);
            box-shadow: var(--shadow-lg);
            padding: 16px 24px 24px;
            z-index: 999;
            flex-direction: column;
            gap: 4px;
        }

        .mobile-nav.open { display: flex; }

        .mobile-nav a {
            padding: 11px 14px;
            border-radius: var(--radius-md);
            font-size: .9rem;
            font-weight: 500;
            color: var(--dark-600);
            transition: background var(--transition);
        }

        .mobile-nav a:hover { background: var(--primary-50); color: var(--primary); }

        .mobile-nav-divider {
            height: 1px;
            background: var(--gray-200);
            margin: 8px 0;
        }

        .mobile-nav-actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 8px;
        }

        .mobile-nav-actions .btn-login,
        .mobile-nav-actions .btn-cta {
            text-align: center;
            padding: 11px;
            display: block;
        }

        /* Flash messages */
        .flash-messages {
            position: relative;
            z-index: 900;
        }

        .flash-alert {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 24px;
            font-size: .875rem;
            font-weight: 500;
        }

        .flash-alert-content { display: flex; align-items: center; gap: 10px; }

        .flash-alert.flash-success {
            background: #ecfdf5;
            color: #065f46;
            border-bottom: 1px solid #a7f3d0;
        }

        .flash-alert.flash-error {
            background: #fef2f2;
            color: #991b1b;
            border-bottom: 1px solid #fecaca;
        }

        .flash-close {
            background: none;
            border: none;
            font-size: 1rem;
            cursor: pointer;
            opacity: .6;
            padding: 0 4px;
            color: inherit;
            transition: opacity var(--transition);
        }

        .flash-close:hover { opacity: 1; }

        /* ── Main ────────────────────────────────────────────────── */
        main { min-height: calc(100vh - var(--header-h) - 300px); }

        /* ── Footer ──────────────────────────────────────────────── */
        .site-footer {
            background: #111827;
            color: rgba(255,255,255,.8);
            padding: 64px 0 0;
            margin-top: 80px;
        }

        .footer-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .footer-top {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1fr 1fr;
            gap: 40px;
            padding-bottom: 48px;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }

        .footer-brand-col .brand-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.5rem;
            font-weight: 800;
            color: #fff;
            display: block;
            margin-bottom: 12px;
        }

        .footer-tagline {
            font-size: .875rem;
            line-height: 1.7;
            color: rgba(255,255,255,.6);
            margin-bottom: 20px;
        }

        .footer-social {
            display: flex;
            gap: 10px;
        }

        .footer-social a {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .875rem;
            color: rgba(255,255,255,.7);
            transition: background var(--transition), border-color var(--transition), color var(--transition);
        }

        .footer-social a:hover {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .footer-col h4 {
            font-size: .8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: rgba(255,255,255,.4);
            margin-bottom: 16px;
        }

        .footer-col ul li { margin-bottom: 10px; }

        .footer-col ul li a {
            font-size: .875rem;
            color: rgba(255,255,255,.65);
            transition: color var(--transition);
        }

        .footer-col ul li a:hover { color: #fff; }

        .footer-bottom {
            padding: 20px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .footer-copy {
            font-size: .8rem;
            color: rgba(255,255,255,.4);
        }

        .footer-links {
            display: flex;
            gap: 20px;
        }

        .footer-links a {
            font-size: .8rem;
            color: rgba(255,255,255,.4);
            transition: color var(--transition);
        }

        .footer-links a:hover { color: rgba(255,255,255,.8); }

        /* ── Responsive ───────────────────────────────────────────── */
        @media (max-width: 1024px) {
            .site-nav { display: none; }
            .mobile-toggle { display: flex; }
        }

        @media (max-width: 768px) {
            .footer-top {
                grid-template-columns: 1fr 1fr;
            }
            .footer-brand-col { grid-column: 1 / -1; }
        }

        @media (max-width: 480px) {
            .footer-top { grid-template-columns: 1fr; }
            .header-inner { padding: 0 16px; }
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

    
    <header class="site-header">
        <div class="header-inner">
            
            <a href="<?php echo e(route('home')); ?>" class="site-logo">
                <?php echo e(settings('site_name', 'Adsonrent')); ?>

            </a>

            
            <nav class="site-nav">
                <a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Home</a>
                <a href="<?php echo e(route('listings')); ?>" class="<?php echo e(request()->routeIs('listings') ? 'active' : ''); ?>">Browse</a>
                <a href="<?php echo e(route('categories')); ?>" class="<?php echo e(request()->routeIs('categories') ? 'active' : ''); ?>">Categories</a>
                <a href="<?php echo e(route('subscription.plans')); ?>" class="<?php echo e(request()->routeIs('subscription.plans') ? 'active' : ''); ?>">Pricing</a>
                <a href="<?php echo e(route('about')); ?>" class="<?php echo e(request()->routeIs('about') ? 'active' : ''); ?>">About</a>
            </nav>

            
            <div class="header-actions">
                <?php if(auth()->guard()->check()): ?>
                    <div class="user-dropdown" id="userDropdown">
                        <button class="user-dropdown-toggle" id="userDropdownToggle" aria-expanded="false">
                            <span class="user-avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?></span>
                            <span><?php echo e(auth()->user()->name); ?></span>
                            <i class="fas fa-chevron-down" style="font-size:.7rem; opacity:.6;"></i>
                        </button>
                        <div class="user-dropdown-menu">
                            <a href="<?php echo e(route('dashboard')); ?>"><i class="fas fa-gauge-high" style="width:16px;"></i> Dashboard</a>
                            <a href="<?php echo e(route('dashboard.profile')); ?>"><i class="fas fa-user" style="width:16px;"></i> My Profile</a>
                            <a href="<?php echo e(route('business-profiles.index')); ?>"><i class="fas fa-building" style="width:16px;"></i> My Business</a>
                            <a href="<?php echo e(route('listings.index')); ?>"><i class="fas fa-list" style="width:16px;"></i> My Listings</a>
                            <div class="divider"></div>
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit"><i class="fas fa-right-from-bracket" style="width:16px;"></i> Logout</button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn-login">Login</a>
                    <a href="<?php echo e(route('register')); ?>" class="btn-cta">
                        <i class="fas fa-plus" style="font-size:.75rem;"></i> List Your Business
                    </a>
                <?php endif; ?>
            </div>

            
            <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle navigation" aria-expanded="false">
                <i class="fas fa-bars" id="mobileToggleIcon"></i>
            </button>
        </div>
    </header>

    
    <nav class="mobile-nav" id="mobileNav" aria-hidden="true">
        <a href="<?php echo e(route('home')); ?>"><i class="fas fa-house" style="width:18px; opacity:.6;"></i> Home</a>
        <a href="<?php echo e(route('listings')); ?>"><i class="fas fa-th-large" style="width:18px; opacity:.6;"></i> Browse Listings</a>
        <a href="<?php echo e(route('categories')); ?>"><i class="fas fa-grid-2" style="width:18px; opacity:.6;"></i> Categories</a>
        <a href="<?php echo e(route('subscription.plans')); ?>"><i class="fas fa-tag" style="width:18px; opacity:.6;"></i> Pricing</a>
        <a href="<?php echo e(route('about')); ?>"><i class="fas fa-circle-info" style="width:18px; opacity:.6;"></i> About</a>
        <div class="mobile-nav-divider"></div>
        <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('dashboard')); ?>"><i class="fas fa-gauge-high" style="width:18px; opacity:.6;"></i> Dashboard</a>
            <a href="<?php echo e(route('dashboard.profile')); ?>"><i class="fas fa-user" style="width:18px; opacity:.6;"></i> My Profile</a>
            <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:contents;">
                <?php echo csrf_field(); ?>
                <button type="submit" style="display:flex; align-items:center; gap:10px; padding:11px 14px; border-radius:var(--radius-md); font-size:.9rem; font-weight:500; color:var(--danger); background:none; border:none; width:100%; text-align:left; cursor:pointer;">
                    <i class="fas fa-right-from-bracket" style="width:18px; opacity:.6;"></i> Logout
                </button>
            </form>
        <?php else: ?>
            <div class="mobile-nav-actions">
                <a href="<?php echo e(route('login')); ?>" class="btn-login">Login</a>
                <a href="<?php echo e(route('register')); ?>" class="btn-cta">List Your Business Free</a>
            </div>
        <?php endif; ?>
    </nav>

    
    <div class="flash-messages">
        <?php if(session('success')): ?>
            <div class="flash-alert flash-success" role="alert" id="flash-success">
                <div class="flash-alert-content">
                    <i class="fas fa-circle-check"></i>
                    <span><?php echo e(session('success')); ?></span>
                </div>
                <button class="flash-close" onclick="this.parentElement.remove()" aria-label="Dismiss">&times;</button>
            </div>
        <?php endif; ?>
        <?php if(session('error') || $errors->any()): ?>
            <div class="flash-alert flash-error" role="alert" id="flash-error">
                <div class="flash-alert-content">
                    <i class="fas fa-circle-exclamation"></i>
                    <span><?php echo e(session('error') ?? $errors->first()); ?></span>
                </div>
                <button class="flash-close" onclick="this.parentElement.remove()" aria-label="Dismiss">&times;</button>
            </div>
        <?php endif; ?>
    </div>

    
    <main>
        <?php echo e($slot); ?>

    </main>

    
    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-top">
                
                <div class="footer-brand-col">
                    <span class="brand-name"><?php echo e(settings('site_name', 'Adsonrent')); ?></span>
                    <p class="footer-tagline">India's Business Marketplace. Connect with verified businesses, post your services, and grow your brand across India.</p>
                    <div class="footer-social">
                        <?php if(settings('facebook_url')): ?>
                            <a href="<?php echo e(settings('facebook_url')); ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <?php else: ?>
                            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <?php endif; ?>
                        <a href="<?php echo e(settings('twitter_url', '#')); ?>" target="_blank" rel="noopener" aria-label="Twitter / X"><i class="fab fa-x-twitter"></i></a>
                        <a href="<?php echo e(settings('instagram_url', '#')); ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="<?php echo e(settings('linkedin_url', '#')); ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="<?php echo e(settings('youtube_url', '#')); ?>" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                
                <div class="footer-col">
                    <h4>Company</h4>
                    <ul>
                        <li><a href="<?php echo e(route('about')); ?>">About Us</a></li>
                        <li><a href="<?php echo e(route('blog')); ?>">Blog</a></li>
                        <li><a href="<?php echo e(route('careers')); ?>">Careers</a></li>
                        <li><a href="<?php echo e(route('contact')); ?>">Contact Us</a></li>
                    </ul>
                </div>

                
                <div class="footer-col">
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="<?php echo e(route('privacy')); ?>">Privacy Policy</a></li>
                        <li><a href="<?php echo e(route('terms')); ?>">Terms of Service</a></li>
                        <li><a href="<?php echo e(route('cookies')); ?>">Cookie Policy</a></li>
                        <li><a href="<?php echo e(route('gdpr')); ?>">GDPR</a></li>
                    </ul>
                </div>

                
                <div class="footer-col">
                    <h4>Categories</h4>
                    <ul>
                        <li><a href="<?php echo e(route('categories')); ?>">Technology</a></li>
                        <li><a href="<?php echo e(route('categories')); ?>">Professional Services</a></li>
                        <li><a href="<?php echo e(route('categories')); ?>">Manufacturing</a></li>
                        <li><a href="<?php echo e(route('categories')); ?>">Health &amp; Wellness</a></li>
                    </ul>
                </div>

                
                <div class="footer-col">
                    <h4>Connect</h4>
                    <ul>
                        <li>
                            <a href="mailto:<?php echo e(settings('contact_email', 'hello@adsonrent.com')); ?>">
                                <i class="fas fa-envelope" style="width:14px; margin-right:6px; opacity:.6;"></i>
                                <?php echo e(settings('contact_email', 'hello@adsonrent.com')); ?>

                            </a>
                        </li>
                        <li>
                            <a href="tel:<?php echo e(settings('contact_phone', '')); ?>">
                                <i class="fas fa-phone" style="width:14px; margin-right:6px; opacity:.6;"></i>
                                <?php echo e(settings('contact_phone', 'Update in Admin')); ?>

                            </a>
                        </li>
                        <?php if(settings('contact_address')): ?>
                        <li>
                            <span style="display:flex; gap:6px; font-size:.875rem; color:rgba(255,255,255,.65);">
                                <i class="fas fa-location-dot" style="width:14px; margin-right:6px; opacity:.6; flex-shrink:0; margin-top:3px;"></i>
                                <?php echo e(settings('contact_address')); ?>

                            </span>
                        </li>
                        <?php endif; ?>
                        <li>
                            <a href="<?php echo e(route('subscription.plans')); ?>" style="color:var(--primary-light);">
                                <i class="fas fa-star" style="width:14px; margin-right:6px;"></i> List Your Business
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p class="footer-copy">
                    &copy; <?php echo e(date('Y')); ?> <?php echo e(settings('site_name', 'Adsonrent')); ?>. All rights reserved. Made with <i class="fas fa-heart" style="color:#ef4444; font-size:.7rem;"></i> in India.
                </p>
                <div class="footer-links">
                    <a href="<?php echo e(route('privacy')); ?>">Privacy</a>
                    <a href="<?php echo e(route('terms')); ?>">Terms</a>
                    <a href="/sitemap.xml">Sitemap</a>
                </div>
            </div>
        </div>
    </footer>

    
    <script>
        // Mobile nav toggle
        (function () {
            const toggle = document.getElementById('mobileToggle');
            const nav    = document.getElementById('mobileNav');
            const icon   = document.getElementById('mobileToggleIcon');

            if (!toggle || !nav) return;

            toggle.addEventListener('click', function (e) {
                e.stopPropagation();
                const isOpen = nav.classList.toggle('open');
                toggle.setAttribute('aria-expanded', isOpen);
                nav.setAttribute('aria-hidden', !isOpen);
                icon.className = isOpen ? 'fas fa-times' : 'fas fa-bars';
            });

            document.addEventListener('click', function (e) {
                if (nav.classList.contains('open') && !nav.contains(e.target) && !toggle.contains(e.target)) {
                    nav.classList.remove('open');
                    toggle.setAttribute('aria-expanded', 'false');
                    nav.setAttribute('aria-hidden', 'true');
                    icon.className = 'fas fa-bars';
                }
            });

            // Close on escape
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && nav.classList.contains('open')) {
                    nav.classList.remove('open');
                    toggle.setAttribute('aria-expanded', 'false');
                    nav.setAttribute('aria-hidden', 'true');
                    icon.className = 'fas fa-bars';
                    toggle.focus();
                }
            });
        })();

        // User dropdown toggle (click-based)
        (function () {
            const dropdown = document.getElementById('userDropdown');
            const toggleBtn = document.getElementById('userDropdownToggle');
            if (!dropdown || !toggleBtn) return;

            toggleBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                const isOpen = dropdown.classList.toggle('open');
                toggleBtn.setAttribute('aria-expanded', isOpen);
            });

            document.addEventListener('click', function (e) {
                if (!dropdown.contains(e.target)) {
                    dropdown.classList.remove('open');
                    toggleBtn.setAttribute('aria-expanded', 'false');
                }
            });
        })();

        // Auto-dismiss flash messages after 6 seconds
        (function () {
            ['flash-success', 'flash-error'].forEach(function (id) {
                const el = document.getElementById(id);
                if (el) setTimeout(function () { el.remove(); }, 6000);
            });
        })();

        // Lazy loading for images
        document.querySelectorAll('img:not([loading])').forEach(function (img) {
            img.setAttribute('loading', 'lazy');
        });
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/components/layouts/app.blade.php ENDPATH**/ ?>