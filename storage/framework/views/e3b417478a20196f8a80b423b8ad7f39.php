<?php $__env->startSection('title', 'Membership Plans'); ?>

<?php $__env->startSection('content'); ?>

<div class="content-header">
    <div>
        <div class="content-title">Membership Plans</div>
        <div class="content-subtitle">Manage subscription plans for Adsonrent</div>
    </div>
    <a href="<?php echo e(route('admin.memberships.create')); ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Create Plan
    </a>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Plan Name</th>
                    <th>Price (&#8377;)</th>
                    <th>Duration</th>
                    <th>Max Listings</th>
                    <th>Features</th>
                    <th>Status</th>
                    <th>Sort Order</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td style="color:#94a3b8;font-size:.8125rem;"><?php echo e($plan->id); ?></td>
                        <td>
                            <div style="font-weight:600;"><?php echo e($plan->name); ?></div>
                            <div style="font-size:.8125rem;color:#64748b;font-family:monospace;"><?php echo e($plan->slug); ?></div>
                        </td>
                        <td style="font-weight:600;">&#8377;<?php echo e(number_format($plan->price, 2)); ?></td>
                        <td>
                            <?php if($plan->is_lifetime): ?>
                                <span class="badge badge-info">Lifetime</span>
                            <?php elseif($plan->duration_days): ?>
                                <?php echo e($plan->duration_days); ?> days
                            <?php else: ?>
                                <span style="color:#94a3b8;">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($plan->max_listings): ?>
                                <?php echo e(number_format($plan->max_listings)); ?>

                            <?php else: ?>
                                <span style="color:#94a3b8;">Unlimited</span>
                            <?php endif; ?>
                        </td>
                        <td style="max-width:200px;">
                            <?php if($plan->features && count($plan->features)): ?>
                                <ul style="list-style:none;margin:0;padding:0;font-size:.8125rem;">
                                    <?php $__currentLoopData = array_slice($plan->features, 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li style="display:flex;align-items:center;gap:.375rem;">
                                            <i class="fas fa-check" style="color:#16a34a;font-size:.75rem;"></i>
                                            <?php echo e($feature); ?>

                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(count($plan->features) > 3): ?>
                                        <li style="color:#94a3b8;">+<?php echo e(count($plan->features) - 3); ?> more&hellip;</li>
                                    <?php endif; ?>
                                </ul>
                            <?php else: ?>
                                <span style="font-size:.8125rem;color:#94a3b8;">None</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($plan->is_active): ?>
                                <span class="badge badge-success">Active</span>
                            <?php else: ?>
                                <span class="badge badge-gray">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($plan->sort_order ?? 0); ?></td>
                        <td style="text-align:right;">
                            <div style="display:inline-flex;gap:.5rem;align-items:center;">
                                <a href="<?php echo e(route('admin.memberships.edit', $plan)); ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="<?php echo e(route('admin.memberships.destroy', $plan)); ?>"
                                      method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Delete this plan? This cannot be undone.')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" style="text-align:center;padding:3rem 1rem;color:#94a3b8;">
                            <i class="fas fa-layer-group" style="font-size:2rem;display:block;margin-bottom:.75rem;"></i>
                            No membership plans yet.
                            <a href="<?php echo e(route('admin.memberships.create')); ?>" style="color:#3b82f6;">Create the first plan.</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($plans->hasPages()): ?>
        <div style="padding:1rem 1.5rem;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;">
            <?php echo e($plans->links()); ?>

        </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/admin/memberships/index.blade.php ENDPATH**/ ?>