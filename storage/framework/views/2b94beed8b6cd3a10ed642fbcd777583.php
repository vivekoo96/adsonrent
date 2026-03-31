<?php $__env->startSection('title', 'Edit Business Profile'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
    }

    .page-header h1 { font-size: 1.4rem; font-weight: 700; color: var(--dark); }
    .page-header p  { font-size: .875rem; color: var(--gray); margin-top: 2px; }

    .form-layout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
        align-items: start;
    }

    .form-card {
        background: #fff;
        border-radius: var(--radius-lg);
        border: 1px solid var(--gray-200);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        margin-bottom: 20px;
    }

    .form-card-header {
        padding: 18px 24px;
        border-bottom: 1px solid var(--gray-100);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-card-header-icon {
        width: 34px;
        height: 34px;
        border-radius: var(--radius-md);
        background: var(--primary-50);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .9rem;
        flex-shrink: 0;
    }

    .form-card-header h2 { font-size: .95rem; font-weight: 700; color: var(--dark); }
    .form-card-header p  { font-size: .78rem; color: var(--gray); margin-top: 1px; }

    .form-card-body { padding: 24px; }

    .form-group { margin-bottom: 18px; }

    .form-label {
        display: block;
        font-size: .875rem;
        font-weight: 600;
        color: var(--dark-600);
        margin-bottom: 6px;
    }

    .form-label .req { color: var(--danger); margin-left: 2px; }
    .form-label .opt { font-size: .75rem; font-weight: 400; color: var(--gray); margin-left: 4px; }

    .form-input,
    .form-select,
    .form-textarea {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid var(--gray-300);
        border-radius: var(--radius-md);
        font-size: .875rem;
        font-family: var(--font);
        color: var(--dark);
        background: #fff;
        transition: border-color var(--transition), box-shadow var(--transition);
        outline: none;
    }

    .form-select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236b7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; padding-right: 36px; }

    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    }

    .form-textarea { resize: vertical; min-height: 120px; }
    .form-hint { font-size: .75rem; color: var(--gray); margin-top: 4px; }
    .form-error { font-size: .75rem; color: var(--danger); margin-top: 4px; display: flex; align-items: center; gap: 4px; }

    .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; }

    /* Categories */
    .categories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 8px;
        max-height: 220px;
        overflow-y: auto;
        padding: 2px;
    }

    .cat-checkbox { display: none; }

    .cat-label {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border: 1.5px solid var(--gray-200);
        border-radius: var(--radius-md);
        font-size: .8rem;
        font-weight: 500;
        color: var(--dark-600);
        cursor: pointer;
        transition: border-color var(--transition), background var(--transition);
        user-select: none;
    }

    .cat-label:hover { border-color: var(--primary-light); background: var(--primary-50); }

    .cat-checkbox:checked + .cat-label {
        border-color: var(--primary);
        background: var(--primary-50);
        color: var(--primary);
    }

    .cat-checkbox:checked + .cat-label .cat-check { opacity: 1; }
    .cat-check { opacity: 0; font-size: .7rem; transition: opacity var(--transition); }

    /* Current image display */
    .current-image-wrap {
        position: relative;
        display: inline-block;
        margin-bottom: 10px;
    }

    .current-image-wrap img {
        display: block;
        border-radius: var(--radius-md);
        border: 1px solid var(--gray-200);
        max-height: 120px;
        object-fit: cover;
        width: 100%;
    }

    .current-image-label {
        font-size: .75rem;
        color: var(--gray);
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* File upload */
    .file-upload-area {
        border: 2px dashed var(--gray-300);
        border-radius: var(--radius-md);
        padding: 18px;
        text-align: center;
        cursor: pointer;
        transition: border-color var(--transition), background var(--transition);
        position: relative;
    }

    .file-upload-area:hover { border-color: var(--primary); background: var(--primary-50); }
    .file-upload-area input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
    .file-upload-area i { font-size: 1.2rem; color: var(--gray-400); margin-bottom: 6px; display: block; }
    .file-upload-area p { font-size: .8rem; color: var(--gray); }

    .img-preview {
        width: 100%;
        max-height: 100px;
        object-fit: cover;
        border-radius: var(--radius-md);
        margin-top: 8px;
        border: 1px solid var(--gray-200);
        display: none;
    }

    /* Social links */
    .social-input-wrap {
        display: flex;
        align-items: center;
        border: 1.5px solid var(--gray-300);
        border-radius: var(--radius-md);
        overflow: hidden;
        transition: border-color var(--transition);
    }

    .social-input-wrap:focus-within { border-color: var(--primary); }

    .social-icon {
        width: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .875rem;
        color: var(--gray-400);
        background: var(--gray-100);
        border-right: 1px solid var(--gray-200);
        flex-shrink: 0;
        height: 42px;
    }

    .social-input {
        flex: 1;
        padding: 10px 14px;
        border: none;
        outline: none;
        font-size: .875rem;
        font-family: var(--font);
        color: var(--dark);
        background: transparent;
    }

    /* Sidebar */
    .sidebar-card {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        margin-bottom: 16px;
    }

    .sidebar-card-header {
        padding: 14px 18px;
        border-bottom: 1px solid var(--gray-100);
        font-size: .8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: var(--gray-400);
    }

    .sidebar-card-body { padding: 18px; }

    /* Status banner */
    .status-banner {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 14px;
        border-radius: var(--radius-md);
        font-size: .8rem;
        font-weight: 600;
        margin-bottom: 16px;
    }

    .status-banner-active   { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .status-banner-pending  { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
    .status-banner-draft    { background: var(--gray-100); color: var(--gray); border: 1px solid var(--gray-200); }
    .status-banner-suspended{ background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

    /* Submit */
    .btn-submit {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 28px;
        background: var(--gradient);
        color: #fff;
        border: none;
        border-radius: var(--radius-md);
        font-size: .9rem;
        font-weight: 600;
        cursor: pointer;
        transition: opacity var(--transition), transform var(--transition);
    }

    .btn-submit:hover { opacity: .9; transform: translateY(-1px); }

    .btn-cancel {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        background: #fff;
        color: var(--gray);
        border: 1.5px solid var(--gray-200);
        border-radius: var(--radius-md);
        font-size: .875rem;
        font-weight: 500;
        text-decoration: none;
        transition: background var(--transition);
    }

    .btn-cancel:hover { background: var(--gray-100); }

    @media (max-width: 1024px) { .form-layout { grid-template-columns: 1fr; } }
    @media (max-width: 640px) {
        .form-grid-2 { grid-template-columns: 1fr; }
        .form-grid-3 { grid-template-columns: 1fr; }
        .form-card-body { padding: 16px; }
    }
</style>

<div class="page-header">
    <div>
        <h1>Edit Business Profile</h1>
        <p>Update your business information for <?php echo e($businessProfile->business_name); ?></p>
    </div>
    <a href="<?php echo e(route('business-profiles.index')); ?>" style="font-size:.875rem; color:var(--gray); display:flex; align-items:center; gap:6px;">
        <i class="fas fa-arrow-left"></i> Back to Profiles
    </a>
</div>

<form method="POST" action="<?php echo e(route('business-profiles.update', $businessProfile)); ?>" enctype="multipart/form-data">
<?php echo csrf_field(); ?>
<?php echo method_field('PUT'); ?>

<div class="form-layout">
    
    <div>

        
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-header-icon"><i class="fas fa-building"></i></div>
                <div>
                    <h2>Basic Information</h2>
                    <p>Core details about your business</p>
                </div>
            </div>
            <div class="form-card-body">
                <div class="form-group">
                    <label class="form-label" for="business_name">Business Name <span class="req">*</span></label>
                    <input type="text" id="business_name" name="business_name"
                           class="form-input" value="<?php echo e(old('business_name', $businessProfile->business_name)); ?>" required>
                    <?php $__errorArgs = ['business_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><i class="fas fa-circle-exclamation"></i> <?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="business_type">Business Type <span class="req">*</span></label>
                        <select id="business_type" name="business_type" class="form-select" required>
                            <option value="">Select type...</option>
                            <?php $__currentLoopData = ['manufacturer' => 'Manufacturer','wholesaler' => 'Wholesaler','service_provider' => 'Service Provider','freelancer' => 'Freelancer','retailer' => 'Retailer','other' => 'Other']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($val); ?>" <?php echo e(old('business_type', $businessProfile->business_type) === $val ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['business_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><i class="fas fa-circle-exclamation"></i> <?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="years_in_business">Years in Business <span class="opt">(optional)</span></label>
                        <input type="number" id="years_in_business" name="years_in_business"
                               class="form-input" value="<?php echo e(old('years_in_business', $businessProfile->years_in_business)); ?>"
                               min="0" max="200">
                        <?php $__errorArgs = ['years_in_business'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><i class="fas fa-circle-exclamation"></i> <?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Description <span class="req">*</span></label>
                    <textarea id="description" name="description" class="form-textarea" rows="7" required><?php echo e(old('description', $businessProfile->description)); ?></textarea>
                    <div class="form-hint"><i class="fas fa-info-circle" style="font-size:.7rem;"></i> Minimum 300 words recommended for better visibility.</div>
                    <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><i class="fas fa-circle-exclamation"></i> <?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="services">Services / Products Offered <span class="opt">(optional)</span></label>
                    <textarea id="services" name="services" class="form-textarea" rows="4"
                              placeholder="One item per line"><?php echo e(old('services', is_array($businessProfile->services) ? implode("\n", $businessProfile->services) : $businessProfile->services)); ?></textarea>
                    <?php $__errorArgs = ['services'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><i class="fas fa-circle-exclamation"></i> <?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
        </div>

        
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-header-icon"><i class="fas fa-tags"></i></div>
                <div>
                    <h2>Categories</h2>
                    <p>Select up to 3 relevant categories</p>
                </div>
            </div>
            <div class="form-card-body">
                <div class="form-group">
                    <div class="categories-grid" id="categoriesGrid">
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $isSelected = in_array($cat->id, old('categories', $selectedCategories));
                        ?>
                        <div>
                            <input type="checkbox" class="cat-checkbox" name="categories[]"
                                   id="cat_<?php echo e($cat->id); ?>" value="<?php echo e($cat->id); ?>"
                                   <?php echo e($isSelected ? 'checked' : ''); ?>>
                            <label class="cat-label" for="cat_<?php echo e($cat->id); ?>">
                                <i class="fas fa-check cat-check"></i>
                                <?php echo e($cat->name); ?>

                            </label>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="form-hint" style="margin-top:10px;">Selected: <span id="catCount"><?php echo e(count(old('categories', $selectedCategories))); ?></span> / 3</div>
                    <?php $__errorArgs = ['categories'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><i class="fas fa-circle-exclamation"></i> <?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
        </div>

        
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-header-icon"><i class="fas fa-location-dot"></i></div>
                <div>
                    <h2>Location &amp; Contact</h2>
                    <p>Physical address and contact details</p>
                </div>
            </div>
            <div class="form-card-body">
                <div class="form-group">
                    <label class="form-label" for="address">Street Address <span class="opt">(optional)</span></label>
                    <input type="text" id="address" name="address" class="form-input"
                           value="<?php echo e(old('address', $businessProfile->address)); ?>">
                    <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><i class="fas fa-circle-exclamation"></i> <?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="city">City <span class="opt">(optional)</span></label>
                        <input type="text" id="city" name="city" class="form-input"
                               value="<?php echo e(old('city', $businessProfile->city)); ?>">
                        <?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><i class="fas fa-circle-exclamation"></i> <?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="state">State <span class="opt">(optional)</span></label>
                        <input type="text" id="state" name="state" class="form-input"
                               value="<?php echo e(old('state', $businessProfile->state)); ?>">
                        <?php $__errorArgs = ['state'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><i class="fas fa-circle-exclamation"></i> <?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="country">Country</label>
                        <input type="text" id="country" name="country" class="form-input"
                               value="<?php echo e(old('country', $businessProfile->country ?? 'India')); ?>">
                        <?php $__errorArgs = ['country'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><i class="fas fa-circle-exclamation"></i> <?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="postal_code">Postal Code <span class="opt">(optional)</span></label>
                        <input type="text" id="postal_code" name="postal_code" class="form-input"
                               value="<?php echo e(old('postal_code', $businessProfile->postal_code)); ?>">
                        <?php $__errorArgs = ['postal_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><i class="fas fa-circle-exclamation"></i> <?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <div class="form-grid-3">
                    <div class="form-group">
                        <label class="form-label" for="phone">Phone <span class="opt">(optional)</span></label>
                        <input type="tel" id="phone" name="phone" class="form-input"
                               value="<?php echo e(old('phone', $businessProfile->phone)); ?>">
                        <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><i class="fas fa-circle-exclamation"></i> <?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="email">Business Email <span class="opt">(optional)</span></label>
                        <input type="email" id="email" name="email" class="form-input"
                               value="<?php echo e(old('email', $businessProfile->email)); ?>">
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><i class="fas fa-circle-exclamation"></i> <?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="website">Website <span class="opt">(optional)</span></label>
                        <input type="url" id="website" name="website" class="form-input"
                               value="<?php echo e(old('website', $businessProfile->website)); ?>">
                        <?php $__errorArgs = ['website'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><i class="fas fa-circle-exclamation"></i> <?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-header-icon"><i class="fas fa-share-nodes"></i></div>
                <div>
                    <h2>Social Media Links</h2>
                    <p>Optional — helps build trust and visibility</p>
                </div>
            </div>
            <div class="form-card-body">
                <div class="form-grid-2">
                    <?php $__currentLoopData = [['whatsapp_link','fab fa-whatsapp','WhatsApp'], ['facebook_link','fab fa-facebook-f','Facebook'], ['instagram_link','fab fa-instagram','Instagram'], ['linkedin_link','fab fa-linkedin-in','LinkedIn'], ['twitter_link','fab fa-x-twitter','Twitter / X']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$field, $icon, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="form-group">
                        <label class="form-label"><?php echo e($label); ?></label>
                        <div class="social-input-wrap">
                            <div class="social-icon"><i class="<?php echo e($icon); ?>"></i></div>
                            <input type="url" name="<?php echo e($field); ?>" class="social-input"
                                   value="<?php echo e(old($field, $businessProfile->$field)); ?>">
                        </div>
                        <?php $__errorArgs = [$field];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><i class="fas fa-circle-exclamation"></i> <?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> Save Changes
            </button>
            <a href="<?php echo e(route('business-profiles.index')); ?>" class="btn-cancel">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </div>

    
    <div>
        
        <div class="sidebar-card">
            <div class="sidebar-card-header">Profile Status</div>
            <div class="sidebar-card-body">
                <?php
                    $st = $businessProfile->status;
                    $sc = match($st) {
                        'active'    => 'status-banner-active',
                        'pending'   => 'status-banner-pending',
                        'suspended' => 'status-banner-suspended',
                        default     => 'status-banner-draft',
                    };
                    $si = match($st) {
                        'active'    => 'fa-circle-check',
                        'pending'   => 'fa-clock',
                        'suspended' => 'fa-ban',
                        default     => 'fa-circle-minus',
                    };
                ?>
                <div class="status-banner <?php echo e($sc); ?>">
                    <i class="fas <?php echo e($si); ?>"></i> <?php echo e(ucfirst($st)); ?>

                </div>
                <div style="font-size:.8rem; color:var(--gray);">
                    <?php if($st === 'active'): ?>
                        Your profile is live and visible on Adsonrent.
                    <?php elseif($st === 'pending'): ?>
                        Under review. Usually approved within 24–48 hours.
                    <?php elseif($st === 'suspended'): ?>
                        Profile suspended. Contact support for details.
                    <?php else: ?>
                        Draft — not yet submitted for review.
                    <?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="sidebar-card">
            <div class="sidebar-card-header">Logo &amp; Cover Image</div>
            <div class="sidebar-card-body">
                <div class="form-group">
                    <label class="form-label">Business Logo</label>
                    <?php if($businessProfile->logo): ?>
                        <div class="current-image-label"><i class="fas fa-image"></i> Current logo</div>
                        <div class="current-image-wrap" style="width:80px; height:80px; border-radius:var(--radius-md); overflow:hidden; margin-bottom:10px;">
                            <img src="<?php echo e(Storage::url($businessProfile->logo)); ?>" alt="Current logo" style="width:100%; height:100%; object-fit:cover;">
                        </div>
                    <?php endif; ?>
                    <div class="file-upload-area">
                        <input type="file" name="logo" accept="image/*" id="logoInput" onchange="previewFile('logoInput','logoPreview')">
                        <i class="fas fa-camera"></i>
                        <p><?php echo e($businessProfile->logo ? 'Replace logo' : 'Upload logo'); ?></p>
                    </div>
                    <img id="logoPreview" class="img-preview" alt="Logo preview">
                    <?php $__errorArgs = ['logo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><i class="fas fa-circle-exclamation"></i> <?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Cover Image</label>
                    <?php if($businessProfile->cover_image): ?>
                        <div class="current-image-label"><i class="fas fa-panorama"></i> Current cover</div>
                        <div style="margin-bottom:10px;">
                            <img src="<?php echo e(Storage::url($businessProfile->cover_image)); ?>" alt="Current cover"
                                 style="width:100%; height:80px; object-fit:cover; border-radius:var(--radius-md); border:1px solid var(--gray-200);">
                        </div>
                    <?php endif; ?>
                    <div class="file-upload-area">
                        <input type="file" name="cover_image" accept="image/*" id="coverInput" onchange="previewFile('coverInput','coverPreview')">
                        <i class="fas fa-panorama"></i>
                        <p><?php echo e($businessProfile->cover_image ? 'Replace cover' : 'Upload cover'); ?></p>
                    </div>
                    <img id="coverPreview" class="img-preview" alt="Cover preview">
                    <?php $__errorArgs = ['cover_image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><i class="fas fa-circle-exclamation"></i> <?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
        </div>

        
        <div class="sidebar-card">
            <div class="sidebar-card-header">Profile Scores</div>
            <div class="sidebar-card-body">
                <div style="margin-bottom:14px;">
                    <div style="display:flex; justify-content:space-between; font-size:.8rem; font-weight:600; margin-bottom:5px;">
                        <span style="color:var(--dark-600);">Completeness</span>
                        <span style="color:var(--primary);"><?php echo e($businessProfile->completeness_score ?? 0); ?>%</span>
                    </div>
                    <div style="height:8px; background:var(--gray-200); border-radius:99px; overflow:hidden;">
                        <div style="height:100%; width:<?php echo e($businessProfile->completeness_score ?? 0); ?>%; background:var(--primary); border-radius:99px;"></div>
                    </div>
                </div>
                <div>
                    <div style="display:flex; justify-content:space-between; font-size:.8rem; font-weight:600; margin-bottom:5px;">
                        <span style="color:var(--dark-600);">AI Visibility</span>
                        <span style="color:var(--secondary);"><?php echo e($businessProfile->ai_visibility_score ?? 0); ?>%</span>
                    </div>
                    <div style="height:8px; background:var(--gray-200); border-radius:99px; overflow:hidden;">
                        <div style="height:100%; width:<?php echo e($businessProfile->ai_visibility_score ?? 0); ?>%; background:var(--secondary); border-radius:99px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</form>

<script>
    // Category limit
    (function () {
        const grid    = document.getElementById('categoriesGrid');
        const counter = document.getElementById('catCount');
        if (!grid) return;

        function updateState() {
            const checked = grid.querySelectorAll('input[type="checkbox"]:checked');
            counter.textContent = checked.length;
            const isMax = checked.length >= 3;
            grid.querySelectorAll('input[type="checkbox"]').forEach(function (cb) {
                if (!cb.checked) {
                    cb.disabled = isMax;
                    cb.nextElementSibling.style.opacity = isMax ? '.4' : '';
                    cb.nextElementSibling.style.cursor  = isMax ? 'not-allowed' : '';
                }
            });
        }

        grid.addEventListener('change', updateState);
        updateState();
    })();

    function previewFile(inputId, previewId) {
        var file = document.getElementById(inputId).files[0];
        if (!file) return;
        var reader = new FileReader();
        reader.onload = function (e) {
            var preview = document.getElementById(previewId);
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/business-profiles/edit.blade.php ENDPATH**/ ?>