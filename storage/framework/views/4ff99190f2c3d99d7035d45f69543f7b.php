<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Pricing Plans']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Pricing Plans']); ?>
    <?php $__env->startPush('styles'); ?>
    <style>
        .pricing-header {
            background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
            color: white;
            padding: 4rem 0;
            margin-bottom: 3rem;
            text-align: center;
        }
        
        .pricing-header h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .pricing-header p {
            font-size: 1.1rem;
            opacity: 0.95;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }
        
        .plans-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }
        
        .plan-card {
            background: white;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: all 300ms ease;
            display: flex;
            flex-direction: column;
            border: 2px solid #e5e7eb;
        }
        
        .plan-card.featured {
            border-color: var(--gradient-start);
            transform: scale(1.05);
        }
        
        .plan-card:hover {
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
        }
        
        .plan-header {
            padding: 2rem;
            text-align: center;
            background: #f9fafb;
        }
        
        .plan-featured-badge {
            display: inline-block;
            background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }
        
        .plan-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 0.5rem;
        }
        
        .plan-price {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--gradient-start);
            margin: 1rem 0;
        }
        
        .plan-price span {
            font-size: 1rem;
            color: var(--color-gray);
            font-weight: 500;
        }
        
        .plan-description {
            font-size: 0.9rem;
            color: var(--color-gray);
            margin-top: 0.5rem;
        }
        
        .plan-features {
            padding: 2rem;
            flex: 1;
        }
        
        .plan-features ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .plan-features li {
            padding: 0.75rem 0;
            color: var(--color-dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .plan-features li:last-child {
            border-bottom: none;
        }
        
        .plan-features li i {
            color: var(--color-success);
            font-weight: 700;
        }
        
        .plan-footer {
            padding: 2rem;
        }
        
        .plan-cta {
            display: block;
            width: 100%;
            padding: 1rem;
            border-radius: 0.5rem;
            text-align: center;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 300ms ease;
        }
        
        .plan-cta.primary {
            background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
            color: white;
        }
        
        .plan-cta.primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
        }
        
        .plan-cta.secondary {
            background: white;
            color: var(--gradient-start);
            border: 2px solid var(--gradient-start);
        }
        
        .plan-cta.secondary:hover {
            background: var(--gradient-start);
            color: white;
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .pricing-header h1 {
                font-size: 1.8rem;
            }
            
            .plans-grid {
                grid-template-columns: 1fr;
            }
            
            .plan-card.featured {
                transform: scale(1);
            }
        }
    </style>
    <?php $__env->stopPush(); ?>

    <!-- Pricing Header -->
    <section class="pricing-header">
        <h1>Simple, Transparent Pricing</h1>
        <p>Choose the perfect plan for your business. Upgrade or downgrade at any time.</p>
    </section>

    <!-- Pricing Plans -->
    <div class="container">
        <div class="plans-grid">
            <?php $__empty_1 = true; $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="plan-card <?php echo e($plan->is_featured ? 'featured' : ''); ?>">
                <div class="plan-header">
                    <?php if($plan->is_featured): ?>
                    <div class="plan-featured-badge">Most Popular</div>
                    <?php endif; ?>
                    <h3 class="plan-name"><?php echo e($plan->name); ?></h3>
                    <div class="plan-price">
                        $<?php echo e(number_format($plan->price, 2)); ?>

                        <span>/month</span>
                    </div>
                    <p class="plan-description"><?php echo e($plan->description); ?></p>
                </div>

                <div class="plan-features">
                    <ul>
                        <li><i class="fas fa-check"></i> <strong><?php echo e($plan->listing_limit ?? 'Unlimited'); ?></strong> listings</li>
                        <li><i class="fas fa-check"></i> <strong><?php echo e($plan->ad_limit ?? 'Unlimited'); ?></strong> ads posted</li>
                        
                        <?php if($plan->featured_listings): ?>
                        <li><i class="fas fa-check"></i> <strong><?php echo e($plan->featured_listings); ?></strong> featured listings</li>
                        <?php endif; ?>
                        
                        <?php if($plan->featured_profile): ?>
                        <li><i class="fas fa-check"></i> Featured business profile</li>
                        <?php endif; ?>
                        
                        <?php if($plan->analytics): ?>
                        <li><i class="fas fa-check"></i> Advanced analytics</li>
                        <?php endif; ?>
                        
                        <?php if($plan->api_access): ?>
                        <li><i class="fas fa-check"></i> API access</li>
                        <?php endif; ?>
                        
                        <?php if($plan->priority_support): ?>
                        <li><i class="fas fa-check"></i> Priority support</li>
                        <?php endif; ?>
                        
                        <?php if($plan->custom_branding): ?>
                        <li><i class="fas fa-check"></i> Custom branding options</li>
                        <?php endif; ?>
                        
                        <li><i class="fas fa-check"></i> All basic features</li>
                    </ul>
                </div>

                <div class="plan-footer">
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(Auth::user()->current_plan_id === $plan->id): ?>
                        <button class="plan-cta secondary" disabled>Current Plan</button>
                        <?php else: ?>
                        <a href="<?php echo e(route('subscription.checkout', $plan->id)); ?>" class="plan-cta primary">Upgrade Now</a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="plan-cta primary">Sign In to Upgrade</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
                <p style="color: var(--color-gray); font-size: 1.1rem;">No plans available at this time.</p>
            </div>
            <?php endif; ?>
        </div>

        <!-- FAQ Section -->
        <section style="margin: 4rem 0; padding: 3rem 0; border-top: 1px solid #e5e7eb;">
            <h2 style="text-align: center; font-size: 2rem; margin-bottom: 2rem; color: var(--color-dark);">Frequently Asked Questions</h2>

            <div style="max-width: 800px; margin: 0 auto; display: grid; gap: 2rem;">
                <div>
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--color-dark);">
                        <i class="fas fa-question-circle" style="color: var(--gradient-start); margin-right: 0.5rem;"></i>
                        Can I change my plan anytime?
                    </h3>
                    <p style="color: var(--color-gray); margin: 0;">Yes, you can upgrade or downgrade your plan at any time. Changes take effect at the start of your next billing cycle.</p>
                </div>

                <div>
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--color-dark);">
                        <i class="fas fa-question-circle" style="color: var(--gradient-start); margin-right: 0.5rem;"></i>
                        Is there a free trial?
                    </h3>
                    <p style="color: var(--color-gray); margin: 0;">All users start with a free plan that includes basic features. Upgrade whenever you're ready to unlock premium functionality.</p>
                </div>

                <div>
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--color-dark);">
                        <i class="fas fa-question-circle" style="color: var(--gradient-start); margin-right: 0.5rem;"></i>
                        What payment methods do you accept?
                    </h3>
                    <p style="color: var(--color-gray); margin: 0;">We accept all major credit cards and digital payment methods through our secure payment gateway.</p>
                </div>

                <div>
                    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--color-dark);">
                        <i class="fas fa-question-circle" style="color: var(--gradient-start); margin-right: 0.5rem;"></i>
                        Can I cancel my subscription?
                    </h3>
                    <p style="color: var(--color-gray); margin: 0;">Yes, you can cancel anytime from your account settings. Your access continues until the end of your billing period.</p>
                </div>
            </div>
        </section>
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
<?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/subscription/plans.blade.php ENDPATH**/ ?>