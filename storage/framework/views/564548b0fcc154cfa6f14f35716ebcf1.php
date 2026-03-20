<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => $listing->title . ' – ' . settings('site_name', 'Adsonrent')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($listing->title . ' – ' . settings('site_name', 'Adsonrent'))]); ?>

    <?php
        $imgs = is_array($listing->images) ? $listing->images : (json_decode($listing->images, true) ?? []);
        $tags = is_array($listing->tags) ? $listing->tags : (json_decode($listing->tags, true) ?? []);
        $contactMethods = is_array($listing->contact_methods) ? $listing->contact_methods : (json_decode($listing->contact_methods, true) ?? []);
    ?>

    <?php $__env->startPush('meta'); ?>
        <meta name="description" content="<?php echo e(Str::limit(strip_tags($listing->description), 160)); ?>">
        <meta property="og:title" content="<?php echo e($listing->title); ?>">
        <meta property="og:description" content="<?php echo e(Str::limit(strip_tags($listing->description), 160)); ?>">
        <?php if(count($imgs) > 0): ?>
            <meta property="og:image" content="<?php echo e(asset('storage/' . $imgs[0])); ?>">
        <?php endif; ?>
    <?php $__env->stopPush(); ?>

    <?php $__env->startPush('meta'); ?>
        <?php if(!empty($serviceSchema)): ?><script type="application/ld+json"><?php echo json_encode($serviceSchema, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES); ?></script><?php endif; ?>
        <?php if(!empty($faqSchema)): ?><script type="application/ld+json"><?php echo json_encode($faqSchema, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES); ?></script><?php endif; ?>
        <?php if(!empty($breadcrumbSchema)): ?><script type="application/ld+json"><?php echo json_encode($breadcrumbSchema, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES); ?></script><?php endif; ?>
    <?php $__env->stopPush(); ?>

    <?php $__env->startPush('styles'); ?>
    <style>
        /* ── Container ───────────────────────────────────────────── */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 32px 24px 64px;
        }

        /* ── Breadcrumb ──────────────────────────────────────────── */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: .8rem;
            color: var(--gray);
            margin-bottom: 28px;
            flex-wrap: wrap;
        }

        .breadcrumb a { color: var(--gray); transition: color var(--transition); }
        .breadcrumb a:hover { color: var(--primary); }
        .breadcrumb .sep { color: var(--gray-300); }
        .breadcrumb .current { color: var(--dark); font-weight: 600; }

        /* ── Main grid ───────────────────────────────────────────── */
        .listing-grid {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 32px;
            align-items: start;
        }

        /* ── Left column ─────────────────────────────────────────── */
        /* Gallery */
        .gallery {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-xl);
            overflow: hidden;
            margin-bottom: 28px;
        }

        .gallery-main {
            width: 100%;
            height: 380px;
            background: var(--gray-100);
            overflow: hidden;
        }

        .gallery-main img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
            cursor: zoom-in;
        }

        .gallery-main img:hover { transform: scale(1.03); }

        .gallery-main-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 12px;
            background: linear-gradient(135deg, var(--primary-50), var(--primary-100));
            color: var(--primary-light);
        }

        .gallery-main-placeholder i { font-size: 3.5rem; }
        .gallery-main-placeholder span { font-size: .875rem; color: var(--primary); font-weight: 500; }

        .gallery-thumbs {
            display: flex;
            gap: 8px;
            padding: 12px 16px;
            overflow-x: auto;
            border-top: 1px solid var(--gray-200);
        }

        .gallery-thumbs::-webkit-scrollbar { height: 4px; }
        .gallery-thumbs::-webkit-scrollbar-track { background: transparent; }
        .gallery-thumbs::-webkit-scrollbar-thumb { background: var(--gray-200); border-radius: 999px; }

        .thumb {
            width: 72px;
            height: 56px;
            border-radius: var(--radius-md);
            overflow: hidden;
            flex-shrink: 0;
            cursor: pointer;
            border: 2px solid transparent;
            transition: border-color var(--transition), opacity var(--transition);
        }

        .thumb.active { border-color: var(--primary); }
        .thumb:not(.active) { opacity: .7; }
        .thumb:hover { opacity: 1; }

        .thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Description card */
        .card {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-xl);
            overflow: hidden;
            margin-bottom: 28px;
        }

        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-header h2 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--dark);
        }

        .card-header .card-icon {
            width: 32px;
            height: 32px;
            border-radius: var(--radius-md);
            background: var(--primary-50);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: .875rem;
        }

        .card-body {
            padding: 20px;
        }

        .description-text {
            font-size: .9rem;
            line-height: 1.8;
            color: var(--dark-600);
            white-space: pre-wrap;
        }

        /* Tags */
        .tags-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 16px;
        }

        .tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 12px;
            background: var(--gray-100);
            border-radius: 999px;
            font-size: .78rem;
            color: var(--dark-600);
            font-weight: 500;
        }

        /* ── Right column ────────────────────────────────────────── */
        .info-card {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-xl);
            overflow: hidden;
            margin-bottom: 20px;
            position: sticky;
            top: calc(var(--header-h) + 16px);
        }

        .info-card-body {
            padding: 20px;
        }

        .category-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 12px;
            background: var(--primary-50);
            color: var(--primary);
            border-radius: 999px;
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            margin-bottom: 10px;
        }

        .featured-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 12px;
            background: #fef3c7;
            color: #92400e;
            border-radius: 999px;
            font-size: .75rem;
            font-weight: 700;
            margin-left: 6px;
        }

        .listing-title {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 14px;
            line-height: 1.3;
        }

        .listing-price-large {
            font-size: 2rem;
            font-weight: 900;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--primary);
            margin-bottom: 4px;
        }

        .price-type-label {
            font-size: .8rem;
            color: var(--gray);
            margin-bottom: 18px;
        }

        .info-divider {
            height: 1px;
            background: var(--gray-100);
            margin: 16px 0;
        }

        .meta-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .meta-row {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: .85rem;
        }

        .meta-row-icon {
            width: 32px;
            height: 32px;
            border-radius: var(--radius-md);
            background: var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray);
            font-size: .8rem;
            flex-shrink: 0;
        }

        .meta-row-label {
            font-size: .72rem;
            color: var(--gray);
            display: block;
        }

        .meta-row-value {
            font-size: .85rem;
            font-weight: 600;
            color: var(--dark);
            display: block;
        }

        /* Contact card */
        .contact-card {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-xl);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .contact-card-header {
            padding: 14px 20px;
            background: var(--primary-50);
            border-bottom: 1px solid var(--primary-100);
        }

        .contact-card-header h3 {
            font-size: .9rem;
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .contact-card-body {
            padding: 20px;
        }

        .contact-business-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 14px;
            margin-bottom: 14px;
            border-bottom: 1px solid var(--gray-100);
        }

        .contact-logo {
            width: 44px;
            height: 44px;
            border-radius: var(--radius-lg);
            object-fit: cover;
        }

        .contact-logo-placeholder {
            width: 44px;
            height: 44px;
            border-radius: var(--radius-lg);
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1rem;
            font-weight: 800;
            flex-shrink: 0;
        }

        .contact-biz-name {
            font-size: .9rem;
            font-weight: 700;
            color: var(--dark);
        }

        .contact-biz-verified {
            font-size: .75rem;
            color: var(--success);
            display: flex;
            align-items: center;
            gap: 4px;
            font-weight: 500;
        }

        .contact-detail-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid var(--gray-100);
            font-size: .875rem;
        }

        .contact-detail-row:last-of-type { border-bottom: none; }

        .contact-detail-icon {
            width: 34px;
            height: 34px;
            border-radius: var(--radius-md);
            background: var(--primary-50);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: .8rem;
            flex-shrink: 0;
        }

        .contact-detail-text {
            color: var(--dark-600);
            font-weight: 500;
        }

        .contact-detail-text a {
            color: var(--dark-600);
            transition: color var(--transition);
        }

        .contact-detail-text a:hover { color: var(--primary); }

        .upgrade-notice {
            background: linear-gradient(135deg, var(--primary-50), #f5f3ff);
            border: 1px solid var(--primary-100);
            border-radius: var(--radius-lg);
            padding: 16px;
            text-align: center;
        }

        .upgrade-notice i { font-size: 1.5rem; color: var(--secondary); margin-bottom: 8px; display: block; }
        .upgrade-notice p { font-size: .8rem; color: var(--dark-600); margin-bottom: 12px; line-height: 1.5; }

        .btn-upgrade {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            background: var(--gradient);
            color: #fff;
            border-radius: var(--radius-md);
            font-size: .8rem;
            font-weight: 700;
            transition: opacity var(--transition);
        }

        .btn-upgrade:hover { opacity: .9; }

        /* ── Related listings ─────────────────────────────────────── */
        .section-title {
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .related-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 16px;
        }

        .related-card {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-xl);
            overflow: hidden;
            transition: transform var(--transition-slow), box-shadow var(--transition-slow);
        }

        .related-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .related-card-img {
            height: 130px;
            background: var(--gray-100);
            overflow: hidden;
        }

        .related-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .related-card:hover .related-card-img img { transform: scale(1.05); }

        .related-card-img-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--primary-50), var(--primary-100));
            font-size: 1.5rem;
            color: var(--primary-light);
        }

        .related-card-body { padding: 12px; }

        .related-card-title {
            font-size: .85rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 6px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .related-price {
            font-size: .875rem;
            font-weight: 800;
            color: var(--primary);
        }

        @media (max-width: 900px) {
            .listing-grid { grid-template-columns: 1fr; }
            .info-card { position: static; }
        }

        @media (max-width: 640px) {
            .container { padding: 20px 16px 48px; }
            .gallery-main { height: 240px; }
        }
    </style>
    <?php $__env->stopPush(); ?>

    <div class="container">

        
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo e(route('home')); ?>"><i class="fas fa-house"></i> Home</a>
            <span class="sep">/</span>
            <?php if($listing->businessProfile): ?>
                <a href="<?php echo e(route('public.business.show', $listing->businessProfile->slug)); ?>">
                    <?php echo e($listing->businessProfile->business_name); ?>

                </a>
                <span class="sep">/</span>
            <?php endif; ?>
            <span class="current"><?php echo e(Str::limit($listing->title, 60)); ?></span>
        </nav>

        <div class="listing-grid">

            
            <div>
                
                <div class="gallery">
                    <div class="gallery-main">
                        <?php if(count($imgs) > 0): ?>
                            <img src="<?php echo e(asset('storage/' . $imgs[0])); ?>"
                                 alt="<?php echo e($listing->title); ?>"
                                 id="mainImage"
                                 loading="eager">
                        <?php else: ?>
                            <div class="gallery-main-placeholder">
                                <i class="fas fa-image"></i>
                                <span>No images available</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if(count($imgs) > 1): ?>
                    <div class="gallery-thumbs">
                        <?php $__currentLoopData = $imgs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="thumb <?php echo e($i === 0 ? 'active' : ''); ?>"
                             onclick="switchImg('<?php echo e(asset('storage/' . $img)); ?>', this)"
                             role="button"
                             tabindex="0"
                             aria-label="View image <?php echo e($i + 1); ?>">
                            <img src="<?php echo e(asset('storage/' . $img)); ?>" alt="Image <?php echo e($i + 1); ?>" loading="lazy">
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php endif; ?>
                </div>

                
                <?php if($listing->description): ?>
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon"><i class="fas fa-align-left"></i></div>
                        <h2>About This Listing</h2>
                    </div>
                    <div class="card-body">
                        <div class="description-text"><?php echo e($listing->description); ?></div>

                        <?php if(count($tags) > 0): ?>
                        <div class="tags-list">
                            <?php $__currentLoopData = $tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="tag"><i class="fas fa-tag"></i> <?php echo e($tag); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                
                <?php if($relatedListings->count()): ?>
                <div>
                    <h2 class="section-title"><i class="fas fa-layer-group" style="color:var(--primary);"></i> More From This Business</h2>
                    <div class="related-grid">
                        <?php $__currentLoopData = $relatedListings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('public.listing.show', $related->slug)); ?>" class="related-card">
                            <div class="related-card-img">
                                <?php $relatedImgs = is_array($related->images) ? $related->images : (json_decode($related->images, true) ?? []); ?>
                                <?php if(count($relatedImgs) > 0): ?>
                                    <img src="<?php echo e(asset('storage/' . $relatedImgs[0])); ?>" alt="<?php echo e($related->title); ?>" loading="lazy">
                                <?php else: ?>
                                    <div class="related-card-img-placeholder"><i class="fas fa-image"></i></div>
                                <?php endif; ?>
                            </div>
                            <div class="related-card-body">
                                <div class="related-card-title"><?php echo e($related->title); ?></div>
                                <div class="related-price">
                                    <?php if($related->price): ?>
                                        ₹<?php echo e(number_format($related->price)); ?>

                                    <?php else: ?>
                                        <span style="color:var(--success); font-size:.8rem;">Enquire</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            
            <div>
                
                <div class="info-card">
                    <div class="info-card-body">
                        
                        <div style="margin-bottom:12px;">
                            <?php if($listing->businessProfile?->categories->first()): ?>
                                <span class="category-badge">
                                    <?php $catIcon = $listing->businessProfile->categories->first()->icon ?? ''; ?>
                                    <i class="<?php echo e($catIcon ? (str_starts_with($catIcon, 'fa') ? $catIcon : 'fas fa-'.$catIcon) : 'fas fa-briefcase'); ?>"></i>
                                    <?php echo e($listing->businessProfile->categories->first()->name); ?>

                                </span>
                            <?php endif; ?>
                            <?php if($listing->is_featured): ?>
                                <span class="featured-badge"><i class="fas fa-star"></i> Featured</span>
                            <?php endif; ?>
                        </div>

                        <h1 class="listing-title"><?php echo e($listing->title); ?></h1>

                        
                        <?php if($listing->price): ?>
                            <div class="listing-price-large">₹<?php echo e(number_format($listing->price)); ?></div>
                            <?php if($listing->price_type && $listing->price_type !== 'fixed'): ?>
                                <div class="price-type-label">
                                    per <?php echo e(str_replace('_', ' ', $listing->price_type)); ?>

                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div style="font-size:1rem; font-weight:700; color:var(--success); margin-bottom:18px;">
                                <i class="fas fa-phone-volume"></i> Contact for Price
                            </div>
                        <?php endif; ?>

                        <div class="info-divider"></div>

                        
                        <div class="meta-list">
                            <?php if($listing->businessProfile?->city || $listing->businessProfile?->country): ?>
                            <div class="meta-row">
                                <div class="meta-row-icon"><i class="fas fa-location-dot"></i></div>
                                <div>
                                    <span class="meta-row-label">Location</span>
                                    <span class="meta-row-value">
                                        <?php echo e(collect([$listing->businessProfile->city, $listing->businessProfile->state, $listing->businessProfile->country])->filter()->implode(', ')); ?>

                                    </span>
                                </div>
                            </div>
                            <?php endif; ?>

                            <div class="meta-row">
                                <div class="meta-row-icon"><i class="fas fa-eye"></i></div>
                                <div>
                                    <span class="meta-row-label">Views</span>
                                    <span class="meta-row-value"><?php echo e(number_format($listing->views_count)); ?></span>
                                </div>
                            </div>

                            <div class="meta-row">
                                <div class="meta-row-icon"><i class="fas fa-calendar"></i></div>
                                <div>
                                    <span class="meta-row-label">Posted</span>
                                    <span class="meta-row-value"><?php echo e($listing->created_at->format('d M Y')); ?></span>
                                </div>
                            </div>

                            <?php if($listing->expires_at): ?>
                            <div class="meta-row">
                                <div class="meta-row-icon"><i class="fas fa-hourglass-end"></i></div>
                                <div>
                                    <span class="meta-row-label">Expires</span>
                                    <span class="meta-row-value"><?php echo e($listing->expires_at->format('d M Y')); ?></span>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                
                <?php if($listing->businessProfile): ?>
                <div class="contact-card">
                    <div class="contact-card-header">
                        <h3><i class="fas fa-handshake"></i> Contact Seller</h3>
                    </div>
                    <div class="contact-card-body">
                        
                        <div class="contact-business-row">
                            <?php if($listing->businessProfile->logo): ?>
                                <img src="<?php echo e(asset('storage/' . $listing->businessProfile->logo)); ?>"
                                     alt="<?php echo e($listing->businessProfile->business_name); ?>"
                                     class="contact-logo">
                            <?php else: ?>
                                <div class="contact-logo-placeholder">
                                    <?php echo e(strtoupper(substr($listing->businessProfile->business_name, 0, 1))); ?>

                                </div>
                            <?php endif; ?>
                            <div>
                                <div class="contact-biz-name">
                                    <a href="<?php echo e(route('public.business.show', $listing->businessProfile->slug)); ?>" style="color:var(--dark);">
                                        <?php echo e($listing->businessProfile->business_name); ?>

                                    </a>
                                </div>
                                <?php if($listing->businessProfile->is_verified): ?>
                                    <div class="contact-biz-verified">
                                        <i class="fas fa-circle-check"></i> Verified Business
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        
                        <?php
                            $canViewContact = !auth()->check() || (auth()->check() && auth()->user()->isPaidMember());
                        ?>

                        <?php if($canViewContact): ?>
                            <?php if($listing->businessProfile->phone): ?>
                            <div class="contact-detail-row">
                                <div class="contact-detail-icon"><i class="fas fa-phone"></i></div>
                                <div class="contact-detail-text">
                                    <a href="tel:<?php echo e($listing->businessProfile->phone); ?>"><?php echo e($listing->businessProfile->phone); ?></a>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if($listing->businessProfile->email): ?>
                            <div class="contact-detail-row">
                                <div class="contact-detail-icon"><i class="fas fa-envelope"></i></div>
                                <div class="contact-detail-text">
                                    <a href="mailto:<?php echo e($listing->businessProfile->email); ?>"><?php echo e($listing->businessProfile->email); ?></a>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if($listing->businessProfile->whatsapp_link): ?>
                            <div class="contact-detail-row">
                                <div class="contact-detail-icon" style="background:#dcfce7; color:#16a34a;"><i class="fab fa-whatsapp"></i></div>
                                <div class="contact-detail-text">
                                    <a href="<?php echo e($listing->businessProfile->whatsapp_link); ?>" target="_blank" rel="noopener">WhatsApp</a>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php if($listing->businessProfile->website): ?>
                            <div class="contact-detail-row">
                                <div class="contact-detail-icon"><i class="fas fa-globe"></i></div>
                                <div class="contact-detail-text">
                                    <a href="<?php echo e($listing->businessProfile->website); ?>" target="_blank" rel="noopener">
                                        <?php echo e(parse_url($listing->businessProfile->website, PHP_URL_HOST) ?? $listing->businessProfile->website); ?>

                                    </a>
                                </div>
                            </div>
                            <?php endif; ?>

                            <div style="margin-top:16px;">
                                <a href="<?php echo e(route('public.business.show', $listing->businessProfile->slug)); ?>"
                                   style="display:flex; align-items:center; justify-content:center; gap:8px; width:100%; padding:11px; background:var(--gradient); color:#fff; border-radius:var(--radius-md); font-size:.875rem; font-weight:700; transition:opacity var(--transition);">
                                    <i class="fas fa-building"></i> View Full Business Profile
                                </a>
                            </div>
                        <?php else: ?>
                            
                            <div class="upgrade-notice">
                                <i class="fas fa-lock"></i>
                                <p>Upgrade to a paid plan to view seller contact details and connect directly with businesses.</p>
                                <a href="<?php echo e(route('subscription.plans')); ?>" class="btn-upgrade">
                                    <i class="fas fa-rocket"></i> Upgrade Now
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                
                <div style="text-align:center; margin-top:4px;">
                    <button onclick="document.getElementById('reportModal').style.display='flex'"
                            style="background:none; border:none; font-size:.75rem; color:var(--gray-400); cursor:pointer; transition:color var(--transition);"
                            onmouseover="this.style.color='var(--danger)'" onmouseout="this.style.color='var(--gray-400)'">
                        <i class="fas fa-flag"></i> Report this listing
                    </button>
                </div>
            </div>
        </div>
    </div>

    
    <div id="reportModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:2000; align-items:center; justify-content:center; padding:24px;">
        <div style="background:#fff; border-radius:var(--radius-xl); max-width:440px; width:100%; padding:28px;">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
                <h3 style="font-size:1rem; font-weight:700; color:var(--dark);">Report Listing</h3>
                <button onclick="document.getElementById('reportModal').style.display='none'" style="background:none; border:none; font-size:1.25rem; color:var(--gray); cursor:pointer;">&times;</button>
            </div>
            <form action="<?php echo e(route('report.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="reportable_type" value="listing">
                <input type="hidden" name="reportable_id" value="<?php echo e($listing->id); ?>">
                <div style="margin-bottom:16px;">
                    <label style="display:block; font-size:.8rem; font-weight:600; color:var(--dark); margin-bottom:8px;">Reason</label>
                    <select name="reason" required style="width:100%; padding:10px 12px; border:1.5px solid var(--gray-200); border-radius:var(--radius-md); font-size:.875rem; font-family:var(--font);">
                        <option value="">Select a reason…</option>
                        <option value="spam">Spam or misleading</option>
                        <option value="inappropriate">Inappropriate content</option>
                        <option value="duplicate">Duplicate listing</option>
                        <option value="fake">Fake or fraudulent</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div style="margin-bottom:20px;">
                    <label style="display:block; font-size:.8rem; font-weight:600; color:var(--dark); margin-bottom:8px;">Additional details (optional)</label>
                    <textarea name="details" rows="3" style="width:100%; padding:10px 12px; border:1.5px solid var(--gray-200); border-radius:var(--radius-md); font-size:.875rem; font-family:var(--font); resize:vertical;" placeholder="Describe the issue…"></textarea>
                </div>
                <button type="submit" style="width:100%; padding:11px; background:var(--danger); color:#fff; border:none; border-radius:var(--radius-md); font-size:.875rem; font-weight:700; font-family:var(--font); cursor:pointer;">
                    Submit Report
                </button>
            </form>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
    <script>
        function switchImg(src, thumb) {
            var main = document.getElementById('mainImage');
            if (!main) return;
            main.src = src;

            // update active thumb
            document.querySelectorAll('.thumb').forEach(function(t) {
                t.classList.remove('active');
            });
            thumb.classList.add('active');
        }

        // Keyboard support for thumbs
        document.querySelectorAll('.thumb').forEach(function(thumb) {
            thumb.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    var img = thumb.querySelector('img');
                    if (img) switchImg(img.src, thumb);
                }
            });
        });

        // Close report modal on backdrop click
        document.getElementById('reportModal').addEventListener('click', function(e) {
            if (e.target === this) this.style.display = 'none';
        });
    </script>
    <?php $__env->stopPush(); ?>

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
<?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/public/listing-details.blade.php ENDPATH**/ ?>