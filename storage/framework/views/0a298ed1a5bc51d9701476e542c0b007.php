<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => 'Contact Us - Adsonrent']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Contact Us - Adsonrent']); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .contact-hero {
        background: var(--gradient);
        padding: 60px 24px;
        text-align: center;
        color: #fff;
    }
    .contact-hero h1 {
        font-size: clamp(1.75rem, 4vw, 2.75rem);
        font-weight: 800;
        margin-bottom: 12px;
    }
    .contact-hero p { font-size: 1.05rem; opacity: .88; }

    .contact-wrapper {
        max-width: 1100px;
        margin: 0 auto;
        padding: 64px 24px;
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 48px;
        align-items: start;
    }
    .form-card {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-2xl);
        padding: 40px;
        box-shadow: var(--shadow-md);
    }
    .form-card h2 { font-size: 1.35rem; font-weight: 700; margin-bottom: 8px; }
    .form-card > p { color: var(--gray); font-size: .9rem; margin-bottom: 28px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 18px; }
    .form-group label { font-size: .85rem; font-weight: 600; color: var(--dark-600); }
    .form-group input,
    .form-group select,
    .form-group textarea {
        padding: 11px 14px;
        border: 1.5px solid var(--gray-300);
        border-radius: var(--radius-md);
        font-size: .9rem;
        font-family: var(--font);
        color: var(--dark);
        background: #fff;
        transition: border-color var(--transition), box-shadow var(--transition);
        outline: none;
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    }
    .form-group textarea { resize: vertical; min-height: 130px; }
    .form-group .field-error { color: var(--danger); font-size: .8rem; }
    .btn-submit {
        width: 100%;
        padding: 13px;
        background: var(--gradient);
        color: #fff;
        border: none;
        border-radius: var(--radius-md);
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: opacity var(--transition), transform var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .btn-submit:hover { opacity: .92; transform: translateY(-1px); }
    .success-banner {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        border-radius: var(--radius-lg);
        padding: 18px 20px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 24px;
        color: #065f46;
    }
    .success-banner i { font-size: 1.2rem; flex-shrink: 0; margin-top: 2px; }
    .success-banner strong { display: block; margin-bottom: 4px; }
    .success-banner span { font-size: .875rem; }
    .contact-sidebar { display: flex; flex-direction: column; gap: 20px; }
    .info-card {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-xl);
        padding: 28px;
        box-shadow: var(--shadow-sm);
    }
    .info-card h3 { font-size: 1rem; font-weight: 700; margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid var(--gray-200); }
    .info-item { display: flex; gap: 14px; margin-bottom: 18px; align-items: flex-start; }
    .info-item:last-child { margin-bottom: 0; }
    .info-icon {
        width: 38px; height: 38px;
        border-radius: var(--radius-md);
        background: var(--primary-50);
        color: var(--primary);
        display: flex; align-items: center; justify-content: center;
        font-size: .95rem; flex-shrink: 0;
    }
    .info-text { font-size: .875rem; }
    .info-text strong { display: block; color: var(--dark); font-weight: 600; margin-bottom: 3px; }
    .info-text span, .info-text a { color: var(--gray); }
    .info-text a:hover { color: var(--primary); }
    .hours-list { display: flex; flex-direction: column; gap: 8px; }
    .hours-row { display: flex; justify-content: space-between; font-size: .85rem; }
    .hours-row span:first-child { color: var(--dark-600); font-weight: 500; }
    .hours-row span:last-child { color: var(--gray); }
    @media (max-width: 900px) {
        .contact-wrapper { grid-template-columns: 1fr; }
        .form-row { grid-template-columns: 1fr; }
    }
</style>
<?php $__env->stopPush(); ?>

<section class="contact-hero">
    <h1>Contact Us</h1>
    <p>Have a question or need help? We'd love to hear from you.</p>
</section>

