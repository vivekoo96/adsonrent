<?php $__env->startSection('title', 'Payment History'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .page-header { margin-bottom: 24px; }
    .page-header h1 { font-size: 1.4rem; font-weight: 700; color: var(--dark); }
    .page-header p  { font-size: .875rem; color: var(--gray); margin-top: 4px; }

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
    }

    .table-card-header h2 { font-size: .9rem; font-weight: 600; color: var(--dark); }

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

    .badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 99px;
        font-size: .75rem;
        font-weight: 600;
    }

    .badge-success  { background: #ecfdf5; color: #065f46; }
    .badge-pending  { background: #fffbeb; color: #92400e; }
    .badge-failed   { background: #fef2f2; color: #991b1b; }
    .badge-refunded { background: var(--gray-100); color: var(--gray); }

    .empty-state {
        padding: 56px 32px;
        text-align: center;
    }

    .empty-icon {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: var(--gray-100);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: var(--gray-400);
        margin: 0 auto 16px;
    }

    .empty-state h2 { font-size: 1.1rem; font-weight: 700; color: var(--dark); margin-bottom: 6px; }
    .empty-state p  { font-size: .875rem; color: var(--gray); }

    /* Summary cards */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .summary-card {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        padding: 20px;
        box-shadow: var(--shadow-sm);
    }

    .summary-label { font-size: .78rem; color: var(--gray); font-weight: 600; text-transform: uppercase; letter-spacing: .04em; margin-bottom: 8px; }
    .summary-value { font-size: 1.5rem; font-weight: 800; color: var(--dark); }

    @media (max-width: 768px) {
        .summary-grid { grid-template-columns: 1fr; }
        .data-table .hide-mobile { display: none; }
        .data-table td, .data-table th { padding: 10px 12px; }
    }
</style>

<div class="page-header">
    <h1>Payment History</h1>
    <p>View all your past transactions and membership payments.</p>
</div>

<?php
    $totalPaid   = $payments->where('status', 'completed')->sum('amount');
    $lastPayment = $payments->where('status', 'completed')->sortByDesc('paid_at')->first();
?>


<div class="summary-grid">
    <div class="summary-card">
        <div class="summary-label">Total Paid</div>
        <div class="summary-value">&#8377;<?php echo e(number_format($totalPaid, 2)); ?></div>
    </div>
    <div class="summary-card">
        <div class="summary-label">Total Transactions</div>
        <div class="summary-value"><?php echo e($payments->count()); ?></div>
    </div>
    <div class="summary-card">
        <div class="summary-label">Last Payment</div>
        <div class="summary-value" style="font-size:1rem;">
            <?php if($lastPayment): ?>
                <?php echo e($lastPayment->paid_at ? $lastPayment->paid_at->format('d M Y') : $lastPayment->created_at->format('d M Y')); ?>

            <?php else: ?>
                —
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="table-card">
    <div class="table-card-header">
        <h2>All Transactions</h2>
        <span style="font-size:.8rem; color:var(--gray);"><?php echo e($payments->count()); ?> records</span>
    </div>

    <?php if($payments->isEmpty()): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-receipt"></i></div>
            <h2>No Payments Yet</h2>
            <p>Your payment history will appear here after you upgrade your plan.</p>
        </div>
    <?php else: ?>
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Plan / Type</th>
                        <th>Amount</th>
                        <th class="hide-mobile">Gateway</th>
                        <th class="hide-mobile">Transaction ID</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <div style="font-weight:600; color:var(--dark);">
                                <?php if($payment->membershipPlan): ?>
                                    <?php echo e($payment->membershipPlan->name); ?>

                                <?php elseif($payment->payment_type): ?>
                                    <?php echo e(ucfirst(str_replace('_', ' ', $payment->payment_type))); ?>

                                <?php else: ?>
                                    Payment
                                <?php endif; ?>
                            </div>
                            <?php if($payment->payment_type): ?>
                                <div style="font-size:.75rem; color:var(--gray);"><?php echo e(ucfirst($payment->payment_type)); ?></div>
                            <?php endif; ?>
                        </td>
                        <td style="font-weight:700; color:var(--dark);">
                            &#8377;<?php echo e(number_format($payment->amount, 2)); ?>

                            <?php if($payment->currency && $payment->currency !== 'INR'): ?>
                                <span style="font-size:.75rem; color:var(--gray);"><?php echo e($payment->currency); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="hide-mobile" style="color:var(--dark-600); text-transform:capitalize;">
                            <?php echo e($payment->gateway ?? '—'); ?>

                        </td>
                        <td class="hide-mobile">
                            <?php if($payment->transaction_id): ?>
                                <code style="font-size:.78rem; background:var(--gray-100); padding:2px 8px; border-radius:4px; color:var(--dark-600);">
                                    <?php echo e(Str::limit($payment->transaction_id, 20)); ?>

                                </code>
                            <?php else: ?>
                                <span style="color:var(--gray);">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                                $st = $payment->status;
                                $bc = match($st) {
                                    'completed', 'paid', 'success' => 'badge-success',
                                    'pending'   => 'badge-pending',
                                    'failed'    => 'badge-failed',
                                    'refunded'  => 'badge-refunded',
                                    default     => 'badge-pending',
                                };
                            ?>
                            <span class="badge <?php echo e($bc); ?>"><?php echo e(ucfirst($st)); ?></span>
                        </td>
                        <td style="color:var(--gray); font-size:.8rem; white-space:nowrap;">
                            <?php echo e($payment->paid_at ? $payment->paid_at->format('d M Y') : $payment->created_at->format('d M Y')); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/dashboard/payments.blade.php ENDPATH**/ ?>