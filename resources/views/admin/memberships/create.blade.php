@extends('layouts.admin')

@section('title', 'Create Membership Plan')

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Create Membership Plan</h1>
            <p class="text-muted small mb-0">Add a new subscription plan to Adsonrent</p>
        </div>
        <a href="{{ route('admin.memberships.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Plans
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.memberships.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    {{-- Plan Name --}}
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">
                            Plan Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="name" id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="e.g. Gold Plan"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Slug --}}
                    <div class="col-md-6">
                        <label for="slug" class="form-label fw-semibold">
                            Slug <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="slug" id="slug"
                               class="form-control font-monospace @error('slug') is-invalid @enderror"
                               value="{{ old('slug') }}"
                               placeholder="e.g. gold-plan"
                               required>
                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">URL-friendly identifier. Auto-filled from name.</div>
                    </div>

                    {{-- Description --}}
                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <textarea name="description" id="description" rows="3"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Brief description of this plan…">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Price --}}
                    <div class="col-md-4">
                        <label for="price" class="form-label fw-semibold">
                            Price (&#8377;) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">&#8377;</span>
                            <input type="number" name="price" id="price"
                                   class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price', '0') }}"
                                   min="0" step="0.01"
                                   placeholder="0.00"
                                   required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text">Set to 0 for a free plan.</div>
                    </div>

                    {{-- Duration Days --}}
                    <div class="col-md-4">
                        <label for="duration_days" class="form-label fw-semibold">Duration (days)</label>
                        <input type="number" name="duration_days" id="duration_days"
                               class="form-control @error('duration_days') is-invalid @enderror"
                               value="{{ old('duration_days') }}"
                               min="1"
                               placeholder="e.g. 30">
                        @error('duration_days')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Leave blank if using Lifetime option below.</div>
                    </div>

                    {{-- Max Listings --}}
                    <div class="col-md-4">
                        <label for="max_listings" class="form-label fw-semibold">Max Listings</label>
                        <input type="number" name="max_listings" id="max_listings"
                               class="form-control @error('max_listings') is-invalid @enderror"
                               value="{{ old('max_listings') }}"
                               min="1"
                               placeholder="Leave blank for unlimited">
                        @error('max_listings')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Leave blank for unlimited listings.</div>
                    </div>

                    {{-- Features --}}
                    <div class="col-md-8">
                        <label for="features_text" class="form-label fw-semibold">Features</label>
                        <textarea name="features_text" id="features_text" rows="5"
                                  class="form-control @error('features') is-invalid @enderror"
                                  placeholder="Featured listing&#10;Priority support&#10;Verified badge&#10;Analytics dashboard">{{ old('features_text', is_array(old('features')) ? implode("\n", old('features')) : '') }}</textarea>
                        @error('features')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">One feature per line. These will be displayed as bullet points.</div>
                    </div>

                    {{-- Sort Order --}}
                    <div class="col-md-4">
                        <label for="sort_order" class="form-label fw-semibold">Sort Order</label>
                        <input type="number" name="sort_order" id="sort_order"
                               class="form-control @error('sort_order') is-invalid @enderror"
                               value="{{ old('sort_order', 0) }}"
                               placeholder="0">
                        @error('sort_order')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Lower numbers appear first.</div>
                    </div>

                    {{-- Checkboxes --}}
                    <div class="col-12">
                        <div class="row g-3">
                            <div class="col-auto">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox"
                                           name="is_lifetime" id="is_lifetime" value="1"
                                           {{ old('is_lifetime') ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="is_lifetime">
                                        Lifetime Plan
                                        <span class="text-muted fw-normal small ms-1">(no expiry)</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-auto">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox"
                                           name="is_active" id="is_active" value="1"
                                           {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="is_active">
                                        Active
                                        <span class="text-muted fw-normal small ms-1">(visible to users)</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>{{-- end .row --}}

                <hr class="my-4">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Create Plan
                    </button>
                    <a href="{{ route('admin.memberships.index') }}" class="btn btn-outline-secondary px-4">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    // Auto-generate slug from name
    document.getElementById('name').addEventListener('input', function () {
        const slug = this.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        document.getElementById('slug').value = slug;
    });

    // Parse textarea features into hidden array inputs on submit
    document.querySelector('form').addEventListener('submit', function (e) {
        const textarea = document.getElementById('features_text');
        const lines = textarea.value.split('\n').map(l => l.trim()).filter(l => l.length > 0);
        // Remove the textarea from submission
        textarea.removeAttribute('name');
        // Add hidden inputs
        lines.forEach(function (line, i) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'features[' + i + ']';
            input.value = line;
            document.querySelector('form').appendChild(input);
        });
    });
</script>
@endpush
