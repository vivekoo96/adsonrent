<?php $__env->startSection('title', 'My Advertisements'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 14px;
    }
    .page-header h1 { font-size: 1.4rem; font-weight: 700; color: var(--dark); }
    .page-header p { font-size: .875rem; color: var(--gray); margin-top: 4px; }
    .btn-primary {
        padding: 10px 20px;
        background: var(--gradient);
        color: #fff;
        border: none;
        border-radius: var(--radius-md);
        font-size: .875rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: opacity var(--transition);
        text-decoration: none;
    }
    .btn-primary:hover { opacity: .9; }

    /* Stats strip */
    .stats-strip {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    .stat-mini {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        padding: 16px 18px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .stat-mini-icon {
        width: 36px; height: 36px;
        border-radius: var(--radius-md);
        background: var(--primary-50);
        color: var(--primary);
        display: flex; align-items: center; justify-content: center;
        font-size: .9rem; flex-shrink: 0;
    }
    .stat-mini-label { font-size: .75rem; color: var(--gray); }
    .stat-mini-value { font-size: 1.1rem; font-weight: 700; color: var(--dark); }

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
        gap: 12px;
    }
    .table-card-header h2 { font-size: 1rem; font-weight: 600; color: var(--dark); }
    .filter-tabs { display: flex; gap: 4px; }
    .filter-tab {
        padding: 6px 14px;
        border-radius: 999px;
        font-size: .8rem;
        font-weight: 600;
        border: 1px solid var(--gray-200);
        background: var(--light);
        color: var(--dark-600);
        cursor: pointer;
        transition: background var(--transition), border-color var(--transition), color var(--transition);
        text-decoration: none;
    }
    .filter-tab.active, .filter-tab:hover {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }

    /* Table */
    .ads-table { width: 100%; border-collapse: collapse; }
    .ads-table th {
        padding: 11px 16px;
        text-align: left;
        font-size: .78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: var(--gray);
        background: var(--light);
        border-bottom: 1px solid var(--gray-200);
        white-space: nowrap;
    }
    .ads-table td {
        padding: 14px 16px;
        border-bottom: 1px solid var(--gray-100);
        font-size: .875rem;
        color: var(--dark-600);
        vertical-align: middle;
    }
    .ads-table tr:last-child td { border-bottom: none; }
    .ads-table tr:hover td { background: var(--light); }

    /* Ad thumbnail */
    .ad-thumb {
        width: 52px; height: 36px;
        border-radius: var(--radius-sm);
        background: var(--gray-100);
        border: 1px solid var(--gray-200);
        overflow: hidden;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .ad-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .ad-thumb i { color: var(--gray-400); font-size: .9rem; }
    .ad-title-cell { display: flex; align-items: center; gap: 12px; }
    .ad-title { font-weight: 600; color: var(--dark); max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .ad-target { font-size: .78rem; color: var(--gray); max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

    /* Type badge */
    .type-badge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 4px 10px; border-radius: 999px;
        font-size: .75rem; font-weight: 600;
    }
    .type-banner { background: #eff6ff; color: var(--primary); }
    .type-sidebar { background: #f0fdf4; color: #16a34a; }
    .type-featured { background: #fef3c7; color: #b45309; }

    /* Status badge */
    .status-badge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 4px 10px; border-radius: 999px;
        font-size: .75rem; font-weight: 600;
    }
    .status-active { background: #ecfdf5; color: #065f46; }
    .status-pending { background: #fffbeb; color: #92400e; }
    .status-paused { background: var(--gray-100); color: var(--gray); }
    .status-ended { background: #fef2f2; color: #991b1b; }
    .status-dot {
        width: 6px; height: 6px; border-radius: 50%; display: inline-block;
    }
    .dot-active { background: #10b981; }
    .dot-pending { background: #f59e0b; }
    .dot-paused { background: #9ca3af; }
    .dot-ended { background: #ef4444; }

    /* Stats columns */
    .stats-col { text-align: center; }
    .stats-col .val { font-weight: 600; color: var(--dark); }
    .stats-col .placeholder { color: var(--gray-400); font-size: .8rem; }

    /* Actions */
    .action-btns { display: flex; gap: 6px; align-items: center; }
    .action-btn {
        width: 30px; height: 30px;
        border-radius: var(--radius-sm);
        border: 1px solid var(--gray-200);
        background: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: .8rem; cursor: pointer;
        transition: background var(--transition), border-color var(--transition), color var(--transition);
        color: var(--gray);
        text-decoration: none;
    }
    .action-btn:hover { background: var(--primary-50); border-color: var(--primary); color: var(--primary); }
    .action-btn.danger:hover { background: #fef2f2; border-color: var(--danger); color: var(--danger); }

    /* Empty state */
    .empty-state {
        padding: 64px 40px;
        text-align: center;
    }
    .empty-state-icon {
        width: 64px; height: 64px;
        border-radius: 50%; background: var(--light); border: 1px solid var(--gray-200);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; color: var(--gray-400);
        margin: 0 auto 16px;
    }
    .empty-state h3 { font-size: 1.1rem; font-weight: 600; color: var(--dark); margin-bottom: 6px; }
    .empty-state p { font-size: .875rem; color: var(--gray); margin-bottom: 20px; max-width: 360px; margin-left: auto; margin-right: auto; }

    /* Budget progress */
    .budget-bar-wrap { min-width: 80px; }
    .budget-bar-bg { height: 5px; background: var(--gray-200); border-radius: 999px; overflow: hidden; margin-top: 4px; }
    .budget-bar-fill { height: 100%; background: var(--gradient); border-radius: 999px; transition: width .3s; }
    .budget-text { font-size: .78rem; color: var(--gray); }

    @media (max-width: 900px) { .stats-strip { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 600px) {
        .ads-table th:nth-child(n+5), .ads-table td:nth-child(n+5) { display: none; }
    }
</style>

<div class="page-header">
    <div>
        <h1>My Advertisements</h1>
        <p>Manage your ad campaigns and track performance.</p>
    </div>
    <a href="<?php echo e(route('ads.create')); ?>" class="btn-primary">
        <i class="fas fa-plus"></i> Create Ad
    </a>
</div>


<div class="stats-strip">
    <div class="stat-mini">
        <div class="stat-mini-icon"><i class="fas fa-rectangle-ad"></i></div>
        <div>
            <div class="stat-mini-label">Total Ads</div>
            <div class="stat-mini-value"><?php echo e(isset($ads) ? $ads->count() : '—'); ?></div>
        </div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-icon" style="background:#ecfdf5; color:#065f46;"><i class="fas fa-circle-check"></i></div>
        <div>
            <div class="stat-mini-label">Active</div>
            <div class="stat-mini-value"><?php echo e(isset($ads) ? $ads->where('status', 'active')->count() : '—'); ?></div>
        </div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-icon" style="background:#fff7ed; color:#b45309;"><i class="fas fa-eye"></i></div>
        <div>
            <div class="stat-mini-label">Total Impressions</div>
            <div class="stat-mini-value">—</div>
        </div>
    </div>
    <div class="stat-mini">
        <div class="stat-mini-icon" style="background:#fdf4ff; color:#7c3aed;"><i class="fas fa-arrow-pointer"></i></div>
        <div>
            <div class="stat-mini-label">Total Clicks</div>
            <div class="stat-mini-value">—</div>
        </div>
    </div>
</div>


<div class="table-card">
    <div class="table-card-header">
        <h2>All Campaigns</h2>
        <div class="filter-tabs">
            <a href="<?php echo e(route('ads.index')); ?>" class="filter-tab <?php echo e(!request('status') ? 'active' : ''); ?>">All</a>
            <a href="<?php echo e(route('ads.index', ['status' => 'active'])); ?>" class="filter-tab <?php echo e(request('status') === 'active' ? 'active' : ''); ?>">Active</a>
            <a href="<?php echo e(route('ads.index', ['status' => 'pending'])); ?>" class="filter-tab <?php echo e(request('status') === 'pending' ? 'active' : ''); ?>">Pending</a>
            <a href="<?php echo e(route('ads.index', ['status' => 'ended'])); ?>" class="filter-tab <?php echo e(request('status') === 'ended' ? 'active' : ''); ?>">Ended</a>
        </div>
    </div>

    <?php if(isset($ads) && $ads->count() > 0): ?>
        <div style="overflow-x:auto;">
            <table class="ads-table">
                <thead>
                    <tr>
                        <th>Ad</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Period</th>
                        <th class="stats-col">Impressions</th>
                        <th class="stats-col">Clicks</th>
                        <th>Budget</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $ads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <div class="ad-title-cell">
                                <div class="ad-thumb">
                                    <?php if($ad->image): ?>
                                        <img src="<?php echo e(asset('storage/' . $ad->image)); ?>" alt="<?php echo e($ad->title); ?>">
                                    <?php else: ?>
                                        <i class="fas fa-image"></i>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <div class="ad-title"><?php echo e($ad->title); ?></div>
                                    <div class="ad-target"><?php echo e($ad->target_url); ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="type-badge type-<?php echo e($ad->type); ?>">
                                <?php if($ad->type === 'banner'): ?><i class="fas fa-rectangle-wide"></i><?php elseif($ad->type === 'sidebar'): ?><i class="fas fa-sidebar"></i><?php else: ?><i class="fas fa-star"></i><?php endif; ?>
                                <?php echo e(ucfirst($ad->type)); ?>

                            </span>
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo e($ad->status ?? 'pending'); ?>">
                                <span class="status-dot dot-<?php echo e($ad->status ?? 'pending'); ?>"></span>
                                <?php echo e(ucfirst($ad->status ?? 'pending')); ?>

                            </span>
                        </td>
                        <td>
                            <div style="font-size:.8rem; color:var(--dark-600);"><?php echo e(\Carbon\Carbon::parse($ad->start_date)->format('d M Y')); ?></div>
                            <div style="font-size:.75rem; color:var(--gray);">to <?php echo e(\Carbon\Carbon::parse($ad->end_date)->format('d M Y')); ?></div>
                        </td>
                        <td class="stats-col">
                            <div class="val"><?php echo e(number_format($ad->impressions ?? 0)); ?></div>
                        </td>
                        <td class="stats-col">
                            <div class="val"><?php echo e(number_format($ad->clicks ?? 0)); ?></div>
                            <?php if(($ad->impressions ?? 0) > 0): ?>
                                <div style="font-size:.75rem; color:var(--gray);"><?php echo e(number_format((($ad->clicks ?? 0) / $ad->impressions) * 100, 2)); ?>% CTR</div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="budget-bar-wrap">
                                <div style="font-size:.82rem; font-weight:600; color:var(--dark);">₹<?php echo e(number_format($ad->budget, 0)); ?></div>
                                <div class="budget-bar-bg">
                                    <div class="budget-bar-fill" style="width: <?php echo e(min(100, ($ad->spent ?? 0) / max(1, $ad->budget) * 100)); ?>%"></div>
                                </div>
                                <div class="budget-text">₹<?php echo e(number_format($ad->spent ?? 0, 0)); ?> spent</div>
                            </div>
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="<?php echo e(route('ads.edit', $ad->id)); ?>" class="action-btn" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <a href="<?php echo e(route('ads.show', $ad->id)); ?>" class="action-btn" title="View Stats">
                                    <i class="fas fa-chart-bar"></i>
                                </a>
                                <form method="POST" action="<?php echo e(route('ads.destroy', $ad->id)); ?>" onsubmit="return confirm('Delete this ad? This action cannot be undone.')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="action-btn danger" title="Delete">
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

        
        <?php if($ads->hasPages()): ?>
            <div style="padding:16px 20px; border-top:1px solid var(--gray-100);">
                <?php echo e($ads->links()); ?>

            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="empty-state">
            <div class="empty-state-icon"><i class="fas fa-rectangle-ad"></i></div>
            <h3>No ad campaigns yet</h3>
            <p>Create your first advertisement to start promoting your business to thousands of visitors on Adsonrent.</p>
            <a href="<?php echo e(route('ads.create')); ?>" class="btn-primary" style="display:inline-flex;">
                <i class="fas fa-plus"></i> Create Your First Ad
            </a>
        </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/ads/index.blade.php ENDPATH**/ ?>