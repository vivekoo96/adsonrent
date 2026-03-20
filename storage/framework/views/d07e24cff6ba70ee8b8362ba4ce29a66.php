<?php $__env->startSection('title', 'Edit Listing'); ?>

<?php $__env->startSection('content'); ?>
<div class="content-header">
    <div>
        <div style="font-size:.875rem;color:#64748b;margin-bottom:.375rem;">
            <a href="<?php echo e(route('admin.listings.index')); ?>" style="color:#3b82f6;text-decoration:none;">Listings</a>
            <span style="margin:0 .375rem;">›</span>
            <a href="<?php echo e(route('admin.listings.show', $listing)); ?>" style="color:#3b82f6;text-decoration:none;"><?php echo e(Str::limit($listing->title, 40)); ?></a>
            <span style="margin:0 .375rem;">›</span>
            <span>Edit</span>
        </div>
        <div class="content-title">Edit Listing</div>
    </div>
    <a href="<?php echo e(route('admin.listings.show', $listing)); ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Listing
    </a>
</div>

<div style="max-width:800px;">
    <div class="card">
        <div class="card-header">
            <div style="font-weight:700;color:#1e293b;">Edit: <?php echo e($listing->title); ?></div>
            <div style="font-size:.8125rem;color:#94a3b8;">ID #<?php echo e($listing->id); ?></div>
        </div>
        <div class="card-body">
            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <ul style="margin:0;padding-left:1rem;">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('admin.listings.update', $listing)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="form-group">
                    <label class="form-label" for="title">Title <span style="color:#ef4444;">*</span></label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="<?php echo e(old('title', $listing->title)); ?>"
                        class="form-control"
                        required
                        maxlength="255"
                        placeholder="Listing title"
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Description <span style="color:#ef4444;">*</span></label>
                    <textarea
                        id="description"
                        name="description"
                        class="form-control"
                        rows="8"
                        required
                        placeholder="Full listing description..."
                    ><?php echo e(old('description', $listing->description)); ?></textarea>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">
                    <div class="form-group">
                        <label class="form-label" for="status">Status <span style="color:#ef4444;">*</span></label>
                        <select id="status" name="status" class="form-control" required>
                            <option value="pending"  <?php echo e(old('status', $listing->status) === 'pending'  ? 'selected' : ''); ?>>Pending</option>
                            <option value="active"   <?php echo e(old('status', $listing->status) === 'active'   ? 'selected' : ''); ?>>Active</option>
                            <option value="rejected" <?php echo e(old('status', $listing->status) === 'rejected' ? 'selected' : ''); ?>>Rejected</option>
                            <option value="expired"  <?php echo e(old('status', $listing->status) === 'expired'  ? 'selected' : ''); ?>>Expired</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Featured</label>
                        <div style="display:flex;align-items:center;gap:.75rem;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:8px;background:#f8fafc;">
                            <input
                                type="hidden"
                                name="is_featured"
                                value="0"
                            >
                            <input
                                type="checkbox"
                                id="is_featured"
                                name="is_featured"
                                value="1"
                                <?php echo e(old('is_featured', $listing->is_featured) ? 'checked' : ''); ?>

                                style="width:18px;height:18px;cursor:pointer;"
                            >
                            <label for="is_featured" style="font-size:.875rem;color:#374151;cursor:pointer;margin:0;">
                                <i class="fas fa-star" style="color:#f59e0b;"></i> Mark as Featured Listing
                            </label>
                        </div>
                        <div class="form-hint">Featured listings appear prominently on the homepage and search results.</div>
                    </div>
                </div>

                
                <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:1rem;margin-bottom:1.25rem;">
                    <div style="font-size:.8125rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#94a3b8;margin-bottom:.75rem;">Read-only Info</div>
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:.75rem;font-size:.875rem;">
                        <div>
                            <span style="color:#64748b;">Owner:</span>
                            <span style="color:#1e293b;font-weight:500;margin-left:.375rem;"><?php echo e($listing->user->name ?? '—'); ?></span>
                        </div>
                        <div>
                            <span style="color:#64748b;">Business:</span>
                            <span style="color:#1e293b;font-weight:500;margin-left:.375rem;"><?php echo e($listing->businessProfile->business_name ?? '—'); ?></span>
                        </div>
                        <div>
                            <span style="color:#64748b;">Category:</span>
                            <span style="color:#1e293b;font-weight:500;margin-left:.375rem;"><?php echo e($listing->category->name ?? '—'); ?></span>
                        </div>
                        <div>
                            <span style="color:#64748b;">Price:</span>
                            <span style="color:#1e293b;font-weight:500;margin-left:.375rem;">
                                <?php echo e($listing->price ? '₹' . number_format($listing->price, 2) : '—'); ?>

                            </span>
                        </div>
                    </div>
                </div>

                <div style="display:flex;gap:.75rem;justify-content:flex-end;padding-top:.5rem;border-top:1px solid #e2e8f0;">
                    <a href="<?php echo e(route('admin.listings.show', $listing)); ?>" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/admin/listings/edit.blade.php ENDPATH**/ ?>