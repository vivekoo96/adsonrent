<?php $__env->startSection('title', 'My Business Profiles'); ?>

<?php $__env->startSection('content'); ?>
    <?php $__env->startPush('styles'); ?>
    <style>
        .profiles-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .profiles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
        }
        
        .profile-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .profile-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .profile-cover {
            height: 120px;
            background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
            position: relative;
        }
        
        .profile-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .profile-logo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 4px solid white;
            position: absolute;
            bottom: -40px;
            left: 1.5rem;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .profile-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .profile-logo i {
            font-size: 2rem;
            color: var(--color-primary);
        }
        
        .profile-body {
            padding: 3rem 1.5rem 1.5rem;
        }
        
        .profile-name {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .profile-description {
            color: var(--color-gray);
            font-size: 0.875rem;
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .profile-categories {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .category-tag {
            padding: 0.25rem 0.75rem;
            background: var(--color-light-gray);
            border-radius: 12px;
            font-size: 0.75rem;
            color: var(--color-dark);
        }
        
        .profile-status {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1rem;
            width: fit-content;
        }
        
        .status-pending {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            color: #92400e;
            border-left: 4px solid #f59e0b;
        }
        
        .status-active {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
            border-left: 4px solid #10b981;
        }
        
        .status-approved {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
            border-left: 4px solid #10b981;
        }
        
        .status-rejected {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }
        
        .status-suspended {
            background: linear-gradient(135deg, #fecaca, #fca5a5);
            color: #7f1d1d;
            border-left: 4px solid #dc2626;
        }
        
        .status-draft {
            background: linear-gradient(135deg, #e5e7eb, #d1d5db);
            color: #374151;
            border-left: 4px solid #9ca3af;
        }
        
        .profile-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }
        
        .btn-danger {
            background: var(--color-danger);
            color: white;
        }
        
        .btn-danger:hover {
            background: #dc2626;
        }
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 12px;
        }
        
        .empty-state i {
            font-size: 4rem;
            color: var(--color-gray);
            margin-bottom: 1rem;
        }
    </style>
    <?php $__env->stopPush(); ?>
    
    <div class="profiles-header">
        <div>
            <h2 style="font-size: 1.5rem; font-weight: 600; margin-bottom: 0.5rem;">My Business Profiles</h2>
            <p style="color: var(--color-gray);">Manage your business profiles and listings</p>
        </div>
        <a href="<?php echo e(route('business-profiles.create')); ?>" class="btn btn-gradient">
            <i class="fas fa-plus"></i> Create New Profile
        </a>
    </div>
    
    <?php if(session('success')): ?>
    <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
        <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>
    
    <?php if($profiles->count() > 0): ?>
    <div class="profiles-grid">
        <?php $__currentLoopData = $profiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $profile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="profile-card">
            <div class="profile-cover">
                <?php if($profile->cover_image): ?>
                    <img src="<?php echo e(asset('storage/' . $profile->cover_image)); ?>" alt="Cover">
                <?php endif; ?>
                <div class="profile-logo">
                    <?php if($profile->logo): ?>
                        <img src="<?php echo e(asset('storage/' . $profile->logo)); ?>" alt="<?php echo e($profile->business_name); ?>">
                    <?php else: ?>
                        <i class="fas fa-building"></i>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="profile-body">
                <h3 class="profile-name"><?php echo e($profile->business_name); ?></h3>
                <p class="profile-description"><?php echo e($profile->description); ?></p>
                
                <div class="profile-categories">
                    <?php $__currentLoopData = $profile->categories->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="category-tag"><?php echo e($category->name); ?></span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($profile->categories->count() > 3): ?>
                        <span class="category-tag">+<?php echo e($profile->categories->count() - 3); ?> more</span>
                    <?php endif; ?>
                </div>
                
                <span class="profile-status status-<?php echo e($profile->status); ?>">
                    <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: currentColor;"></span>
                    <?php if($profile->status === 'pending'): ?>
                        Pending Approval
                    <?php elseif($profile->status === 'active'): ?>
                        Active
                    <?php elseif($profile->status === 'suspended'): ?>
                        Suspended
                    <?php elseif($profile->status === 'draft'): ?>
                        Draft
                    <?php else: ?>
                        <?php echo e(ucfirst($profile->status)); ?>

                    <?php endif; ?>
                </span>
                
                <div class="profile-actions">
                    <a href="<?php echo e(route('business-profiles.edit', $profile)); ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="<?php echo e(route('business-profiles.destroy', $profile)); ?>" method="POST" style="display: inline;" 
                          onsubmit="return confirm('Are you sure you want to delete this profile?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <i class="fas fa-building"></i>
        <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem;">No Business Profiles Yet</h3>
        <p style="color: var(--color-gray); margin-bottom: 1.5rem;">Create your first business profile to start listing your products or services.</p>
        <a href="<?php echo e(route('business-profiles.create')); ?>" class="btn btn-gradient">
            <i class="fas fa-plus"></i> Create Your First Profile
        </a>
    </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/business-profiles/index.blade.php ENDPATH**/ ?>