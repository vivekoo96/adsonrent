@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
<div class="content-header">
    <div>
        <div class="content-title">Categories</div>
        <div class="content-subtitle">Manage listing categories for Adsonrent</div>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Category
    </a>
</div>

<div class="card">
    <div class="card-header">
        <span style="font-weight:700;color:#1e293b;">All Categories</span>
        <span style="font-size:.8125rem;color:#64748b;">{{ $categories->total() }} total</span>
    </div>
    <div class="card-body" style="padding:0;">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Icon</th>
                    <th>Parent Category</th>
                    <th>Status</th>
                    <th>Sort Order</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td style="color:#94a3b8;font-size:.8125rem;">{{ $category->id }}</td>
                        <td style="font-weight:600;color:#1e293b;">{{ $category->name }}</td>
                        <td>
                            <span style="font-family:monospace;font-size:.8125rem;color:#64748b;">{{ $category->slug }}</span>
                        </td>
                        <td>
                            @if($category->icon)
                                <span title="fa-{{ $category->icon }}">
                                    <i class="fas fa-{{ $category->icon }}" style="margin-right:.375rem;"></i>
                                    <span style="font-size:.8125rem;color:#64748b;">{{ $category->icon }}</span>
                                </span>
                            @else
                                <span style="color:#94a3b8;">—</span>
                            @endif
                        </td>
                        <td>
                            @if($category->parent)
                                <span class="badge badge-gray">{{ $category->parent->name }}</span>
                            @else
                                <span style="font-size:.8125rem;color:#94a3b8;">Top-level</span>
                            @endif
                        </td>
                        <td>
                            @if($category->is_active)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-gray">Inactive</span>
                            @endif
                        </td>
                        <td style="color:#475569;">{{ $category->sort_order ?? 0 }}</td>
                        <td style="text-align:right;">
                            <div style="display:inline-flex;gap:.375rem;">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category) }}"
                                      method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Delete category &quot;{{ addslashes($category->name) }}&quot;? This cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center;padding:3rem 1rem;color:#94a3b8;">
                            <i class="fas fa-sitemap" style="font-size:2rem;display:block;margin-bottom:.75rem;"></i>
                            No categories yet.
                            <a href="{{ route('admin.categories.create') }}" style="color:#3b82f6;">Create the first category.</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($categories->hasPages())
        <div style="padding:1rem 1.5rem;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;">
            <ul class="pagination">
                {{ $categories->links() }}
            </ul>
        </div>
    @endif
</div>
@endsection
