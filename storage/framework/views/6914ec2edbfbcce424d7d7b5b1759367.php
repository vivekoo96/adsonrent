<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Careers - Adsonrent']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Careers - Adsonrent']); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .careers-hero {
        background: var(--gradient);
        padding: 72px 24px;
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .careers-hero::before {
        content: '';
        position: absolute;
        top: -60px; right: -60px;
        width: 300px; height: 300px;
        border-radius: 50%;
        background: rgba(255,255,255,.06);
        pointer-events: none;
    }
    .careers-hero h1 { font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; margin-bottom: 14px; position: relative; }
    .careers-hero p { font-size: 1.1rem; opacity: .88; max-width: 560px; margin: 0 auto; position: relative; }

    .section { max-width: 1100px; margin: 0 auto; padding: 72px 24px; }
    .section-label {
        display: inline-block;
        background: var(--primary-50); color: var(--primary);
        font-size: .75rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase;
        padding: 5px 14px; border-radius: 999px; margin-bottom: 14px;
    }
    .section-title { font-size: clamp(1.5rem, 3vw, 2.25rem); font-weight: 800; color: var(--dark); margin-bottom: 12px; }
    .section-sub { color: var(--gray); font-size: 1rem; max-width: 560px; line-height: 1.75; margin-bottom: 48px; }

    /* Perks */
    .perks-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
    .perk-card {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-xl);
        padding: 28px 24px;
        transition: box-shadow var(--transition-slow), transform var(--transition-slow);
    }
    .perk-card:hover { box-shadow: var(--shadow-md); transform: translateY(-3px); }
    .perk-icon {
        width: 48px; height: 48px;
        border-radius: var(--radius-lg);
        background: var(--primary-50);
        color: var(--primary);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem; margin-bottom: 16px;
    }
    .perk-card h3 { font-size: .95rem; font-weight: 700; color: var(--dark); margin-bottom: 6px; }
    .perk-card p { font-size: .85rem; color: var(--gray); line-height: 1.65; }

    /* Values strip */
    .values-strip {
        background: var(--light);
        border-top: 1px solid var(--gray-200);
        border-bottom: 1px solid var(--gray-200);
        padding: 48px 24px;
    }
    .values-strip-inner {
        max-width: 1100px;
        margin: 0 auto;
        display: flex;
        gap: 32px;
        flex-wrap: wrap;
        justify-content: center;
    }
    .value-item {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: .9rem;
        font-weight: 500;
        color: var(--dark-600);
    }
    .value-item i { color: var(--primary); font-size: 1.1rem; }

    /* Open positions empty state */
    .jobs-section { max-width: 1100px; margin: 0 auto; padding: 0 24px 72px; }
    .jobs-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 28px;
        flex-wrap: wrap;
        gap: 14px;
    }
    .jobs-header h2 { font-size: 1.5rem; font-weight: 700; }
    .dept-filters { display: flex; gap: 8px; flex-wrap: wrap; }
    .dept-btn {
        padding: 7px 16px;
        border-radius: 999px;
        font-size: .825rem;
        font-weight: 600;
        border: 1.5px solid var(--gray-300);
        background: #fff;
        color: var(--dark-600);
        cursor: pointer;
        transition: background var(--transition), border-color var(--transition), color var(--transition);
    }
    .dept-btn.active, .dept-btn:hover {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }
    .empty-state {
        background: #fff;
        border: 2px dashed var(--gray-300);
        border-radius: var(--radius-2xl);
        padding: 72px 40px;
        text-align: center;
    }
    .empty-state-icon {
        width: 80px; height: 80px;
        border-radius: 50%;
        background: var(--light);
        border: 1px solid var(--gray-200);
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem; color: var(--gray);
        margin: 0 auto 20px;
    }
    .empty-state h3 { font-size: 1.25rem; font-weight: 700; color: var(--dark); margin-bottom: 8px; }
    .empty-state p { color: var(--gray); font-size: .9375rem; max-width: 440px; margin: 0 auto 24px; line-height: 1.7; }

    /* CTA email */
    .send-cv-card {
        background: var(--gradient);
        border-radius: var(--radius-2xl);
        padding: 48px 40px;
        text-align: center;
        color: #fff;
        margin-top: 40px;
    }
    .send-cv-card h3 { font-size: 1.5rem; font-weight: 700; margin-bottom: 10px; }
    .send-cv-card p { opacity: .88; font-size: .95rem; margin-bottom: 24px; }
    .send-cv-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        color: var(--primary);
        font-weight: 700;
        font-size: .95rem;
        padding: 13px 28px;
        border-radius: var(--radius-lg);
        transition: opacity var(--transition), transform var(--transition);
    }
    .send-cv-btn:hover { opacity: .92; transform: translateY(-2px); }

    @media (max-width: 900px) { .perks-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 540px) {
        .perks-grid { grid-template-columns: 1fr; }
        .send-cv-card { padding: 32px 24px; }
        .empty-state { padding: 48px 24px; }
    }
</style>
<?php $__env->stopPush(); ?>


<section class="careers-hero">
    <h1>Join the Adsonrent Team</h1>
    <p>Help us build India's most trusted professional business directory. We're a passionate, remote-first team solving real problems for millions of Indian businesses.</p>
