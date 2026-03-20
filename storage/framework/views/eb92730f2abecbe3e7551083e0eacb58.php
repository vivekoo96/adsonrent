<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php echo $__env->yieldPushContent('meta'); ?>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e($title ?? settings('meta_title', 'Adsonrent - Professional Business Directory')); ?></title>
    <meta name="description" content="<?php echo e($description ?? settings('meta_description', 'Connect with verified businesses worldwide. Professional directory with quality listings.')); ?>">
    <meta name="keywords" content="<?php echo e(settings('meta_keywords', 'business directory, b2b, professional services, verified businesses')); ?>">
    <link rel="canonical" href="<?php echo e(url()->current()); ?>">
    <meta name="robots" content="index, follow, max-image-preview:large">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo e($title ?? settings('meta_title', 'Adsonrent')); ?>">
    <meta property="og:description" content="<?php echo e($description ?? settings('meta_description')); ?>">
    <meta property="og:site_name" content="<?php echo e(settings('site_name', 'Adsonrent')); ?>">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary:        <?php echo e(settings('primary_color', '#2563eb')); ?>;
            --primary-dark:   <?php echo e(settings('primary_dark_color', '#1d4ed8')); ?>;
            --primary-light:  <?php echo e(settings('primary_light_color', '#60a5fa')); ?>;
            --primary-50:     #eff6ff;
            --primary-100:    #dbeafe;

            --secondary:      <?php echo e(settings('secondary_color', '#059669')); ?>;
            --secondary-dark: <?php echo e(settings('secondary_dark_color', '#047857')); ?>;

            --accent:  #f59e0b;
            --success: <?php echo e(settings('success_color', '#10b981')); ?>;
            --danger:  <?php echo e(settings('danger_color', '#ef4444')); ?>;

            --dark:    <?php echo e(settings('dark_color', '#0f172a')); ?>;
            --dark-700: #334155;
            --dark-600: #475569;
            --gray:    <?php echo e(settings('gray_color', '#64748b')); ?>;
            --gray-400: #94a3b8;
            --gray-300: #cbd5e1;
            --gray-200: #e2e8f0;
            --gray-100: #f1f5f9;
            --light:   <?php echo e(settings('light_gray_color', '#f8fafc')); ?>;
            --white:   #ffffff;

            --gradient-start: <?php echo e(settings('gradient_start_color', '#2563eb')); ?>;
            --gradient-end:   <?php echo e(settings('gradient_end_color', '#059669')); ?>;
            --gradient:       linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
            --gradient-dark:  linear-gradient(135deg, #0f172a, #1e293b);

            --shadow-xs: 0 1px 2px rgba(0,0,0,.05);
            --shadow-sm: 0 1px 3px rgba(0,0,0,.1), 0 1px 2px rgba(0,0,0,.06);
            --shadow-md: 0 4px 6px rgba(0,0,0,.07), 0 2px 4px rgba(0,0,0,.06);
            --shadow-lg: 0 10px 15px rgba(0,0,0,.1), 0 4px 6px rgba(0,0,0,.05);
            --shadow-xl: 0 20px 25px rgba(0,0,0,.1), 0 8px 10px rgba(0,0,0,.04);

            --radius-sm: .25rem;
            --radius-md: .375rem;
            --radius-lg: .5rem;
            --radius-xl: .75rem;
            --radius-2xl: 1rem;
            --radius-full: 9999px;

            --font-sans:    'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --font-heading: 'Plus Jakarta Sans', 'Inter', sans-serif;

            --transition: 200ms cubic-bezier(.4,0,.2,1);
            --transition-slow: 300ms cubic-bezier(.4,0,.2,1);

            --header-h: 68px;
        }

        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

        html { scroll-behavior:smooth; -webkit-font-smoothing:antialiased; }

        body {
            font-family: var(--font-sans);
            font-size: 1rem;
            line-height: 1.625;
            color: var(--dark);
            background: var(--white);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        h1,h2,h3,h4,h5,h6 {
            font-family: var(--font-heading);
            font-weight: 700;
            line-height: 1.25;
            letter-spacing: -0.025em;
            color: var(--dark);
        }

        p { color: var(--gray); line-height: 1.625; }

        a { color: var(--primary); text-decoration: none; transition: color var(--transition); }
        a:hover { color: var(--primary-dark); }

        img { max-width: 100%; display: block; }

        /* ─── HEADER ─── */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            height: var(--header-h);
            background: rgba(255,255,255,.97);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--gray-200);
            box-shadow: var(--shadow-sm);
        }

        .header-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1.5rem;
            height: 100%;
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        /* Logo */
        .logo {
            display: flex;
            align-items: center;
            gap: .625rem;
            text-decoration: none;
            flex-shrink: 0;
        }

        .logo-mark {
            width: 38px;
            height: 38px;
            border-radius: var(--radius-lg);
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .logo-name {
            font-family: var(--font-heading);
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            white-space: nowrap;
        }

        /* Desktop Nav */
        .main-nav {
            display: flex;
            align-items: center;
            gap: .25rem;
            margin-left: auto;
        }

        .nav-link {
            display: inline-flex;
            align-items: center;
            gap: .375rem;
            padding: .5rem .875rem;
            border-radius: var(--radius-lg);
            font-size: .875rem;
            font-weight: 500;
            color: var(--dark-700);
            transition: all var(--transition);
            white-space: nowrap;
        }

        .nav-link:hover {
            background: var(--gray-100);
            color: var(--primary);
        }

        .nav-link.active {
            background: var(--primary-50);
            color: var(--primary);
        }

        .nav-divider {
            width: 1px;
            height: 24px;
            background: var(--gray-200);
            margin: 0 .5rem;
        }

        /* Auth Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: .375rem;
            padding: .5rem 1.125rem;
            border-radius: var(--radius-lg);
            font-size: .875rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all var(--transition);
            white-space: nowrap;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: var(--shadow-sm);
        }
        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
            color: white;
        }

        .btn-gradient {
            background: var(--gradient);
            color: white;
            box-shadow: var(--shadow-md);
        }
        .btn-gradient:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-lg);
            color: white;
        }

        .btn-ghost {
            background: transparent;
            color: var(--dark-700);
        }
        .btn-ghost:hover {
            background: var(--gray-100);
            color: var(--dark);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 1.5px solid var(--primary);
        }
        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }

        /* Mobile menu button */
        .mobile-toggle {
            display: none;
            width: 40px;
            height: 40px;
            border-radius: var(--radius-lg);
            background: var(--gray-100);
            border: none;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            color: var(--dark);
            font-size: 1rem;
            margin-left: auto;
            flex-shrink: 0;
            transition: all var(--transition);
        }
        .mobile-toggle:hover {
            background: var(--gray-200);
        }

        /* Mobile nav drawer */
        .mobile-nav {
            display: none;
            position: fixed;
            top: var(--header-h);
            left: 0;
            right: 0;
            background: white;
            border-bottom: 1px solid var(--gray-200);
            box-shadow: var(--shadow-lg);
            z-index: 999;
            padding: 1rem 1.5rem 1.5rem;
            flex-direction: column;
            gap: .25rem;
        }

        .mobile-nav.open {
            display: flex;
        }

        .mobile-nav .nav-link {
            padding: .75rem 1rem;
            border-radius: var(--radius-lg);
            font-size: 1rem;
        }

        .mobile-nav-divider {
            height: 1px;
            background: var(--gray-200);
            margin: .5rem 0;
        }

        .mobile-nav .btn {
            width: 100%;
            justify-content: center;
            padding: .75rem 1rem;
            font-size: 1rem;
        }

        /* ─── MAIN ─── */
        main { flex: 1; }

        /* ─── FOOTER ─── */
        .site-footer {
            background: var(--dark);
            color: var(--gray-300);
            padding: 4rem 0 0;
            margin-top: auto;
        }

        .footer-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr repeat(3, 1fr);
            gap: 3rem;
            padding-bottom: 3rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        /* Footer Logo — white text on dark */
        .footer-logo {
            display: flex;
            align-items: center;
            gap: .625rem;
            text-decoration: none;
            margin-bottom: 1rem;
        }

        .footer-logo-name {
            font-family: var(--font-heading);
            font-size: 1.25rem;
            font-weight: 800;
            color: white;
            letter-spacing: -0.03em;
        }

        .footer-brand p {
            font-size: .875rem;
            color: var(--gray-400);
            line-height: 1.7;
            max-width: 260px;
        }

        .footer-section h5 {
            color: white;
            font-size: .75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .1em;
            margin-bottom: 1.25rem;
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: .625rem;
        }

        .footer-links a {
            color: var(--gray-400);
            font-size: .875rem;
            transition: color var(--transition);
        }
        .footer-links a:hover { color: white; }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            padding: 1.5rem 0;
        }

        .footer-bottom p {
            font-size: .8125rem;
            color: var(--gray-400);
        }

        .footer-social {
            display: flex;
            gap: .75rem;
        }

        .footer-social a {
            width: 38px;
            height: 38px;
            border-radius: var(--radius-full);
            background: rgba(255,255,255,.08);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-400);
            font-size: .875rem;
            transition: all var(--transition);
        }
        .footer-social a:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        /* ─── COMMON COMPONENTS ─── */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .section { padding: 5rem 1.5rem; }
        .section-sm { padding: 3rem 1.5rem; }

        .section-label {
            display: inline-block;
            font-size: .75rem;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: .1em;
            margin-bottom: .5rem;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: .25rem;
            padding: .2rem .75rem;
            border-radius: var(--radius-full);
            font-size: .75rem;
            font-weight: 600;
        }
        .badge-primary  { background: var(--primary-100); color: var(--primary); }
        .badge-success  { background: #d1fae5; color: #065f46; }
        .badge-warning  { background: #fef3c7; color: #92400e; }
        .badge-verified { background: #d1fae5; color: #065f46; }

        /* Card */
        .card {
            background: var(--white);
            border-radius: var(--radius-2xl);
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            transition: all var(--transition-slow);
        }
        .card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-4px);
        }
        .card-body { padding: 1.5rem; }

        /* Alert flash messages */
        .flash {
            padding: .875rem 1.25rem;
            border-radius: var(--radius-lg);
            font-size: .9rem;
            font-weight: 500;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: .625rem;
        }
        .flash-success { background: #d1fae5; color: #065f46; }
        .flash-error   { background: #fee2e2; color: #991b1b; }
        .flash-warning { background: #fef3c7; color: #92400e; }
        .flash-info    { background: #dbeafe; color: #1e40af; }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 1024px) {
            .main-nav { display: none; }
            .mobile-toggle { display: flex; }
        }

        @media (min-width: 1025px) {
            .mobile-toggle { display: none; }
            .mobile-nav { display: none !important; }
        }

        @media (max-width: 768px) {
            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 2rem;
            }

            .footer-brand {
                grid-column: 1 / -1;
            }

            .footer-brand p {
                max-width: 100%;
            }
        }

        @media (max-width: 480px) {
            .footer-grid {
                grid-template-columns: 1fr;
            }
        }

    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

    <!-- JSON-LD Schemas -->
    <script type="application/ld+json">
    <?php echo json_encode([
        '<?php $__contextArgs = [];
if (context()->has($__contextArgs[0])) :
if (isset($value)) { $__contextPrevious[] = $value; }
$value = context()->get($__contextArgs[0]); ?>' => 'https://schema.org',
        '@type'    => 'Organization',
        'name'     => settings('site_name', 'Adsonrent'),
        'url'      => config('app.url'),
        'logo'     => asset('images/logo.png'),
        'description' => settings('meta_description', 'Professional Business Directory'),
        'sameAs'   => array_filter([
            settings('facebook_link'),
            settings('twitter_link'),
            settings('linkedin_link'),
        ]),
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>

    </script>
    <script type="application/ld+json">
    <?php echo json_encode([
        '<?php $__contextArgs = [];
if (context()->has($__contextArgs[0])) :
if (isset($value)) { $__contextPrevious[] = $value; }
$value = context()->get($__contextArgs[0]); ?>' => 'https://schema.org',
        '@type'    => 'WebSite',
        'name'     => settings('site_name', 'Adsonrent'),
        'url'      => config('app.url'),
        'potentialAction' => [
            '@type'       => 'SearchAction',
            'target'      => config('app.url') . '/search?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>

    </script>

    <!-- ═══ HEADER ═══ -->
    <header class="site-header">
        <div class="header-inner">
            <!-- Logo -->
            <a href="<?php echo e(route('home')); ?>" class="logo">
                <span class="logo-mark"><i class="fas fa-globe"></i></span>
                <span class="logo-name"><?php echo e(settings('site_name', 'Adsonrent')); ?></span>
            </a>

            <!-- Desktop Navigation -->
            <nav class="main-nav" aria-label="Main navigation">
                <a href="<?php echo e(route('home')); ?>"        class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Home</a>
                <a href="<?php echo e(route('listings')); ?>"    class="nav-link <?php echo e(request()->routeIs('listings') ? 'active' : ''); ?>">Browse</a>
                <a href="<?php echo e(route('categories')); ?>"  class="nav-link <?php echo e(request()->routeIs('categories') ? 'active' : ''); ?>">Categories</a>
                <a href="<?php echo e(route('search')); ?>"      class="nav-link <?php echo e(request()->routeIs('search') ? 'active' : ''); ?>"><i class="fas fa-search" style="font-size:.75rem;"></i> Search</a>
                <a href="<?php echo e(route('subscription.plans')); ?>" class="nav-link <?php echo e(request()->routeIs('subscription.plans') ? 'active' : ''); ?>">Pricing</a>

                <div class="nav-divider"></div>

                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                        <i class="fas fa-th-large" style="font-size:.75rem;"></i> Dashboard
                    </a>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-ghost" style="font-size:.875rem;padding:.5rem .875rem;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>"    class="nav-link">Sign In</a>
                    <a href="<?php echo e(route('register')); ?>" class="btn btn-gradient">
                        <i class="fas fa-rocket"></i> Get Started
                    </a>
                <?php endif; ?>
            </nav>

            <!-- Mobile hamburger -->
            <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle menu" aria-expanded="false">
                <i class="fas fa-bars" id="menuIcon"></i>
            </button>
        </div>
    </header>

    <!-- Mobile Navigation Drawer -->
    <nav class="mobile-nav" id="mobileNav" aria-label="Mobile navigation">
        <a href="<?php echo e(route('home')); ?>"        class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>"><i class="fas fa-home fa-fw"></i> Home</a>
        <a href="<?php echo e(route('listings')); ?>"    class="nav-link <?php echo e(request()->routeIs('listings') ? 'active' : ''); ?>"><i class="fas fa-list fa-fw"></i> Browse Listings</a>
        <a href="<?php echo e(route('categories')); ?>"  class="nav-link <?php echo e(request()->routeIs('categories') ? 'active' : ''); ?>"><i class="fas fa-th-large fa-fw"></i> Categories</a>
        <a href="<?php echo e(route('search')); ?>"      class="nav-link <?php echo e(request()->routeIs('search') ? 'active' : ''); ?>"><i class="fas fa-search fa-fw"></i> Search</a>
        <a href="<?php echo e(route('subscription.plans')); ?>" class="nav-link <?php echo e(request()->routeIs('subscription.plans') ? 'active' : ''); ?>"><i class="fas fa-tag fa-fw"></i> Pricing</a>

        <div class="mobile-nav-divider"></div>

        <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('dashboard')); ?>" class="nav-link"><i class="fas fa-tachometer-alt fa-fw"></i> Dashboard</a>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-ghost">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        <?php else: ?>
            <a href="<?php echo e(route('login')); ?>"    class="btn btn-outline">Sign In</a>
            <a href="<?php echo e(route('register')); ?>" class="btn btn-gradient"><i class="fas fa-rocket"></i> Get Started</a>
        <?php endif; ?>
    </nav>

    <!-- Flash Messages -->
    <?php if(session('success')): ?>
        <div class="container" style="padding-top:1rem;">
            <div class="flash flash-success"><i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?></div>
        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="container" style="padding-top:1rem;">
            <div class="flash flash-error"><i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?></div>
        </div>
    <?php endif; ?>

    <!-- ═══ MAIN CONTENT ═══ -->
    <main>
        <?php echo e($slot); ?>

    </main>

    <!-- ═══ FOOTER ═══ -->
    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-grid">
                <!-- Brand -->
                <div class="footer-brand">
                    <a href="<?php echo e(route('home')); ?>" class="footer-logo">
                        <span class="logo-mark"><i class="fas fa-globe"></i></span>
                        <span class="footer-logo-name"><?php echo e(settings('site_name', 'Adsonrent')); ?></span>
                    </a>
                    <p>The professional business directory connecting verified businesses with customers worldwide. Quality listings, trusted reviews.</p>
                </div>

                <!-- Platform -->
                <div class="footer-section">
                    <h5>Platform</h5>
                    <ul class="footer-links">
                        <li><a href="<?php echo e(route('listings')); ?>">Browse Listings</a></li>
                        <li><a href="<?php echo e(route('categories')); ?>">Categories</a></li>
                        <li><a href="<?php echo e(route('subscription.plans')); ?>">Pricing</a></li>
                        <li><a href="<?php echo e(route('search')); ?>">Search</a></li>
                    </ul>
                </div>

                <!-- Company -->
                <div class="footer-section">
                    <h5>Company</h5>
                    <ul class="footer-links">
                        <li><a href="<?php echo e(route('about')); ?>">About Us</a></li>
                        <li><a href="<?php echo e(route('contact')); ?>">Contact</a></li>
                        <li><a href="<?php echo e(route('blog')); ?>">Blog</a></li>
                        <li><a href="<?php echo e(route('careers')); ?>">Careers</a></li>
                    </ul>
                </div>

                <!-- Legal -->
                <div class="footer-section">
                    <h5>Legal</h5>
                    <ul class="footer-links">
                        <li><a href="<?php echo e(route('privacy')); ?>">Privacy Policy</a></li>
                        <li><a href="<?php echo e(route('terms')); ?>">Terms of Service</a></li>
                        <li><a href="<?php echo e(route('cookies')); ?>">Cookie Policy</a></li>
                        <li><a href="<?php echo e(route('gdpr')); ?>">GDPR</a></li>
                    </ul>
                </div>
            </div>

            <!-- Bottom bar -->
            <div class="footer-bottom">
                <p>&copy; <?php echo e(date('Y')); ?> <?php echo e(settings('site_name', 'Adsonrent')); ?>. All rights reserved.</p>
                <div class="footer-social">
                    <a href="<?php echo e(settings('facebook_link', '#')); ?>"  aria-label="Facebook" <?php echo e(settings('facebook_link') ? 'target=_blank' : ''); ?>>
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="<?php echo e(settings('twitter_link', '#')); ?>"   aria-label="Twitter"  <?php echo e(settings('twitter_link') ? 'target=_blank' : ''); ?>>
                        <i class="fab fa-x-twitter"></i>
                    </a>
                    <a href="<?php echo e(settings('linkedin_link', '#')); ?>"  aria-label="LinkedIn" <?php echo e(settings('linkedin_link') ? 'target=_blank' : ''); ?>>
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="<?php echo e(settings('instagram_link', '#')); ?>" aria-label="Instagram" <?php echo e(settings('instagram_link') ? 'target=_blank' : ''); ?>>
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <?php echo $__env->yieldPushContent('scripts'); ?>

    <script>
    // ── Mobile Menu Toggle ──
    (function () {
        const toggle = document.getElementById('mobileToggle');
        const nav    = document.getElementById('mobileNav');
        const icon   = document.getElementById('menuIcon');

        if (!toggle || !nav) return;

        toggle.addEventListener('click', function () {
            const isOpen = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', isOpen);
            icon.className = isOpen ? 'fas fa-times' : 'fas fa-bars';
        });

        // Close when a link is clicked
        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                nav.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
                icon.className = 'fas fa-bars';
            });
        });

        // Close on outside click
        document.addEventListener('click', function (e) {
            if (!nav.contains(e.target) && !toggle.contains(e.target)) {
                nav.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
                icon.className = 'fas fa-bars';
            }
        });
    })();

    // ── Lazy-load all content images ──
    document.querySelectorAll('img:not([loading])').forEach(function(img) {
        img.setAttribute('loading', 'lazy');
    });
    </script>
</body>
</html>
<?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/components/layouts/app.blade.php ENDPATH**/ ?>