<?php $__env->startSection('title', 'Profile Settings'); ?>

<?php $__env->startSection('content'); ?>

<?php $user = auth()->user(); ?>

<style>
    .page-header {
        margin-bottom: 24px;
    }
    .page-header h1 {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--dark);
    }
    .page-header p { font-size: .875rem; color: var(--gray); margin-top: 4px; }

    .form-card {
        background: #fff;
        border-radius: var(--radius-lg);
        border: 1px solid var(--gray-200);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        max-width: 640px;
    }

    .form-card-header {
        padding: 20px 28px;
        border-bottom: 1px solid var(--gray-100);
    }

    .form-card-header h2 { font-size: 1rem; font-weight: 600; color: var(--dark); }
    .form-card-header p  { font-size: .8rem; color: var(--gray); margin-top: 2px; }

    .form-card-body { padding: 28px; }

    .form-group { margin-bottom: 20px; }

    .form-label {
        display: block;
        font-size: .875rem;
        font-weight: 600;
        color: var(--dark-600);
        margin-bottom: 6px;
    }

    .form-label span.req { color: var(--danger); margin-left: 2px; }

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
        appearance: none;
    }

    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    }

    .form-input[readonly],
    .form-input:disabled {
        background: var(--gray-100);
        color: var(--gray);
        cursor: not-allowed;
    }

    .form-hint { font-size: .75rem; color: var(--gray); margin-top: 4px; }

    .form-error {
        font-size: .75rem;
        color: var(--danger);
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* Avatar section */
    .avatar-section {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 24px;
        padding-bottom: 24px;
        border-bottom: 1px solid var(--gray-100);
    }

    .avatar-preview {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: var(--gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        font-weight: 700;
        color: #fff;
        overflow: hidden;
        flex-shrink: 0;
        border: 3px solid var(--gray-200);
    }

    .avatar-preview img { width: 100%; height: 100%; object-fit: cover; }

    .avatar-upload-info h3 { font-size: .9rem; font-weight: 600; color: var(--dark); }
    .avatar-upload-info p { font-size: .8rem; color: var(--gray); margin-top: 2px; margin-bottom: 10px; }

    .btn-upload {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: var(--radius-md);
        font-size: .8rem;
        font-weight: 600;
        color: var(--primary);
        background: var(--primary-50);
        border: 1.5px solid var(--primary-100);
        cursor: pointer;
        transition: background var(--transition);
    }

    .btn-upload:hover { background: var(--primary-100); }

    .btn-upload input[type="file"] { display: none; }

    /* Submit button */
    .btn-submit {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 24px;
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

    .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    @media (max-width: 640px) {
        .form-grid-2 { grid-template-columns: 1fr; }
        .form-card-body { padding: 20px; }
        .avatar-section { flex-direction: column; align-items: flex-start; }
    }
</style>

<div class="page-header">
    <h1>Profile Settings</h1>
    <p>Update your personal information and avatar.</p>
</div>

<?php if(session('success')): ?>
    <div style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; border-radius:var(--radius-md); padding:12px 16px; margin-bottom:20px; font-size:.875rem; display:flex; align-items:center; gap:8px;">
        <i class="fas fa-circle-check"></i> <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<div class="form-card">
    <div class="form-card-header">
        <h2>Personal Information</h2>
        <p>This information will be associated with your account.</p>
    </div>

    <div class="form-card-body">
        <form method="POST" action="<?php echo e(route('profile.update')); ?>" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>

            
            <div class="avatar-section">
                <div class="avatar-preview" id="avatarPreview">
                    <?php if($user->avatar): ?>
                        <img src="<?php echo e(Storage::url($user->avatar)); ?>" alt="<?php echo e($user->name); ?>" id="avatarImg">
                    <?php else: ?>
                        <span id="avatarInitial"><?php echo e(strtoupper(substr($user->name, 0, 1))); ?></span>
                        <img src="" alt="" id="avatarImg" style="display:none;">
                    <?php endif; ?>
                </div>
                <div class="avatar-upload-info">
                    <h3>Profile Photo</h3>
                    <p>JPG, PNG or GIF. Max 2MB.</p>
                    <label class="btn-upload">
                        <i class="fas fa-camera"></i> Change Photo
                        <input type="file" name="avatar" accept="image/*" id="avatarInput" onchange="previewAvatar(event)">
                    </label>
                </div>
            </div>

            
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="name">Full Name <span class="req">*</span></label>
                    <input type="text" id="name" name="name"
                           class="form-input <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('name', $user->name)); ?>" required>
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="form-error"><i class="fas fa-circle-exclamation"></i> <?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone"
                           class="form-input <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('phone', $user->phone)); ?>"
                           placeholder="+91 98765 43210">
                    <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="form-error"><i class="fas fa-circle-exclamation"></i> <?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            
            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       class="form-input" value="<?php echo e($user->email); ?>" readonly>
                <div class="form-hint"><i class="fas fa-lock" style="font-size:.7rem;"></i> Email cannot be changed. Contact support if needed.</div>
            </div>

            
            <div class="form-group">
                <label class="form-label">Membership Plan</label>
                <div style="display:flex; align-items:center; gap:10px;">
                    <span style="padding:6px 14px; background:var(--primary-50); color:var(--primary); border-radius:99px; font-size:.8rem; font-weight:700;">
                        <i class="fas fa-<?php echo e($user->isFreeMember() ? 'user' : 'crown'); ?>" style="margin-right:4px;"></i>
                        <?php echo e(ucfirst($user->membership_type ?? 'free')); ?> Plan
                    </span>
                    <?php if($user->isFreeMember()): ?>
                        <a href="<?php echo e(route('dashboard.membership')); ?>" style="font-size:.8rem; color:var(--primary); font-weight:500;">Upgrade &rarr;</a>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="form-group" style="padding-top:4px; border-top:1px solid var(--gray-100); margin-top:4px;">
                <div style="font-size:.8rem; color:var(--gray);">
                    <i class="fas fa-calendar-alt" style="margin-right:4px; opacity:.6;"></i>
                    Member since <?php echo e($user->created_at->format('d M Y')); ?>

                </div>
            </div>

            <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <a href="<?php echo e(route('dashboard')); ?>" style="font-size:.875rem; color:var(--gray); font-weight:500;">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
    function previewAvatar(event) {
        const file = event.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('avatarImg');
            const initial = document.getElementById('avatarInitial');
            img.src = e.target.result;
            img.style.display = 'block';
            if (initial) initial.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/dashboard/profile.blade.php ENDPATH**/ ?>