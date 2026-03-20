<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value"><?php echo e(auth()->user()->businessProfiles()->count()); ?></div>
            <div class="stat-label">Business Profiles</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?php echo e(auth()->user()->listings()->count()); ?></div>
            <div class="stat-label">Active Listings</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?php echo e(auth()->user()->ads()->count()); ?></div>
            <div class="stat-label">Running Ads</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?php echo e(auth()->user()->notifications()->unread()->count()); ?></div>
            <div class="stat-label">Unread Notifications</div>
        </div>
    </div>
    
    <!-- Welcome Card -->
    <div class="card">
        <div class="card-header">Welcome back, <?php echo e(auth()->user()->name); ?>! <i class="fas fa-hand-wave" style="color: var(--color-warning);"></i></div>
        <p style="color: var(--color-gray); margin-bottom: 1.5rem;">
            You are currently on the <strong><?php echo e(ucfirst(auth()->user()->membership_type)); ?></strong> plan.
            <?php if(auth()->user()->isFreeMember()): ?>
                Upgrade to a paid plan to unlock unlimited listings and premium features!
            <?php endif; ?>
        </p>
        
        <?php if(auth()->user()->isFreeMember()): ?>
        <a href="/dashboard/membership" class="btn btn-gradient">
            <i class="fas fa-star"></i> Upgrade to Premium
        </a>
        <?php endif; ?>
    </div>
    
    <!-- Quick Actions -->
    <div class="card">
        <div class="card-header">Quick Actions</div>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="/dashboard/business-profiles/create" class="btn btn-primary">
                + Create Business Profile
            </a>
            <a href="/dashboard/listings/create" class="btn btn-primary">
                + Add New Listing
            </a>
            <a href="/dashboard/ads/create" class="btn btn-primary">
                + Post an Ad
            </a>
        </div>
    </div>
    
    <!-- Recent Listings -->
    <div class="card">
        <div class="card-header">Recent Listings</div>
        <?php if(auth()->user()->listings()->count() > 0): ?>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--color-light-gray);">
                        <th style="text-align: left; padding: 1rem;">Title</th>
                        <th style="text-align: left; padding: 1rem;">Status</th>
                        <th style="text-align: left; padding: 1rem;">Views</th>
                        <th style="text-align: left; padding: 1rem;">Expires</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = auth()->user()->listings()->latest()->limit(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr style="border-bottom: 1px solid var(--color-light-gray);">
                        <td style="padding: 1rem;"><?php echo e($listing->title); ?></td>
                        <td style="padding: 1rem;">
                            <span style="padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.875rem; background: var(--color-light-gray);">
                                <?php echo e(ucfirst($listing->status)); ?>

                            </span>
                        </td>
                        <td style="padding: 1rem;"><?php echo e($listing->views_count); ?></td>
                        <td style="padding: 1rem;">
                            <?php echo e($listing->expires_at ? $listing->expires_at->diffForHumans() : 'Never'); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color: var(--color-gray); text-align: center; padding: 2rem;">
                No listings yet. <a href="/dashboard/listings/create" style="color: var(--color-primary);">Create your first listing</a>
            </p>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/dashboard.blade.php ENDPATH**/ ?>