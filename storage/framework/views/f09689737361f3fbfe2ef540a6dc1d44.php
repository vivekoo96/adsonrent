<?php $__env->startSection('title', 'Payments & Billing'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">Payment History</div>
    
    <?php if($payments->count() > 0): ?>
    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Amount</th>
                    <th>Type</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($payment->created_at->format('M d, Y H:i')); ?></td>
                    <td>
                        <?php if($payment->payment_type === 'membership'): ?>
                            Membership Renewal
                        <?php elseif($payment->payment_type === 'listing_featured'): ?>
                            Feature Listing
                        <?php elseif($payment->payment_type === 'ad_boost'): ?>
                            Ad Boost
                        <?php else: ?>
                            <?php echo e(ucfirst($payment->payment_type)); ?>

                        <?php endif; ?>
                    </td>
                    <td style="font-weight: 600; color: var(--color-primary);">$<?php echo e(number_format($payment->amount, 2)); ?></td>
                    <td><?php echo e(ucfirst($payment->payment_type)); ?></td>
                    <td>
                        <?php if($payment->status === 'completed'): ?>
                            <span class="badge badge-success">Completed</span>
                        <?php elseif($payment->status === 'pending'): ?>
                            <span class="badge badge-warning">Pending</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Failed</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div style="text-align: center; padding: 2rem; color: var(--color-gray);">
        <i class="fas fa-receipt" style="font-size: 2rem; margin-bottom: 1rem; display: block;"></i>
        <p>No payment history yet</p>
    </div>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">Invoice Details</div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
        <div>
            <div style="font-size: 0.875rem; color: var(--color-gray); margin-bottom: 0.5rem;">Total Spent</div>
            <div style="font-size: 1.5rem; font-weight: 700; color: var(--color-primary);">
                $<?php echo e(number_format($payments->where('status', 'completed')->sum('amount'), 2)); ?>

            </div>
        </div>
        <div>
            <div style="font-size: 0.875rem; color: var(--color-gray); margin-bottom: 0.5rem;">Transactions</div>
            <div style="font-size: 1.5rem; font-weight: 700;">
                <?php echo e($payments->where('status', 'completed')->count()); ?>

            </div>
        </div>
        <div>
            <div style="font-size: 0.875rem; color: var(--color-gray); margin-bottom: 0.5rem;">Pending Payments</div>
            <div style="font-size: 1.5rem; font-weight: 700; color: var(--color-warning);">
                <?php echo e($payments->where('status', 'pending')->count()); ?>

            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Available Actions</div>
    
    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <a href="<?php echo e(route('subscription.plans')); ?>" class="btn btn-primary">
            <i class="fas fa-arrow-up"></i> Upgrade Plan
        </a>
        <?php if(auth()->user()->listings()->count() > 0): ?>
        <a href="<?php echo e(route('listings.index')); ?>" class="btn btn-primary">
            <i class="fas fa-star"></i> Feature a Listing
        </a>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/dashboard/payments.blade.php ENDPATH**/ ?>