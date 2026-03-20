<?php $__env->startSection('title', 'Business Profiles'); ?>

<?php $__env->startSection('content'); ?>
<div class="content-header">
    <div>
        <div class="content-title">Business Profiles</div>
        <div class="content-subtitle">Manage all business profiles &mdash; <?php echo e($profiles->total()); ?> total</div>
    </div>
</div>


<form method="GET" action="<?php echo e(route('admin.business-profiles.index')); ?>" class="filter-bar">
    <div style="flex:1;min-width:220px;position:relative;">
        <i class="fas fa-search" style="position:absolute;left:.75rem;top:50%;transform:translateY(-50%);color:#94a3b8;pointer-events:none;"></i>
        <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Search name, email or owner..." class="form-control" style="padding-left:2.25rem;">
    </div>
    <select name="status" class="form-control" style="width:auto;min-width:160px;">
        <option value="">All Statuses</option>
        <option value="pending"   <?php echo e($status === 'pending'   ? 'selected' : ''); ?>>Pending</option>
        <option value="active"    <?php echo e($status === 'active'    ? 'selected' : ''); ?>>Active</option>
        <option value="suspended" <?php echo e($status === 'suspended' ? 'selected' : ''); ?>>Suspended</option>
        <option value="rejected"  <?php echo e($status === 'rejected'  ? 'selected' : ''); ?>>Rejected</option>
    </select>
    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
    <?php if($search || $status): ?>
        <a href="<?php echo e(route('admin.business-profiles.index')); ?>" class="btn btn-secondary"><i class="fas fa-times"></i> Clear</a>
    <?php endif; ?>
</form>

