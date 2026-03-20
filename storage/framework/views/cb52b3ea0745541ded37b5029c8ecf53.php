<?php $__env->startSection('title', 'Business: ' . $businessProfile->business_name); ?>

<?php $__env->startSection('content'); ?>
<?php
    $services = is_array($businessProfile->services) ? $businessProfile->services : (json_decode($businessProfile->services, true) ?? []);
    $gallery = is_array($businessProfile->gallery) ? $businessProfile->gallery : (json_decode($businessProfile->gallery, true) ?? []);
?>
<div class="content-header">
    <div>
        <div style="font-size:.875rem;color:#64748b;margin-bottom:.375rem;">
            <a href="<?php echo e(route('admin.business-profiles.index')); ?>" style="color:#3b82f6;text-decoration:none;">Business Profiles</a>
            <span style="margin:0 .375rem;">›</span>
            <span><?php echo e($businessProfile->business_name); ?></span>
        </div>
        <div class="content-title"><?php echo e($businessProfile->business_name); ?></div>
        <div style="display:flex;gap:.5rem;margin-top:.5rem;flex-wrap:wrap;">
            <?php if($businessProfile->status === 'active'): ?>
                <span class="badge badge-success">Active</span>
            <?php elseif($businessProfile->status === 'pending'): ?>
                <span class="badge badge-warning">Pending Review</span>
            <?php elseif($businessProfile->status === 'suspended'): ?>
                <span class="badge badge-danger">Suspended</span>
            <?php elseif($businessProfile->status === 'rejected'): ?>
                <span class="badge badge-danger">Rejected</span>
            <?php else: ?>
                <span class="badge badge-gray"><?php echo e(ucfirst($businessProfile->status)); ?></span>
            <?php endif; ?>
            <?php if($businessProfile->is_verified): ?>
                <span class="badge badge-info"><i class="fas fa-check-circle"></i> Verified</span>
            <?php endif; ?>
            <?php if($businessProfile->business_type): ?>
                <span class="badge badge-gray"><?php echo e($businessProfile->business_type); ?></span>
            <?php endif; ?>
        </div>
    </div>
    <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
        <?php if($businessProfile->is_verified): ?>
            <form method="POST" action="<?php echo e(route('admin.business-profiles.unverify', $businessProfile)); ?>" style="display:inline;">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-secondary">
                    <i class="fas fa-times-circle"></i> Remove Verification
                </button>
            </form>
        <?php else: ?>
            <form method="POST" action="<?php echo e(route('admin.business-profiles.verify', $businessProfile)); ?>" style="display:inline;">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-info">
                    <i class="fas fa-check-circle"></i> Verify Business
                </button>
            </form>
        <?php endif; ?>

        <?php if($businessProfile->status === 'suspended'): ?>
            <form method="POST" action="<?php echo e(route('admin.business-profiles.activate', $businessProfile)); ?>" style="display:inline;">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-success"><i class="fas fa-play-circle"></i> Activate</button>
            </form>
        <?php else: ?>
            <form method="POST" action="<?php echo e(route('admin.business-profiles.suspend', $businessProfile)); ?>" style="display:inline;"
                onsubmit="return confirm('Suspend <?php echo e(addslashes($businessProfile->business_name)); ?>? It will no longer appear in public listings.')">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-warning"><i class="fas fa-pause-circle"></i> Suspend</button>
            </form>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('admin.business-profiles.destroy', $businessProfile)); ?>" style="display:inline;"
            onsubmit="return confirm('Permanently delete <?php echo e(addslashes($businessProfile->business_name)); ?>? All listings under this business will also be affected. This cannot be undone.')">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Delete</button>
        </form>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;align-items:start;">

    
    <div>

        
        <?php if($businessProfile->cover_image): ?>
        <div style="border-radius:12px;overflow:hidden;margin-bottom:1.5rem;border:1px solid #e2e8f0;max-height:240px;">
            <img src="<?php echo e(asset('storage/' . $businessProfile->cover_image)); ?>" alt="Cover"
                style="width:100%;height:240px;object-fit:cover;"
                onerror="this.parentElement.style.display='none'">
        </div>
        <?php endif; ?>

        
        <div class="card" style="margin-bottom:1.5rem;">
            <div class="card-header">
                <div style="font-weight:700;color:#1e293b;"><i class="fas fa-building" style="color:#10b981;margin-right:.5rem;"></i>Business Information</div>
            </div>
            <div class="card-body">
                <div class="detail-grid" style="margin-bottom:1.25rem;">
                    <div class="detail-item">
                        <div class="detail-label">Business Name</div>
                        <div class="detail-value"><?php echo e($businessProfile->business_name); ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Business Type</div>
                        <div class="detail-value"><?php echo e($businessProfile->business_type ?? '—'); ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Years in Business</div>
                        <div class="detail-value"><?php echo e($businessProfile->years_in_business ? $businessProfile->years_in_business . ' years' : '—'); ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Email</div>
                        <div class="detail-value"><?php echo e($businessProfile->email ?? '—'); ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Phone</div>
                        <div class="detail-value"><?php echo e($businessProfile->phone ?? '—'); ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Website</div>
                        <div class="detail-value">
                            <?php if($businessProfile->website): ?>
                                <a href="<?php echo e($businessProfile->website); ?>" target="_blank" style="color:#3b82f6;text-decoration:none;"><?php echo e($businessProfile->website); ?></a>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Completeness Score</div>
                        <div class="detail-value">
                            <?php if($businessProfile->completeness_score !== null): ?>
                                <div style="display:flex;align-items:center;gap:.5rem;">
                                    <span style="font-weight:800;color:#3b82f6;"><?php echo e($businessProfile->completeness_score); ?>%</span>
                                    <div style="flex:1;background:#f1f5f9;border-radius:9999px;height:6px;overflow:hidden;min-width:80px;">
                                        <div style="background:linear-gradient(135deg,#3b82f6,#8b5cf6);height:100%;width:<?php echo e($businessProfile->completeness_score); ?>%;"></div>
                                    </div>
                                </div>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">AI Visibility Score</div>
                        <div class="detail-value"><?php echo e($businessProfile->ai_visibility_score !== null ? $businessProfile->ai_visibility_score . '/100' : '—'); ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Created</div>
                        <div class="detail-value"><?php echo e($businessProfile->created_at->format('d M Y, h:i A')); ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Last Updated</div>
                        <div class="detail-value"><?php echo e($businessProfile->updated_at->format('d M Y, h:i A')); ?></div>
                    </div>
                    <?php if($businessProfile->approved_at): ?>
                    <div class="detail-item">
                        <div class="detail-label">Approved At</div>
                        <div class="detail-value"><?php echo e($businessProfile->approved_at->format('d M Y, h:i A')); ?></div>
                    </div>
                    <?php endif; ?>
                </div>

                
                <?php if($businessProfile->description): ?>
                <div style="padding-top:1.25rem;border-top:1px solid #e2e8f0;">
                    <div class="detail-label">About / Description</div>
                    <div style="margin-top:.5rem;font-size:.9375rem;color:#374151;line-height:1.6;white-space:pre-wrap;"><?php echo e($businessProfile->description); ?></div>
                </div>
                <?php endif; ?>

                
                <?php if(count($services) > 0): ?>
                <div style="padding-top:1.25rem;border-top:1px solid #e2e8f0;margin-top:1.25rem;">
                    <div class="detail-label">Services</div>
                    <div style="display:flex;gap:.375rem;flex-wrap:wrap;margin-top:.5rem;">
                        <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span style="background:#f0f9ff;color:#0284c7;padding:.2rem .6rem;border-radius:9999px;font-size:.8125rem;"><?php echo e($service); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="card" style="margin-bottom:1.5rem;">
            <div class="card-header">
                <div style="font-weight:700;color:#1e293b;"><i class="fas fa-map-marker-alt" style="color:#ef4444;margin-right:.5rem;"></i>Location</div>
            </div>
            <div class="card-body">
                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-label">Address</div>
                        <div class="detail-value"><?php echo e($businessProfile->address ?? '—'); ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">City</div>
                        <div class="detail-value"><?php echo e($businessProfile->city ?? '—'); ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">State</div>
                        <div class="detail-value"><?php echo e($businessProfile->state ?? '—'); ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Country</div>
                        <div class="detail-value"><?php echo e($businessProfile->country ?? '—'); ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Postal Code</div>
                        <div class="detail-value"><?php echo e($businessProfile->postal_code ?? '—'); ?></div>
                    </div>
                </div>
            </div>
        </div>

        
        <?php
            $socialLinks = [
                'WhatsApp'  => ['icon' => 'fab fa-whatsapp',  'color' => '#25d366', 'url' => $businessProfile->whatsapp_link],
                'Facebook'  => ['icon' => 'fab fa-facebook',  'color' => '#1877f2', 'url' => $businessProfile->facebook_link],
                'Instagram' => ['icon' => 'fab fa-instagram', 'color' => '#e1306c', 'url' => $businessProfile->instagram_link],
                'LinkedIn'  => ['icon' => 'fab fa-linkedin',  'color' => '#0a66c2', 'url' => $businessProfile->linkedin_link],
                'Twitter'   => ['icon' => 'fab fa-twitter',   'color' => '#1da1f2', 'url' => $businessProfile->twitter_link],
            ];
            $hasSocial = collect($socialLinks)->filter(fn($s) => !empty($s['url']))->count() > 0;
        ?>
        <?php if($hasSocial): ?>
        <div class="card" style="margin-bottom:1.5rem;">
            <div class="card-header">
                <div style="font-weight:700;color:#1e293b;"><i class="fas fa-share-alt" style="color:#8b5cf6;margin-right:.5rem;"></i>Social Links</div>
            </div>
            <div class="card-body">
                <div style="display:flex;flex-wrap:wrap;gap:.75rem;">
                    <?php $__currentLoopData = $socialLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $social): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(!empty($social['url'])): ?>
                            <a href="<?php echo e($social['url']); ?>" target="_blank"
                                style="display:flex;align-items:center;gap:.5rem;padding:.5rem 1rem;border-radius:8px;background:#f8fafc;border:1px solid #e2e8f0;color:<?php echo e($social['color']); ?>;text-decoration:none;font-size:.875rem;font-weight:600;">
                                <i class="<?php echo e($social['icon']); ?>"></i> <?php echo e($name); ?>

                            </a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        
        <div class="card">
            <div class="card-header">
                <div style="font-weight:700;color:#1e293b;"><i class="fas fa-list" style="color:#8b5cf6;margin-right:.5rem;"></i>Listings (<?php echo e($businessProfile->listings->count()); ?>)</div>
                <?php if($businessProfile->listings->count() > 0): ?>
                    <a href="<?php echo e(route('admin.listings.index')); ?>" class="btn btn-secondary btn-sm">View All</a>
                <?php endif; ?>
            </div>
            <?php if($businessProfile->listings->count() > 0): ?>
            <div style="overflow-x:auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Featured</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $businessProfile->listings->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td style="font-weight:500;color:#1e293b;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo e($listing->title); ?></td>
                            <td>
                                <?php if($listing->status === 'active'): ?>       <span class="badge badge-success">Active</span>
                                <?php elseif($listing->status === 'pending'): ?>  <span class="badge badge-warning">Pending</span>
                                <?php elseif($listing->status === 'rejected'): ?> <span class="badge badge-danger">Rejected</span>
                                <?php else: ?> <span class="badge badge-gray"><?php echo e(ucfirst($listing->status)); ?></span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align:center;"><?php echo e($listing->is_featured ? '⭐' : '—'); ?></td>
                            <td style="white-space:nowrap;"><?php echo e($listing->price ? '₹' . number_format($listing->price, 2) : '—'); ?></td>
                            <td>
                                <a href="<?php echo e(route('admin.listings.show', $listing)); ?>" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php if($businessProfile->listings->count() > 10): ?>
                        <tr>
                            <td colspan="5" style="text-align:center;padding:.75rem;color:#64748b;font-size:.875rem;">
                                And <?php echo e($businessProfile->listings->count() - 10); ?> more...
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="card-body" style="color:#94a3b8;font-size:.875rem;">No listings yet.</div>
            <?php endif; ?>
        </div>

    </div>

    
    <div>

        
        <div class="card" style="margin-bottom:1.5rem;">
            <div class="card-body" style="text-align:center;padding:1.5rem;">
                <?php if($businessProfile->logo): ?>
                    <img src="<?php echo e(asset('storage/' . $businessProfile->logo)); ?>" alt="Logo"
                        style="width:80px;height:80px;border-radius:12px;object-fit:cover;border:2px solid #e2e8f0;margin-bottom:1rem;"
                        onerror="this.style.display='none'">
                <?php else: ?>
                    <div style="width:80px;height:80px;border-radius:12px;background:linear-gradient(135deg,#10b981,#3b82f6);display:flex;align-items:center;justify-content:center;color:white;font-weight:800;font-size:2rem;margin:0 auto 1rem;">
                        <?php echo e(strtoupper(substr($businessProfile->business_name, 0, 1))); ?>

                    </div>
                <?php endif; ?>
                <div style="font-weight:800;color:#1e293b;font-size:1.125rem;margin-bottom:.25rem;"><?php echo e($businessProfile->business_name); ?></div>
                <div style="font-size:.875rem;color:#64748b;"><?php echo e($businessProfile->business_type ?? ''); ?></div>
            </div>
        </div>

        
        <div class="card" style="margin-bottom:1.5rem;">
            <div class="card-header">
                <div style="font-weight:700;color:#1e293b;"><i class="fas fa-user" style="color:#3b82f6;margin-right:.5rem;"></i>Owner</div>
            </div>
            <div class="card-body">
                <?php if($businessProfile->user): ?>
                    <div style="font-weight:700;color:#1e293b;margin-bottom:.25rem;"><?php echo e($businessProfile->user->name); ?></div>
                    <div style="font-size:.875rem;color:#64748b;margin-bottom:.25rem;"><?php echo e($businessProfile->user->email); ?></div>
                    <?php if($businessProfile->user->phone): ?>
                        <div style="font-size:.875rem;color:#64748b;margin-bottom:.75rem;"><?php echo e($businessProfile->user->phone); ?></div>
                    <?php endif; ?>
                    <div style="margin-bottom:.75rem;">
                        <?php if($businessProfile->user->membership_type === 'premium'): ?>
                            <span class="badge badge-purple">Premium</span>
                        <?php elseif($businessProfile->user->membership_type === 'lifetime'): ?>
                            <span class="badge badge-warning">Lifetime</span>
                        <?php else: ?>
                            <span class="badge badge-gray">Free</span>
                        <?php endif; ?>
                    </div>
                    <a href="<?php echo e(route('admin.users.show', $businessProfile->user)); ?>" class="btn btn-secondary btn-sm" style="width:100%;justify-content:center;">
                        <i class="fas fa-external-link-alt"></i> View User Profile
                    </a>
                <?php else: ?>
                    <div style="color:#94a3b8;font-size:.875rem;">No owner linked</div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="card" style="margin-bottom:1.5rem;">
            <div class="card-header">
                <div style="font-weight:700;color:#1e293b;"><i class="fas fa-tags" style="color:#f59e0b;margin-right:.5rem;"></i>Categories</div>
            </div>
            <div class="card-body">
                <?php if($businessProfile->categories && $businessProfile->categories->count() > 0): ?>
                    <div style="display:flex;gap:.375rem;flex-wrap:wrap;">
                        <?php $__currentLoopData = $businessProfile->categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span style="background:#f1f5f9;color:#475569;padding:.3rem .75rem;border-radius:9999px;font-size:.875rem;border:1px solid #e2e8f0;">
                                <?php echo e($category->name); ?>

                            </span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <div style="color:#94a3b8;font-size:.875rem;">No categories assigned</div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="card">
            <div class="card-header">
                <div style="font-weight:700;color:#1e293b;font-size:.875rem;">Technical Info</div>
            </div>
            <div class="card-body">
                <div style="display:flex;flex-direction:column;gap:.75rem;font-size:.875rem;">
                    <div>
                        <div class="detail-label">Profile ID</div>
                        <div style="font-family:monospace;color:#1e293b;"><?php echo e($businessProfile->id); ?></div>
                    </div>
                    <div>
                        <div class="detail-label">Slug</div>
                        <div style="font-family:monospace;font-size:.8125rem;color:#1e293b;word-break:break-all;"><?php echo e($businessProfile->slug); ?></div>
                    </div>
                    <?php if($businessProfile->whatsapp_link): ?>
                    <div>
                        <div class="detail-label">WhatsApp</div>
                        <div style="color:#1e293b;word-break:break-all;"><?php echo e($businessProfile->whatsapp_link); ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>


<?php if($businessProfile->gallery && count($businessProfile->gallery) > 0): ?>
<div class="card" style="margin-top:1.5rem;">
    <div class="card-header">
        <div style="font-weight:700;color:#1e293b;"><i class="fas fa-images" style="color:#8b5cf6;margin-right:.5rem;"></i>Gallery (<?php echo e(count($businessProfile->gallery)); ?>)</div>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:.75rem;">
            <?php $__currentLoopData = $businessProfile->gallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div style="border-radius:8px;overflow:hidden;border:1px solid #e2e8f0;aspect-ratio:1;background:#f8fafc;">
                    <img src="<?php echo e(asset('storage/' . $image)); ?>" alt="Gallery"
                        style="width:100%;height:100%;object-fit:cover;"
                        onerror="this.parentElement.innerHTML='<div style=\'display:flex;align-items:center;justify-content:center;height:100%;color:#94a3b8;\'><i class=\'fas fa-image fa-2x\'></i></div>'">
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/admin/business-profiles/show.blade.php ENDPATH**/ ?>