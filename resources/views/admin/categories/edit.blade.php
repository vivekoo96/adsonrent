@extends('layouts.admin')

@section('title', 'Edit Category — ' . $category->name)

@section('content')
<div class="content-header">
    <div>
        <div class="content-title">Edit Category: {{ $category->name }}</div>
        <div class="content-subtitle">Update details for this category</div>
    </div>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Categories
    </a>
</div>

@if($errors->any())
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <div>
            <strong>Please fix the following errors:</strong>
            <ul style="margin:.375rem 0 0 1rem;padding:0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">

                {{-- Name --}}
                <div class="form-group">
                    <label for="name" class="form-label">
                        Category Name <span style="color:#ef4444;">*</span>
                    </label>
                    <input type="text" name="name" id="name"
                           class="form-control"
                           value="{{ old('name', $category->name) }}"
                           required>
                    @error('name')
                        <div style="color:#ef4444;font-size:.8125rem;margin-top:.25rem;">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Slug (informational, read-only) --}}
                <div class="form-group">
                    <label class="form-label">Current Slug</label>
                    <input type="text" class="form-control"
                           style="background:#f8fafc;font-family:monospace;"
                           value="{{ $category->slug }}" readonly>
                    <div class="form-hint">Slug is regenerated automatically from the name on save.</div>
                </div>

            </div>

            {{-- Description --}}
            <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" rows="3"
                          class="form-control">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <div style="color:#ef4444;font-size:.8125rem;margin-top:.25rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1.25rem;">

                {{-- Icon --}}
                <div class="form-group">
                    <label for="icon" class="form-label">
                        Icon <span style="font-weight:400;color:#94a3b8;font-size:.8125rem;">(Font Awesome name)</span>
                    </label>
                    <div style="display:flex;align-items:stretch;gap:0;">
                        <span style="display:flex;align-items:center;justify-content:center;padding:0 .875rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-right:none;border-radius:8px 0 0 8px;color:#475569;">
                            <i class="{{ $category->icon ? 'fas fa-' . $category->icon : 'fas fa-tag' }}" id="icon-preview-i"></i>
                        </span>
                        <input type="text" name="icon" id="icon"
                               class="form-control"
                               style="border-radius:0 8px 8px 0;font-family:monospace;"
                               value="{{ old('icon', $category->icon) }}"
                               placeholder="e.g. laptop">
                    </div>
                    @error('icon')
                        <div style="color:#ef4444;font-size:.8125rem;margin-top:.25rem;">{{ $message }}</div>
                    @enderror
                    <div class="form-hint">
                        Enter the icon name without <code>fa-</code> prefix.
                    </div>
                </div>

                {{-- Parent Category (excludes self) --}}
                <div class="form-group">
                    <label for="parent_id" class="form-label">Parent Category</label>
                    <select name="parent_id" id="parent_id" class="form-control">
                        <option value="">— Top-level category —</option>
                        @foreach($categories as $parent)
                            <option value="{{ $parent->id }}"
                                {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>
                                {{ $parent->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('parent_id')
                        <div style="color:#ef4444;font-size:.8125rem;margin-top:.25rem;">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Sort Order --}}
                <div class="form-group">
                    <label for="sort_order" class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" id="sort_order"
                           class="form-control"
                           value="{{ old('sort_order', $category->sort_order ?? 0) }}">
                    @error('sort_order')
                        <div style="color:#ef4444;font-size:.8125rem;margin-top:.25rem;">{{ $message }}</div>
                    @enderror
                    <div class="form-hint">Lower numbers appear first.</div>
                </div>

            </div>

            {{-- Is Active --}}
            <div class="form-group">
                <label style="display:flex;align-items:center;gap:.625rem;cursor:pointer;">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                           {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                           style="width:1rem;height:1rem;accent-color:#3b82f6;">
                    <span class="form-label" style="margin:0;">
                        Active
                        <span style="font-weight:400;color:#94a3b8;font-size:.8125rem;">(visible on the site)</span>
                    </span>
                </label>
            </div>

            <hr style="border:none;border-top:1px solid #e2e8f0;margin:1.5rem 0;">

            <div style="display:flex;gap:.75rem;align-items:center;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Category
                </button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
                <form action="{{ route('admin.categories.destroy', $category) }}"
                      method="POST"
                      style="margin-left:auto;"
                      onsubmit="return confirm('Delete category &quot;{{ addslashes($category->name) }}&quot;? This cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete Category
                    </button>
                </form>
            </div>

        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('icon').addEventListener('input', function () {
        const val = this.value.trim();
        const el = document.getElementById('icon-preview-i');
        el.className = val ? 'fas fa-' + val : 'fas fa-tag';
    });
</script>
@endpush
