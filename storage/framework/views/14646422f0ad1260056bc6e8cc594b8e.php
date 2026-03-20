<?php $__env->startSection('title', 'Payment #' . $payment->id); ?>

<?php $__env->startSection('content'); ?>

<div class="content-header">
    <div>
        <div class="content-title">Payment #<?php echo e($payment->id); ?></div>
        <div class="content-subtitle">Transaction details</div>
    </div>
    <a href="<?php echo e(route('admin.payments.index')); ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Payments
    </a>
</div>

<div class="two-col">

    
    <div class="card">
        <div class="card-header">
            <span class="section-title" style="margin:0;border:none;padding:0;">
                <i class="fas fa-receipt" style="color:#3b82f6;"></i> Payment Details
            </span>
        </div>
        <div class="card-body">
            <div class="detail-grid" style="grid-template-columns:1fr;">

                <div class="detail-item">
                    <div class="detail-label">Transaction ID</div>
                    <div class="detail-value" style="font-family:monospace;"><?php echo e($payment->transaction_id ?? '—'); ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Amount</div>
                    <div class="detail-value" style="font-size:1.375rem;font-weight:800;color:#16a34a;">
                        &#8377;<?php echo e(number_format($payment->amount, 2)); ?>

                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        <?php
                            $statusBadge = [
                                'completed' => 'badge-success',
                                'pending'   => 'badge-warning',
                                'failed'    => 'badge-danger',
                            ];
                            $badgeClass = $statusBadge[$payment->status] ?? 'badge-gray';
                        ?>
                        <span class="badge <?php echo e($badgeClass); ?>" style="text-transform:capitalize;font-size:.875rem;">
                            <?php echo e($payment->status); ?>

                        </span>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Payment Gateway</div>
                    <div class="detail-value" style="text-transform:capitalize;"><?php echo e($payment->gateway ?? '—'); ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Gateway Order ID</div>
                    <div class="detail-value" style="font-family:monospace;font-size:.875rem;"><?php echo e($payment->gateway_order_id ?? '—'); ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Gateway Payment ID</div>
                    <div class="detail-value" style="font-family:monospace;font-size:.875rem;"><?php echo e($payment->gateway_payment_id ?? '—'); ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Currency</div>
                    <div class="detail-value"><?php echo e(strtoupper($payment->currency ?? 'INR')); ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Date &amp; Time</div>
                    <div class="detail-value"><?php echo e($payment->created_at->format('d M Y, H:i:s')); ?></div>
                </div>

                <?php if($payment->updated_at && $payment->updated_at != $payment->created_at): ?>
                    <div class="detail-item">
                        <div class="detail-label">Last Updated</div>
                        <div class="detail-value"><?php echo e($payment->updated_at->format('d M Y, H:i:s')); ?></div>
                    </div>
                <?php endif; ?>

                <?php if($payment->notes): ?>
                    <div class="detail-item">
                        <div class="detail-label">Notes</div>
                        <div class="detail-value"><?php echo e($payment->notes); ?></div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    
    <div style="display:flex;flex-direction:column;gap:1.5rem;">

        
        <div class="card">
            <div class="card-header">
                <span class="section-title" style="margin:0;border:none;padding:0;">
                    <i class="fas fa-user" style="color:#64748b;"></i> Customer
                </span>
            </div>
            <div class="card-body">
                <?php if($payment->user): ?>
                    <div class="detail-grid" style="grid-template-columns:1fr;">

                        <div class="detail-item">
                            <div class="detail-label">Name</div>
                            <div class="detail-value">
                                <a href="<?php echo e(route('admin.users.show', $payment->user)); ?>" style="color:#3b82f6;text-decoration:none;">
                                    <?php echo e($payment->user->name); ?>

                                </a>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Email</div>
                            <div class="detail-value">
                                <a href="mailto:<?php echo e($payment->user->email); ?>" style="color:#3b82f6;text-decoration:none;">
                                    <?php echo e($payment->user->email); ?>

                                </a>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Phone</div>
                            <div class="detail-value"><?php echo e($payment->user->phone ?? '—'); ?></div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Joined</div>
                            <div class="detail-value"><?php echo e($payment->user->created_at->format('d M Y')); ?></div>
                        </div>

                    </div>
                <?php else: ?>
                    <p style="color:#94a3b8;margin:0;">User not found (may have been deleted).</p>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="card">
            <div class="card-header">
                <span class="section-title" style="margin:0;border:none;padding:0;">
                    <i class="fas fa-layer-group" style="color:#64748b;"></i> Membership Plan
                </span>
            </div>
            <div class="card-body">
                <?php if($payment->membershipPlan): ?>
                    <div class="detail-grid" style="grid-template-columns:1fr;">

                        <div class="detail-item">
                            <div class="detail-label">Plan Name</div>
                            <div class="detail-value" style="font-weight:700;"><?php echo e($payment->membershipPlan->name); ?></div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Price</div>
                            <div class="detail-value">&#8377;<?php echo e(number_format($payment->membershipPlan->price, 2)); ?></div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Duration</div>
                            <div class="detail-value">
                                <?php if($payment->membershipPlan->is_lifetime): ?>
                                    <span class="badge badge-info">Lifetime</span>
                                <?php elseif($payment->membershipPlan->duration_days): ?>
                                    <?php echo e($payment->membershipPlan->duration_days); ?> days
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">Max Listings</div>
                            <div class="detail-value">
                                <?php echo e($payment->membershipPlan->max_listings
                                    ? number_format($payment->membershipPlan->max_listings)
                                    : 'Unlimited'); ?>

                            </div>
                        </div>

                    </div>
                <?php else: ?>
                    <p style="color:#94a3b8;margin:0;">Plan not found (may have been deleted).</p>
                <?php endif; ?>
            </div>
        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/admin/payments/show.blade.php ENDPATH**/ ?>