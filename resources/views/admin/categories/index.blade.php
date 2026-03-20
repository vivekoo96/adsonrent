@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Categories</h1>
            <p class="text-muted small mb-0">Manage listing categories for Adsonrent</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Create Category
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Icon</th>
                            <th>Parent Category</th>
                            <th>Status</th>
                            <th>Sort Order</th>
                            <th class="text-end pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td class="ps-3 text-muted small">{{ $category->id }}</td>
                                <td class="fw-semibold">{{ $category->name }}</td>
                                <td>
                                    <span class="font-monospace small text-muted">{{ $category->slug }}</span>
                                </td>
                                <td>
                                    @if($category->icon)
                                        <span title="fa-{{ $category->icon }}">
                                            <i class="fas fa-{{ $category->icon }} me-1"></i>
                                            <span class="small text-muted">{{ $category->icon }}</span>
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($category->parent)
                                        <span class="badge bg-light text-dark border">
                                            {{ $category->parent->name }}
                                        </span>
                                    @else
                                        <span class="text-muted small">Top-level</span>
                                    @endif
                                </td>
                                <td>
                                    @if($category->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>{{ $category->sort_order ?? 0 }}</td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                       class="btn btn-sm btn-outline-primary me-1">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Delete category &quot;{{ addslashes($category->name) }}&quot;? This cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="fas fa-sitemap fa-2x mb-2 d-block"></i>
                                    No categories yet.
                                    <a href="{{ route('admin.categories.create') }}">Create the first category.</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($categories->hasPages())
            <div class="card-footer bg-white d-flex justify-content-end">
                {{ $categories->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
