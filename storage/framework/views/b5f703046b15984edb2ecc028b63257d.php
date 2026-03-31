<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => $category->name . ' Businesses & Listings - Adsonrent India']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($category->name . ' Businesses & Listings - Adsonrent India')]); ?>
<?php $__env->startPush('meta'); ?>
<meta name="description" content="Find verified <?php echo e($category->name); ?> businesses and listings in India. Browse <?php echo e($listings->total()); ?> quality listings on Adsonrent.">
<?php $__env->stopPush(); ?>
<?php $__env->startPush('styles'); ?>
<style>
.cat-hero{background:var(--gradient);padding:3rem 1.5rem;color:white;text-align:center}
.cat-hero h1{font-size:2rem;font-weight:800;color:white;margin-bottom:.5rem}
.cat-hero p{color:rgba(255,255,255,.85);font-size:.9375rem;max-width:560px;margin:.5rem auto 0}
.cat-stats{display:flex;justify-content:center;gap:2.5rem;margin-top:1.5rem;flex-wrap:wrap}
.cat-stat-num{font-size:1.75rem;font-weight:800;color:white}
.cat-stat-label{font-size:.8125rem;color:rgba(255,255,255,.75)}
.cat-body{max-width:1400px;margin:0 auto;padding:2.5rem 1.5rem 4rem;display:flex;flex-direction:column;gap:2.5rem}
.section-hd{font-size:1.25rem;font-weight:700;margin-bottom:1.25rem;display:flex;align-items:center;gap:.5rem}
.section-hd i{color:var(--primary)}
.listing-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1.25rem}
.l-card{background:white;border:1px solid var(--gray-200);border-radius:var(--radius-2xl);overflow:hidden;transition:all var(--transition-slow);display:flex;flex-direction:column}
.l-card:hover{transform:translateY(-5px);box-shadow:var(--shadow-xl)}
.l-img{height:180px;width:100%;object-fit:cover;background:var(--gray-100)}
.l-img-ph{height:180px;background:linear-gradient(135deg,var(--primary-50),var(--gray-100));display:flex;align-items:center;justify-content:center;color:var(--gray-400);font-size:2.5rem}
.l-body{padding:1.25rem;flex:1;display:flex;flex-direction:column}
.l-biz{font-size:.6875rem;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:.08em;margin-bottom:.375rem}
.l-title{font-size:.9375rem;font-weight:600;color:var(--dark);text-decoration:none;margin-bottom:.375rem;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
a.l-title:hover{color:var(--primary)}
.l-desc{font-size:.8125rem;color:var(--gray);flex:1;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;margin-bottom:.75rem}
.l-foot{display:flex;justify-content:space-between;align-items:center;padding-top:.75rem;border-top:1px solid var(--gray-200)}
.l-price{font-size:1rem;font-weight:700;color:var(--primary)}
.l-date{font-size:.75rem;color:var(--gray-400)}
.feat-badge{display:inline-flex;align-items:center;gap:.25rem;background:linear-gradient(135deg,#f59e0b,#ef4444);color:white;font-size:.65rem;font-weight:700;padding:.15rem .5rem;border-radius:9999px;margin-bottom:.3rem}
.biz-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.25rem}
.biz-card{background:white;border:1px solid var(--gray-200);border-radius:var(--radius-2xl);padding:1.25rem;display:flex;gap:1rem;align-items:flex-start;transition:all var(--transition-slow);text-decoration:none;color:inherit}
.biz-card:hover{transform:translateY(-3px);box-shadow:var(--shadow-lg)}
.biz-logo-sm{width:52px;height:52px;border-radius:var(--radius-xl);background:var(--gray-100);display:flex;align-items:center;justify-content:center;color:var(--gray-400);font-size:1.25rem;flex-shrink:0;overflow:hidden}
.biz-logo-sm img{width:100%;height:100%;object-fit:cover}
.faq-section{background:white;border:1px solid var(--gray-200);border-radius:var(--radius-2xl);padding:2rem}
.faq-item{padding:1rem 0;border-bottom:1px solid var(--gray-200)}
.faq-item:last-child{border-bottom:none;padding-bottom:0}
.faq-q{font-size:.9375rem;font-weight:600;color:var(--dark);margin-bottom:.375rem}
.faq-a{font-size:.875rem;color:var(--gray);line-height:1.75}
</style>
<?php $__env->stopPush(); ?>

<div class="cat-hero">
    <div style="max-width:1400px;margin:0 auto;">
        <?php if(isset($country) || isset($city)): ?>
        <div style="font-size:.8125rem;color:rgba(255,255,255,.7);margin-bottom:.5rem;">
            <a href="<?php echo e(route('category.show', $category->slug)); ?>" style="color:rgba(255,255,255,.8);"><?php echo e($category->name); ?></a>
            <?php if(isset($country)): ?> › <a href="<?php echo e(route('category.country', [$category->slug, $country])); ?>" style="color:rgba(255,255,255,.8);"><?php echo e($country); ?></a><?php endif; ?>
            <?php if(isset($city)): ?> › <?php echo e($city); ?><?php endif; ?>
        </div>
        <?php endif; ?>
        <h1>
            <?php if(isset($city)): ?><?php echo e($category->name); ?> in <?php echo e($city); ?>

            <?php elseif(isset($country)): ?><?php echo e($category->name); ?> in <?php echo e($country); ?>

            <?php else: ?><?php echo e($category->name); ?><?php endif; ?>
        </h1>
        <p><?php echo e($category->description ?? 'Browse verified businesses and quality listings in ' . $category->name . ' across India.'); ?></p>
        <div class="cat-stats">
            <div class="cat-stat"><div class="cat-stat-num"><?php echo e($listings->total()); ?></div><div class="cat-stat-label">Listings</div></div>
            <div class="cat-stat"><div class="cat-stat-num"><?php echo e($businesses->count()); ?></div><div class="cat-stat-label">Verified Businesses</div></div>
        </div>
    </div>
</div>

<div class="cat-body">

    <?php if($businesses->count() > 0): ?>
    <div>
        <h2 class="section-hd"><i class="fas fa-building"></i> Top Businesses in <?php echo e($category->name); ?></h2>
        <div class="biz-grid">
            <?php $__currentLoopData = $businesses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $biz): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('public.business.show', $biz->slug)); ?>" class="biz-card">
                <div class="biz-logo-sm">
                    <?php if($biz->logo): ?><img src="<?php echo e(asset('storage/'.$biz->logo)); ?>" alt="<?php echo e($biz->business_name); ?>" loading="lazy">
                    <?php else: ?><i class="fas fa-building"></i><?php endif; ?>
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:.9375rem;font-weight:700;color:var(--dark);margin-bottom:.25rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        <?php echo e($biz->business_name); ?>

                        <?php if($biz->is_verified): ?><i class="fas fa-check-circle" style="color:#10b981;font-size:.75rem;"></i><?php endif; ?>
                    </div>
                    <?php if($biz->city): ?><div style="font-size:.8125rem;color:var(--gray);"><i class="fas fa-map-marker-alt" style="font-size:.7rem;color:var(--primary);"></i> <?php echo e($biz->city); ?><?php echo e($biz->country ? ', '.$biz->country : ''); ?></div><?php endif; ?>
                    <div style="font-size:.75rem;color:var(--gray-400);margin-top:.25rem;"><?php echo e($biz->listings()->where('status','active')->count()); ?> listing(s)</div>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>

    <div>
        <h2 class="section-hd"><i class="fas fa-list"></i>
            Listings <?php if(isset($city)): ?>in <?php echo e($city); ?><?php elseif(isset($country)): ?>in <?php echo e($country); ?><?php else: ?> in <?php echo e($category->name); ?><?php endif; ?>
        </h2>

        <?php if($listings->count() > 0): ?>
        <div class="listing-grid">
            <?php $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $imgs = json_decode($listing->images, true) ?? []; $img = $imgs[0] ?? null; ?>
            <div class="l-card">
                <a href="<?php echo e(route('public.listing.show', $listing->slug)); ?>">
                    <?php if($img): ?><img src="<?php echo e(asset('storage/'.$img)); ?>" class="l-img" alt="<?php echo e($listing->title); ?>" loading="lazy">
                    <?php else: ?><div class="l-img-ph"><i class="fas fa-image"></i></div><?php endif; ?>
                </a>
                <div class="l-body">
                    <div class="l-biz"><?php echo e($listing->businessProfile->business_name ?? ''); ?>

                        <?php if($listing->businessProfile->is_verified ?? false): ?><i class="fas fa-check-circle" style="color:#10b981;font-size:.7rem;"></i><?php endif; ?>
                    </div>
                    <?php if($listing->is_featured): ?><div class="feat-badge"><i class="fas fa-star" style="font-size:.6rem;"></i> Featured</div><?php endif; ?>
                    <a href="<?php echo e(route('public.listing.show', $listing->slug)); ?>" class="l-title"><?php echo e($listing->title); ?></a>
                    <p class="l-desc"><?php echo e(Str::limit(strip_tags($listing->description), 90)); ?></p>
                    <div class="l-foot">
                        <div class="l-price"><?php echo e($listing->price ? '₹' . number_format($listing->price, 0) : 'Contact'); ?></div>
                        <div class="l-date"><?php echo e($listing->created_at->diffForHumans()); ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php if($listings->hasPages()): ?>
        <div style="margin-top:2rem;display:flex;justify-content:center;"><?php echo e($listings->withQueryString()->links()); ?></div>
        <?php endif; ?>
        <?php else: ?>
        <div style="text-align:center;padding:3rem;background:white;border-radius:var(--radius-2xl);border:2px dashed var(--gray-300);">
            <i class="fas fa-search" style="font-size:2rem;color:var(--gray-400);display:block;margin-bottom:1rem;"></i>
            <p style="color:var(--gray);">No listings found in this category yet.</p>
            <a href="<?php echo e(route('listings.create')); ?>" style="display:inline-block;margin-top:1rem;background:var(--gradient);color:white;padding:.625rem 1.25rem;border-radius:var(--radius-lg);font-weight:700;font-size:.875rem;">Be the First to List</a>
        </div>
        <?php endif; ?>
    </div>

    <div class="faq-section">
        <h2 class="section-hd"><i class="fas fa-question-circle"></i> Frequently Asked Questions about <?php echo e($category->name); ?></h2>
        <div class="faq-item"><div class="faq-q">What types of <?php echo e($category->name); ?> businesses are listed?</div><div class="faq-a">Adsonrent lists verified <?php echo e($category->name); ?> businesses from across India — manufacturers, service providers, wholesalers, and more. All are manually reviewed before approval.</div></div>
        <div class="faq-item"><div class="faq-q">How do I contact a <?php echo e($category->name); ?> business?</div><div class="faq-a">Click any listing to view full details. You can contact businesses via email, phone, or the inquiry form. Pro & Elite members see direct contact details.</div></div>
        <div class="faq-item"><div class="faq-q">Are these <?php echo e($category->name); ?> businesses verified?</div><div class="faq-a">Businesses showing a green ✓ Verified badge have been manually verified by our team. All listings go through quality review before approval.</div></div>
        <div class="faq-item"><div class="faq-q">How do I list my <?php echo e($category->name); ?> business on Adsonrent?</div><div class="faq-a">Register free, create your business profile, and submit your first listing. Free plan includes 1 listing. Upgrade to Pro or Elite for more listings and featured placement.</div></div>
        <div class="faq-item"><div class="faq-q">Is Adsonrent free for <?php echo e($category->name); ?> businesses?</div><div class="faq-a">Yes! Adsonrent is free to join and includes 1 listing. Premium plans offer more listings, featured placement, and the Verified badge for better visibility.</div></div>
    </div>

</div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/public/category.blade.php ENDPATH**/ ?>