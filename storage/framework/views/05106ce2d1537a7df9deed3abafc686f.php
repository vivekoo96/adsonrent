<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'About Us - Adsonrent']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'About Us - Adsonrent']); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* ── Page Hero ── */
    .about-hero {
        background: var(--gradient);
        padding: 80px 24px;
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .about-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        pointer-events: none;
    }
    .about-hero h1 {
        font-size: clamp(2rem, 5vw, 3.25rem);
        font-weight: 800;
        margin-bottom: 16px;
        position: relative;
    }
    .about-hero p {
        font-size: 1.125rem;
        opacity: .88;
        max-width: 600px;
        margin: 0 auto;
        position: relative;
    }

    /* ── Section Shared ── */
    .section {
        max-width: 1100px;
        margin: 0 auto;
        padding: 72px 24px;
    }
    .section-label {
        display: inline-block;
        background: var(--primary-50);
        color: var(--primary);
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
        padding: 5px 14px;
        border-radius: 999px;
        margin-bottom: 14px;
    }
    .section-title {
        font-size: clamp(1.5rem, 3vw, 2.25rem);
        font-weight: 800;
        color: var(--dark);
        margin-bottom: 16px;
    }
    .section-sub {
        color: var(--gray);
        font-size: 1.05rem;
        max-width: 640px;
        line-height: 1.75;
    }

    /* ── Stats ── */
    .stats-section {
        background: #fff;
        border-bottom: 1px solid var(--gray-200);
    }
    .stats-grid {
        max-width: 1100px;
        margin: 0 auto;
        padding: 56px 24px;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        text-align: center;
    }
    .stat-card {
        background: var(--light);
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-xl);
        padding: 32px 20px;
        transition: box-shadow var(--transition-slow), transform var(--transition-slow);
    }
    .stat-card:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-4px);
    }
    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: var(--radius-lg);
        background: var(--gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.25rem;
        margin: 0 auto 16px;
    }
    .stat-number {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 2rem;
        font-weight: 800;
        background: var(--gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1.1;
    }
    .stat-label {
        color: var(--gray);
        font-size: .875rem;
        margin-top: 6px;
        font-weight: 500;
    }

    /* ── Story ── */
    .story-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 64px;
        align-items: center;
    }
    .story-text p {
        color: var(--dark-600);
        line-height: 1.8;
        margin-bottom: 16px;
    }
    .story-image-block {
        background: var(--gradient);
        border-radius: var(--radius-2xl);
        padding: 48px;
        color: #fff;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .story-image-block::after {
        content: '';
        position: absolute;
        bottom: -30px;
        right: -30px;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
    }
    .story-image-block i {
        font-size: 4rem;
        margin-bottom: 20px;
        display: block;
        opacity: .9;
    }
    .story-image-block h3 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 10px;
    }
    .story-image-block p {
        opacity: .85;
        font-size: .95rem;
        line-height: 1.7;
    }

    /* ── Values ── */
    .values-section {
        background: var(--light);
        border-top: 1px solid var(--gray-200);
        border-bottom: 1px solid var(--gray-200);
    }
    .values-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        margin-top: 48px;
    }
    .value-card {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-xl);
        padding: 32px 24px;
        transition: box-shadow var(--transition-slow), transform var(--transition-slow);
    }
    .value-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-3px);
    }
    .value-icon {
        width: 48px;
        height: 48px;
        border-radius: var(--radius-lg);
        background: var(--primary-50);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        margin-bottom: 18px;
    }
    .value-card h3 {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 8px;
        color: var(--dark);
    }
    .value-card p {
        color: var(--gray);
        font-size: .875rem;
        line-height: 1.65;
    }

    /* ── Team ── */
    .team-banner {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-2xl);
        padding: 48px;
        display: flex;
        align-items: center;
        gap: 32px;
        margin-top: 48px;
    }
    .team-avatars {
        display: flex;
        flex-shrink: 0;
    }
    .team-avatars span {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        border: 3px solid #fff;
        background: var(--gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: .9rem;
        font-weight: 700;
        margin-left: -14px;
    }
    .team-avatars span:first-child { margin-left: 0; }
    .team-text h3 {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 8px;
    }
    .team-text p {
        color: var(--gray);
        font-size: .95rem;
        line-height: 1.7;
    }

    /* ── CTA ── */
    .cta-section {
        background: var(--gradient);
        padding: 80px 24px;
        text-align: center;
        color: #fff;
    }
    .cta-section h2 {
        font-size: clamp(1.75rem, 4vw, 2.5rem);
        font-weight: 800;
        margin-bottom: 14px;
    }
    .cta-section p {
        font-size: 1.05rem;
        opacity: .88;
        margin-bottom: 32px;
    }
    .btn-white {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        color: var(--primary);
        font-weight: 700;
        font-size: 1rem;
        padding: 14px 32px;
        border-radius: var(--radius-lg);
        transition: opacity var(--transition), transform var(--transition);
    }
    .btn-white:hover { opacity: .92; transform: translateY(-2px); }

    @media (max-width: 900px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .story-grid { grid-template-columns: 1fr; }
        .values-grid { grid-template-columns: repeat(2, 1fr); }
        .team-banner { flex-direction: column; text-align: center; }
    }
    @media (max-width: 540px) {
        .stats-grid { grid-template-columns: 1fr 1fr; }
        .values-grid { grid-template-columns: 1fr; }
    }
</style>
<?php $__env->stopPush(); ?>


<section class="about-hero">
    <h1>India's Most Trusted<br>Business Directory</h1>
    <p>Empowering Indian businesses to connect, grow, and thrive in the digital economy.</p>
</section>


<div class="stats-section">
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-building"></i></div>
            <div class="stat-number">10,000+</div>
            <div class="stat-label">Registered Businesses</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-list-check"></i></div>
            <div class="stat-number">50,000+</div>
            <div class="stat-label">Active Listings</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-grid-2"></i></div>
            <div class="stat-number">500+</div>
            <div class="stat-label">Business Categories</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-map-location-dot"></i></div>
            <div class="stat-number">25+</div>
            <div class="stat-label">States Covered</div>
        </div>
    </div>
</div>


<section class="section">
    <div class="story-grid">
        <div class="story-text">
            <span class="section-label">Our Mission</span>
            <h2 class="section-title">Connecting Indian Businesses with the Right Partners</h2>
            <p>At Adsonrent, we believe every Indian business deserves a powerful digital presence. Our mission is to bridge the gap between buyers and sellers, service providers and their clients — building a vibrant, trusted B2B ecosystem across India.</p>
            <p>We focus relentlessly on quality. Every listing on Adsonrent goes through a verification process, ensuring that businesses searching our directory find genuine, professional partners they can trust. From startups in Bengaluru to manufacturers in Surat, we serve businesses of every size and sector.</p>
            <p>Our platform is built for India — multilingual, mobile-first, and designed to work on connections from Mumbai to Mizoram.</p>
        </div>
        <div class="story-image-block">
            <i class="fas fa-handshake"></i>
            <h3>Built for Bharat</h3>
            <p>A quality-first professional directory purpose-built for Indian businesses, connecting entrepreneurs, professionals, and enterprises across every state.</p>
        </div>
    </div>
</section>


<div class="values-section">
    <div class="section">
        <div style="text-align:center; margin-bottom:0;">
            <span class="section-label">Our Story</span>
            <h2 class="section-title">Why We Built Adsonrent</h2>
            <p class="section-sub" style="margin: 0 auto;">
                Finding a reliable business partner in India has always been harder than it should be. Generic global directories don't understand the Indian market — the regional nuances, the trust dynamics, the diversity of industries. We built Adsonrent to fix that. Starting with a small team of entrepreneurs who had experienced this frustration firsthand, we set out to create a directory that puts quality, verification, and user experience at the centre. Today, Adsonrent is the go-to professional B2B directory for businesses that want to be found by the right people — and for buyers who demand verified, professional listings they can rely on.
            </p>
        </div>

        
        <div class="values-grid" style="margin-top: 64px;">
            <div class="value-card">
                <div class="value-icon"><i class="fas fa-medal"></i></div>
                <h3>Quality First</h3>
                <p>We maintain rigorous standards for every listing. Poor-quality, spammy, or misleading entries are removed so you always find genuine businesses.</p>
            </div>
            <div class="value-card">
                <div class="value-icon"><i class="fas fa-shield-check"></i></div>
                <h3>Verified Businesses</h3>
                <p>Our verification process ensures that businesses listed on Adsonrent are real, registered, and operating — giving you confidence in every connection.</p>
            </div>
            <div class="value-card">
                <div class="value-icon"><i class="fas fa-lock"></i></div>
                <h3>Privacy Protected</h3>
                <p>We take data privacy seriously. Your personal information and business data are protected in compliance with Indian IT Act 2000 and global best practices.</p>
            </div>
            <div class="value-card">
                <div class="value-icon"><i class="fas fa-flag"></i></div>
                <h3>India Focused</h3>
                <p>Built by Indians, for India. From GST compliance to regional language support, every feature is designed with the Indian business context in mind.</p>
            </div>
        </div>

        
        <div class="team-banner">
            <div class="team-avatars">
                <span>A</span>
                <span>R</span>
                <span>S</span>
                <span>V</span>
                <span>+</span>
            </div>
            <div class="team-text">
                <h3>Built by a passionate team of entrepreneurs</h3>
                <p>Adsonrent is the work of a dedicated team who understand what Indian businesses need. We have backgrounds in technology, marketing, and business development — and we've all felt the pain of finding reliable B2B partners in India. We're committed to solving that problem for you.</p>
            </div>
        </div>
    </div>
</div>


<section class="cta-section">
    <h2>List Your Business Today — It's Free</h2>
    <p>Join 10,000+ Indian businesses already growing with Adsonrent. No credit card required.</p>
    <a href="<?php echo e(route('register')); ?>" class="btn-white">
        <i class="fas fa-plus"></i> Create Free Listing
    </a>
</section>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/pages/about.blade.php ENDPATH**/ ?>