</section>


<section class="section" style="padding-bottom: 0;">
    <div style="text-align:center; margin-bottom:48px;">
        <span class="section-label">Why Adsonrent</span>
        <h2 class="section-title">Perks &amp; Benefits</h2>
        <p class="section-sub" style="margin: 0 auto;">We believe great work happens when people are well-supported. Here's what we offer every team member.</p>
    </div>

    <div class="perks-grid">
        <div class="perk-card">
            <div class="perk-icon"><i class="fas fa-house-laptop"></i></div>
            <h3>Remote First</h3>
            <p>Work from anywhere in India. We're a fully distributed team with async-first culture and flexible hours.</p>
        </div>
        <div class="perk-card">
            <div class="perk-icon"><i class="fas fa-chart-pie"></i></div>
            <h3>Equity / ESOPs</h3>
            <p>Share in our success with an Employee Stock Option Plan. As Adsonrent grows, so does your stake.</p>
        </div>
        <div class="perk-card">
            <div class="perk-icon"><i class="fas fa-heart-pulse"></i></div>
            <h3>Health Insurance</h3>
            <p>Comprehensive health insurance for you and your family, including hospitalization, OPD, and wellness benefits.</p>
        </div>
        <div class="perk-card">
            <div class="perk-icon"><i class="fas fa-book-open"></i></div>
            <h3>Learning Budget</h3>
            <p>₹25,000 per year for courses, books, conferences, and certifications to help you grow professionally.</p>
        </div>
        <div class="perk-card">
            <div class="perk-icon"><i class="fas fa-laptop"></i></div>
            <h3>Home Office Setup</h3>
            <p>We provide a ₹15,000 home office stipend to set up your ideal workspace, plus equipment as needed.</p>
        </div>
        <div class="perk-card">
            <div class="perk-icon"><i class="fas fa-plane"></i></div>
            <h3>Unlimited PTO</h3>
            <p>Flexible paid time off policy — we trust you to manage your time. Take the breaks you need to do your best work.</p>
        </div>
        <div class="perk-card">
            <div class="perk-icon"><i class="fas fa-users"></i></div>
            <h3>Team Retreats</h3>
            <p>Annual company retreats across India to connect with colleagues, plan together, and celebrate wins.</p>
        </div>
        <div class="perk-card">
            <div class="perk-icon"><i class="fas fa-baby-carriage"></i></div>
            <h3>Parental Leave</h3>
            <p>Generous paid parental leave for all parents — 26 weeks for primary caregivers, 12 weeks for secondary caregivers.</p>
        </div>
        <div class="perk-card">
            <div class="perk-icon"><i class="fas fa-comments"></i></div>
            <h3>Direct Impact</h3>
            <p>Small team, big impact. Your work directly shapes the product and the experience of thousands of Indian businesses.</p>
        </div>
    </div>
</section>


<div class="values-strip" style="margin-top: 64px;">
    <div class="values-strip-inner">
        <div class="value-item"><i class="fas fa-check-circle"></i> Transparency Over Politics</div>
        <div class="value-item"><i class="fas fa-check-circle"></i> Ownership Mindset</div>
        <div class="value-item"><i class="fas fa-check-circle"></i> User-Centric Thinking</div>
        <div class="value-item"><i class="fas fa-check-circle"></i> Continuous Learning</div>
        <div class="value-item"><i class="fas fa-check-circle"></i> Diversity &amp; Inclusion</div>
        <div class="value-item"><i class="fas fa-check-circle"></i> India-First Mission</div>
    </div>
</div>


<div class="jobs-section">
    <div class="jobs-header">
        <h2>Open Positions</h2>
        <div class="dept-filters">
            <button class="dept-btn active">All Departments</button>
            <button class="dept-btn">Engineering</button>
            <button class="dept-btn">Product</button>
            <button class="dept-btn">Marketing</button>
            <button class="dept-btn">Operations</button>
        </div>
    </div>

    <div class="empty-state">
        <div class="empty-state-icon">
            <i class="fas fa-briefcase"></i>
        </div>
        <h3>No open positions right now</h3>
        <p>We don't have any vacancies at this moment, but we're always interested in hearing from talented people who are passionate about building for India. Send us your CV — we keep applications on file.</p>
        <a href="mailto:careers@adsonrent.com" class="send-cv-btn" style="background: var(--primary); color: #fff; display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; border-radius: var(--radius-lg); font-weight: 600; font-size: .9rem;">
            <i class="fas fa-envelope"></i> Email Your CV
        </a>
    </div>

    <div class="send-cv-card">
        <h3>Don't See a Role? Let's Talk Anyway.</h3>
        <p>We hire for talent and cultural fit. If you're excited about our mission and think you can contribute, we'd love to hear from you.</p>
        <a href="mailto:careers@adsonrent.com" class="send-cv-btn">
            <i class="fas fa-paper-plane"></i> Send Us Your CV — careers@adsonrent.com
        </a>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    // Department filter buttons (cosmetic only)
    document.querySelectorAll('.dept-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.dept-btn').forEach(function(b) { b.classList.remove('active'); });
            btn.classList.add('active');
        });
    });
</script>
<?php $__env->stopPush(); ?>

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
<?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/pages/careers.blade.php ENDPATH**/ ?>