<?php $__env->startSection('title', 'My Listings'); ?>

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
    .page-header p  { font-size: .875rem; color: var(--gray); margin-top: 2px; }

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

    /* Upgrade banner */
    .upgrade-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 16px 20px;
        background: linear-gradient(135deg, #fffbeb, #fef3c7);
        border: 1px solid #fde68a;
        border-radius: var(--radius-md);
        font-size: .875rem;
        color: #92400e;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .upgrade-banner-left { display: flex; align-items: center; gap: 12px; }
    .upgrade-banner i { font-size: 1.2rem; }

    .btn-upgrade {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        background: #f59e0b;
        color: #fff;
        border: none;
        border-radius: var(--radius-md);
        font-size: .8rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        transition: opacity var(--transition);
    }

    .btn-upgrade:hover { opacity: .9; }

    /* Table card */
    .table-card {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .table-card-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--gray-100);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
    }

    .table-card-header h2 { font-size: .9rem; font-weight: 600; color: var(--dark); }
    .table-count { font-size: .8rem; color: var(--gray); }

    .data-table { width: 100%; border-collapse: collapse; }

    .data-table th {
        text-align: left;
        font-size: .75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: var(--gray-400);
        padding: 12px 16px;
        background: var(--gray-100);
        border-bottom: 1px solid var(--gray-200);
        white-space: nowrap;
    }

    .data-table td {
        padding: 14px 16px;
        font-size: .875rem;
        border-bottom: 1px solid var(--gray-100);
        vertical-align: middle;
    }

    .data-table tr:last-child td { border-bottom: none; }
    .data-table tr:hover td { background: var(--gray-100); }

    /* Listing thumb */
    .listing-thumb {
        width: 44px;
        height: 44px;
        border-radius: var(--radius-md);
        object-fit: cover;
        border: 1px solid var(--gray-200);
        flex-shrink: 0;
    }

    .listing-thumb-placeholder {
        width: 44px;
        height: 44px;
        border-radius: var(--radius-md);
        background: var(--primary-50);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        font-size: .9rem;
        flex-shrink: 0;
    }

    .listing-title-cell { display: flex; align-items: center; gap: 12px; }

    .listing-name {
        font-weight: 600;
        color: var(--dark);
        font-size: .875rem;
        line-height: 1.3;
    }

    .listing-business {
        font-size: .75rem;
        color: var(--gray);
        margin-top: 2px;
    }

    /* Badges */
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 99px;
        font-size: .73rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .badge-active    { background: #ecfdf5; color: #065f46; }
    .badge-pending   { background: #fffbeb; color: #92400e; }
    .badge-draft     { background: var(--gray-100); color: var(--gray); }
    .badge-rejected  { background: #fef2f2; color: #991b1b; }
    .badge-expired   { background: #f5f3ff; color: #5b21b6; }
    .badge-service   { background: #eff6ff; color: var(--primary); }
    .badge-product   { background: #ecfdf5; color: #065f46; }
    .badge-featured  { background: #fffbeb; color: #92400e; }

    /* Actions */
    .action-btns { display: flex; gap: 6px; align-items: center; }

    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        border-radius: var(--radius-md);
        font-size: .78rem;
        font-weight: 600;
        border: 1.5px solid var(--gray-200);
        background: #fff;
        color: var(--dark-600);
        cursor: pointer;
        text-decoration: none;
        transition: background var(--transition), border-color var(--transition), color var(--transition);
        white-space: nowrap;
    }

    .btn-action:hover     { background: var(--gray-100); }
    .btn-action-edit:hover{ background: var(--primary-50); border-color: var(--primary); color: var(--primary); }
    .btn-action-view:hover{ background: #ecfdf5; border-color: var(--success); color: var(--success); }
    .btn-action-del:hover { background: #fef2f2; border-color: var(--danger); color: var(--danger); }

    /* Empty state */
    .empty-state {
        padding: 56px 32px;
        text-align: center;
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

    .empty-state h2 { font-size: 1.1rem; font-weight: 700; color: var(--dark); margin-bottom: 8px; }
    .empty-state p  { font-size: .875rem; color: var(--gray); margin-bottom: 20px; }

    @media (max-width: 768px) {
        .data-table .hide-mobile { display: none; }
        .data-table td, .data-table th { padding: 10px 12px; }
    }
</style>

<div class="page-header">
    <div>
        <h1>My Listings</h1>
        <p>Manage your product and service listings.</p>
    </div>
    <?php if($canCreateMore): ?>
        <a href="<?php echo e(route('listings.create')); ?>" class="btn-primary">
            <i class="fas fa-plus"></i> Create Listing
        </a>
    <?php endif; ?>
</div>


<?php if(!$canCreateMore): ?>
    <div class="upgrade-banner">
        <div class="upgrade-banner-left">
            <i class="fas fa-crown"></i>
            <div>
                <strong>Listing Limit Reached</strong><br>
                <span>Free members can have 1 active listing. Upgrade your plan to add more.</span>
            </div>
        </div>
        <a href="<?php echo e(route('dashboard.membership')); ?>" class="btn-upgrade">
            <i class="fas fa-crown"></i> Upgrade Plan
        </a>
    </div>
<?php endif; ?>

<div class="table-card">
    <div class="table-card-header">
        <h2>All Listings</h2>
        <span class="table-count"><?php echo e($listings->count()); ?> total</span>
    </div>

    <?php if($listings->isEmpty()): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-list-ul"></i></div>
            <h2>No Listings Yet</h2>
            <p>Create your first listing to start attracting buyers and clients.</p>
            <?php if($canCreateMore): ?>
                <a href="<?php echo e(route('listings.create')); ?>" class="btn-primary" style="margin:0 auto;">
                    <i class="fas fa-plus"></i> Create Listing
                </a>
            <?php else: ?>
                <a href="<?php echo e(route('dashboard.membership')); ?>" class="btn-primary" style="margin:0 auto; background:var(--warning);">
                    <i class="fas fa-crown"></i> Upgrade to Add Listings
                </a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Listing</th>
                        <th class="hide-mobile">Type</th>
                        <th>Status</th>
                        <th class="hide-mobile">Price</th>
                        <th class="hide-mobile">Views</th>
                        <th class="hide-mobile">Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <div class="listing-title-cell">
                                <?php
                                    $images = is_array($listing->images) ? $listing->images : (json_decode($listing->images, true) ?? []);
                                    $thumb = count($images) > 0 ? $images[0] : null;
                                ?>
                                <?php if($thumb): ?>
                                    <img src="<?php echo e(Storage::url($thumb)); ?>" alt="" class="listing-thumb">
                                <?php else: ?>
                                    <div class="listing-thumb-placeholder">
                                        <i class="fas fa-<?php echo e($listing->type === 'product' ? 'box' : 'briefcase'); ?>"></i>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <div class="listing-name"><?php echo e(Str::limit($listing->title, 40)); ?></div>
                                    <div class="listing-business"><?php echo e(optional($listing->businessProfile)->business_name ?? '—'); ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="hide-mobile">
                            <span class="badge <?php echo e($listing->type === 'product' ? 'badge-product' : 'badge-service'); ?>">
                                <?php echo e(ucfirst($listing->type)); ?>

                            </span>
                        </td>
                        <td>
                            <?php
                                $st = $listing->status;
                                $bc = match($st) {
                                    'active'   => 'badge-active',
                                    'pending'  => 'badge-pending',
                                    'rejected' => 'badge-rejected',
                                    'expired'  => 'badge-expired',
                                    default    => 'badge-draft',
                                };
                            ?>
                            <span class="badge <?php echo e($bc); ?>"><?php echo e(ucfirst($st)); ?></span>
                            <?php if($listing->is_featured): ?>
                                <span class="badge badge-featured" style="margin-left:4px;">Featured</span>
                            <?php endif; ?>
                        </td>
                        <td class="hide-mobile" style="color:var(--dark); font-weight:500;">
                            <?php if($listing->price): ?>
                                &#8377;<?php echo e(number_format($listing->price, 2)); ?>

                                <?php if($listing->price_type && $listing->price_type !== 'fixed'): ?>
                                    <span style="font-size:.7rem; color:var(--gray); font-weight:400;">(<?php echo e($listing->price_type); ?>)</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span style="color:var(--gray);">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="hide-mobile" style="color:var(--gray);"><?php echo e(number_format($listing->views_count ?? 0)); ?></td>
                        <td class="hide-mobile" style="color:var(--gray); font-size:.8rem;"><?php echo e($listing->created_at->format('d M Y')); ?></td>
                        <td>
                            <div class="action-btns">
                                <a href="<?php echo e(route('listings.edit', $listing)); ?>" class="btn-action btn-action-edit">
                                    <i class="fas fa-pen"></i> Edit
                                </a>
                                <?php if($listing->status === 'active'): ?>
                                    <a href="<?php echo e(route('public.listing.show', $listing->slug)); ?>" target="_blank" class="btn-action btn-action-view">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                <?php endif; ?>
                                <form method="POST" action="<?php echo e(route('listings.destroy', $listing)); ?>"
                                      onsubmit="return confirm('Delete this listing permanently?');" style="display:contents;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-action btn-action-del">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/listings/index.blade.php ENDPATH**/ ?>