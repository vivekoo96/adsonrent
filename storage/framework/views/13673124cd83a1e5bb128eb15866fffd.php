<?php $__env->startSection('title', 'My Ads'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">My Ad Campaigns</h1>
            <p class="text-sm text-gray-500">Promote your listings to reach more customers.</p>
        </div>
        <a href="<?php echo e(route('ads.create')); ?>" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow transition duration-150 ease-in-out">
            <i class="fas fa-plus mr-2"></i> Create New Ad
        </a>
    </div>

    <?php if($ads->count() > 0): ?>
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-gray-600 font-semibold text-sm">
                <tr>
                    <th class="p-4">Ad Campaign</th>
                    <th class="p-4">Type</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Performance</th>
                    <th class="p-4">Expires</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php $__currentLoopData = $ads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded bg-gray-100 flex items-center justify-center overflow-hidden">
                                <?php if($ad->image): ?>
                                    <img src="<?php echo e(asset('storage/' . $ad->image)); ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <i class="fas fa-ad text-gray-400 text-lg"></i>
                                <?php endif; ?>
                            </div>
                            <div>
                                <div class="font-medium text-gray-800"><?php echo e($ad->title); ?></div>
                                <div class="text-xs text-gray-500">ID: #<?php echo e($ad->id); ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="p-4">
                        <span class="px-2 py-1 bg-blue-50 text-blue-600 rounded text-xs font-semibold uppercase">
                            <?php echo e(str_replace('_', ' ', $ad->ad_type)); ?>

                        </span>
                    </td>
                    <td class="p-4">
                        <?php if($ad->status === 'active'): ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span> Active
                            </span>
                        <?php elseif($ad->status === 'pending'): ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-600"></span> Pending Review
                            </span>
                        <?php elseif($ad->status === 'rejected'): ?>
                             <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span> Rejected
                            </span>
                        <?php else: ?>
                            <span class="text-gray-500 text-sm"><?php echo e(ucfirst($ad->status)); ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="p-4">
                        <div class="text-sm">
                            <div><i class="fas fa-eye text-gray-400"></i> <?php echo e(number_format($ad->impressions_count)); ?> Views</div>
                            <div><i class="fas fa-mouse-pointer text-gray-400"></i> <?php echo e(number_format($ad->clicks_count)); ?> Clicks</div>
                        </div>
                    </td>
                    <td class="p-4 text-sm text-gray-600">
                        <?php echo e($ad->expires_at->format('M d, Y')); ?>

                    </td>
                    <td class="p-4">
                        <form action="<?php echo e(route('ads.destroy', $ad)); ?>" method="POST" onsubmit="return confirm('Delete this ad?');">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="text-center py-12 bg-white rounded-lg border border-dashed border-gray-300">
        <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-bullhorn text-blue-500 text-2xl"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900">No Ads Yet</h3>
        <p class="text-gray-500 mb-6">Create your first ad campaign to boost your sales.</p>
        <a href="<?php echo e(route('ads.create')); ?>" class="btn btn-primary">Start Campaign</a>
    </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/ads/index.blade.php ENDPATH**/ ?>