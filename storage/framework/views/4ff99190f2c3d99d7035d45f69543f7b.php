<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Pricing - Adsonrent']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Pricing - Adsonrent']); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .pricing-hero {
        background: var(--gradient);
        padding: 72px 24px 80px;
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .pricing-hero::before {
        content: '';
        position: absolute;
        bottom: -2px; left: 0; right: 0;
        height: 60px;
        background: var(--light);
        clip-path: ellipse(55% 100% at 50% 100%);
        pointer-events: none;
    }
    .pricing-hero h1 { font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; margin-bottom: 14px; position: relative; }
    .pricing-hero p { font-size: 1.1rem; opacity: .88; max-width: 560px; margin: 0 auto; position: relative; }

    .pricing-section {
        max-width: 1100px;
        margin: 0 auto;
        padding: 64px 24px 80px;
    }

    /* Toggle (annual / monthly) */
    .billing-toggle {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
        margin-bottom: 48px;
    }
    .billing-toggle span { font-size: .9rem; font-weight: 600; color: var(--dark-600); }
    .billing-toggle .save-badge {
        background: #ecfdf5; color: #065f46;
        font-size: .75rem; font-weight: 700;
        padding: 3px 10px; border-radius: 999px;
    }
    .toggle-switch {
        width: 44px; height: 24px;
        background: var(--gray-300);
        border-radius: 999px;
        position: relative;
        cursor: pointer;
        border: none;
        outline: none;
        transition: background .2s;
    }
    .toggle-switch::after {
        content: '';
        position: absolute;
        width: 18px; height: 18px;
        background: #fff;
        border-radius: 50%;
        top: 3px; left: 3px;
        transition: transform .2s;
        box-shadow: 0 1px 3px rgba(0,0,0,.2);
    }
    .toggle-switch.on { background: var(--primary); }
    .toggle-switch.on::after { transform: translateX(20px); }

    /* Plans grid */
    .plans-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        align-items: start;
    }
    .plan-card {
        background: #fff;
        border: 2px solid var(--gray-200);
        border-radius: var(--radius-2xl);
        padding: 36px 28px;
        position: relative;
        transition: box-shadow var(--transition-slow), transform var(--transition-slow);
    }
    .plan-card:hover { box-shadow: var(--shadow-xl); transform: translateY(-4px); }
    .plan-card.popular {
        border-color: var(--primary);
        box-shadow: var(--shadow-lg);
        transform: translateY(-8px);
    }
    .popular-badge {
        position: absolute;
        top: -14px;
        left: 50%;
        transform: translateX(-50%);
        background: var(--gradient);
        color: #fff;
        font-size: .75rem;
        font-weight: 700;
        padding: 5px 18px;
        border-radius: 999px;
        white-space: nowrap;
        box-shadow: var(--shadow-md);
    }
    .plan-icon {
        width: 52px; height: 52px;
        border-radius: var(--radius-lg);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem;
        margin-bottom: 20px;
    }
    .plan-icon.free { background: var(--gray-100); color: var(--gray); }
    .plan-icon.pro { background: var(--primary-50); color: var(--primary); }
    .plan-icon.elite { background: linear-gradient(135deg, #fef3c7, #fde68a); color: #b45309; }
    .plan-name { font-size: 1.1rem; font-weight: 700; color: var(--dark); margin-bottom: 4px; }
    .plan-tagline { font-size: .85rem; color: var(--gray); margin-bottom: 20px; }
    .plan-price {
        display: flex;
        align-items: flex-end;
        gap: 4px;
        margin-bottom: 6px;
    }
    .price-currency { font-size: 1.25rem; font-weight: 700; color: var(--dark-600); margin-bottom: 6px; }
    .price-amount { font-size: 2.75rem; font-weight: 800; font-family: 'Plus Jakarta Sans', sans-serif; color: var(--dark); line-height: 1; }
    .price-period { font-size: .875rem; color: var(--gray); margin-bottom: 6px; }
    .plan-duration {
        font-size: .8rem; color: var(--gray);
        background: var(--gray-100); border-radius: 999px;
        padding: 4px 12px; display: inline-block;
        margin-bottom: 24px;
    }
    .plan-divider { height: 1px; background: var(--gray-200); margin-bottom: 20px; }
    .plan-features { list-style: none; display: flex; flex-direction: column; gap: 10px; margin-bottom: 28px; }
    .plan-features li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: .875rem;
        color: var(--dark-600);
        line-height: 1.5;
    }
    .plan-features li i {
        width: 16px; flex-shrink: 0; margin-top: 2px;
        font-size: .8rem;
    }
    .plan-features li .feat-yes { color: var(--success); }
    .plan-features li .feat-no { color: var(--gray-400); }
    .plan-features li.unavailable { opacity: .45; }
    .plan-cta {
        display: block;
        width: 100%;
        padding: 13px;
        border-radius: var(--radius-lg);
        font-size: .9375rem;
        font-weight: 700;
        text-align: center;
        cursor: pointer;
        transition: opacity var(--transition), transform var(--transition);
        border: none;
    }
    .plan-cta.gradient { background: var(--gradient); color: #fff; }
    .plan-cta.outline { background: transparent; border: 2px solid var(--gray-300); color: var(--dark-600); }
    .plan-cta.elite-btn { background: linear-gradient(135deg, #b45309, #d97706); color: #fff; }
    .plan-cta:hover { opacity: .9; transform: translateY(-1px); }
    .plan-cta.current {
        background: #ecfdf5; border: 2px solid #a7f3d0;
        color: #065f46; cursor: default;
    }
    .plan-cta.current:hover { transform: none; opacity: 1; }

    /* Compare table */
    .compare-section {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 24px 80px;
    }
    .compare-section h2 {
        font-size: 1.75rem; font-weight: 700; text-align: center;
        margin-bottom: 32px;
    }
    .compare-table-wrap { overflow-x: auto; border-radius: var(--radius-xl); border: 1px solid var(--gray-200); }
    .compare-table { width: 100%; border-collapse: collapse; font-size: .875rem; }
    .compare-table th, .compare-table td { padding: 14px 20px; border-bottom: 1px solid var(--gray-200); text-align: left; }
    .compare-table tr:last-child td { border-bottom: none; }
    .compare-table thead th { background: var(--light); font-weight: 700; color: var(--dark-600); font-size: .8rem; text-transform: uppercase; letter-spacing: .06em; }
    .compare-table thead th:not(:first-child) { text-align: center; }
    .compare-table td:not(:first-child) { text-align: center; }
    .compare-table tbody tr:hover td { background: var(--light); }
    .compare-table .check-yes { color: var(--success); font-size: 1rem; }
    .compare-table .check-no { color: var(--gray-400); font-size: 1rem; }
    .compare-table .col-pro { background: rgba(37,99,235,.03); }

    /* FAQ */
    .faq-section {
        max-width: 720px;
        margin: 0 auto;
        padding: 0 24px 80px;
    }
    .faq-section h2 { font-size: 1.75rem; font-weight: 700; text-align: center; margin-bottom: 32px; }
    .faq-item {
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        margin-bottom: 10px;
        overflow: hidden;
        background: #fff;
    }
    .faq-question {
        padding: 18px 20px;
        font-weight: 600;
        font-size: .9375rem;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        color: var(--dark);
        user-select: none;
    }
    .faq-question i { font-size: .8rem; color: var(--gray); transition: transform .2s; flex-shrink: 0; }
    .faq-item.open .faq-question i { transform: rotate(180deg); }
    .faq-answer { max-height: 0; overflow: hidden; transition: max-height .3s ease; }
    .faq-answer p { padding: 0 20px 18px; font-size: .875rem; color: var(--dark-600); line-height: 1.75; }
    .faq-item.open .faq-answer { max-height: 200px; }

    @media (max-width: 900px) {
        .plans-grid { grid-template-columns: 1fr; max-width: 440px; margin: 0 auto; }
        .plan-card.popular { transform: none; }
    }
</style>
<?php $__env->stopPush(); ?>


<section class="pricing-hero">
    <h1>Simple, Transparent Pricing</h1>
    <p>Start free, upgrade when you're ready. No hidden fees, no long-term contracts.</p>
</section>

<div class="pricing-section">
    
    <?php if(auth()->guard()->check()): ?>
        <?php if($currentPlan): ?>
            <div style="background:#eff6ff; border:1px solid #dbeafe; border-radius:var(--radius-lg); padding:14px 20px; display:flex; align-items:center; gap:10px; margin-bottom:36px; max-width:640px; margin-left:auto; margin-right:auto;">
                <i class="fas fa-circle-check" style="color:var(--primary);"></i>
                <span style="font-size:.9rem; color:var(--dark-600);">You are currently on the <strong style="color:var(--primary);"><?php echo e($currentPlan->name); ?></strong> plan.</span>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    
    <div class="plans-grid">

        
        <?php $freePlan = $plans->where('slug', 'free')->first() ?? $plans->first(); ?>
        <div class="plan-card">
            <div class="plan-icon free"><i class="fas fa-seedling"></i></div>
            <div class="plan-name">Free</div>
            <div class="plan-tagline">Perfect for getting started</div>
            <div class="plan-price">
                <span class="price-currency">₹</span>
                <span class="price-amount">0</span>
            </div>
            <div class="plan-duration">Forever free</div>
            <div class="plan-divider"></div>
            <ul class="plan-features">
                <li><i class="fas fa-check feat-yes"></i> 1 Business Listing</li>
                <li><i class="fas fa-check feat-yes"></i> Basic business profile</li>
                <li><i class="fas fa-check feat-yes"></i> Up to 3 photos</li>
                <li><i class="fas fa-check feat-yes"></i> Contact enquiry form</li>
                <li class="unavailable"><i class="fas fa-times feat-no"></i> Featured placement</li>
                <li class="unavailable"><i class="fas fa-times feat-no"></i> Priority approval</li>
                <li class="unavailable"><i class="fas fa-times feat-no"></i> SEO boost badge</li>
                <li class="unavailable"><i class="fas fa-times feat-no"></i> Analytics dashboard</li>
            </ul>
            <?php if(auth()->guard()->check()): ?>
                <?php if($currentPlan && $currentPlan->slug === 'free'): ?>
                    <span class="plan-cta current"><i class="fas fa-check"></i> Current Plan</span>
                <?php else: ?>
                    <a href="<?php echo e(route('register')); ?>" class="plan-cta outline">Get Started Free</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="<?php echo e(route('register')); ?>" class="plan-cta outline">Get Started Free</a>
            <?php endif; ?>
        </div>

        
        <?php $proPlan = $plans->where('slug', 'pro')->first() ?? $plans->skip(1)->first(); ?>
        <div class="plan-card popular">
            <span class="popular-badge"><i class="fas fa-fire" style="margin-right:4px;"></i> Most Popular</span>
            <div class="plan-icon pro"><i class="fas fa-rocket"></i></div>
            <div class="plan-name">Pro</div>
            <div class="plan-tagline">For growing businesses</div>
            <div class="plan-price">
                <span class="price-currency">₹</span>
                <span class="price-amount"><?php echo e($proPlan ? number_format($proPlan->price, 0) : '999'); ?></span>
                <span class="price-period">/ <?php echo e($proPlan ? $proPlan->duration_label ?? 'month' : 'month'); ?></span>
            </div>
            <div class="plan-duration"><?php echo e($proPlan ? $proPlan->duration_days ?? 30 : 30); ?>-day access</div>
            <div class="plan-divider"></div>
            <ul class="plan-features">
                <li><i class="fas fa-check feat-yes"></i> 5 Business Listings</li>
                <li><i class="fas fa-check feat-yes"></i> Enhanced business profile</li>
                <li><i class="fas fa-check feat-yes"></i> Up to 15 photos per listing</li>
                <li><i class="fas fa-check feat-yes"></i> Featured placement in search</li>
                <li><i class="fas fa-check feat-yes"></i> Priority listing approval</li>
                <li><i class="fas fa-check feat-yes"></i> SEO boost badge</li>
                <li><i class="fas fa-check feat-yes"></i> Contact &amp; enquiry analytics</li>
                <li class="unavailable"><i class="fas fa-times feat-no"></i> Homepage feature slot</li>
            </ul>
            <?php if(auth()->guard()->check()): ?>
                <?php if($currentPlan && $proPlan && $currentPlan->id === $proPlan->id): ?>
                    <span class="plan-cta current"><i class="fas fa-check"></i> Current Plan</span>
                <?php elseif($proPlan): ?>
                    <a href="<?php echo e(route('subscription.checkout', $proPlan->id)); ?>" class="plan-cta gradient">Upgrade to Pro</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="<?php echo e(route('register')); ?>" class="plan-cta gradient">Get Started</a>
            <?php endif; ?>
        </div>

        
        <?php $elitePlan = $plans->where('slug', 'elite')->first() ?? $plans->last(); ?>
        <div class="plan-card">
            <div class="plan-icon elite"><i class="fas fa-crown"></i></div>
            <div class="plan-name">Elite</div>
            <div class="plan-tagline">For serious enterprises</div>
            <div class="plan-price">
                <span class="price-currency">₹</span>
                <span class="price-amount"><?php echo e($elitePlan ? number_format($elitePlan->price, 0) : '2499'); ?></span>
                <span class="price-period">/ <?php echo e($elitePlan ? $elitePlan->duration_label ?? 'month' : 'month'); ?></span>
            </div>
            <div class="plan-duration"><?php echo e($elitePlan ? $elitePlan->duration_days ?? 30 : 30); ?>-day access</div>
            <div class="plan-divider"></div>
            <ul class="plan-features">
                <li><i class="fas fa-check feat-yes"></i> Unlimited Listings</li>
                <li><i class="fas fa-check feat-yes"></i> Premium business profile</li>
                <li><i class="fas fa-check feat-yes"></i> Unlimited photos &amp; videos</li>
                <li><i class="fas fa-check feat-yes"></i> Homepage feature slot</li>
                <li><i class="fas fa-check feat-yes"></i> Verified business badge</li>
                <li><i class="fas fa-check feat-yes"></i> Full analytics dashboard</li>
                <li><i class="fas fa-check feat-yes"></i> Priority support (4-hr SLA)</li>
                <li><i class="fas fa-check feat-yes"></i> Dedicated account manager</li>
            </ul>
            <?php if(auth()->guard()->check()): ?>
                <?php if($currentPlan && $elitePlan && $currentPlan->id === $elitePlan->id): ?>
                    <span class="plan-cta current"><i class="fas fa-check"></i> Current Plan</span>
                <?php elseif($elitePlan): ?>
                    <a href="<?php echo e(route('subscription.checkout', $elitePlan->id)); ?>" class="plan-cta elite-btn">Upgrade to Elite</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="<?php echo e(route('register')); ?>" class="plan-cta elite-btn">Get Elite Access</a>
            <?php endif; ?>
        </div>

    </div>

    <p style="text-align:center; color:var(--gray); font-size:.85rem; margin-top:28px;">
        All prices in Indian Rupees (₹) inclusive of applicable taxes. &nbsp;|&nbsp;
        <a href="<?php echo e(route('contact')); ?>" style="color:var(--primary);">Need a custom plan for your enterprise? Contact us.</a>
    </p>
</div>


<div class="compare-section">
    <h2>Compare Plans</h2>
    <div class="compare-table-wrap">
        <table class="compare-table">
            <thead>
                <tr>
                    <th>Feature</th>
                    <th>Free</th>
                    <th class="col-pro" style="color:var(--primary);">Pro</th>
                    <th>Elite</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Number of Listings</td>
                    <td>1</td>
                    <td class="col-pro">5</td>
                    <td>Unlimited</td>
                </tr>
                <tr>
                    <td>Photos per Listing</td>
                    <td>3</td>
                    <td class="col-pro">15</td>
                    <td>Unlimited</td>
                </tr>
                <tr>
                    <td>Featured in Search Results</td>
                    <td><i class="fas fa-times check-no"></i></td>
                    <td class="col-pro"><i class="fas fa-check check-yes"></i></td>
                    <td><i class="fas fa-check check-yes"></i></td>
                </tr>
                <tr>
                    <td>Priority Approval</td>
                    <td><i class="fas fa-times check-no"></i></td>
                    <td class="col-pro"><i class="fas fa-check check-yes"></i></td>
                    <td><i class="fas fa-check check-yes"></i></td>
                </tr>
                <tr>
                    <td>SEO Boost Badge</td>
                    <td><i class="fas fa-times check-no"></i></td>
                    <td class="col-pro"><i class="fas fa-check check-yes"></i></td>
                    <td><i class="fas fa-check check-yes"></i></td>
                </tr>
                <tr>
                    <td>Homepage Feature Slot</td>
                    <td><i class="fas fa-times check-no"></i></td>
                    <td class="col-pro"><i class="fas fa-times check-no"></i></td>
                    <td><i class="fas fa-check check-yes"></i></td>
                </tr>
                <tr>
                    <td>Verified Business Badge</td>
                    <td><i class="fas fa-times check-no"></i></td>
                    <td class="col-pro"><i class="fas fa-times check-no"></i></td>
                    <td><i class="fas fa-check check-yes"></i></td>
                </tr>
                <tr>
                    <td>Analytics Dashboard</td>
                    <td><i class="fas fa-times check-no"></i></td>
                    <td class="col-pro">Basic</td>
                    <td>Full</td>
                </tr>
                <tr>
                    <td>Support</td>
                    <td>Email</td>
                    <td class="col-pro">Priority Email</td>
                    <td>Priority + Account Manager</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>


<div class="faq-section">
    <h2>Frequently Asked Questions</h2>

    <div class="faq-item">
        <div class="faq-question">Can I upgrade or downgrade at any time? <i class="fas fa-chevron-down"></i></div>
        <div class="faq-answer"><p>Yes. You can upgrade your plan at any time and the new features will be available immediately. Downgrading takes effect at the end of your current billing cycle.</p></div>
    </div>
    <div class="faq-item">
        <div class="faq-question">What payment methods are accepted? <i class="fas fa-chevron-down"></i></div>
        <div class="faq-answer"><p>We accept all major payment methods including UPI (Google Pay, PhonePe, Paytm), net banking, credit and debit cards (Visa, Mastercard, RuPay), and Razorpay. All transactions are in ₹ INR.</p></div>
    </div>
    <div class="faq-item">
        <div class="faq-question">Is there a refund policy? <i class="fas fa-chevron-down"></i></div>
        <div class="faq-answer"><p>Subscription payments are non-refundable. If you believe you've been charged in error, contact us at billing@adsonrent.com within 7 days and we will review your case promptly.</p></div>
    </div>
    <div class="faq-item">
        <div class="faq-question">Do plans auto-renew? <i class="fas fa-chevron-down"></i></div>
        <div class="faq-answer"><p>Yes. All paid plans auto-renew at the end of each billing period. You will receive a reminder email before renewal. You can cancel auto-renewal from your account dashboard at any time.</p></div>
    </div>
    <div class="faq-item">
        <div class="faq-question">What happens to my listings if I cancel? <i class="fas fa-chevron-down"></i></div>
        <div class="faq-answer"><p>If you downgrade to Free, your listings beyond the Free plan's limit will be deactivated (not deleted). You can reactivate them by upgrading again or by removing listings to stay within the free tier limit.</p></div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    document.querySelectorAll('.faq-question').forEach(function(q) {
        q.addEventListener('click', function() {
            var item = q.parentElement;
            var isOpen = item.classList.contains('open');
            document.querySelectorAll('.faq-item').forEach(function(i) { i.classList.remove('open'); });
            if (!isOpen) item.classList.add('open');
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
<?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/subscription/plans.blade.php ENDPATH**/ ?>