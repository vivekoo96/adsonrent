@extends('layouts.admin')

@section('title', 'Create Category')

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Create Category</h1>
            <p class="text-muted small mb-0">Add a new listing category</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Categories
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
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    {{-- Name --}}
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">
                            Category Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="name" id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="e.g. Electronics"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Slug (auto-generated, read-only hint) --}}
                    <div class="col-md-6">
                        <label for="slug_preview" class="form-label fw-semibold">Slug</label>
                        <input type="text" id="slug_preview"
                               class="form-control bg-light font-monospace"
                               placeholder="auto-generated from name"
                               readonly>
                        <div class="form-text">Generated automatically from the category name.</div>
                    </div>

                    {{-- Description --}}
                    <div class="col-12">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <textarea name="description" id="description" rows="3"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Brief description of this category…">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Icon --}}
                    <div class="col-md-4">
                        <label for="icon" class="form-label fw-semibold">
                            Icon
                            <span class="text-muted fw-normal small">(Font Awesome class)</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text" id="icon-preview">
                                <i class="fas fa-tag" id="icon-preview-i"></i>
                            </span>
                            <input type="text" name="icon" id="icon"
                                   class="form-control font-monospace @error('icon') is-invalid @enderror"
                                   value="{{ old('icon') }}"
                                   placeholder="e.g. laptop">
                            @error('icon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text">
                            Enter the icon name without the <code>fa-</code> prefix.
                            Browse at <a href="https://fontawesome.com/icons" target="_blank">fontawesome.com/icons</a>.
                        </div>
                    </div>

                    {{-- Parent Category --}}
                    <div class="col-md-4">
                        <label for="parent_id" class="form-label fw-semibold">Parent Category</label>
                        <select name="parent_id" id="parent_id"
                                class="form-select @error('parent_id') is-invalid @enderror">
                            <option value="">— Top-level category —</option>
                            @foreach($categories as $parent)
                                <option value="{{ $parent->id }}"
                                    {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                    {{ $parent->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('parent_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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

                    {{-- Is Active --}}
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox"
                                   name="is_active" id="is_active" value="1"
                                   {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_active">
                                Active
                                <span class="text-muted fw-normal small ms-1">(visible on the site)</span>
                            </label>
                        </div>
                    </div>

                </div>{{-- end .row --}}

                <hr class="my-4">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Create Category
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary px-4">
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
    // Auto-generate slug preview from name
    document.getElementById('name').addEventListener('input', function () {
        const slug = this.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        document.getElementById('slug_preview').value = slug;
    });

    // Live icon preview
    document.getElementById('icon').addEventListener('input', function () {
        const val = this.value.trim();
        const el = document.getElementById('icon-preview-i');
        el.className = val ? 'fas fa-' + val : 'fas fa-tag';
    });
</script>
@endpush
