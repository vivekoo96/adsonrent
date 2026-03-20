@extends('layouts.admin')

@section('title', 'Site Settings')

@section('content')

<div class="content-header">
    <div>
        <div class="content-title">Site Settings</div>
        <div class="content-subtitle">Configure Adsonrent platform settings</div>
    </div>
</div>

@php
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
@endphp

<form action="{{ route('admin.settings.store') }}" method="POST">
    @csrf

    {{-- Tab Navigation --}}
    <div style="display:flex; gap:0; border-bottom:2px solid #e2e8f0; margin-bottom:0;">
        @foreach($groupedSettings as $group => $keys)
            <button type="button"
                    class="settings-tab-btn"
                    data-tab="{{ $group }}"
                    onclick="switchSettingsTab('{{ $group }}')"
                    style="display:inline-flex;align-items:center;gap:.375rem;padding:.625rem 1.25rem;background:{{ $loop->first ? '#f8fafc' : 'none' }};border:none;border-bottom:2px solid {{ $loop->first ? '#3b82f6' : 'transparent' }};margin-bottom:-2px;font-size:.875rem;font-weight:600;color:{{ $loop->first ? '#3b82f6' : '#64748b' }};cursor:pointer;font-family:inherit;transition:all .15s;">
                <i class="fas fa-{{ $tabIcons[$group] ?? 'circle' }}"></i>
                {{ $tabLabels[$group] ?? ucfirst($group) }}
            </button>
        @endforeach
    </div>

    {{-- Tab Panes --}}
    @foreach($groupedSettings as $group => $keys)
        <div class="settings-tab-pane" data-pane="{{ $group }}" style="display:{{ $loop->first ? 'block' : 'none' }};">
            <div class="card" style="border-top-left-radius:0;border-top-right-radius:0;border-top:none;">
                <div class="card-body">
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:1.25rem;">
                        @foreach($keys as $key)
                            @php
                                $setting = $settings[$key] ?? null;
                                $value   = $setting ? $setting->value : '';
                                $type    = $setting ? ($setting->type ?? 'text') : 'text';
                                $label   = ucwords(str_replace('_', ' ', $key));
                            @endphp

                            <div class="form-group">
                                <label for="setting_{{ $key }}" class="form-label">{{ $label }}</label>

                                @if($type === 'color')
                                    <div style="display:flex;gap:.5rem;align-items:center;">
                                        <input type="color"
                                               name="settings[{{ $key }}]"
                                               id="setting_{{ $key }}"
                                               class="form-control"
                                               style="width:52px;padding:.25rem;cursor:pointer;"
                                               value="{{ $value ?: '#000000' }}"
                                               title="Choose {{ $label }}">
                                        <input type="text"
                                               class="form-control"
                                               id="setting_{{ $key }}_hex"
                                               style="font-family:monospace;flex:1;"
                                               value="{{ $value ?: '#000000' }}"
                                               placeholder="#000000"
                                               maxlength="7"
                                               oninput="document.getElementById('setting_{{ $key }}').value = this.value">
                                    </div>

                                @elseif($type === 'textarea')
                                    <textarea name="settings[{{ $key }}]"
                                              id="setting_{{ $key }}"
                                              rows="3"
                                              class="form-control">{{ $value }}</textarea>

                                @elseif($type === 'boolean' || $type === 'toggle')
                                    <div style="display:flex;align-items:center;gap:.75rem;margin-top:.25rem;">
                                        <label style="position:relative;display:inline-block;width:44px;height:24px;flex-shrink:0;">
                                            <input type="checkbox"
                                                   name="settings[{{ $key }}]"
                                                   id="setting_{{ $key }}"
                                                   value="1"
                                                   {{ $value ? 'checked' : '' }}
                                                   style="opacity:0;width:0;height:0;position:absolute;"
                                                   onchange="this.parentElement.querySelector('span').style.background = this.checked ? '#3b82f6' : '#cbd5e1'; this.parentElement.querySelector('span em').style.left = this.checked ? '22px' : '2px';">
                                            <span style="position:absolute;inset:0;background:{{ $value ? '#3b82f6' : '#cbd5e1' }};border-radius:9999px;transition:.2s;cursor:pointer;">
                                                <em style="position:absolute;top:2px;left:{{ $value ? '22px' : '2px' }};width:20px;height:20px;background:white;border-radius:50%;transition:.2s;display:block;"></em>
                                            </span>
                                        </label>
                                        <span style="font-size:.875rem;color:#374151;" id="setting_{{ $key }}_label">
                                            {{ $value ? 'Enabled' : 'Disabled' }}
                                        </span>
                                    </div>

                                @elseif(str_contains($key, 'secret') || str_contains($key, 'password'))
                                    <input type="password"
                                           name="settings[{{ $key }}]"
                                           id="setting_{{ $key }}"
                                           class="form-control"
                                           style="font-family:monospace;"
                                           value="{{ $value }}"
                                           autocomplete="off">
                                    <div class="form-hint" style="color:#f59e0b;">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        Keep this value confidential.
                                    </div>

                                @else
                                    <input type="text"
                                           name="settings[{{ $key }}]"
                                           id="setting_{{ $key }}"
                                           class="form-control"
                                           value="{{ $value }}"
                                           placeholder="Enter {{ strtolower($label) }}">
                                @endif

                                @error("settings.{$key}")
                                    <div style="color:#ef4444;font-size:.8125rem;margin-top:.25rem;">{{ $message }}</div>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <div style="margin-top:1.5rem;">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Save Settings
        </button>
    </div>

</form>

@endsection

@push('scripts')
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
@endpush
