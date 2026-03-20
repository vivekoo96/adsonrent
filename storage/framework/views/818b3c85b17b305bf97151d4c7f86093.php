<?php $__env->startSection('title', 'Listings'); ?>

<?php $__env->startSection('content'); ?>
<div class="content-header">
    <div>
        <div class="content-title">Listings</div>
        <div class="content-subtitle">Manage all listings &mdash; <?php echo e($listings->total()); ?> total</div>
    </div>
</div>


<form method="GET" action="<?php echo e(route('admin.listings.index')); ?>" class="filter-bar">
    <div style="flex:1;min-width:220px;position:relative;">
        <i class="fas fa-search" style="position:absolute;left:.75rem;top:50%;transform:translateY(-50%);color:#94a3b8;pointer-events:none;"></i>
        <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Search by title or description..." class="form-control" style="padding-left:2.25rem;">
    </div>
    <select name="status" class="form-control" style="width:auto;min-width:160px;">
        <option value="">All Statuses</option>
        <option value="pending"   <?php echo e($status === 'pending'   ? 'selected' : ''); ?>>Pending</option>
        <option value="active"    <?php echo e($status === 'active'    ? 'selected' : ''); ?>>Active</option>
        <option value="rejected"  <?php echo e($status === 'rejected'  ? 'selected' : ''); ?>>Rejected</option>
        <option value="expired"   <?php echo e($status === 'expired'   ? 'selected' : ''); ?>>Expired</option>
        <option value="suspended" <?php echo e($status === 'suspended' ? 'selected' : ''); ?>>Suspended</option>
    </select>
    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
    <?php if($search || $status): ?>
        <a href="<?php echo e(route('admin.listings.index')); ?>" class="btn btn-secondary"><i class="fas fa-times"></i> Clear</a>
    <?php endif; ?>
</form>

