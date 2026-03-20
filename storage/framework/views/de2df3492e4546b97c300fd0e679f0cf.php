<?php $__env->startSection('title', 'Create Advertisement'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .page-header { margin-bottom: 28px; }
    .page-header h1 { font-size: 1.4rem; font-weight: 700; color: var(--dark); }
    .page-header p { font-size: .875rem; color: var(--gray); margin-top: 4px; }

    .create-ad-grid {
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
    }
    .form-card-header {
        padding: 20px 28px;
        border-bottom: 1px solid var(--gray-100);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .form-card-header i { color: var(--primary); font-size: 1rem; }
    .form-card-header h2 { font-size: 1rem; font-weight: 600; color: var(--dark); }
    .form-card-header p { font-size: .8rem; color: var(--gray); margin-top: 2px; }
    .form-card-body { padding: 28px; }

    .form-group { margin-bottom: 20px; }
    .form-label {
        display: block;
        font-size: .875rem;
        font-weight: 600;
        color: var(--dark-600);
        margin-bottom: 6px;
    }
    .form-label .req { color: var(--danger); margin-left: 2px; }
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
    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    }
    .form-textarea { resize: vertical; min-height: 90px; }
    .form-hint { font-size: .78rem; color: var(--gray); margin-top: 5px; }
    .field-error { font-size: .78rem; color: var(--danger); margin-top: 4px; }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    /* Upload zone */
    .upload-zone {
        border: 2px dashed var(--gray-300);
        border-radius: var(--radius-lg);
        padding: 32px 20px;
        text-align: center;
        cursor: pointer;
        transition: border-color var(--transition), background var(--transition);
        position: relative;
    }
    .upload-zone:hover, .upload-zone.dragging {
        border-color: var(--primary);
        background: var(--primary-50);
    }
    .upload-zone input[type="file"] {
        position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
    }
    .upload-icon {
        width: 44px; height: 44px;
        background: var(--primary-50); color: var(--primary);
        border-radius: var(--radius-md);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem; margin: 0 auto 12px;
    }
    .upload-zone p { font-size: .875rem; color: var(--dark-600); margin-bottom: 4px; }
    .upload-zone span { font-size: .8rem; color: var(--gray); }

    /* Type selector */
    .type-options { display: flex; flex-direction: column; gap: 10px; }
    .type-option {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px;
        border: 1.5px solid var(--gray-200);
        border-radius: var(--radius-lg);
        cursor: pointer;
        transition: border-color var(--transition), background var(--transition);
    }
    .type-option:hover { border-color: var(--primary); background: var(--primary-50); }
    .type-option input[type="radio"] { accent-color: var(--primary); width: 16px; height: 16px; flex-shrink: 0; }
    .type-option.selected { border-color: var(--primary); background: var(--primary-50); }
    .type-icon {
        width: 36px; height: 36px;
        border-radius: var(--radius-md);
        display: flex; align-items: center; justify-content: center;
        font-size: .95rem; flex-shrink: 0;
    }
    .type-icon.banner { background: #eff6ff; color: var(--primary); }
    .type-icon.sidebar { background: #f0fdf4; color: #16a34a; }
    .type-icon.featured { background: #fef3c7; color: #b45309; }
    .type-label strong { display: block; font-size: .875rem; font-weight: 600; color: var(--dark); }
    .type-label span { font-size: .78rem; color: var(--gray); }
    .type-price {
        margin-left: auto;
        font-size: .85rem;
        font-weight: 700;
        color: var(--primary);
        white-space: nowrap;
    }

    /* Placement pricing sidebar */
    .sidebar-card {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }
    .sidebar-card-header {
        padding: 16px 20px;
        background: var(--gradient);
        color: #fff;
    }
    .sidebar-card-header h3 { font-size: .9375rem; font-weight: 700; }
    .sidebar-card-header p { font-size: .8rem; opacity: .88; margin-top: 3px; }
    .sidebar-card-body { padding: 20px; }
    .placement-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-md);
        margin-bottom: 10px;
        transition: box-shadow var(--transition);
    }
    .placement-item:last-child { margin-bottom: 0; }
    .placement-item:hover { box-shadow: var(--shadow-sm); }
    .placement-thumb {
        width: 36px; height: 36px;
        border-radius: var(--radius-md);
        display: flex; align-items: center; justify-content: center;
        font-size: .9rem; flex-shrink: 0;
    }
    .placement-info { flex: 1; min-width: 0; }
    .placement-info strong { display: block; font-size: .875rem; font-weight: 600; color: var(--dark); }
    .placement-info span { font-size: .78rem; color: var(--gray); line-height: 1.4; display: block; margin-top: 2px; }
    .placement-price {
        font-size: .9rem; font-weight: 700;
        color: var(--primary); white-space: nowrap; align-self: center;
    }

    .budget-input-wrap { position: relative; }
    .budget-symbol {
        position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
        font-size: .95rem; font-weight: 700; color: var(--dark-600);
    }
    .budget-input { padding-left: 28px !important; }

    .btn-primary {
        padding: 11px 24px;
        background: var(--gradient);
        color: #fff;
        border: none;
        border-radius: var(--radius-md);
        font-size: .9rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: opacity var(--transition), transform var(--transition);
    }
    .btn-primary:hover { opacity: .9; transform: translateY(-1px); }
    .btn-secondary {
        padding: 11px 20px;
        background: transparent;
        color: var(--dark-600);
        border: 1.5px solid var(--gray-300);
        border-radius: var(--radius-md);
        font-size: .875rem;
        font-weight: 500;
        cursor: pointer;
        transition: background var(--transition), border-color var(--transition);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-secondary:hover { background: var(--gray-100); border-color: var(--gray-400); }

    @media (max-width: 900px) {
        .create-ad-grid { grid-template-columns: 1fr; }
        .form-row { grid-template-columns: 1fr; }
    }
</style>

<div class="page-header">
    <h1>Create Advertisement</h1>
    <p>Set up a new ad campaign to promote your business on Adsonrent.</p>
</div>

<form method="POST" action="<?php echo e(route('ads.store')); ?>" enctype="multipart/form-data" id="createAdForm">
<?php echo csrf_field(); ?>

<div class="create-ad-grid">
    
    <div>
        
        <div class="form-card" style="margin-bottom:20px;">
            <div class="form-card-header">
                <i class="fas fa-pen-to-square"></i>
                <div>
                    <h2>Ad Details</h2>
                    <p>Enter the basic information about your ad</p>
                </div>
            </div>
            <div class="form-card-body">
                <div class="form-group">
                    <label class="form-label" for="title">Ad Title <span class="req">*</span></label>
                    <input type="text" id="title" name="title" class="form-input" value="<?php echo e(old('title')); ?>" placeholder="e.g. Summer Sale — 30% Off All Services" required>
                    <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="target_url">Destination URL <span class="req">*</span></label>
                    <input type="url" id="target_url" name="target_url" class="form-input" value="<?php echo e(old('target_url')); ?>" placeholder="https://your-website.com/landing-page" required>
                    <p class="form-hint">Where should users go when they click your ad?</p>
                    <?php $__errorArgs = ['target_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label class="form-label">Ad Type <span class="req">*</span></label>
                    <input type="hidden" name="type" id="adTypeInput" value="<?php echo e(old('type', 'banner')); ?>">
                    <div class="type-options">
                        <label class="type-option <?php echo e(old('type', 'banner') === 'banner' ? 'selected' : ''); ?>" onclick="selectType('banner', this)">
                            <input type="radio" name="_type_display" value="banner" <?php echo e(old('type', 'banner') === 'banner' ? 'checked' : ''); ?>>
                            <div class="type-icon banner"><i class="fas fa-rectangle-wide"></i></div>
                            <div class="type-label">
                                <strong>Banner Ad</strong>
                                <span>Full-width horizontal banner displayed at the top of listing pages</span>
                            </div>
                            <span class="type-price">₹999/week</span>
                        </label>
                        <label class="type-option <?php echo e(old('type') === 'sidebar' ? 'selected' : ''); ?>" onclick="selectType('sidebar', this)">
                            <input type="radio" name="_type_display" value="sidebar" <?php echo e(old('type') === 'sidebar' ? 'checked' : ''); ?>>
                            <div class="type-icon sidebar"><i class="fas fa-sidebar"></i></div>
                            <div class="type-label">
                                <strong>Sidebar Ad</strong>
                                <span>Square placement in the sidebar, visible across all listing pages</span>
                            </div>
                            <span class="type-price">₹499/week</span>
                        </label>
                        <label class="type-option <?php echo e(old('type') === 'featured' ? 'selected' : ''); ?>" onclick="selectType('featured', this)">
                            <input type="radio" name="_type_display" value="featured" <?php echo e(old('type') === 'featured' ? 'checked' : ''); ?>>
                            <div class="type-icon featured"><i class="fas fa-star"></i></div>
                            <div class="type-label">
                                <strong>Featured Listing</strong>
                                <span>Highlighted placement at the top of search results and category pages</span>
                            </div>
                            <span class="type-price">₹1,499/week</span>
                        </label>
                    </div>
                    <?php $__errorArgs = ['type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
        </div>

        
        <div class="form-card" style="margin-bottom:20px;">
            <div class="form-card-header">
                <i class="fas fa-image"></i>
                <div>
                    <h2>Ad Creative</h2>
                    <p>Upload the image for your advertisement</p>
                </div>
            </div>
            <div class="form-card-body">
                <div class="form-group">
                    <label class="form-label">Ad Image <span class="req">*</span></label>
                    <div class="upload-zone" id="uploadZone">
                        <input type="file" name="image" id="imageInput" accept="image/jpeg,image/png,image/webp,image/gif" onchange="previewImage(this)">
                        <div id="uploadPlaceholder">
                            <div class="upload-icon"><i class="fas fa-cloud-arrow-up"></i></div>
                            <p>Click to upload or drag and drop</p>
                            <span>PNG, JPG, WebP — Max 2MB</span>
                        </div>
                        <div id="imagePreview" style="display:none;">
                            <img id="previewImg" src="" alt="Preview" style="max-height:160px; border-radius:var(--radius-md); margin: 0 auto;">
                            <p style="margin-top:8px; font-size:.8rem; color:var(--gray);" id="previewName"></p>
                        </div>
                    </div>
                    <p class="form-hint">Recommended sizes: Banner 1200×150px, Sidebar 300×300px, Featured 600×400px</p>
                    <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
        </div>

        
        <div class="form-card">
            <div class="form-card-header">
                <i class="fas fa-calendar-days"></i>
                <div>
                    <h2>Schedule &amp; Budget</h2>
                    <p>Set when your ad runs and your total budget</p>
                </div>
            </div>
            <div class="form-card-body">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="start_date">Start Date <span class="req">*</span></label>
                        <input type="date" id="start_date" name="start_date" class="form-input" value="<?php echo e(old('start_date', date('Y-m-d'))); ?>" min="<?php echo e(date('Y-m-d')); ?>" required>
                        <?php $__errorArgs = ['start_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="end_date">End Date <span class="req">*</span></label>
                        <input type="date" id="end_date" name="end_date" class="form-input" value="<?php echo e(old('end_date', date('Y-m-d', strtotime('+7 days')))); ?>" min="<?php echo e(date('Y-m-d')); ?>" required>
                        <?php $__errorArgs = ['end_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="budget">Total Budget (₹) <span class="req">*</span></label>
                    <div class="budget-input-wrap">
                        <span class="budget-symbol">₹</span>
                        <input type="number" id="budget" name="budget" class="form-input budget-input" value="<?php echo e(old('budget')); ?>" placeholder="2000" min="100" step="100" required>
                    </div>
                    <p class="form-hint">Minimum budget: ₹100. Your ad runs until the budget is spent or the end date is reached.</p>
                    <?php $__errorArgs = ['budget'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap; padding-top:8px;">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-rocket"></i> Create Ad Campaign
                    </button>
                    <a href="<?php echo e(route('ads.index')); ?>" class="btn-secondary">
                        <i class="fas fa-arrow-left"></i> Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>

    
    <div>
        <div class="sidebar-card">
            <div class="sidebar-card-header">
                <h3><i class="fas fa-tag" style="margin-right:8px;"></i> Ad Placement Pricing</h3>
                <p>Choose the right placement for your goal</p>
            </div>
            <div class="sidebar-card-body">
                <div class="placement-item">
                    <div class="placement-thumb" style="background:#eff6ff; color:var(--primary);">
                        <i class="fas fa-rectangle-wide"></i>
                    </div>
                    <div class="placement-info">
                        <strong>Banner Ad</strong>
                        <span>Full-width, maximum visibility. Shown at top of listings. Best for brand awareness.</span>
                    </div>
                    <div class="placement-price">₹999<br><span style="font-size:.7rem; font-weight:400; color:var(--gray);">/week</span></div>
                </div>

                <div class="placement-item">
                    <div class="placement-thumb" style="background:#f0fdf4; color:#16a34a;">
                        <i class="fas fa-sidebar"></i>
                    </div>
                    <div class="placement-info">
                        <strong>Sidebar Ad</strong>
                        <span>Square placement in sidebar. Lower cost, good for sustained visibility.</span>
                    </div>
                    <div class="placement-price">₹499<br><span style="font-size:.7rem; font-weight:400; color:var(--gray);">/week</span></div>
                </div>

                <div class="placement-item">
                    <div class="placement-thumb" style="background:#fef3c7; color:#b45309;">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="placement-info">
                        <strong>Featured Listing</strong>
                        <span>Top of search &amp; category results. Highest intent traffic. Best for leads.</span>
                    </div>
                    <div class="placement-price">₹1,499<br><span style="font-size:.7rem; font-weight:400; color:var(--gray);">/week</span></div>
                </div>

                <div style="background:var(--primary-50); border-radius:var(--radius-md); padding:14px; margin-top:14px;">
                    <p style="font-size:.8rem; color:var(--dark-600); line-height:1.65;">
                        <i class="fas fa-circle-info" style="color:var(--primary); margin-right:6px;"></i>
                        All ad campaigns are reviewed before going live. Approval typically takes 2–4 business hours. You will be notified by email once approved.
                    </p>
                </div>
            </div>
        </div>

        
        <div style="background:#fff; border:1px solid var(--gray-200); border-radius:var(--radius-lg); padding:20px; margin-top:16px; box-shadow:var(--shadow-sm);">
            <h4 style="font-size:.875rem; font-weight:700; margin-bottom:10px; display:flex; align-items:center; gap:6px;">
                <i class="fas fa-circle-question" style="color:var(--primary);"></i> Need Help?
            </h4>
            <p style="font-size:.8rem; color:var(--gray); line-height:1.65; margin-bottom:12px;">Our team can help you create high-performing ads and optimise your budget.</p>
            <a href="<?php echo e(route('contact')); ?>" style="font-size:.8rem; color:var(--primary); font-weight:600; display:flex; align-items:center; gap:6px;">
                <i class="fas fa-envelope"></i> Contact our ad team
            </a>
        </div>
    </div>
</div>

</form>

<?php $__env->startPush('scripts'); ?>
<script>
    function selectType(type, el) {
        document.querySelectorAll('.type-option').forEach(function(o) { o.classList.remove('selected'); });
        el.classList.add('selected');
        document.getElementById('adTypeInput').value = type;
    }

    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('previewName').textContent = input.files[0].name;
                document.getElementById('uploadPlaceholder').style.display = 'none';
                document.getElementById('imagePreview').style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Drag and drop
    var zone = document.getElementById('uploadZone');
    if (zone) {
        zone.addEventListener('dragover', function(e) { e.preventDefault(); zone.classList.add('dragging'); });
        zone.addEventListener('dragleave', function() { zone.classList.remove('dragging'); });
        zone.addEventListener('drop', function(e) {
            e.preventDefault();
            zone.classList.remove('dragging');
            var file = e.dataTransfer.files[0];
            if (file) {
                var input = document.getElementById('imageInput');
                var dt = new DataTransfer();
                dt.items.add(file);
                input.files = dt.files;
                previewImage(input);
            }
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/ads/create.blade.php ENDPATH**/ ?>