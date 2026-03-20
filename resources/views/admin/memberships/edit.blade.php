@extends('layouts.admin')

@section('title', 'Edit Plan — ' . $membership->name)

@section('content')

<div class="content-header">
    <div>
        <div class="content-title">Edit Plan: {{ $membership->name }}</div>
        <div class="content-subtitle">Update the details for this membership plan</div>
    </div>
    <a href="{{ route('admin.memberships.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Plans
    </a>
</div>

@if($errors->any())
    <div class="alert alert-error" style="align-items:flex-start;flex-direction:column;gap:.5rem;">
        <strong style="display:flex;align-items:center;gap:.5rem;">
            <i class="fas fa-exclamation-circle"></i> Please fix the following errors:
        </strong>
        <ul style="margin:.25rem 0 0 1.25rem;padding:0;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.memberships.update', $membership) }}" method="POST" id="membership-form">
            @csrf
            @method('PUT')

            {{-- Row 1: Name + Slug --}}
            <div class="two-col" style="margin-bottom:1.25rem;">
                <div class="form-group" style="margin-bottom:0;">
                    <label for="name" class="form-label">
                        Plan Name <span style="color:#ef4444;">*</span>
                    </label>
                    <input type="text"
                           name="name"
                           id="name"
                           class="form-control"
                           style="{{ $errors->has('name') ? 'border-color:#ef4444;' : '' }}"
                           value="{{ old('name', $membership->name) }}"
                           required>
                    @error('name')
                        <div style="color:#ef4444;font-size:.8125rem;margin-top:.25rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label for="slug" class="form-label">
                        Slug <span style="color:#ef4444;">*</span>
                    </label>
                    <input type="text"
                           name="slug"
                           id="slug"
                           class="form-control"
                           style="font-family:monospace;{{ $errors->has('slug') ? 'border-color:#ef4444;' : '' }}"
                           value="{{ old('slug', $membership->slug) }}"
                           required>
                    @error('slug')
                        <div style="color:#ef4444;font-size:.8125rem;margin-top:.25rem;">{{ $message }}</div>
                    @enderror
                    <div class="form-hint">URL-friendly identifier.</div>
                </div>
            </div>

            {{-- Description --}}
            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea name="description"
                          id="description"
                          rows="3"
                          class="form-control"
                          style="{{ $errors->has('description') ? 'border-color:#ef4444;' : '' }}">{{ old('description', $membership->description) }}</textarea>
                @error('description')
                    <div style="color:#ef4444;font-size:.8125rem;margin-top:.25rem;">{{ $message }}</div>
                @enderror
            </div>

            {{-- Row 2: Price + Duration + Max Listings --}}
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1.25rem;margin-bottom:1.25rem;">

                <div class="form-group" style="margin-bottom:0;">
                    <label for="price" class="form-label">
                        Price (&#8377;) <span style="color:#ef4444;">*</span>
                    </label>
                    <div style="display:flex;align-items:center;gap:0;">
                        <span style="display:inline-flex;align-items:center;padding:.625rem .75rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-right:none;border-radius:8px 0 0 8px;font-size:.875rem;color:#64748b;">&#8377;</span>
                        <input type="number"
                               name="price"
                               id="price"
                               class="form-control"
                               style="border-radius:0 8px 8px 0;{{ $errors->has('price') ? 'border-color:#ef4444;' : '' }}"
                               value="{{ old('price', $membership->price) }}"
                               min="0"
                               step="0.01"
                               required>
                    </div>
                    @error('price')
                        <div style="color:#ef4444;font-size:.8125rem;margin-top:.25rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label for="duration_days" class="form-label">Duration (days)</label>
                    <input type="number"
                           name="duration_days"
                           id="duration_days"
                           class="form-control"
                           style="{{ $errors->has('duration_days') ? 'border-color:#ef4444;' : '' }}"
                           value="{{ old('duration_days', $membership->duration_days) }}"
                           min="1"
                           placeholder="Leave blank for lifetime">
                    @error('duration_days')
                        <div style="color:#ef4444;font-size:.8125rem;margin-top:.25rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label for="max_listings" class="form-label">Max Listings</label>
                    <input type="number"
                           name="max_listings"
                           id="max_listings"
                           class="form-control"
                           style="{{ $errors->has('max_listings') ? 'border-color:#ef4444;' : '' }}"
                           value="{{ old('max_listings', $membership->max_listings) }}"
                           min="1"
                           placeholder="Blank = unlimited">
                    @error('max_listings')
                        <div style="color:#ef4444;font-size:.8125rem;margin-top:.25rem;">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            {{-- Row 3: Features + Sort Order --}}
            @php
                $featuresValue = old('features_text',
                    is_array($membership->features)
                        ? implode("\n", $membership->features)
                        : ''
                );
            @endphp
            <div class="two-col" style="margin-bottom:1.25rem;">

                <div class="form-group" style="margin-bottom:0;">
                    <label for="features_text" class="form-label">Features</label>
                    <textarea name="features_text"
                              id="features_text"
                              rows="5"
                              class="form-control"
                              style="{{ $errors->has('features') ? 'border-color:#ef4444;' : '' }}"
                              placeholder="One feature per line">{{ $featuresValue }}</textarea>
                    @error('features')
                        <div style="color:#ef4444;font-size:.8125rem;margin-top:.25rem;">{{ $message }}</div>
                    @enderror
                    <div class="form-hint">One feature per line.</div>
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label for="sort_order" class="form-label">Sort Order</label>
                    <input type="number"
                           name="sort_order"
                           id="sort_order"
                           class="form-control"
                           style="{{ $errors->has('sort_order') ? 'border-color:#ef4444;' : '' }}"
                           value="{{ old('sort_order', $membership->sort_order ?? 0) }}">
                    @error('sort_order')
                        <div style="color:#ef4444;font-size:.8125rem;margin-top:.25rem;">{{ $message }}</div>
                    @enderror
                    <div class="form-hint">Lower numbers appear first.</div>
                </div>

            </div>

            {{-- Toggles --}}
            @php
                $isLifetime = old('is_lifetime', $membership->is_lifetime);
                $isActive   = old('is_active',   $membership->is_active);
            @endphp
            <div style="display:flex;gap:2rem;flex-wrap:wrap;margin-bottom:1.5rem;">

                <div style="display:flex;align-items:center;gap:.75rem;">
                    <label style="position:relative;display:inline-block;width:44px;height:24px;flex-shrink:0;">
                        <input type="checkbox"
                               name="is_lifetime"
                               id="is_lifetime"
                               value="1"
                               {{ $isLifetime ? 'checked' : '' }}
                               style="opacity:0;width:0;height:0;position:absolute;"
                               onchange="syncToggle(this,'lifetime-label')">
                        <span id="is_lifetime_track" style="position:absolute;inset:0;background:{{ $isLifetime ? '#3b82f6' : '#cbd5e1' }};border-radius:9999px;transition:.2s;cursor:pointer;">
                            <em id="is_lifetime_thumb" style="position:absolute;top:2px;left:{{ $isLifetime ? '22px' : '2px' }};width:20px;height:20px;background:white;border-radius:50%;transition:.2s;display:block;"></em>
                        </span>
                    </label>
                    <div>
                        <span class="form-label" style="margin:0;display:block;" id="lifetime-label">Lifetime Plan</span>
                        <span style="font-size:.8125rem;color:#94a3b8;">No expiry date</span>
                    </div>
                </div>

                <div style="display:flex;align-items:center;gap:.75rem;">
                    <label style="position:relative;display:inline-block;width:44px;height:24px;flex-shrink:0;">
                        <input type="checkbox"
                               name="is_active"
                               id="is_active"
                               value="1"
                               {{ $isActive ? 'checked' : '' }}
                               style="opacity:0;width:0;height:0;position:absolute;"
                               onchange="syncToggle(this,'active-label')">
                        <span id="is_active_track" style="position:absolute;inset:0;background:{{ $isActive ? '#3b82f6' : '#cbd5e1' }};border-radius:9999px;transition:.2s;cursor:pointer;">
                            <em id="is_active_thumb" style="position:absolute;top:2px;left:{{ $isActive ? '22px' : '2px' }};width:20px;height:20px;background:white;border-radius:50%;transition:.2s;display:block;"></em>
                        </span>
                    </label>
                    <div>
                        <span class="form-label" style="margin:0;display:block;" id="active-label">Active</span>
                        <span style="font-size:.8125rem;color:#94a3b8;">Visible to users</span>
                    </div>
                </div>

            </div>

            <div style="border-top:1px solid #e2e8f0;padding-top:1.5rem;display:flex;gap:.75rem;align-items:center;flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Plan
                </button>
                <a href="{{ route('admin.memberships.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
                <form action="{{ route('admin.memberships.destroy', $membership) }}"
                      method="POST"
                      style="margin-left:auto;"
                      onsubmit="return confirm('Delete this plan permanently?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete Plan
                    </button>
                </form>
            </div>

        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Toggle switch helper
function syncToggle(cb, labelId) {
    var trackId = cb.id + '_track';
    var thumbId = cb.id + '_thumb';
    var track   = document.getElementById(trackId);
    var thumb   = document.getElementById(thumbId);
    if (track) track.style.background = cb.checked ? '#3b82f6' : '#cbd5e1';
    if (thumb) thumb.style.left       = cb.checked ? '22px' : '2px';
}

// Parse textarea features into hidden array inputs on submit
document.getElementById('membership-form').addEventListener('submit', function () {
    var textarea = document.getElementById('features_text');
    var lines    = textarea.value.split('\n').map(function (l) { return l.trim(); }).filter(function (l) { return l.length > 0; });
    textarea.removeAttribute('name');
    var form = this;
    lines.forEach(function (line, i) {
        var input   = document.createElement('input');
        input.type  = 'hidden';
        input.name  = 'features[' + i + ']';
        input.value = line;
        form.appendChild(input);
    });
});
</script>
@endpush