<div class="card">
    <div style="overflow-x:auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Business / Owner</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th style="text-align:center;">Featured</th>
                    <th>Price</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <div style="font-weight:600;color:#1e293b;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="<?php echo e($listing->title); ?>">
                            <?php echo e($listing->title); ?>

                        </div>
                        <?php if($listing->category): ?>
                            <div style="font-size:.8125rem;color:#94a3b8;"><?php echo e($listing->category->name); ?></div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($listing->businessProfile): ?>
                            <a href="<?php echo e(route('admin.business-profiles.show', $listing->businessProfile)); ?>" style="color:#3b82f6;text-decoration:none;font-weight:500;">
                                <?php echo e($listing->businessProfile->business_name); ?>

                            </a>
                        <?php else: ?>
                            <span style="color:#94a3b8;">—</span>
                        <?php endif; ?>
                        <?php if($listing->user): ?>
                            <div style="font-size:.8125rem;color:#94a3b8;"><?php echo e($listing->user->name); ?></div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="badge badge-info"><?php echo e(ucfirst($listing->type ?? 'listing')); ?></span>
                    </td>
                    <td>
                        <?php if($listing->status === 'active'): ?>
                            <span class="badge badge-success">Active</span>
                        <?php elseif($listing->status === 'pending'): ?>
                            <span class="badge badge-warning">Pending</span>
                        <?php elseif($listing->status === 'rejected'): ?>
                            <span class="badge badge-danger">Rejected</span>
                        <?php elseif($listing->status === 'expired'): ?>
                            <span class="badge badge-gray">Expired</span>
                        <?php elseif($listing->status === 'suspended'): ?>
                            <span class="badge badge-danger">Suspended</span>
                        <?php else: ?>
                            <span class="badge badge-gray"><?php echo e(ucfirst($listing->status)); ?></span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align:center;">
                        <?php if($listing->is_featured): ?>
                            <span style="color:#f59e0b;font-size:1.2rem;" title="Featured">&#9733;</span>
                        <?php else: ?>
                            <span style="color:#e2e8f0;font-size:1.2rem;" title="Not featured">&#9733;</span>
                        <?php endif; ?>
                    </td>
                    <td style="font-weight:600;color:#1e293b;white-space:nowrap;">
                        <?php if($listing->price): ?>
                            &#8377;<?php echo e(number_format($listing->price, 2)); ?>

                            <?php if($listing->price_type): ?>
                                <div style="font-size:.75rem;color:#94a3b8;"><?php echo e($listing->price_type); ?></div>
                            <?php endif; ?>
                        <?php else: ?>
                            <span style="color:#94a3b8;">—</span>
                        <?php endif; ?>
                    </td>
                    <td style="color:#64748b;font-size:.8125rem;white-space:nowrap;">
                        <?php echo e($listing->created_at->format('d M Y')); ?><br>
                        <span style="color:#94a3b8;"><?php echo e($listing->created_at->format('h:i A')); ?></span>
                    </td>
                    <td>
                        <div style="display:flex;gap:.375rem;flex-wrap:wrap;">
                            <a href="<?php echo e(route('admin.listings.show', $listing)); ?>" class="btn btn-info btn-sm" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?php echo e(route('admin.listings.edit', $listing)); ?>" class="btn btn-secondary btn-sm" title="Edit">
                                <i class="fas fa-pencil-alt"></i>
                            </a>

                            <?php if($listing->status === 'pending'): ?>
                                <form method="POST" action="<?php echo e(route('admin.listings.approve', $listing)); ?>" style="display:inline;">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-success btn-sm" title="Approve">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                <button type="button" class="btn btn-danger btn-sm" title="Reject"
                                    onclick="document.getElementById('reject-modal-<?php echo e($listing->id); ?>').style.display='flex'">
                                    <i class="fas fa-times"></i>
                                </button>
                            <?php endif; ?>

                            <?php if($listing->is_featured): ?>
                                <form method="POST" action="<?php echo e(route('admin.listings.unfeature', $listing)); ?>" style="display:inline;">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-sm" title="Remove Featured" style="background:#94a3b8;color:white;border:none;padding:.3rem .75rem;border-radius:8px;cursor:pointer;">
                                        <i class="fas fa-star-half-alt"></i>
                                    </button>
                                </form>
                            <?php else: ?>
                                <form method="POST" action="<?php echo e(route('admin.listings.feature', $listing)); ?>" style="display:inline;">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-warning btn-sm" title="Mark as Featured">
                                        <i class="fas fa-star"></i>
                                    </button>
                                </form>
                            <?php endif; ?>

                            <form method="POST" action="<?php echo e(route('admin.listings.destroy', $listing)); ?>" style="display:inline;"
                                onsubmit="return confirm('Permanently delete this listing? This cannot be undone.')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

                
                <div id="reject-modal-<?php echo e($listing->id); ?>" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:500;align-items:center;justify-content:center;">
                    <div style="background:white;border-radius:12px;padding:1.5rem;width:100%;max-width:480px;margin:1rem;">
                        <div style="font-weight:700;font-size:1rem;color:#1e293b;margin-bottom:.5rem;display:flex;align-items:center;gap:.5rem;">
                            <i class="fas fa-times-circle" style="color:#ef4444;"></i> Reject Listing
                        </div>
                        <div style="font-size:.875rem;color:#64748b;margin-bottom:1rem;"><?php echo e($listing->title); ?></div>
                        <form method="POST" action="<?php echo e(route('admin.listings.reject', $listing)); ?>">
                            <?php echo csrf_field(); ?>
                            <div class="form-group">
                                <label class="form-label">Reason for rejection</label>
                                <textarea name="reason" class="form-control" rows="3" placeholder="Does not meet our content guidelines..."></textarea>
                                <div class="form-hint">This message will be sent to the listing owner.</div>
                            </div>
                            <div style="display:flex;gap:.75rem;justify-content:flex-end;">
                                <button type="button" class="btn btn-secondary"
                                    onclick="document.getElementById('reject-modal-<?php echo e($listing->id); ?>').style.display='none'">
                                    Cancel
                                </button>
                                <button type="submit" class="btn btn-danger"><i class="fas fa-times-circle"></i> Reject Listing</button>
                            </div>
                        </form>
                    </div>
                </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8" style="text-align:center;padding:3rem;color:#94a3b8;">
                        <i class="fas fa-list" style="font-size:2rem;display:block;margin-bottom:.75rem;"></i>
                        No listings found@if($search || $status) — try adjusting your filters@endif
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($listings->hasPages()): ?>
    <div style="padding:1rem 1.5rem;border-top:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.75rem;">
        <div style="font-size:.875rem;color:#64748b;">
            Showing <?php echo e($listings->firstItem()); ?>–<?php echo e($listings->lastItem()); ?> of <?php echo e($listings->total()); ?> listings
        </div>
        <ul class="pagination">
            <li class="page-item <?php echo e($listings->onFirstPage() ? 'disabled' : ''); ?>">
                <a class="page-link" href="<?php echo e($listings->previousPageUrl()); ?>">&lsaquo;</a>
            </li>
            <?php $__currentLoopData = $listings->getUrlRange(max(1, $listings->currentPage() - 2), min($listings->lastPage(), $listings->currentPage() + 2)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="page-item <?php echo e($listings->currentPage() === $page ? 'active' : ''); ?>">
                    <a class="page-link" href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <li class="page-item <?php echo e(!$listings->hasMorePages() ? 'disabled' : ''); ?>">
                <a class="page-link" href="<?php echo e($listings->nextPageUrl()); ?>">&rsaquo;</a>
            </li>
        </ul>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/admin/listings/index.blade.php ENDPATH**/ ?>