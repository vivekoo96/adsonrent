<?php $__env->startSection('title', 'My Membership'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">Current Membership Plan</div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
        <div style="border: 2px solid var(--color-light-gray); border-radius: 0.75rem; padding: 2rem;">
            <div style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1rem; color: var(--color-dark);">
                <?php echo e(ucfirst(auth()->user()->membership_type)); ?>

            </div>
            
            <div style="margin-bottom: 1rem;">
                <div style="font-size: 0.875rem; color: var(--color-gray); margin-bottom: 0.25rem;">Status</div>
                <div>
                    <?php if(auth()->user()->account_status === 'active'): ?>
                        <span class="badge badge-success">Active</span>
                    <?php else: ?>
                        <span class="badge badge-warning">Inactive</span>
                    <?php endif; ?>
                </div>
            </div>
            
            <div style="margin-bottom: 1rem;">
                <div style="font-size: 0.875rem; color: var(--color-gray); margin-bottom: 0.25rem;">Active Listings</div>
                <div style="font-size: 1.25rem; font-weight: 600;"><?php echo e(auth()->user()->listings()->where('status', 'active')->count()); ?></div>
            </div>
            
            <div style="margin-bottom: 1rem;">
                <div style="font-size: 0.875rem; color: var(--color-gray); margin-bottom: 0.25rem;">Active Ads</div>
                <div style="font-size: 1.25rem; font-weight: 600;"><?php echo e(auth()->user()->ads()->where('status', 'active')->count()); ?></div>
            </div>
            
            <?php if(auth()->user()->membership_type !== 'free'): ?>
            <div style="margin-bottom: 1rem;">
                <div style="font-size: 0.875rem; color: var(--color-gray); margin-bottom: 0.25rem;">Expires On</div>
                <div style="font-size: 1rem;"><?php echo e(auth()->user()->membership_expires_at?->format('M d, Y') ?? 'N/A'); ?></div>
            </div>
            <?php endif; ?>
        </div>
        
        <div style="border: 2px solid var(--color-light-gray); border-radius: 0.75rem; padding: 2rem;">
            <div style="font-size: 1.1rem; font-weight: 600; margin-bottom: 1rem; color: var(--color-dark);">
                <i class="fas fa-check-circle" style="color: var(--color-success); margin-right: 0.5rem;"></i>
                Your Benefits
            </div>
            
            <ul style="list-style: none; padding: 0; margin: 0;">
                <li style="padding: 0.5rem 0; display: flex; align-items: center; gap: 0.75rem;">
                    <i class="fas fa-check" style="color: var(--color-success);"></i>
                    <?php if(auth()->user()->isPaidMember()): ?>
                        Unlimited listings
                    <?php else: ?>
                        1 active listing
                    <?php endif; ?>
                </li>
                <li style="padding: 0.5rem 0; display: flex; align-items: center; gap: 0.75rem;">
                    <i class="fas fa-check" style="color: var(--color-success);"></i>
                    Featured profile badge
                </li>
                <li style="padding: 0.5rem 0; display: flex; align-items: center; gap: 0.75rem;">
                    <i class="fas fa-check" style="color: var(--color-success);"></i>
                    Priority support
                </li>
                <li style="padding: 0.5rem 0; display: flex; align-items: center; gap: 0.75rem;">
                    <i class="fas fa-check" style="color: var(--color-success);"></i>
                    Analytics dashboard
                </li>
            </ul>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Available Plans</div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
        <?php
            $plans = \App\Models\MembershipPlan::where('is_active', true)->get();
        ?>
        
        <?php $__empty_1 = true; $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div style="border: 2px solid <?php echo e(auth()->user()->membership_type === $plan->slug ? 'var(--color-primary)' : '#e5e7eb'); ?>; border-radius: 0.75rem; padding: 1.5rem;">
            <div style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem;"><?php echo e($plan->name); ?></div>
            <div style="font-size: 0.875rem; color: var(--color-gray); margin-bottom: 1rem;"><?php echo e($plan->description); ?></div>
            
            <div style="font-size: 2rem; font-weight: 700; margin-bottom: 1rem; color: var(--color-primary);">
                $<?php echo e(number_format($plan->price, 2)); ?>

                <?php if($plan->price > 0): ?>
                <span style="font-size: 0.875rem; color: var(--color-gray);">/month</span>
                <?php endif; ?>
            </div>
            
            <?php if(auth()->user()->membership_type === $plan->slug): ?>
                <button class="btn btn-primary" style="width: 100%; opacity: 0.6;" disabled>
                    Current Plan
                </button>
            <?php else: ?>
                <a href="<?php echo e(route('subscription.checkout', $plan->id)); ?>" class="btn btn-primary" style="width: 100%; display: block; text-align: center;">
                    <?php echo e(auth()->user()->membership_type === 'free' ? 'Upgrade' : 'Switch'); ?> to <?php echo e($plan->name); ?>

                </a>
            <?php endif; ?>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p style="color: var(--color-gray);">No membership plans available.</p>
        <?php endif; ?>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/dashboard/membership.blade.php ENDPATH**/ ?>