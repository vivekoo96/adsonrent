<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Search Results - '.e(settings('site_name', 'Adsonrent')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Search Results - '.e(settings('site_name', 'Adsonrent')).'']); ?>
<?php $__env->startPush('styles'); ?>
<style>
.search-hero {
    background: var(--gradient);
    padding: 3rem 1.5rem;
    color: white;
}
.search-hero h1 { color: white; font-size: 1.75rem; margin-bottom: .5rem; }
.search-hero p  { color: rgba(255,255,255,.85); font-size: .9375rem; }

.search-bar-wrap {
    display: flex; gap: .5rem;
    background: white;
    border-radius: var(--radius-xl);
    padding: .4rem;
    box-shadow: var(--shadow-lg);
    max-width: 680px;
    margin-top: 1.5rem;
}
.search-bar-wrap input {
    flex: 1; border: none; outline: none;
    padding: .625rem .875rem;
    font-size: .9375rem; font-family: inherit; color: var(--dark);
    background: transparent;
}
.search-bar-wrap input::placeholder { color: var(--gray-400); }
.search-bar-btn {
    background: var(--gradient); color: white; border: none;
    padding: .625rem 1.25rem; border-radius: var(--radius-lg);
    font-weight: 700; font-size: .875rem; cursor: pointer;
    display: flex; align-items: center; gap: .375rem;
    transition: all var(--transition);
}
.search-bar-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }

.page-body {
    max-width: 1400px;
    margin: 0 auto;
    padding: 2.5rem 1.5rem 4rem;
    display: grid;
    grid-template-columns: 260px 1fr;
    gap: 2rem;
    align-items: start;
}

/* Sidebar */
.sidebar {
    background: white;
    border: 1px solid var(--gray-200);
    border-radius: var(--radius-2xl);
    padding: 1.5rem;
    box-shadow: var(--shadow-sm);
    position: sticky;
    top: calc(var(--header-h) + 1rem);
}
.sidebar h3 { font-size: .875rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--dark); margin-bottom: 1.25rem; }
.filter-group { margin-bottom: 1.25rem; }
.filter-label { display: block; font-size: .8rem; font-weight: 600; color: var(--dark-700); margin-bottom: .4rem; }
.filter-input {
    width: 100%;
    padding: .625rem .875rem;
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius-lg);
    font-size: .875rem; font-family: inherit; color: var(--dark);
    outline: none; transition: border-color var(--transition);
    background: var(--light);
}
.filter-input:focus { border-color: var(--primary); background: white; }
.range-row { display: grid; grid-template-columns: 1fr 1fr; gap: .5rem; }
.btn-filter {
    width: 100%;
    padding: .75rem;
    background: var(--gradient);
    color: white; border: none;
    border-radius: var(--radius-lg);
    font-weight: 700; font-size: .875rem;
    cursor: pointer; font-family: inherit;
    transition: all var(--transition);
}
.btn-filter:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); }
.filter-divider { height: 1px; background: var(--gray-200); margin: 1.25rem 0; }
.btn-clear {
    display: block; text-align: center;
    font-size: .8125rem; color: var(--gray);
    margin-top: .75rem;
    transition: color var(--transition);
}
.btn-clear:hover { color: var(--danger); }

/* Results */
.results-header {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 1.5rem; flex-wrap: wrap; gap: .75rem;
}
.results-count { font-size: .9375rem; color: var(--gray); }
.results-count strong { color: var(--dark); }

.results-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 1.25rem;
}

