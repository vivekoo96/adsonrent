<?php $__env->startSection('title', 'My Business Profiles'); ?>

<?php $__env->startSection('content'); ?>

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
    .page-header p { font-size: .875rem; color: var(--gray); margin-top: 2px; }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: var(--gradient);
        color: #fff;
        border: none;
        border-radius: var(--radius-md);
        font-size: .875rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: opacity var(--transition), transform var(--transition);
        white-space: nowrap;
    }

    .btn-primary:hover { opacity: .9; transform: translateY(-1px); }

    /* Warning banner */
    .warn-banner {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 18px;
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: var(--radius-md);
        font-size: .875rem;
        color: #92400e;
        margin-bottom: 20px;
    }

    .warn-banner i { flex-shrink: 0; margin-top: 1px; }

    /* Profiles grid */
    .profiles-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 20px;
    }

    .profile-card {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        transition: box-shadow var(--transition), transform var(--transition);
    }

    .profile-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    /* Cover */
    .profile-cover {
        height: 80px;
        background: var(--gradient);
        position: relative;
    }

    .profile-cover img { width: 100%; height: 100%; object-fit: cover; }

    /* Logo */
    .profile-logo {
        width: 60px;
        height: 60px;
        border-radius: var(--radius-md);
        border: 3px solid #fff;
        background: #fff;
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        position: absolute;
        bottom: -22px;
        left: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--primary);
    }

    .profile-logo img { width: 100%; height: 100%; object-fit: cover; }

    .profile-body {
        padding: 32px 20px 20px;
    }

    .profile-name {
        font-size: 1rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 4px;
    }

    .profile-type {
        font-size: .8rem;
        color: var(--gray);
        text-transform: capitalize;
        margin-bottom: 12px;
    }

    /* Scores row */
    .profile-scores {
        display: flex;
        gap: 16px;
        margin-bottom: 14px;
    }

    .score-item {
        flex: 1;
        background: var(--gray-100);
        border-radius: var(--radius-md);
        padding: 10px 12px;
    }

    .score-label { font-size: .7rem; color: var(--gray); font-weight: 600; text-transform: uppercase; letter-spacing: .04em; margin-bottom: 4px; }

    .score-bar-wrap {
        height: 6px;
        background: var(--gray-200);
        border-radius: 99px;
        overflow: hidden;
        margin-bottom: 4px;
    }

    .score-bar-fill {
        height: 100%;
        border-radius: 99px;
        transition: width .5s ease;
    }

    .score-bar-fill.fill-completeness { background: var(--primary); }
    .score-bar-fill.fill-ai           { background: var(--secondary); }

    .score-pct { font-size: .75rem; font-weight: 700; color: var(--dark); }

    /* Meta row */
    .profile-meta {
        display: flex;
        align-items: center;
        gap: 14px;
        font-size: .8rem;
        color: var(--gray);
        margin-bottom: 16px;
        flex-wrap: wrap;
    }

    .profile-meta span { display: flex; align-items: center; gap: 4px; }

    /* Status badges */
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 99px;
        font-size: .75rem;
        font-weight: 600;
    }

    .badge-active     { background: #ecfdf5; color: #065f46; }
    .badge-pending    { background: #fffbeb; color: #92400e; }
    .badge-draft      { background: var(--gray-100); color: var(--gray); }
    .badge-suspended  { background: #fef2f2; color: #991b1b; }
    .badge-rejected   { background: #fef2f2; color: #991b1b; }

    /* Actions */
    .profile-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        border-top: 1px solid var(--gray-100);
        padding-top: 14px;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: var(--radius-md);
        font-size: .8rem;
        font-weight: 600;
        border: 1.5px solid var(--gray-200);
        background: #fff;
        color: var(--dark-600);
        cursor: pointer;
        text-decoration: none;
        transition: background var(--transition), border-color var(--transition), color var(--transition);
    }

    .btn-action:hover { background: var(--gray-100); border-color: var(--gray-300); }

    .btn-action-edit:hover  { background: var(--primary-50); border-color: var(--primary); color: var(--primary); }
    .btn-action-view:hover  { background: #ecfdf5; border-color: var(--success); color: var(--success); }
    .btn-action-del:hover   { background: #fef2f2; border-color: var(--danger); color: var(--danger); }

    /* Empty state */
    .empty-state {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        padding: 56px 32px;
        text-align: center;
        box-shadow: var(--shadow-sm);
    }

    .empty-icon {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: var(--primary-50);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        color: var(--primary);
        margin: 0 auto 20px;
    }

    .empty-state h2 { font-size: 1.2rem; font-weight: 700; color: var(--dark); margin-bottom: 8px; }
    .empty-state p  { font-size: .875rem; color: var(--gray); margin-bottom: 24px; max-width: 400px; margin-left: auto; margin-right: auto; }

    @media (max-width: 640px) {
        .profiles-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="page-header">
    <div>
        <h1>My Business Profiles</h1>
        <p>Manage and monitor all your business listings.</p>
    </div>
    <a href="<?php echo e(route('business-profiles.create')); ?>" class="btn-primary">
        <i class="fas fa-plus"></i> Add Business Profile
    </a>
</div>

<?php
    $hasActive = $profiles->where('status', 'active')->count() > 0;
?>

<?php if(!$hasActive && $profiles->count() > 0): ?>
    <div class="warn-banner">
        <i class="fas fa-triangle-exclamation"></i>
        <div>
            <strong>No active business profile.</strong>
            You need at least one active (approved) business profile to create listings. Profiles are reviewed within 24–48 hours.
        </div>
    </div>
<?php endif; ?>

<?php if($profiles->isEmpty()): ?>
    <div class="empty-state">
        <div class="empty-icon"><i class="fas fa-building"></i></div>
        <h2>No Business Profiles Yet</h2>
        <p>Create your first business profile to start listing your products and services on Adsonrent.</p>
        <a href="<?php echo e(route('business-profiles.create')); ?>" class="btn-primary">
            <i class="fas fa-plus"></i> Create Business Profile
        </a>
    </div>
<?php else: ?>
    <div class="profiles-grid">
        <?php $__currentLoopData = $profiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $profile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="profile-card">
            
            <div class="profile-cover" style="position:relative;">
                <?php if($profile->cover_image): ?>
                    <img src="<?php echo e(Storage::url($profile->cover_image)); ?>" alt="">
                <?php endif; ?>
                
                <div class="profile-logo">
                    <?php if($profile->logo): ?>
                        <img src="<?php echo e(Storage::url($profile->logo)); ?>" alt="<?php echo e($profile->business_name); ?>">
                    <?php else: ?>
                        <?php echo e(strtoupper(substr($profile->business_name, 0, 1))); ?>

                    <?php endif; ?>
                </div>
            </div>

            <div class="profile-body">
                <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:8px; margin-bottom:4px;">
                    <div class="profile-name"><?php echo e($profile->business_name); ?></div>
                    <?php
                        $st = $profile->status;
                        $bc = match($st) {
                            'active'    => 'badge-active',
                            'pending'   => 'badge-pending',
                            'suspended' => 'badge-suspended',
                            'rejected'  => 'badge-rejected',
                            default     => 'badge-draft',
                        };
                    ?>
                    <span class="badge <?php echo e($bc); ?>"><?php echo e(ucfirst($st)); ?></span>
                </div>
                <div class="profile-type"><?php echo e(str_replace('_', ' ', $profile->business_type ?? 'Business')); ?></div>

                
                <div class="profile-scores">
                    <div class="score-item">
                        <div class="score-label">Completeness</div>
                        <div class="score-bar-wrap">
                            <div class="score-bar-fill fill-completeness" style="width:<?php echo e($profile->completeness_score ?? 0); ?>%;"></div>
                        </div>
                        <div class="score-pct"><?php echo e($profile->completeness_score ?? 0); ?>%</div>
                    </div>
                    <div class="score-item">
                        <div class="score-label">AI Visibility</div>
                        <div class="score-bar-wrap">
                            <div class="score-bar-fill fill-ai" style="width:<?php echo e($profile->ai_visibility_score ?? 0); ?>%;"></div>
                        </div>
                        <div class="score-pct"><?php echo e($profile->ai_visibility_score ?? 0); ?>%</div>
                    </div>
                </div>

                
                <div class="profile-meta">
                    <span><i class="fas fa-list-ul"></i> <?php echo e($profile->listings()->count()); ?> Listings</span>
                    <?php if($profile->city): ?>
                        <span><i class="fas fa-location-dot"></i> <?php echo e($profile->city); ?><?php echo e($profile->state ? ', '.$profile->state : ''); ?></span>
                    <?php endif; ?>
                    <?php if($profile->is_verified): ?>
                        <span style="color:var(--primary);"><i class="fas fa-circle-check"></i> Verified</span>
                    <?php endif; ?>
                </div>

                
                <div class="profile-actions">
                    <a href="<?php echo e(route('business-profiles.edit', $profile)); ?>" class="btn-action btn-action-edit">
                        <i class="fas fa-pen"></i> Edit
                    </a>
                    <?php if($profile->status === 'active'): ?>
                        <a href="<?php echo e(route('public.business.show', $profile->slug)); ?>" target="_blank" class="btn-action btn-action-view">
                            <i class="fas fa-eye"></i> View
                        </a>
                    <?php endif; ?>
                    <form method="POST" action="<?php echo e(route('business-profiles.destroy', $profile)); ?>"
                          onsubmit="return confirm('Are you sure you want to delete <?php echo e(addslashes($profile->business_name)); ?>? This cannot be undone.');"
                          style="display:contents;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn-action btn-action-del">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/business-profiles/index.blade.php ENDPATH**/ ?>