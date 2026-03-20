<?php $__env->startSection('title', 'Notifications'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $notifications = auth()->user()->notifications()->latest()->get();
    $unreadCount   = $notifications->whereNull('read_at')->count();
?>

<style>
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
    }

    .page-header h1 { font-size: 1.4rem; font-weight: 700; color: var(--dark); }
    .page-header p  { font-size: .875rem; color: var(--gray); margin-top: 2px; }

    .notif-card {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .notif-card-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--gray-100);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .notif-card-header h2 { font-size: .9rem; font-weight: 600; color: var(--dark); }

    .unread-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        background: var(--primary-50);
        color: var(--primary);
        border-radius: 99px;
        font-size: .75rem;
        font-weight: 700;
    }

    /* Notification items */
    .notif-list { }

    .notif-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 16px 20px;
        border-bottom: 1px solid var(--gray-100);
        transition: background var(--transition);
        position: relative;
    }

    .notif-item:last-child { border-bottom: none; }
    .notif-item:hover { background: var(--gray-100); }

    .notif-item.unread {
        background: var(--primary-50);
    }

    .notif-item.unread::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 3px;
        background: var(--primary);
        border-radius: 0 2px 2px 0;
    }

    .notif-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .9rem;
        flex-shrink: 0;
    }

    .notif-icon-info    { background: var(--primary-50); color: var(--primary); }
    .notif-icon-success { background: #ecfdf5; color: var(--success); }
    .notif-icon-warning { background: #fffbeb; color: var(--warning); }
    .notif-icon-danger  { background: #fef2f2; color: var(--danger); }
    .notif-icon-system  { background: var(--gray-100); color: var(--gray); }

    .notif-body { flex: 1; min-width: 0; }

    .notif-title {
        font-size: .875rem;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 3px;
        line-height: 1.3;
    }

    .notif-message {
        font-size: .82rem;
        color: var(--dark-600);
        line-height: 1.5;
        margin-bottom: 4px;
    }

    .notif-time {
        font-size: .75rem;
        color: var(--gray-400);
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* Empty state */
    .empty-state {
        padding: 56px 32px;
        text-align: center;
    }

    .empty-icon {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: var(--gray-100);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        color: var(--gray-400);
        margin: 0 auto 16px;
    }

    .empty-state h2 { font-size: 1.1rem; font-weight: 700; color: var(--dark); margin-bottom: 6px; }
    .empty-state p  { font-size: .875rem; color: var(--gray); }
</style>

<div class="page-header">
    <div>
        <h1>Notifications</h1>
        <p>Stay updated on your account activity.</p>
    </div>
    <?php if($unreadCount > 0): ?>
        <div class="unread-badge"><i class="fas fa-bell"></i> <?php echo e($unreadCount); ?> unread</div>
    <?php endif; ?>
</div>

<div class="notif-card">
    <div class="notif-card-header">
        <h2>All Notifications</h2>
        <span style="font-size:.8rem; color:var(--gray);"><?php echo e($notifications->count()); ?> total</span>
    </div>

    <?php if($notifications->isEmpty()): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-bell-slash"></i></div>
            <h2>No Notifications</h2>
            <p>You're all caught up! We'll notify you about important account activity here.</p>
        </div>
    <?php else: ?>
        <div class="notif-list">
            <?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $type    = $notification->type ?? 'info';
                $isRead  = $notification->read_at !== null;

                $iconClass = match($type) {
                    'success'  => 'notif-icon-success',
                    'warning'  => 'notif-icon-warning',
                    'danger', 'error' => 'notif-icon-danger',
                    'system'   => 'notif-icon-system',
                    default    => 'notif-icon-info',
                };

                $faIcon = match($type) {
                    'success'  => 'fa-circle-check',
                    'warning'  => 'fa-triangle-exclamation',
                    'danger', 'error' => 'fa-circle-exclamation',
                    'system'   => 'fa-gear',
                    'approval' => 'fa-shield-check',
                    'payment'  => 'fa-receipt',
                    'listing'  => 'fa-list-ul',
                    'business' => 'fa-building',
                    default    => 'fa-bell',
                };
            ?>
            <div class="notif-item <?php echo e(!$isRead ? 'unread' : ''); ?>">
                <div class="notif-icon <?php echo e($iconClass); ?>">
                    <i class="fas <?php echo e($faIcon); ?>"></i>
                </div>
                <div class="notif-body">
                    <div class="notif-title"><?php echo e($notification->title ?? 'Notification'); ?></div>
                    <?php if($notification->message): ?>
                        <div class="notif-message"><?php echo e($notification->message); ?></div>
                    <?php endif; ?>
                    <div class="notif-time">
                        <i class="fas fa-clock" style="font-size:.65rem;"></i>
                        <?php echo e($notification->created_at->diffForHumans()); ?>

                        <?php if(!$isRead): ?>
                            &nbsp;&middot;&nbsp;
                            <span style="color:var(--primary); font-weight:600;">New</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/dashboard/notifications.blade.php ENDPATH**/ ?>