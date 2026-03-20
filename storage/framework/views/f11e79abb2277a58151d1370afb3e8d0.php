<?php $__env->startSection('title', 'Categories'); ?>

<?php $__env->startSection('content'); ?>
<div class="content-header">
    <div>
        <div class="content-title">Categories</div>
        <div class="content-subtitle">Manage listing categories for Adsonrent</div>
    </div>
    <a href="<?php echo e(route('admin.categories.create')); ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Category
    </a>
</div>

<div class="card">
    <div class="card-header">
        <span style="font-weight:700;color:#1e293b;">All Categories</span>
        <span style="font-size:.8125rem;color:#64748b;"><?php echo e($categories->total()); ?> total</span>
    </div>
    <div class="card-body" style="padding:0;">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Icon</th>
                    <th>Parent Category</th>
                    <th>Status</th>
                    <th>Sort Order</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td style="color:#94a3b8;font-size:.8125rem;"><?php echo e($category->id); ?></td>
                        <td style="font-weight:600;color:#1e293b;"><?php echo e($category->name); ?></td>
                        <td>
                            <span style="font-family:monospace;font-size:.8125rem;color:#64748b;"><?php echo e($category->slug); ?></span>
                        </td>
                        <td>
                            <?php if($category->icon): ?>
                                <span title="fa-<?php echo e($category->icon); ?>">
                                    <i class="fas fa-<?php echo e($category->icon); ?>" style="margin-right:.375rem;"></i>
                                    <span style="font-size:.8125rem;color:#64748b;"><?php echo e($category->icon); ?></span>
                                </span>
                            <?php else: ?>
                                <span style="color:#94a3b8;">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($category->parent): ?>
                                <span class="badge badge-gray"><?php echo e($category->parent->name); ?></span>
                            <?php else: ?>
                                <span style="font-size:.8125rem;color:#94a3b8;">Top-level</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($category->is_active): ?>
                                <span class="badge badge-success">Active</span>
                            <?php else: ?>
                                <span class="badge badge-gray">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td style="color:#475569;"><?php echo e($category->sort_order ?? 0); ?></td>
                        <td style="text-align:right;">
                            <div style="display:inline-flex;gap:.375rem;">
                                <a href="<?php echo e(route('admin.categories.edit', $category)); ?>" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="<?php echo e(route('admin.categories.destroy', $category)); ?>"
                                      method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Delete category &quot;<?php echo e(addslashes($category->name)); ?>&quot;? This cannot be undone.')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" style="text-align:center;padding:3rem 1rem;color:#94a3b8;">
                            <i class="fas fa-sitemap" style="font-size:2rem;display:block;margin-bottom:.75rem;"></i>
                            No categories yet.
                            <a href="<?php echo e(route('admin.categories.create')); ?>" style="color:#3b82f6;">Create the first category.</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($categories->hasPages()): ?>
        <div style="padding:1rem 1.5rem;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;">
            <ul class="pagination">
                <?php echo e($categories->links()); ?>

            </ul>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>