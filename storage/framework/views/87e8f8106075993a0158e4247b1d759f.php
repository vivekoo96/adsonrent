<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Blog - Adsonrent']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Blog - Adsonrent']); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .coming-soon-page {
        min-height: calc(100vh - var(--header-h) - 300px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 80px 24px;
    }
    .coming-soon-inner {
        text-align: center;
        max-width: 560px;
    }
    .coming-soon-icon-wrap {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: var(--gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 28px;
        font-size: 2.5rem;
        color: #fff;
        box-shadow: 0 12px 40px rgba(37,99,235,.25);
        animation: float 3s ease-in-out infinite;
    }
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    .coming-soon-badge {
        display: inline-block;
        background: var(--primary-50);
        color: var(--primary);
        font-size: .8rem;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
        padding: 5px 16px;
        border-radius: 999px;
        margin-bottom: 18px;
    }
    .coming-soon-inner h1 {
        font-size: clamp(2rem, 5vw, 3rem);
        font-weight: 800;
        background: var(--gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 18px;
        line-height: 1.2;
    }
    .coming-soon-inner p {
        color: var(--gray);
        font-size: 1.05rem;
        line-height: 1.75;
        margin-bottom: 14px;
    }
    .topics-preview {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        justify-content: center;
        margin: 28px 0 32px;
    }
    .topic-pill {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: 999px;
        padding: 6px 16px;
        font-size: .825rem;
        color: var(--dark-600);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .topic-pill i { color: var(--primary); font-size: .75rem; }
    .notify-form {
        display: flex;
        gap: 10px;
        max-width: 420px;
        margin: 0 auto;
    }
    .notify-form input {
        flex: 1;
        padding: 12px 16px;
        border: 1.5px solid var(--gray-300);
        border-radius: var(--radius-md);
        font-size: .9rem;
        outline: none;
        font-family: var(--font);
        transition: border-color var(--transition);
    }
    .notify-form input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
    .notify-form button {
        padding: 12px 22px;
        background: var(--gradient);
        color: #fff;
        border: none;
        border-radius: var(--radius-md);
        font-size: .9rem;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        transition: opacity var(--transition);
    }
    .notify-form button:hover { opacity: .9; }
    .back-home-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--primary);
        font-size: .875rem;
        font-weight: 600;
        margin-top: 28px;
    }
    .back-home-link:hover { text-decoration: underline; }
    @media (max-width: 480px) {
        .notify-form { flex-direction: column; }
    }
</style>
<?php $__env->stopPush(); ?>

<div class="coming-soon-page">
    <div class="coming-soon-inner">
        <div class="coming-soon-icon-wrap">
            <i class="fas fa-newspaper"></i>
        </div>

        <span class="coming-soon-badge">Coming Soon</span>

        <h1>Blog Coming Soon</h1>

        <p>We're working on something great. Our blog will be your go-to resource for Indian business insights, growth strategies, and the latest from India's B2B marketplace.</p>

        <p>Expect articles covering:</p>

        <div class="topics-preview">
            <span class="topic-pill"><i class="fas fa-chart-line"></i> Business Growth Tips</span>
            <span class="topic-pill"><i class="fas fa-flag"></i> India Market Insights</span>
            <span class="topic-pill"><i class="fas fa-bullhorn"></i> B2B Marketing</span>
            <span class="topic-pill"><i class="fas fa-magnifying-glass"></i> SEO for Businesses</span>
            <span class="topic-pill"><i class="fas fa-handshake"></i> Networking Strategies</span>
            <span class="topic-pill"><i class="fas fa-lightbulb"></i> Startup Stories</span>
            <span class="topic-pill"><i class="fas fa-rupee-sign"></i> Funding &amp; Finance</span>
            <span class="topic-pill"><i class="fas fa-map-location-dot"></i> City Business Guides</span>
        </div>

        <p style="font-size:.9rem; color:var(--gray);">Get notified when our blog launches:</p>

        <form class="notify-form" action="#" method="POST">
            <?php echo csrf_field(); ?>
            <input type="email" name="email" placeholder="Enter your email address" required>
            <button type="submit"><i class="fas fa-bell" style="margin-right:6px;"></i> Notify Me</button>
        </form>

        <a href="<?php echo e(route('home')); ?>" class="back-home-link">
            <i class="fas fa-arrow-left"></i> Back to Home
        </a>
    </div>
</div>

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
<?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/pages/blog.blade.php ENDPATH**/ ?>