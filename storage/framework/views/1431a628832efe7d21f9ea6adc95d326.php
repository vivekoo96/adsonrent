<?php $__env->startSection('title', 'My Listings'); ?>

<?php $__env->startSection('content'); ?>
    <?php $__env->startPush('styles'); ?>
    <style>
        .listings-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .listings-table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: var(--color-light-gray);
        }
        
        th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--color-dark);
        }
        
        td {
            padding: 1rem;
            border-top: 1px solid var(--color-light-gray);
        }
        
        tbody tr:hover {
            background: #f9fafb;
        }
        
        .listing-title {
            font-weight: 600;
            color: var(--color-dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .listing-thumbnail {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
        }
        
        .listing-status {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .status-active {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        
        .status-expired {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .listing-actions {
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
        
        .membership-notice {
            background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
            color: white;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .expiry-badge {
            font-size: 0.75rem;
            color: var(--color-gray);
        }
    </style>
    <?php $__env->stopPush(); ?>
    
    <div class="listings-header">
        <div>
            <h2 style="font-size: 1.5rem; font-weight: 600; margin-bottom: 0.5rem;">My Listings</h2>
            <p style="color: var(--color-gray);">Manage your product and service listings</p>
        </div>
        <?php if($canCreateMore): ?>
            <a href="<?php echo e(route('listings.create')); ?>" class="btn btn-gradient">
                <i class="fas fa-plus"></i> Create New Listing
            </a>
        <?php endif; ?>
    </div>
    
    <?php if(session('success')): ?>
    <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
        <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>
    
    <?php if(session('error')): ?>
    <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
        <i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?>

    </div>
    <?php endif; ?>
    
    <?php if(auth()->user()->isFreeMember() && !$canCreateMore): ?>
    <div class="membership-notice">
        <div>
            <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 0.5rem;">
                <i class="fas fa-star"></i> Upgrade to Create More Listings
            </h3>
            <p style="opacity: 0.9;">Free members can only have 1 active listing. Upgrade to Premium for unlimited listings!</p>
        </div>
        <a href="#" class="btn" style="background: white; color: var(--color-primary);">
            Upgrade Now
        </a>
    </div>
    <?php endif; ?>
    
    <?php if($listings->count() > 0): ?>
    <div class="listings-table">
        <table>
            <thead>
                <tr>
                    <th>Listing</th>
                    <th>Business Profile</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Expires</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>
                        <div class="listing-title">
                            <?php
                                $images = json_decode($listing->images, true) ?? [];
                                $firstImage = $images[0] ?? null;
                            ?>
                            <?php if($firstImage): ?>
                                <img src="<?php echo e(asset('storage/' . $firstImage)); ?>" alt="<?php echo e($listing->title); ?>" class="listing-thumbnail">
                            <?php else: ?>
                                <div class="listing-thumbnail" style="background: var(--color-light-gray); display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-image" style="color: var(--color-gray);"></i>
                                </div>
                            <?php endif; ?>
                            <div>
                                <div><?php echo e($listing->title); ?></div>
                                <small style="color: var(--color-gray);"><?php echo e(Str::limit($listing->description, 50)); ?></small>
                            </div>
                        </div>
                    </td>
                    <td><?php echo e($listing->businessProfile->business_name); ?></td>
                    <td>
                        <?php if($listing->price): ?>
                            $<?php echo e(number_format($listing->price, 2)); ?>

                        <?php else: ?>
                            <span style="color: var(--color-gray);">Not specified</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="listing-status status-<?php echo e($listing->status); ?>">
                            <?php if($listing->status === 'active'): ?>
                                <i class="fas fa-check-circle"></i> Active
                            <?php elseif($listing->status === 'pending'): ?>
                                <i class="fas fa-clock"></i> Pending
                            <?php else: ?>
                                <i class="fas fa-times-circle"></i> Expired
                            <?php endif; ?>
                        </span>
                    </td>
                    <td>
                        <?php if($listing->expires_at): ?>
                            <span class="expiry-badge">
                                <?php echo e($listing->expires_at->diffForHumans()); ?>

                            </span>
                        <?php else: ?>
                            <span style="color: var(--color-gray);">Never</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="listing-actions">
                            <a href="<?php echo e(route('listings.edit', $listing)); ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="<?php echo e(route('listings.destroy', $listing)); ?>" method="POST" style="display: inline;" 
                                  onsubmit="return confirm('Are you sure you want to delete this listing?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <i class="fas fa-list"></i>
        <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem;">No Listings Yet</h3>
        <p style="color: var(--color-gray); margin-bottom: 1.5rem;">Create your first listing to showcase your products or services.</p>
        <?php if($canCreateMore): ?>
            <a href="<?php echo e(route('listings.create')); ?>" class="btn btn-gradient">
                <i class="fas fa-plus"></i> Create Your First Listing
            </a>
        <?php else: ?>
            <a href="#" class="btn btn-gradient">
                <i class="fas fa-star"></i> Upgrade to Create Listings
            </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/listings/index.blade.php ENDPATH**/ ?>