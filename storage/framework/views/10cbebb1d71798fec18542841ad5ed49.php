<?php $__env->startSection('title', 'Reports & Spam'); ?>
<?php $__env->startSection('content'); ?>
<div class="content-header">
    <div>
        <h1 class="content-title">Reports & Spam Alerts</h1>
        <p class="content-subtitle">Review user-submitted reports <?php if($pendingCount > 0): ?>— <span style="color:#ef4444;font-weight:700;"><?php echo e($pendingCount); ?> pending</span><?php endif; ?></p>
    </div>
</div>
<form method="GET" style="display:flex;gap:.75rem;margin-bottom:1.5rem;">
    <select name="status" class="form-control" style="width:160px;" onchange="this.form.submit()">
        <option value="pending"  <?php echo e(request('status','pending')=='pending'  ?'selected':''); ?>>Pending</option>
        <option value="resolved" <?php echo e(request('status')=='resolved'?'selected':''); ?>>Resolved</option>
        <option value="dismissed"<?php echo e(request('status')=='dismissed'?'selected':''); ?>>Dismissed</option>
        <option value=""         <?php echo e(request()->has('status')&&request('status')===''?'selected':''); ?>>All</option>
    </select>
    <select name="reason" class="form-control" style="width:180px;" onchange="this.form.submit()">
        <option value="">All Reasons</option>
        <option value="spam"          <?php echo e(request('reason')=='spam'?'selected':''); ?>>Spam</option>
        <option value="inappropriate" <?php echo e(request('reason')=='inappropriate'?'selected':''); ?>>Inappropriate</option>
        <option value="fake"          <?php echo e(request('reason')=='fake'?'selected':''); ?>>Fake</option>
        <option value="scam"          <?php echo e(request('reason')=='scam'?'selected':''); ?>>Scam</option>
        <option value="other"         <?php echo e(request('reason')=='other'?'selected':''); ?>>Other</option>
    </select>
</form>
<?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>
<div class="card"><div class="card-body" style="padding:0;">
<?php if($reports->count() > 0): ?>
<table class="table">
<thead><tr><th>#</th><th>Item</th><th>Reason</th><th>Reporter</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
<?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
<td style="color:#64748b;font-size:.8rem;"><?php echo e($report->id); ?></td>
<td><div style="font-size:.875rem;font-weight:600;"><?php echo e(class_basename($report->reportable_type ?? '')); ?> #<?php echo e($report->reportable_id); ?></div><div style="font-size:.8rem;color:#64748b;max-width:260px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo e($report->description); ?></div></td>
<td><span class="badge badge-warning"><?php echo e(ucfirst($report->reason)); ?></span></td>
<td style="font-size:.875rem;"><?php echo e($report->reporter->name ?? 'Guest'); ?></td>
<td style="font-size:.8rem;color:#64748b;"><?php echo e($report->created_at->diffForHumans()); ?></td>
<td><span class="badge <?php echo e($report->status==='pending'?'badge-warning':($report->status==='resolved'?'badge-success':'badge-gray')); ?>"><?php echo e(ucfirst($report->status)); ?></span></td>
<td><?php if($report->status==='pending'): ?>
<div style="display:flex;gap:.5rem;">
<form method="POST" action="<?php echo e(route('admin.reports.resolve',$report)); ?>"><?php echo csrf_field(); ?><button class="btn btn-success btn-sm"><i class="fas fa-check"></i> Resolve</button></form>
<form method="POST" action="<?php echo e(route('admin.reports.dismiss',$report)); ?>"><?php echo csrf_field(); ?><button class="btn btn-secondary btn-sm"><i class="fas fa-times"></i> Dismiss</button></form>
</div>
<?php else: ?><span style="font-size:.8rem;color:#64748b;"><?php echo e($report->reviewed_at?->diffForHumans()); ?></span><?php endif; ?></td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody></table>
<div style="padding:1rem;"><?php echo e($reports->withQueryString()->links()); ?></div>
<?php else: ?>
<div style="text-align:center;padding:4rem;color:#64748b;"><i class="fas fa-flag" style="font-size:2rem;opacity:.3;display:block;margin-bottom:1rem;"></i><p style="font-weight:600;">No reports found.</p></div>
<?php endif; ?>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/admin/reports/index.blade.php ENDPATH**/ ?>