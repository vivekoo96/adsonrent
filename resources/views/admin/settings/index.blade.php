@extends('layouts.admin')

@section('title', 'Site Settings')

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Site Settings</h1>
            <p class="text-muted small mb-0">Configure Adsonrent platform settings</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('admin.settings.store') }}" method="POST">
        @csrf

        {{-- Tab Navigation --}}
        <ul class="nav nav-tabs mb-0" id="settingsTabs" role="tablist">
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
                $firstTab = true;
            @endphp
            @foreach($groupedSettings as $group => $keys)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $firstTab ? 'active' : '' }}"
                            id="tab-{{ $group }}"
                            data-bs-toggle="tab"
                            data-bs-target="#pane-{{ $group }}"
                            type="button" role="tab">
                        <i class="fas fa-{{ $tabIcons[$group] ?? 'circle' }} me-1"></i>
                        {{ $tabLabels[$group] ?? ucfirst($group) }}
                    </button>
                </li>
                @php $firstTab = false; @endphp
            @endforeach
        </ul>

        <div class="tab-content">
            @php $firstTab = true; @endphp
            @foreach($groupedSettings as $group => $keys)
                <div class="tab-pane fade {{ $firstTab ? 'show active' : '' }}"
                     id="pane-{{ $group }}"
                     role="tabpanel">

                    <div class="card shadow-sm border-top-0 rounded-0 rounded-bottom">
                        <div class="card-body">
                            <div class="row g-3">
                                @foreach($keys as $key)
                                    @php
                                        $setting = $settings[$key] ?? null;
                                        $value   = $setting ? $setting->value : '';
                                        $type    = $setting ? ($setting->type ?? 'text') : 'text';
                                        $label   = ucwords(str_replace('_', ' ', $key));
                                    @endphp

                                    <div class="col-md-6">
                                        <label for="setting_{{ $key }}" class="form-label fw-semibold">
                                            {{ $label }}
                                        </label>

                                        @if($type === 'color')
                                            <div class="input-group">
                                                <input type="color"
                                                       name="settings[{{ $key }}]"
                                                       id="setting_{{ $key }}"
                                                       class="form-control form-control-color"
                                                       value="{{ $value ?: '#000000' }}"
                                                       title="Choose {{ $label }}">
                                                <input type="text"
                                                       class="form-control font-monospace"
                                                       id="setting_{{ $key }}_hex"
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
                                            <div class="form-check form-switch mt-1">
                                                <input class="form-check-input"
                                                       type="checkbox"
                                                       name="settings[{{ $key }}]"
                                                       id="setting_{{ $key }}"
                                                       value="1"
                                                       {{ $value ? 'checked' : '' }}>
                                                <label class="form-check-label" for="setting_{{ $key }}">
                                                    {{ $value ? 'Enabled' : 'Disabled' }}
                                                </label>
                                            </div>

                                        @elseif(str_contains($key, 'secret') || str_contains($key, 'password'))
                                            <input type="password"
                                                   name="settings[{{ $key }}]"
                                                   id="setting_{{ $key }}"
                                                   class="form-control font-monospace"
                                                   value="{{ $value }}"
                                                   autocomplete="off">
                                            <div class="form-text text-warning">
                                                <i class="fas fa-exclamation-triangle me-1"></i>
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
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                </div>
                @php $firstTab = false; @endphp
            @endforeach
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary px-5">
                <i class="fas fa-save me-1"></i> Save Settings
            </button>
        </div>

    </form>

</div>
@endsection

@push('scripts')
<script>
    // Sync color picker to hex text input
    document.querySelectorAll('input[type="color"]').forEach(function (picker) {
        picker.addEventListener('input', function () {
            const hexInput = document.getElementById(this.id + '_hex');
            if (hexInput) hexInput.value = this.value;
        });
    });
</script>
@endpush
