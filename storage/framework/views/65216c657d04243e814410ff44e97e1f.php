<?php $__env->startSection('title', 'Site Settings'); ?>

<?php $__env->startSection('content'); ?>

<div class="content-header">
    <div>
        <div class="content-title">Site Settings</div>
        <div class="content-subtitle">Configure Adsonrent platform settings</div>
    </div>
</div>

<?php
    $tabIcons = [
        'general'  => 'cog',
        'payment'  => 'credit-card',
        'security' => 'shield-alt',
        'features' => 'toggle-on',
    ];
    $tabLabels = [
        'general'  => 'General',
        'payment'  => 'Payment',
        'security' => 'Security',
        'features' => 'Features',
    ];
    $tabKeys = array_keys($groupedSettings);
    $firstTab = $tabKeys[0] ?? null;
?>

<form action="<?php echo e(route('admin.settings.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>

    
    <div style="display:flex; gap:0; border-bottom:2px solid #e2e8f0; margin-bottom:0;">
        <?php $__currentLoopData = $groupedSettings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $keys): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button type="button"
                    class="settings-tab-btn"
                    data-tab="<?php echo e($group); ?>"
                    onclick="switchSettingsTab('<?php echo e($group); ?>')"
                    style="display:inline-flex;align-items:center;gap:.375rem;padding:.625rem 1.25rem;background:<?php echo e($loop->first ? '#f8fafc' : 'none'); ?>;border:none;border-bottom:2px solid <?php echo e($loop->first ? '#3b82f6' : 'transparent'); ?>;margin-bottom:-2px;font-size:.875rem;font-weight:600;color:<?php echo e($loop->first ? '#3b82f6' : '#64748b'); ?>;cursor:pointer;font-family:inherit;transition:all .15s;">
                <i class="fas fa-<?php echo e($tabIcons[$group] ?? 'circle'); ?>"></i>
                <?php echo e($tabLabels[$group] ?? ucfirst($group)); ?>

            </button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <?php $__currentLoopData = $groupedSettings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $keys): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="settings-tab-pane" data-pane="<?php echo e($group); ?>" style="display:<?php echo e($loop->first ? 'block' : 'none'); ?>;">
            <div class="card" style="border-top-left-radius:0;border-top-right-radius:0;border-top:none;">
                <div class="card-body">
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:1.25rem;">
                        <?php $__currentLoopData = $keys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $setting = $settings[$key] ?? null;
                                $value   = $setting ? $setting->value : '';
                                $type    = $setting ? ($setting->type ?? 'text') : 'text';
                                $label   = ucwords(str_replace('_', ' ', $key));
                            ?>

                            <div class="form-group">
                                <label for="setting_<?php echo e($key); ?>" class="form-label"><?php echo e($label); ?></label>

                                <?php if($type === 'color'): ?>
                                    <div style="display:flex;gap:.5rem;align-items:center;">
                                        <input type="color"
                                               name="settings[<?php echo e($key); ?>]"
                                               id="setting_<?php echo e($key); ?>"
                                               class="form-control"
                                               style="width:52px;padding:.25rem;cursor:pointer;"
                                               value="<?php echo e($value ?: '#000000'); ?>"
                                               title="Choose <?php echo e($label); ?>">
                                        <input type="text"
                                               class="form-control"
                                               id="setting_<?php echo e($key); ?>_hex"
                                               style="font-family:monospace;flex:1;"
                                               value="<?php echo e($value ?: '#000000'); ?>"
                                               placeholder="#000000"
                                               maxlength="7"
                                               oninput="document.getElementById('setting_<?php echo e($key); ?>').value = this.value">
                                    </div>

                                <?php elseif($type === 'textarea'): ?>
                                    <textarea name="settings[<?php echo e($key); ?>]"
                                              id="setting_<?php echo e($key); ?>"
                                              rows="3"
                                              class="form-control"><?php echo e($value); ?></textarea>

                                <?php elseif($type === 'boolean' || $type === 'toggle'): ?>
                                    <div style="display:flex;align-items:center;gap:.75rem;margin-top:.25rem;">
                                        <label style="position:relative;display:inline-block;width:44px;height:24px;flex-shrink:0;">
                                            <input type="checkbox"
                                                   name="settings[<?php echo e($key); ?>]"
                                                   id="setting_<?php echo e($key); ?>"
                                                   value="1"
                                                   <?php echo e($value ? 'checked' : ''); ?>

                                                   style="opacity:0;width:0;height:0;position:absolute;"
                                                   onchange="this.parentElement.querySelector('span').style.background = this.checked ? '#3b82f6' : '#cbd5e1'; this.parentElement.querySelector('span em').style.left = this.checked ? '22px' : '2px';">
                                            <span style="position:absolute;inset:0;background:<?php echo e($value ? '#3b82f6' : '#cbd5e1'); ?>;border-radius:9999px;transition:.2s;cursor:pointer;">
                                                <em style="position:absolute;top:2px;left:<?php echo e($value ? '22px' : '2px'); ?>;width:20px;height:20px;background:white;border-radius:50%;transition:.2s;display:block;"></em>
                                            </span>
                                        </label>
                                        <span style="font-size:.875rem;color:#374151;" id="setting_<?php echo e($key); ?>_label">
                                            <?php echo e($value ? 'Enabled' : 'Disabled'); ?>

                                        </span>
                                    </div>

                                <?php elseif(str_contains($key, 'secret') || str_contains($key, 'password')): ?>
                                    <input type="password"
                                           name="settings[<?php echo e($key); ?>]"
                                           id="setting_<?php echo e($key); ?>"
                                           class="form-control"
                                           style="font-family:monospace;"
                                           value="<?php echo e($value); ?>"
                                           autocomplete="off">
                                    <div class="form-hint" style="color:#f59e0b;">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        Keep this value confidential.
                                    </div>

                                <?php else: ?>
                                    <input type="text"
                                           name="settings[<?php echo e($key); ?>]"
                                           id="setting_<?php echo e($key); ?>"
                                           class="form-control"
                                           value="<?php echo e($value); ?>"
                                           placeholder="Enter <?php echo e(strtolower($label)); ?>">
                                <?php endif; ?>

                                <?php $__errorArgs = ["settings.{$key}"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div style="color:#ef4444;font-size:.8125rem;margin-top:.25rem;"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <div style="margin-top:1.5rem;">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Save Settings
        </button>
    </div>

</form>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function switchSettingsTab(group) {
    document.querySelectorAll('.settings-tab-btn').forEach(function(btn) {
        var on = btn.getAttribute('data-tab') === group;
        btn.style.color            = on ? '#3b82f6' : '#64748b';
        btn.style.borderBottomColor = on ? '#3b82f6' : 'transparent';
        btn.style.background       = on ? '#f8fafc'  : 'none';
    });
    document.querySelectorAll('.settings-tab-pane').forEach(function(pane) {
        pane.style.display = pane.getAttribute('data-pane') === group ? 'block' : 'none';
    });
}

// Color picker sync
document.querySelectorAll('input[type="color"]').forEach(function(picker) {
    picker.addEventListener('input', function() {
        var hex = document.getElementById(this.id + '_hex');
        if (hex) hex.value = this.value;
    });
});

// Toggle label sync
document.querySelectorAll('input[type="checkbox"][id^="setting_"]').forEach(function(cb) {
    cb.addEventListener('change', function() {
        var lbl = document.getElementById(this.id + '_label');
        if (lbl) lbl.textContent = this.checked ? 'Enabled' : 'Disabled';
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\vvive\Herd\wisdom-lead\resources\views/admin/settings/index.blade.php ENDPATH**/ ?>