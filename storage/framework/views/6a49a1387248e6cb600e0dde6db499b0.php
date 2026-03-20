<?php $__env->startSection('title', 'Membership'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .page-header { margin-bottom: 24px; }
    .page-header h1 { font-size: 1.4rem; font-weight: 700; color: var(--dark); }
    .page-header p  { font-size: .875rem; color: var(--gray); margin-top: 4px; }

    /* Current plan card */
    .current-plan-card {
        background: var(--gradient);
        border-radius: var(--radius-lg);
        padding: 28px 32px;
        color: #fff;
        position: relative;
        overflow: hidden;
        margin-bottom: 32px;
    }

    .current-plan-card::after {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
    }

    .plan-badge-current {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 14px;
        background: rgba(255,255,255,.2);
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 99px;
        font-size: .78rem;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .plan-title { font-size: 1.6rem; font-weight: 800; margin-bottom: 8px; position: relative; z-index: 1; }

    .plan-meta {
        font-size: .9rem;
        opacity: .85;
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
    }

    .plan-features {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        position: relative;
        z-index: 1;
    }

    .plan-feature-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 99px;
        font-size: .8rem;
    }

    /* Available plans section */
    .plans-section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 20px;
    }

    .plans-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 20px;
    }

    .plan-card {
        background: #fff;
        border: 2px solid var(--gray-200);
        border-radius: var(--radius-lg);
        overflow: hidden;
        transition: border-color var(--transition), box-shadow var(--transition), transform var(--transition);
        position: relative;
    }

    .plan-card:hover {
        border-color: var(--primary);
        box-shadow: var(--shadow-lg);
        transform: translateY(-3px);
    }

    .plan-card.plan-popular {
        border-color: var(--primary);
    }

    .plan-popular-badge {
        position: absolute;
        top: 0;
        right: 0;
        padding: 5px 14px;
        background: var(--gradient);
        color: #fff;
        font-size: .72rem;
        font-weight: 700;
        border-bottom-left-radius: var(--radius-md);
    }

    .plan-card-header {
        padding: 24px 24px 16px;
        border-bottom: 1px solid var(--gray-100);
    }

    .plan-card-name {
        font-size: 1rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 8px;
    }

    .plan-price {
        display: flex;
        align-items: baseline;
        gap: 4px;
    }

    .plan-price-symbol { font-size: .9rem; font-weight: 600; color: var(--dark-600); }
    .plan-price-amount { font-size: 2rem; font-weight: 800; color: var(--dark); line-height: 1; }
    .plan-price-period { font-size: .8rem; color: var(--gray); }

    .plan-duration {
        font-size: .78rem;
        color: var(--gray);
        margin-top: 6px;
    }

    .plan-card-body {
        padding: 20px 24px;
    }

    .plan-features-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 20px;
    }

    .plan-feature-item {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        font-size: .85rem;
        color: var(--dark-600);
    }

    .plan-feature-item i { color: var(--success); flex-shrink: 0; margin-top: 2px; font-size: .8rem; }
    .plan-feature-item.feature-no i { color: var(--gray-300); }
    .plan-feature-item.feature-no span { color: var(--gray-400); }

    .btn-upgrade-plan {
        display: block;
        width: 100%;
        text-align: center;
        padding: 11px;
        background: var(--gradient);
        color: #fff;
        border: none;
        border-radius: var(--radius-md);
        font-size: .875rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: opacity var(--transition), transform var(--transition);
    }

    .btn-upgrade-plan:hover { opacity: .9; transform: translateY(-1px); }

    .btn-current-plan {
        display: block;
        width: 100%;
        text-align: center;
        padding: 11px;
        background: var(--gray-100);
        color: var(--gray);
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-md);
        font-size: .875rem;
        font-weight: 600;
        cursor: default;
    }

    @media (max-width: 768px) {
        .plans-grid { grid-template-columns: 1fr; }
        .current-plan-card { padding: 20px; }
        .plan-title { font-size: 1.3rem; }
    }
</style>

<div class="page-header">
    <h1>Membership</h1>
    <p>Manage your current plan and upgrade to unlock more features.</p>
</div>


<?php $user = auth()->user(); ?>