<div class="contact-wrapper">
    <div class="form-card">
        <h2>Send us a Message</h2>
        <p>Fill in the form below and our team will respond within 24 hours.</p>

        <?php if(session('contact_success')): ?>
            <div class="success-banner">
                <i class="fas fa-circle-check"></i>
                <div>
                    <strong>Message sent successfully!</strong>
                    <span>Thank you for reaching out. Our team will get back to you within 24 business hours.</span>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('contact.submit')); ?>">
            <?php echo csrf_field(); ?>

            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">First Name <span style="color:var(--danger)">*</span></label>
                    <input type="text" id="first_name" name="first_name" value="<?php echo e(old('first_name')); ?>" placeholder="Rahul" required>
                    <?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="form-group">
                    <label for="last_name">Last Name <span style="color:var(--danger)">*</span></label>
                    <input type="text" id="last_name" name="last_name" value="<?php echo e(old('last_name')); ?>" placeholder="Sharma" required>
                    <?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email Address <span style="color:var(--danger)">*</span></label>
                <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="rahul@company.com" required>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label for="subject">Subject <span style="color:var(--danger)">*</span></label>
                <select id="subject" name="subject" required>
                    <option value="" disabled <?php echo e(old('subject') ? '' : 'selected'); ?>>Select a topic</option>
                    <option value="general" <?php echo e(old('subject') == 'general' ? 'selected' : ''); ?>>General Inquiry</option>
                    <option value="listing" <?php echo e(old('subject') == 'listing' ? 'selected' : ''); ?>>Listing Help</option>
                    <option value="billing" <?php echo e(old('subject') == 'billing' ? 'selected' : ''); ?>>Billing &amp; Payments</option>
                    <option value="technical" <?php echo e(old('subject') == 'technical' ? 'selected' : ''); ?>>Technical Support</option>
                    <option value="partnership" <?php echo e(old('subject') == 'partnership' ? 'selected' : ''); ?>>Partnership / Advertising</option>
                    <option value="abuse" <?php echo e(old('subject') == 'abuse' ? 'selected' : ''); ?>>Report Abuse</option>
                    <option value="other" <?php echo e(old('subject') == 'other' ? 'selected' : ''); ?>>Other</option>
                </select>
                <?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label for="message">Message <span style="color:var(--danger)">*</span></label>
                <textarea id="message" name="message" placeholder="Tell us how we can help you..." required><?php echo e(old('message')); ?></textarea>
                <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-paper-plane"></i> Send Message
            </button>
        </form>
    </div>

    <div class="contact-sidebar">
        <div class="info-card">
            <h3><i class="fas fa-circle-info" style="color:var(--primary); margin-right:8px;"></i> Contact Information</h3>
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-envelope"></i></div>
                <div class="info-text">
                    <strong>Email Us</strong>
                    <a href="mailto:support@adsonrent.com">support@adsonrent.com</a>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-phone"></i></div>
                <div class="info-text">
                    <strong>Call Us</strong>
                    <a href="tel:+918800000000">+91 88000 00000</a>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon"><i class="fas fa-location-dot"></i></div>
                <div class="info-text">
                    <strong>Office Address</strong>
                    <span>WeWork, Prestige Atlanta,<br>80 Feet Road, Koramangala,<br>Bengaluru, Karnataka 560034, India</span>
                </div>
            </div>
        </div>

        <div class="info-card">
            <h3><i class="fas fa-clock" style="color:var(--primary); margin-right:8px;"></i> Business Hours</h3>
            <div class="hours-list">
                <div class="hours-row"><span>Monday &ndash; Friday</span><span>9:00 AM &ndash; 6:00 PM IST</span></div>
                <div class="hours-row"><span>Saturday</span><span>10:00 AM &ndash; 2:00 PM IST</span></div>
                <div class="hours-row"><span>Sunday</span><span>Closed</span></div>
            </div>
        </div>

        <div class="info-card" style="background: var(--primary-50); border-color: var(--primary-100);">
            <div style="display:flex; gap:12px; align-items:flex-start;">
                <div style="width:40px; height:40px; border-radius:var(--radius-md); background:var(--primary); color:#fff; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <i class="fas fa-bolt"></i>
                </div>
                <div>
                    <strong style="display:block; color:var(--dark); margin-bottom:6px; font-size:.9rem;">Need Faster Support?</strong>
                    <p style="font-size:.825rem; color:var(--gray); line-height:1.6;">Pro and Elite plan members get priority email support with a 4-hour response time during business hours.</p>
                    <a href="<?php echo e(route('subscription.plans')); ?>" style="color:var(--primary); font-size:.825rem; font-weight:600; display:inline-block; margin-top:8px;">View Plans &rarr;</a>
                </div>
            </div>
        </div>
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
<?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/pages/contact.blade.php ENDPATH**/ ?>