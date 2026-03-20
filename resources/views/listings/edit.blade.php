@extends('layouts.dashboard')

@section('title', 'Edit Listing')

@section('content')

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
        grid-template-columns: 1fr 320px;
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

    .form-textarea { resize: vertical; min-height: 160px; }
    .form-hint { font-size: .75rem; color: var(--gray); margin-top: 4px; }
    .form-error { font-size: .75rem; color: var(--danger); margin-top: 4px; display: flex; align-items: center; gap: 4px; }

    .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; }

    /* Price */
    .price-input-wrap {
        display: flex;
        align-items: center;
        border: 1.5px solid var(--gray-300);
        border-radius: var(--radius-md);
        overflow: hidden;
        transition: border-color var(--transition);
    }

    .price-input-wrap:focus-within { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,.1); }

    .price-symbol {
        padding: 10px 14px;
        background: var(--gray-100);
        border-right: 1px solid var(--gray-200);
        font-size: .9rem;
        font-weight: 600;
        color: var(--dark-600);
        flex-shrink: 0;
    }

    .price-input {
        flex: 1;
        padding: 10px 14px;
        border: none;
        outline: none;
        font-size: .875rem;
        font-family: var(--font);
        color: var(--dark);
        background: transparent;
    }

    /* Contact methods */
    .contact-methods-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 8px;
    }

    .contact-checkbox { display: none; }

    .contact-label {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 9px 12px;
        border: 1.5px solid var(--gray-200);
        border-radius: var(--radius-md);
        font-size: .8rem;
        font-weight: 500;
        color: var(--dark-600);
        cursor: pointer;
        transition: border-color var(--transition), background var(--transition);
        user-select: none;
    }

    .contact-label:hover { border-color: var(--primary-light); background: var(--primary-50); }

    .contact-checkbox:checked + .contact-label {
        border-color: var(--primary);
        background: var(--primary-50);
        color: var(--primary);
    }

    /* Current images */
    .current-images-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
        gap: 10px;
        margin-bottom: 14px;
    }

    .current-img-wrap {
        position: relative;
    }

    .current-img-wrap img {
        width: 100%;
        height: 90px;
        object-fit: cover;
        border-radius: var(--radius-md);
        border: 1px solid var(--gray-200);
        display: block;
    }

    .img-remove-check { display: none; }

    .img-remove-label {
        position: absolute;
        top: 5px;
        right: 5px;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: rgba(255,255,255,.9);
        border: 1px solid var(--gray-200);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: .65rem;
        color: var(--gray);
        transition: background var(--transition), color var(--transition);
    }

    .img-remove-label:hover { background: var(--danger); color: #fff; border-color: var(--danger); }

    .img-remove-check:checked ~ .img-remove-overlay {
        display: flex;
    }

    .img-remove-overlay {
        display: none;
        position: absolute;
        inset: 0;
        background: rgba(239,68,68,.6);
        border-radius: var(--radius-md);
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: .75rem;
        font-weight: 700;
    }

    /* New image upload */
    .multi-upload-area {
        border: 2px dashed var(--gray-300);
        border-radius: var(--radius-md);
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: border-color var(--transition), background var(--transition);
        position: relative;
    }

    .multi-upload-area:hover { border-color: var(--primary); background: var(--primary-50); }
    .multi-upload-area input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
    .multi-upload-area i { font-size: 1.5rem; color: var(--gray-400); margin-bottom: 8px; display: block; }
    .multi-upload-area p { font-size: .8rem; color: var(--gray); }

    .preview-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
        gap: 8px;
        margin-top: 10px;
    }

    .preview-grid img {
        width: 100%;
        height: 80px;
        object-fit: cover;
        border-radius: var(--radius-md);
        border: 1px solid var(--primary-100);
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
        margin-bottom: 10px;
    }

    .status-banner-active   { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .status-banner-pending  { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
    .status-banner-draft    { background: var(--gray-100); color: var(--gray); border: 1px solid var(--gray-200); }
    .status-banner-rejected { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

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
        <h1>Edit Listing</h1>
        <p>Updating: {{ $listing->title }}</p>
    </div>
    <a href="{{ route('dashboard/listings.index') }}" style="font-size:.875rem; color:var(--gray); display:flex; align-items:center; gap:6px;">
        <i class="fas fa-arrow-left"></i> Back to Listings
    </a>
</div>

<form method="POST" action="{{ route('dashboard/listings.update', $listing) }}" enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="form-layout">
    {{-- Main column --}}
    <div>

        {{-- Core Details --}}
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-header-icon"><i class="fas fa-list-ul"></i></div>
                <div>
                    <h2>Listing Details</h2>
                    <p>Core information about your product or service</p>
                </div>
            </div>
            <div class="form-card-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="business_profile_id">Business Profile <span class="req">*</span></label>
                        <select id="business_profile_id" name="business_profile_id" class="form-select" required>
                            <option value="">Select business...</option>
                            @foreach($businessProfiles as $profile)
                                <option value="{{ $profile->id }}" {{ old('business_profile_id', $listing->business_profile_id) == $profile->id ? 'selected' : '' }}>
                                    {{ $profile->business_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('business_profile_id') <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="type">Listing Type <span class="req">*</span></label>
                        <select id="type" name="type" class="form-select" required>
                            <option value="service" {{ old('type', $listing->type) === 'service' ? 'selected' : '' }}>Service</option>
                            <option value="product" {{ old('type', $listing->type) === 'product' ? 'selected' : '' }}>Product</option>
                        </select>
                        @error('type') <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="title">Listing Title <span class="req">*</span></label>
                    <input type="text" id="title" name="title" class="form-input"
                           value="{{ old('title', $listing->title) }}" required>
                    @error('title') <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="category_id">Category <span class="req">*</span></label>
                    <select id="category_id" name="category_id" class="form-select" required>
                        <option value="">Select category...</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $listing->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Description <span class="req">*</span></label>
                    <textarea id="description" name="description" class="form-textarea" rows="8" required>{{ old('description', $listing->description) }}</textarea>
                    <div class="form-hint">
                        Word count: <span id="wordCount">0</span>
                        <span id="wordCountStatus" style="margin-left:4px;"></span>
                    </div>
                    @error('description') <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="tags">Tags <span class="opt">(optional)</span></label>
                    <input type="text" id="tags" name="tags" class="form-input"
                           value="{{ old('tags', is_array($listing->tags) ? implode(', ', $listing->tags) : $listing->tags) }}"
                           placeholder="Comma separated tags">
                    @error('tags') <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        {{-- Pricing --}}
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-header-icon"><i class="fas fa-indian-rupee-sign"></i></div>
                <div>
                    <h2>Pricing</h2>
                    <p>Set your price or mark as negotiable</p>
                </div>
            </div>
            <div class="form-card-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="price">Price <span class="opt">(optional)</span></label>
                        <div class="price-input-wrap">
                            <span class="price-symbol">&#8377;</span>
                            <input type="number" id="price" name="price" class="price-input"
                                   value="{{ old('price', $listing->price) }}" min="0" step="0.01">
                        </div>
                        @error('price') <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="price_type">Price Type</label>
                        <select id="price_type" name="price_type" class="form-select">
                            <option value="fixed"      {{ old('price_type', $listing->price_type) === 'fixed'      ? 'selected' : '' }}>Fixed Price</option>
                            <option value="negotiable" {{ old('price_type', $listing->price_type) === 'negotiable' ? 'selected' : '' }}>Negotiable</option>
                            <option value="contact"    {{ old('price_type', $listing->price_type) === 'contact'    ? 'selected' : '' }}>Contact for Price</option>
                        </select>
                        @error('price_type') <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Location --}}
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-header-icon"><i class="fas fa-location-dot"></i></div>
                <div><h2>Location</h2></div>
            </div>
            <div class="form-card-body">
                <div class="form-grid-3">
                    <div class="form-group">
                        <label class="form-label" for="location_city">City</label>
                        <input type="text" id="location_city" name="location_city" class="form-input"
                               value="{{ old('location_city', $listing->location_city) }}">
                        @error('location_city') <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="location_state">State</label>
                        <input type="text" id="location_state" name="location_state" class="form-input"
                               value="{{ old('location_state', $listing->location_state) }}">
                        @error('location_state') <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="location_country">Country</label>
                        <input type="text" id="location_country" name="location_country" class="form-input"
                               value="{{ old('location_country', $listing->location_country ?? 'India') }}">
                        @error('location_country') <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Contact Methods --}}
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-header-icon"><i class="fas fa-phone"></i></div>
                <div><h2>Contact Methods</h2></div>
            </div>
            <div class="form-card-body">
                <div class="contact-methods-grid">
                    @foreach(['call' => ['fas fa-phone','Call'], 'email' => ['fas fa-envelope','Email'], 'whatsapp' => ['fab fa-whatsapp','WhatsApp'], 'website' => ['fas fa-globe','Website']] as $val => [$icon, $label])
                    @php $isChecked = in_array($val, old('contact_methods', is_array($listing->contact_methods) ? $listing->contact_methods : [])); @endphp
                    <div>
                        <input type="checkbox" class="contact-checkbox" name="contact_methods[]"
                               id="cm_{{ $val }}" value="{{ $val }}" {{ $isChecked ? 'checked' : '' }}>
                        <label class="contact-label" for="cm_{{ $val }}">
                            <i class="{{ $icon }}"></i> {{ $label }}
                        </label>
                    </div>
                    @endforeach
                </div>
                @error('contact_methods') <div class="form-error" style="margin-top:8px;"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div> @enderror
            </div>
        </div>

        {{-- Expiry --}}
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-header-icon"><i class="fas fa-calendar"></i></div>
                <div><h2>Expiry Date <span style="font-size:.75rem; color:var(--gray); font-weight:400;">(optional)</span></h2></div>
            </div>
            <div class="form-card-body">
                <div class="form-group" style="margin-bottom:0;">
                    <input type="date" id="expires_at" name="expires_at" class="form-input"
                           value="{{ old('expires_at', $listing->expires_at ? $listing->expires_at->format('Y-m-d') : '') }}"
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                    @error('expires_at') <div class="form-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> Save &amp; Resubmit
            </button>
            <a href="{{ route('dashboard/listings.index') }}" class="btn-cancel">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </div>

    {{-- Sidebar --}}
    <div>
        {{-- Status --}}
        <div class="sidebar-card">
            <div class="sidebar-card-header">Listing Status</div>
            <div class="sidebar-card-body">
                @php
                    $st = $listing->status;
                    $sc = match($st) {
                        'active'   => 'status-banner-active',
                        'pending'  => 'status-banner-pending',
                        'rejected' => 'status-banner-rejected',
                        default    => 'status-banner-draft',
                    };
                @endphp
                <div class="status-banner {{ $sc }}">
                    <i class="fas fa-{{ $st === 'active' ? 'circle-check' : ($st === 'pending' ? 'clock' : 'circle-xmark') }}"></i>
                    {{ ucfirst($st) }}
                </div>
                <div style="font-size:.8rem; color:var(--gray);">
                    Saving will re-submit this listing for admin approval.
                </div>
            </div>
        </div>

        {{-- Images --}}
        <div class="sidebar-card">
            <div class="sidebar-card-header">Images</div>
            <div class="sidebar-card-body">
                @if(!empty($currentImages))
                    <div style="font-size:.78rem; color:var(--gray); margin-bottom:8px;">
                        <i class="fas fa-info-circle" style="font-size:.7rem;"></i> Check images to remove them
                    </div>
                    <div class="current-images-grid">
                        @foreach($currentImages as $imgPath)
                        <div class="current-img-wrap">
                            <img src="{{ Storage::url($imgPath) }}" alt="Image">
                            <input type="checkbox" class="img-remove-check" name="remove_images[]"
                                   id="rm_{{ $loop->index }}" value="{{ $imgPath }}">
                            <label class="img-remove-label" for="rm_{{ $loop->index }}" title="Remove this image">
                                <i class="fas fa-times"></i>
                            </label>
                            <div class="img-remove-overlay">
                                <span>Remove</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif

                @if(count($currentImages ?? []) < 5)
                    <div class="multi-upload-area">
                        <input type="file" name="images[]" multiple accept="image/*" id="newImagesInput" onchange="previewNewImages(event)">
                        <i class="fas fa-plus-circle"></i>
                        <p>Add more images ({{ 5 - count($currentImages ?? []) }} slots remaining)</p>
                    </div>
                    <div class="preview-grid" id="newImagePreviewGrid"></div>
                @endif

                @error('images') <div class="form-error" style="margin-top:8px;"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div> @enderror
            </div>
        </div>

        {{-- Approval note --}}
        <div class="sidebar-card">
            <div class="sidebar-card-header">Approval Note</div>
            <div class="sidebar-card-body">
                <div style="font-size:.8rem; color:var(--dark-600); line-height:1.6;">
                    <i class="fas fa-triangle-exclamation" style="color:var(--warning); margin-right:4px;"></i>
                    Every edit re-submits your listing for admin review. It will be temporarily hidden from public view until re-approved.
                </div>
            </div>
        </div>
    </div>
</div>

</form>

<script>
    // Word count
    (function () {
        var desc   = document.getElementById('description');
        var count  = document.getElementById('wordCount');
        var status = document.getElementById('wordCountStatus');
        if (!desc) return;

        function update() {
            var words = desc.value.trim().split(/\s+/).filter(Boolean).length;
            count.textContent = words;
            if (words >= 300) {
                status.textContent = '✓ Good';
                status.style.color = 'var(--success)';
            } else {
                status.textContent = '(' + (300 - words) + ' more recommended)';
                status.style.color = 'var(--warning)';
            }
        }

        desc.addEventListener('input', update);
        update();
    })();

    // Remove image overlay toggle
    document.querySelectorAll('.img-remove-check').forEach(function (cb) {
        cb.addEventListener('change', function () {
            var overlay = this.parentElement.querySelector('.img-remove-overlay');
            if (overlay) overlay.style.display = this.checked ? 'flex' : 'none';
        });
    });

    // New image preview
    function previewNewImages(event) {
        var grid  = document.getElementById('newImagePreviewGrid');
        var files = event.target.files;
        grid.innerHTML = '';
        var max = Math.min(files.length, {{ 5 - count($currentImages ?? []) }});
        for (var i = 0; i < max; i++) {
            (function (file) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    var img = document.createElement('img');
                    img.src = e.target.result;
                    img.alt = 'New preview';
                    grid.appendChild(img);
                };
                reader.readAsDataURL(file);
            })(files[i]);
        }
    }
</script>

@endsection