<div class="current-plan-card">
    <div class="plan-badge-current">
        <i class="fas fa-<?php echo e($user->isFreeMember() ? 'user' : 'crown'); ?>"></i>
        Your Current Plan
    </div>
    <div class="plan-title">
        <?php if($currentPlan): ?>
            <?php echo e($currentPlan->name); ?>

        <?php else: ?>
            <?php echo e(ucfirst($user->membership_type ?? 'Free')); ?> Plan
        <?php endif; ?>
    </div>
    <div class="plan-meta">
        <?php if($user->isFreeMember()): ?>
            Free forever — upgrade to unlock premium features
        <?php elseif($user->membership_expires_at): ?>
            <?php if($user->membership_expires_at->isFuture()): ?>
                Active until <?php echo e($user->membership_expires_at->format('d M Y')); ?>

                (<?php echo e($user->membership_expires_at->diffForHumans()); ?>)
            <?php else: ?>
                <span style="background:rgba(239,68,68,.25); padding:3px 10px; border-radius:99px;">Expired <?php echo e($user->membership_expires_at->diffForHumans()); ?></span>
            <?php endif; ?>
        <?php else: ?>
            Lifetime membership — never expires
        <?php endif; ?>
    </div>
    <?php if($currentPlan && $currentPlan->features): ?>
        <div class="plan-features">
            <?php $__currentLoopData = array_slice($currentPlan->features, 0, 5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="plan-feature-tag"><i class="fas fa-check" style="font-size:.7rem;"></i> <?php echo e($feature); ?></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php else: ?>
        <div class="plan-features">
            <div class="plan-feature-tag"><i class="fas fa-check" style="font-size:.7rem;"></i> 1 Active Listing</div>
            <div class="plan-feature-tag"><i class="fas fa-check" style="font-size:.7rem;"></i> 1 Business Profile</div>
            <div class="plan-feature-tag"><i class="fas fa-check" style="font-size:.7rem;"></i> Basic Visibility</div>
        </div>
    <?php endif; ?>
</div>


<?php if($plans->isNotEmpty()): ?>
    <div class="plans-section-title">Available Plans</div>

    <div class="plans-grid">
        <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $isCurrent = $currentPlan && $currentPlan->id === $plan->id;
        ?>
        <div class="plan-card <?php echo e($plan->sort_order === 2 ? 'plan-popular' : ''); ?>">
            <?php if($plan->sort_order === 2): ?>
                <div class="plan-popular-badge"><i class="fas fa-fire" style="margin-right:4px;"></i> Most Popular</div>
            <?php endif; ?>

            <div class="plan-card-header">
                <div class="plan-card-name"><?php echo e($plan->name); ?></div>
                <div class="plan-price">
                    <span class="plan-price-symbol">&#8377;</span>
                    <span class="plan-price-amount"><?php echo e(number_format($plan->price, 0)); ?></span>
                    <?php if(!$plan->is_lifetime): ?>
                        <span class="plan-price-period">/ <?php echo e($plan->duration_days >= 365 ? 'year' : ($plan->duration_days >= 30 ? 'month' : $plan->duration_days.' days')); ?></span>
                    <?php endif; ?>
                </div>
                <div class="plan-duration">
                    <?php if($plan->is_lifetime): ?>
                        <i class="fas fa-infinity" style="font-size:.7rem;"></i> Lifetime access
                    <?php else: ?>
                        Valid for <?php echo e($plan->duration_days); ?> days
                    <?php endif; ?>
                </div>
            </div>

            <div class="plan-card-body">
                <div class="plan-features-list">
                    <?php if($plan->max_listings): ?>
                        <div class="plan-feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Up to <?php echo e($plan->max_listings); ?> active listings</span>
                        </div>
                    <?php endif; ?>
                    <?php if($plan->features): ?>
                        <?php $__currentLoopData = $plan->features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="plan-feature-item">
                                <i class="fas fa-check-circle"></i>
                                <span><?php echo e($feature); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <div class="plan-feature-item">
                            <i class="fas fa-check-circle"></i><span>Multiple Business Profiles</span>
                        </div>
                        <div class="plan-feature-item">
                            <i class="fas fa-check-circle"></i><span>Unlimited Listings</span>
                        </div>
                        <div class="plan-feature-item">
                            <i class="fas fa-check-circle"></i><span>Featured Placement</span>
                        </div>
                        <div class="plan-feature-item">
                            <i class="fas fa-check-circle"></i><span>AI Visibility Boost</span>
                        </div>
                        <div class="plan-feature-item">
                            <i class="fas fa-check-circle"></i><span>Priority Support</span>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if($isCurrent): ?>
                    <div class="btn-current-plan">
                        <i class="fas fa-check" style="margin-right:4px;"></i> Current Plan
                    </div>
                <?php else: ?>
                    <a href="<?php echo e(route('subscription.checkout', $plan->id)); ?>" class="btn-upgrade-plan">
                        <i class="fas fa-crown" style="margin-right:6px;"></i>
                        <?php echo e($plan->price == 0 ? 'Activate Free Plan' : 'Upgrade Now'); ?>

                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php else: ?>
    <div style="background:#fff; border:1px solid var(--gray-200); border-radius:var(--radius-lg); padding:40px; text-align:center; box-shadow:var(--shadow-sm);">
        <i class="fas fa-crown" style="font-size:2rem; color:var(--gray-300); display:block; margin-bottom:12px;"></i>
        <p style="color:var(--gray);">No plans available at the moment. Check back soon.</p>
    </div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/dashboard/membership.blade.php ENDPATH**/ ?>