/* Cards */
.result-card {
    background: white;
    border-radius: var(--radius-2xl);
    border: 1px solid var(--gray-200);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    display: flex; flex-direction: column;
    transition: all var(--transition-slow);
}
.result-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-xl);
    border-color: var(--primary-100);
}
.result-img {
    height: 180px; width: 100%; object-fit: cover;
    background: var(--gray-100);
}
.result-img-placeholder {
    height: 180px;
    background: linear-gradient(135deg, var(--primary-50), var(--gray-100));
    display: flex; align-items: center; justify-content: center;
    color: var(--gray-400); font-size: 2.5rem;
}
.result-body { padding: 1.25rem; flex: 1; display: flex; flex-direction: column; }
.result-biz  { font-size: .6875rem; font-weight: 700; color: var(--primary); text-transform: uppercase; letter-spacing: .08em; margin-bottom: .375rem; }
.result-title {
    font-size: .9375rem; font-weight: 600; color: var(--dark);
    text-decoration: none; margin-bottom: .375rem;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
a.result-title:hover { color: var(--primary); }
.result-desc {
    font-size: .8125rem; color: var(--gray); flex: 1;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    margin-bottom: .75rem;
}
.result-foot {
    display: flex; justify-content: space-between; align-items: center;
    padding-top: .75rem; border-top: 1px solid var(--gray-200);
}
.result-price { font-size: 1rem; font-weight: 700; color: var(--primary); }
.result-date  { font-size: .75rem; color: var(--gray-400); }

/* Empty state */
.empty-state {
    grid-column: 1/-1;
    text-align: center;
    padding: 4rem 2rem;
    background: var(--light);
    border-radius: var(--radius-2xl);
    border: 2px dashed var(--gray-300);
}
.empty-icon {
    width: 72px; height: 72px;
    background: var(--gray-100); border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: var(--gray-400); font-size: 1.75rem;
    margin: 0 auto 1.25rem;
}
.empty-state h3 { font-size: 1.25rem; margin-bottom: .5rem; }
.empty-state p  { font-size: .9375rem; max-width: 380px; margin: 0 auto 1.5rem; }

@media (max-width: 1024px) {
    .page-body { grid-template-columns: 220px 1fr; }
}
@media (max-width: 768px) {
    .page-body { grid-template-columns: 1fr; }
    .sidebar { position: static; }
}
</style>
<?php $__env->stopPush(); ?>

<!-- Hero / Search bar -->
<section class="search-hero">
    <div style="max-width:1400px;margin:0 auto;">
        <h1>
            <?php if($query): ?>
                Results for "<?php echo e($query); ?>"
            <?php elseif(isset($currentCategory)): ?>
                <?php echo e($currentCategory->name); ?>

            <?php else: ?>
                Browse All Listings
            <?php endif; ?>
        </h1>
        <p>
            Found <strong style="color:white;"><?php echo e($results->total()); ?></strong>
            <?php echo e($type === 'businesses' ? 'businesses' : 'listings'); ?>

        </p>

        <form action="<?php echo e(route('search')); ?>" method="GET" class="search-bar-wrap">
            <i class="fas fa-search" style="color:var(--gray-400);padding:.625rem .25rem .625rem .75rem;font-size:.875rem;"></i>
            <input type="text" name="q" value="<?php echo e($query ?? ''); ?>" placeholder="Search listings, businesses…" autocomplete="off">
            <input type="hidden" name="type" value="<?php echo e($type ?? 'listings'); ?>">
            <button type="submit" class="search-bar-btn"><i class="fas fa-search"></i> Search</button>
        </form>
    </div>
</section>

<!-- Main layout -->
<div class="page-body">
    <!-- Sidebar Filters -->
    <aside class="sidebar">
        <h3><i class="fas fa-sliders-h" style="color:var(--primary);margin-right:.375rem;"></i> Filters</h3>

        <form action="<?php echo e(route('search')); ?>" method="GET">
            <?php if($query): ?><input type="hidden" name="q" value="<?php echo e($query); ?>"><?php endif; ?>

            <div class="filter-group">
                <label class="filter-label">Showing</label>
                <select name="type" class="filter-input" onchange="this.form.submit()">
                    <option value="listings"   <?php echo e(($type ?? '') == 'listings'   ? 'selected' : ''); ?>>Listings</option>
                    <option value="businesses" <?php echo e(($type ?? '') == 'businesses' ? 'selected' : ''); ?>>Businesses</option>
                </select>
            </div>

            <div class="filter-group">
                <label class="filter-label">Category</label>
                <select name="category" class="filter-input">
                    <option value="">All Categories</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat->id); ?>" <?php echo e(($categoryId ?? '') == $cat->id ? 'selected' : ''); ?>><?php echo e($cat->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <?php if(($type ?? 'listings') !== 'businesses'): ?>
            <div class="filter-group">
                <label class="filter-label">Price Range</label>
                <div class="range-row">
                    <input type="number" name="min_price" class="filter-input" placeholder="Min $" value="<?php echo e($minPrice ?? ''); ?>" min="0">
                    <input type="number" name="max_price" class="filter-input" placeholder="Max $" value="<?php echo e($maxPrice ?? ''); ?>" min="0">
                </div>
            </div>
            <?php endif; ?>

            <div class="filter-group">
                <label class="filter-label">Location</label>
                <input type="text" name="location" class="filter-input" placeholder="City or Country" value="<?php echo e($location ?? ''); ?>">
            </div>

            <div class="filter-divider"></div>

            <div class="filter-group">
                <label class="filter-label">Sort By</label>
                <select name="sort" class="filter-input">
                    <option value="latest"     <?php echo e(($sort ?? '') == 'latest'     ? 'selected' : ''); ?>>Newest First</option>
                    <?php if(($type ?? 'listings') !== 'businesses'): ?>
                        <option value="price_asc"  <?php echo e(($sort ?? '') == 'price_asc'  ? 'selected' : ''); ?>>Price: Low → High</option>
                        <option value="price_desc" <?php echo e(($sort ?? '') == 'price_desc' ? 'selected' : ''); ?>>Price: High → Low</option>
                    <?php endif; ?>
                </select>
            </div>

            <button type="submit" class="btn-filter"><i class="fas fa-check"></i> Apply Filters</button>

            <?php if($query || $categoryId || $minPrice || $maxPrice || $location): ?>
                <a href="<?php echo e(route('search')); ?>" class="btn-clear"><i class="fas fa-times"></i> Clear All Filters</a>
            <?php endif; ?>
        </form>
    </aside>

    <!-- Results -->
    <div>
        <div class="results-header">
            <p class="results-count">
                Showing <strong><?php echo e($results->count()); ?></strong> of
                <strong><?php echo e($results->total()); ?></strong> results
            </p>
        </div>

        <?php if($results->count() > 0): ?>
            <div class="results-grid">
                <?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($type == 'businesses'): ?>
                        <div class="result-card">
                            <a href="<?php echo e(route('public.business.show', $item->slug)); ?>">
                                <?php if($item->cover_image): ?>
                                    <img src="<?php echo e(asset('storage/' . $item->cover_image)); ?>" class="result-img" alt="<?php echo e($item->business_name); ?>">
                                <?php else: ?>
                                    <div class="result-img-placeholder"><i class="fas fa-building"></i></div>
                                <?php endif; ?>
                            </a>
                            <div class="result-body">
                                <div class="result-biz">Business</div>
                                <a href="<?php echo e(route('public.business.show', $item->slug)); ?>" class="result-title"><?php echo e($item->business_name); ?></a>
                                <?php if($item->city || $item->country): ?>
                                    <div class="result-desc">
                                        <i class="fas fa-map-marker-alt" style="color:var(--primary);font-size:.75rem;"></i>
                                        <?php echo e(implode(', ', array_filter([$item->city, $item->country]))); ?>

                                    </div>
                                <?php endif; ?>
                                <div class="result-foot">
                                    <span style="font-size:.8rem;color:var(--gray);"><?php echo e($item->listings()->count()); ?> listing(s)</span>
                                    <a href="<?php echo e(route('public.business.show', $item->slug)); ?>" style="font-size:.8rem;font-weight:600;color:var(--primary);">View Profile →</a>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php
                            $imgs = json_decode($item->images, true) ?? [];
                            $img  = $imgs[0] ?? null;
                        ?>
                        <div class="result-card">
                            <a href="<?php echo e(route('public.listing.show', $item->slug)); ?>">
                                <?php if($img): ?>
                                    <img src="<?php echo e(asset('storage/' . $img)); ?>" class="result-img" alt="<?php echo e($item->title); ?>">
                                <?php else: ?>
                                    <div class="result-img-placeholder"><i class="fas fa-image"></i></div>
                                <?php endif; ?>
                            </a>
                            <div class="result-body">
                                <div class="result-biz">
                                    <?php echo e($item->businessProfile->business_name ?? ''); ?>

                                    <?php if($item->businessProfile->is_verified ?? false): ?>
                                        <i class="fas fa-check-circle" style="color:#10b981;" title="Verified"></i>
                                    <?php endif; ?>
                                </div>
                                <?php if($item->is_featured): ?>
                                    <div style="display:inline-flex;align-items:center;gap:.25rem;background:linear-gradient(135deg,#f59e0b,#ef4444);color:white;font-size:.65rem;font-weight:700;padding:.15rem .5rem;border-radius:9999px;margin-bottom:.3rem;">
                                        <i class="fas fa-star" style="font-size:.6rem;"></i> Featured
                                    </div>
                                <?php endif; ?>
                                <a href="<?php echo e(route('public.listing.show', $item->slug)); ?>" class="result-title"><?php echo e($item->title); ?></a>
                                <p class="result-desc"><?php echo e(Str::limit(strip_tags($item->description), 90)); ?></p>
                                <div class="result-foot">
                                    <div class="result-price">
                                        <?php echo e($item->price ? '$' . number_format($item->price, 0) : 'Contact'); ?>

                                    </div>
                                    <div class="result-date"><?php echo e($item->created_at->diffForHumans()); ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- Pagination -->
            <?php if($results->hasPages()): ?>
                <div style="margin-top:2.5rem;display:flex;justify-content:center;">
                    <?php echo e($results->links()); ?>

                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="results-grid">
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-search"></i></div>
                    <h3>No results found</h3>
                    <p>Try adjusting your search terms or filters to find what you're looking for.</p>
                    <a href="<?php echo e(route('search')); ?>" style="display:inline-flex;align-items:center;gap:.5rem;background:var(--gradient);color:white;padding:.75rem 1.5rem;border-radius:var(--radius-lg);font-weight:700;font-size:.9rem;">
                        <i class="fas fa-times"></i> Clear Filters
                    </a>
                </div>
            </div>
        <?php endif; ?>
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
<?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/public/search.blade.php ENDPATH**/ ?>