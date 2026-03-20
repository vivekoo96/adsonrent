<?php $__env->startSection('title', 'Users'); ?>

<?php $__env->startSection('content'); ?>
<div class="content-header">
    <div>
        <div class="content-title">Users</div>
        <div class="content-subtitle">Manage registered users &mdash; <?php echo e($users->total()); ?> total</div>
    </div>
</div>


<form method="GET" action="<?php echo e(route('admin.users.index')); ?>" class="filter-bar">
    <div style="flex:1;min-width:220px;position:relative;">
        <i class="fas fa-search" style="position:absolute;left:.75rem;top:50%;transform:translateY(-50%);color:#94a3b8;pointer-events:none;"></i>
        <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Search name, email or phone..." class="form-control" style="padding-left:2.25rem;">
    </div>
    <select name="status" class="form-control" style="width:auto;min-width:160px;">
        <option value="">All Statuses</option>
        <option value="active"    <?php echo e($status === 'active'    ? 'selected' : ''); ?>>Active</option>
        <option value="inactive"  <?php echo e($status === 'inactive'  ? 'selected' : ''); ?>>Inactive</option>
        <option value="suspended" <?php echo e($status === 'suspended' ? 'selected' : ''); ?>>Suspended</option>
    </select>
    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
    <?php if($search || $status): ?>
        <a href="<?php echo e(route('admin.users.index')); ?>" class="btn btn-secondary"><i class="fas fa-times"></i> Clear</a>
    <?php endif; ?>
</form>

<div class="card">
    <div style="overflow-x:auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Membership</th>
                    <th>Account Status</th>
                    <th style="text-align:center;">Listings</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:.75rem;">
                            <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#8b5cf6);display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:.875rem;flex-shrink:0;">
                                <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                            </div>
                            <div>
                                <div style="font-weight:600;color:#1e293b;"><?php echo e($user->name); ?></div>
                                <div style="font-size:.8125rem;color:#94a3b8;"><?php echo e($user->email); ?></div>
                                <?php if($user->phone): ?>
                                    <div style="font-size:.8125rem;color:#94a3b8;"><?php echo e($user->phone); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td>
                        <?php if($user->is_admin): ?>
                            <span class="badge badge-purple"><i class="fas fa-shield-alt"></i> Admin</span>
                        <?php else: ?>
                            <span class="badge badge-gray">User</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($user->membership_type === 'premium'): ?>
                            <span class="badge badge-purple">Premium</span>
                        <?php elseif($user->membership_type === 'lifetime'): ?>
                            <span class="badge badge-warning"><i class="fas fa-crown"></i> Lifetime</span>
                        <?php else: ?>
                            <span class="badge badge-gray">Free</span>
                        <?php endif; ?>
                        <?php if($user->membership_expires_at && $user->membership_type !== 'lifetime'): ?>
                            <div style="font-size:.75rem;color:#94a3b8;margin-top:.25rem;">
                                Exp: <?php echo e($user->membership_expires_at->format('d M Y')); ?>

                            </div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($user->account_status === 'active'): ?>
                            <span class="badge badge-success">Active</span>
                        <?php elseif($user->account_status === 'suspended'): ?>
                            <span class="badge badge-danger">Suspended</span>
                        <?php elseif($user->account_status === 'inactive'): ?>
                            <span class="badge badge-gray">Inactive</span>
                        <?php else: ?>
                            <span class="badge badge-gray"><?php echo e(ucfirst($user->account_status)); ?></span>
                        <?php endif; ?>
                        <?php if($user->isLocked()): ?>
                            <span class="badge badge-danger" style="margin-left:.25rem;"><i class="fas fa-lock"></i> Locked</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align:center;">
                        <span style="font-weight:700;color:#1e293b;"><?php echo e($user->listings_count ?? $user->listings()->count()); ?></span>
                    </td>
                    <td style="color:#64748b;font-size:.8125rem;white-space:nowrap;">
                        <?php echo e($user->created_at->format('d M Y')); ?><br>
                        <span style="color:#94a3b8;"><?php echo e($user->created_at->format('h:i A')); ?></span>
                    </td>
                    <td>
                        <div style="display:flex;gap:.375rem;flex-wrap:wrap;">
                            <a href="<?php echo e(route('admin.users.show', $user)); ?>" class="btn btn-info btn-sm" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?php echo e(route('admin.users.edit', $user)); ?>" class="btn btn-secondary btn-sm" title="Edit">
                                <i class="fas fa-pencil-alt"></i>
                            </a>

                            <?php if($user->account_status === 'suspended'): ?>
                                <form method="POST" action="<?php echo e(route('admin.users.activate', $user)); ?>" style="display:inline;">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-success btn-sm" title="Activate">
                                        <i class="fas fa-user-check"></i>
                                    </button>
                                </form>
                            <?php else: ?>
                                <form method="POST" action="<?php echo e(route('admin.users.suspend', $user)); ?>" style="display:inline;"
                                    onsubmit="return confirm('Suspend <?php echo e(addslashes($user->name)); ?>?')">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-warning btn-sm" title="Suspend">
                                        <i class="fas fa-user-slash"></i>
                                    </button>
                                </form>
                            <?php endif; ?>

                            <?php if($user->locked_until && $user->locked_until->isFuture()): ?>
                                <form method="POST" action="<?php echo e(route('admin.users.unlock', $user)); ?>" style="display:inline;">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-warning btn-sm" title="Unlock Account">
                                        <i class="fas fa-unlock"></i>
                                    </button>
                                </form>
                            <?php endif; ?>

                            <?php if(!$user->is_admin): ?>
                                <form method="POST" action="<?php echo e(route('admin.users.destroy', $user)); ?>" style="display:inline;"
                                    onsubmit="return confirm('Permanently delete <?php echo e(addslashes($user->name)); ?>? All their data will be removed.')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" style="text-align:center;padding:3rem;color:#94a3b8;">
                        <i class="fas fa-users" style="font-size:2rem;display:block;margin-bottom:.75rem;"></i>
                        No users found@if($search || $status) — try adjusting your filters@endif
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($users->hasPages()): ?>
    <div style="padding:1rem 1.5rem;border-top:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.75rem;">
        <div style="font-size:.875rem;color:#64748b;">
            Showing <?php echo e($users->firstItem()); ?>–<?php echo e($users->lastItem()); ?> of <?php echo e($users->total()); ?> users
        </div>
        <ul class="pagination">
            <li class="page-item <?php echo e($users->onFirstPage() ? 'disabled' : ''); ?>">
                <a class="page-link" href="<?php echo e($users->previousPageUrl()); ?>">&lsaquo;</a>
            </li>
            <?php $__currentLoopData = $users->getUrlRange(max(1, $users->currentPage() - 2), min($users->lastPage(), $users->currentPage() + 2)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="page-item <?php echo e($users->currentPage() === $page ? 'active' : ''); ?>">
                    <a class="page-link" href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <li class="page-item <?php echo e(!$users->hasMorePages() ? 'disabled' : ''); ?>">
                <a class="page-link" href="<?php echo e($users->nextPageUrl()); ?>">&rsaquo;</a>
            </li>
        </ul>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/admin/users/index.blade.php ENDPATH**/ ?>