<div class="card">
    <div style="overflow-x:auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Business Name</th>
                    <th>Owner</th>
                    <th>Status</th>
                    <th>Verified</th>
                    <th>Categories</th>
                    <th>Location</th>
                    <th style="text-align:center;">Listings</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $profiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $profile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:.75rem;">
                            <?php if($profile->logo): ?>
                                <img src="<?php echo e(asset('storage/' . $profile->logo)); ?>" alt=""
                                    style="width:36px;height:36px;border-radius:8px;object-fit:cover;border:1px solid #e2e8f0;flex-shrink:0;"
                                    onerror="this.style.display='none'">
                            <?php else: ?>
                                <div style="width:36px;height:36px;border-radius:8px;background:linear-gradient(135deg,#10b981,#3b82f6);display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:.875rem;flex-shrink:0;">
                                    <?php echo e(strtoupper(substr($profile->business_name, 0, 1))); ?>

                                </div>
                            <?php endif; ?>
                            <div>
                                <div style="font-weight:600;color:#1e293b;"><?php echo e($profile->business_name); ?></div>
                                <?php if($profile->business_type): ?>
                                    <div style="font-size:.8125rem;color:#94a3b8;"><?php echo e($profile->business_type); ?></div>
                                <?php endif; ?>
                                <?php if($profile->email): ?>
                                    <div style="font-size:.8125rem;color:#94a3b8;"><?php echo e($profile->email); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td>
                        <?php if($profile->user): ?>
                            <a href="<?php echo e(route('admin.users.show', $profile->user)); ?>" style="color:#3b82f6;text-decoration:none;font-weight:500;">
                                <?php echo e($profile->user->name); ?>

                            </a>
                            <div style="font-size:.8125rem;color:#94a3b8;"><?php echo e($profile->user->email); ?></div>
                        <?php else: ?>
                            <span style="color:#94a3b8;">—</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($profile->status === 'active'): ?>
                            <span class="badge badge-success">Active</span>
                        <?php elseif($profile->status === 'pending'): ?>
                            <span class="badge badge-warning">Pending</span>
                        <?php elseif($profile->status === 'suspended'): ?>
                            <span class="badge badge-danger">Suspended</span>
                        <?php elseif($profile->status === 'rejected'): ?>
                            <span class="badge badge-danger">Rejected</span>
                        <?php else: ?>
                            <span class="badge badge-gray"><?php echo e(ucfirst($profile->status)); ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($profile->is_verified): ?>
                            <span class="badge badge-info"><i class="fas fa-check-circle"></i> Verified</span>
                        <?php else: ?>
                            <span style="color:#94a3b8;font-size:.875rem;">Unverified</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($profile->categories && $profile->categories->count() > 0): ?>
                            <div style="display:flex;gap:.25rem;flex-wrap:wrap;max-width:160px;">
                                <?php $__currentLoopData = $profile->categories->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span style="background:#f1f5f9;color:#475569;padding:.15rem .5rem;border-radius:9999px;font-size:.75rem;"><?php echo e($cat->name); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php if($profile->categories->count() > 3): ?>
                                    <span style="color:#94a3b8;font-size:.75rem;">+<?php echo e($profile->categories->count() - 3); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <span style="color:#94a3b8;font-size:.875rem;">—</span>
                        <?php endif; ?>
                    </td>
                    <td style="color:#64748b;font-size:.875rem;white-space:nowrap;">
                        <?php echo e(collect([$profile->city, $profile->country])->filter()->implode(', ') ?: '—'); ?>

                    </td>
                    <td style="text-align:center;font-weight:700;color:#1e293b;">
                        <?php echo e($profile->listings_count ?? $profile->listings()->count()); ?>

                    </td>
                    <td>
                        <div style="display:flex;gap:.375rem;flex-wrap:wrap;">
                            <a href="<?php echo e(route('admin.business-profiles.show', $profile)); ?>" class="btn btn-info btn-sm" title="View">
                                <i class="fas fa-eye"></i>
                            </a>

                            <?php if($profile->is_verified): ?>
                                <form method="POST" action="<?php echo e(route('admin.business-profiles.unverify', $profile)); ?>" style="display:inline;">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-secondary btn-sm" title="Remove Verification">
                                        <i class="fas fa-times-circle"></i>
                                    </button>
                                </form>
                            <?php else: ?>
                                <form method="POST" action="<?php echo e(route('admin.business-profiles.verify', $profile)); ?>" style="display:inline;">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-info btn-sm" title="Verify Business">
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                </form>
                            <?php endif; ?>

                            <?php if($profile->status === 'suspended'): ?>
                                <form method="POST" action="<?php echo e(route('admin.business-profiles.activate', $profile)); ?>" style="display:inline;">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-success btn-sm" title="Activate">
                                        <i class="fas fa-play"></i>
                                    </button>
                                </form>
                            <?php else: ?>
                                <form method="POST" action="<?php echo e(route('admin.business-profiles.suspend', $profile)); ?>" style="display:inline;"
                                    onsubmit="return confirm('Suspend <?php echo e(addslashes($profile->business_name)); ?>?')">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-warning btn-sm" title="Suspend">
                                        <i class="fas fa-pause"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8" style="text-align:center;padding:3rem;color:#94a3b8;">
                        <i class="fas fa-building" style="font-size:2rem;display:block;margin-bottom:.75rem;"></i>
                        No business profiles found@if($search || $status) — try adjusting your filters@endif
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($profiles->hasPages()): ?>
    <div style="padding:1rem 1.5rem;border-top:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.75rem;">
        <div style="font-size:.875rem;color:#64748b;">
            Showing <?php echo e($profiles->firstItem()); ?>–<?php echo e($profiles->lastItem()); ?> of <?php echo e($profiles->total()); ?> profiles
        </div>
        <ul class="pagination">
            <li class="page-item <?php echo e($profiles->onFirstPage() ? 'disabled' : ''); ?>">
                <a class="page-link" href="<?php echo e($profiles->previousPageUrl()); ?>">&lsaquo;</a>
            </li>
            <?php $__currentLoopData = $profiles->getUrlRange(max(1, $profiles->currentPage() - 2), min($profiles->lastPage(), $profiles->currentPage() + 2)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="page-item <?php echo e($profiles->currentPage() === $page ? 'active' : ''); ?>">
                    <a class="page-link" href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <li class="page-item <?php echo e(!$profiles->hasMorePages() ? 'disabled' : ''); ?>">
                <a class="page-link" href="<?php echo e($profiles->nextPageUrl()); ?>">&rsaquo;</a>
            </li>
        </ul>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/admin/business-profiles/index.blade.php ENDPATH**/ ?>