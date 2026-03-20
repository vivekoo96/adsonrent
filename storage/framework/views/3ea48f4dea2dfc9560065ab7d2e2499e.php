<?php $__env->startSection('title', 'Notifications'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <span>Your Notifications</span>
        <?php if(auth()->user()->notifications()->unread()->count() > 0): ?>
        <a href="#" style="float: right; font-size: 0.875rem; color: var(--color-primary);">
            Mark all as read
        </a>
        <?php endif; ?>
    </div>
    
    <?php if(auth()->user()->notifications()->count() > 0): ?>
    <div>
        <?php $__currentLoopData = auth()->user()->notifications()->latest()->paginate(20); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div style="padding: 1.5rem; border-bottom: 1px solid #f0f0f0; <?php echo e($notification->read_at ? '' : 'background: #f9fafb;'); ?>">
            <div style="display: flex; justify-content: space-between; align-items: start; gap: 1rem;">
                <div style="flex: 1;">
                    <div style="font-weight: 500; margin-bottom: 0.25rem;">
                        <?php echo e($notification->title ?? 'Notification'); ?>

                        <?php if(!$notification->read_at): ?>
                        <span style="background: var(--color-primary); color: white; padding: 0.125rem 0.5rem; border-radius: 9999px; font-size: 0.75rem; margin-left: 0.5rem;">New</span>
                        <?php endif; ?>
                    </div>
                    <p style="color: var(--color-gray); margin: 0.5rem 0;">
                        <?php echo e($notification->message ?? 'You have a new notification.'); ?>

                    </p>
                    <div style="font-size: 0.75rem; color: #9ca3af;">
                        <?php echo e($notification->created_at->diffForHumans()); ?>

                    </div>
                </div>
                <div>
                    <?php if($notification->action_url): ?>
                    <a href="<?php echo e($notification->action_url); ?>" class="btn btn-primary" style="font-size: 0.875rem;">View</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php else: ?>
    <div style="text-align: center; padding: 3rem; color: var(--color-gray);">
        <i class="fas fa-bell-slash" style="font-size: 2rem; margin-bottom: 1rem; display: block; opacity: 0.5;"></i>
        <p>No notifications yet. You're all caught up!</p>
    </div>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">Notification Settings</div>
    
    <form>
        <div style="margin-bottom: 1.5rem;">
            <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer;">
                <input type="checkbox" checked>
                <span>Email me about new listing approvals</span>
            </label>
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer;">
                <input type="checkbox" checked>
                <span>Email me about ad performance</span>
            </label>
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer;">
                <input type="checkbox" checked>
                <span>Email me about membership renewal reminders</span>
            </label>
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer;">
                <input type="checkbox" checked>
                <span>Email me about new messages</span>
            </label>
        </div>
        
        <button type="submit" class="btn btn-primary">Save Preferences</button>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/dashboard/notifications.blade.php ENDPATH**/ ?>