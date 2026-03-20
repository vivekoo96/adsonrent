<?php $__env->startSection('title', 'My Profile'); ?>

<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
<div style="background: #d1fae5; color: #065f46; border-left: 4px solid #10b981; padding: 1rem; margin-bottom: 1.5rem; border-radius: 4px;">
    <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

</div>
<?php endif; ?>

<?php if($errors->any()): ?>
<div style="background: #fee2e2; color: #7f1d1d; border-left: 4px solid #ef4444; padding: 1rem; margin-bottom: 1.5rem; border-radius: 4px;">
    <ul style="margin: 0; padding-left: 1.5rem;">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li><?php echo e($error); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">Profile Information</div>
    
    <form action="<?php echo e(route('profile.update')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PATCH'); ?>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Full Name</label>
            <input type="text" name="name" value="<?php echo e(auth()->user()->name); ?>" class="form-input" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 0.375rem;">
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Email Address</label>
            <input type="email" value="<?php echo e(auth()->user()->email); ?>" class="form-input" disabled style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 0.375rem; background: #f3f4f6;">
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Phone Number</label>
            <input type="tel" name="phone" value="<?php echo e(auth()->user()->phone ?? ''); ?>" class="form-input" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 0.375rem;">
        </div>
        
        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
</div>

<div class="card">
    <div class="card-header">Membership Status</div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
        <div>
            <div style="font-size: 0.875rem; color: var(--color-gray); margin-bottom: 0.5rem;">Current Plan</div>
            <div style="font-size: 1.25rem; font-weight: 700; color: var(--color-primary);">
                <?php echo e(ucfirst(auth()->user()->membership_type)); ?>

            </div>
        </div>
        <div>
            <div style="font-size: 0.875rem; color: var(--color-gray); margin-bottom: 0.5rem;">Membership Status</div>
            <div>
                <?php if(auth()->user()->membership_status === 'active'): ?>
                    <span class="badge badge-success">Active</span>
                <?php else: ?>
                    <span class="badge badge-warning">Inactive</span>
                <?php endif; ?>
            </div>
        </div>
        <div>
            <div style="font-size: 0.875rem; color: var(--color-gray); margin-bottom: 0.5rem;">Listings Limit</div>
            <div style="font-size: 1.25rem; font-weight: 700;">
                <?php echo e(auth()->user()->listings()->count()); ?>/<?php echo e(auth()->user()->listing_limit ?? 'Unlimited'); ?>

            </div>
        </div>
    </div>
    
    <?php if(auth()->user()->membership_type === 'free'): ?>
    <div style="margin-top: 1.5rem;">
        <a href="<?php echo e(route('subscription.plans')); ?>" class="btn btn-gradient">
            <i class="fas fa-star"></i> Upgrade Membership
        </a>
    </div>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">Security</div>
    
    <form action="<?php echo e(route('password.update')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Current Password</label>
            <input type="password" name="current_password" class="form-input" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 0.375rem;">
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">New Password</label>
            <input type="password" name="password" class="form-input" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 0.375rem;">
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Confirm New Password</label>
            <input type="password" name="password_confirmation" class="form-input" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 0.375rem;">
        </div>
        
        <button type="submit" class="btn btn-primary">Update Password</button>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/dashboard/profile.blade.php ENDPATH**/ ?>