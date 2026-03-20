@extends('layouts.admin')

@section('title', 'Edit Listing')

@section('content')
<div class="content-header">
    <div>
        <div style="font-size:.875rem;color:#64748b;margin-bottom:.375rem;">
            <a href="{{ route('admin.listings.index') }}" style="color:#3b82f6;text-decoration:none;">Listings</a>
            <span style="margin:0 .375rem;">›</span>
            <a href="{{ route('admin.listings.show', $listing) }}" style="color:#3b82f6;text-decoration:none;">{{ Str::limit($listing->title, 40) }}</a>
            <span style="margin:0 .375rem;">›</span>
            <span>Edit</span>
        </div>
        <div class="content-title">Edit Listing</div>
    </div>
    <a href="{{ route('admin.listings.show', $listing) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Listing
    </a>
</div>

<div style="max-width:800px;">
    <div class="card">
        <div class="card-header">
            <div style="font-weight:700;color:#1e293b;">Edit: {{ $listing->title }}</div>
            <div style="font-size:.8125rem;color:#94a3b8;">ID #{{ $listing->id }}</div>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <ul style="margin:0;padding-left:1rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.listings.update', $listing) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label" for="title">Title <span style="color:#ef4444;">*</span></label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $listing->title) }}"
                        class="form-control"
                        required
                        maxlength="255"
                        placeholder="Listing title"
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Description <span style="color:#ef4444;">*</span></label>
                    <textarea
                        id="description"
                        name="description"
                        class="form-control"
                        rows="8"
                        required
                        placeholder="Full listing description..."
                    >{{ old('description', $listing->description) }}</textarea>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">
                    <div class="form-group">
                        <label class="form-label" for="status">Status <span style="color:#ef4444;">*</span></label>
                        <select id="status" name="status" class="form-control" required>
                            <option value="pending"  {{ old('status', $listing->status) === 'pending'  ? 'selected' : '' }}>Pending</option>
                            <option value="active"   {{ old('status', $listing->status) === 'active'   ? 'selected' : '' }}>Active</option>
                            <option value="rejected" {{ old('status', $listing->status) === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="expired"  {{ old('status', $listing->status) === 'expired'  ? 'selected' : '' }}>Expired</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Featured</label>
                        <div style="display:flex;align-items:center;gap:.75rem;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:8px;background:#f8fafc;">
                            <input
                                type="hidden"
                                name="is_featured"
                                value="0"
                            >
                            <input
                                type="checkbox"
                                id="is_featured"
                                name="is_featured"
                                value="1"
                                {{ old('is_featured', $listing->is_featured) ? 'checked' : '' }}
                                style="width:18px;height:18px;cursor:pointer;"
                            >
                            <label for="is_featured" style="font-size:.875rem;color:#374151;cursor:pointer;margin:0;">
                                <i class="fas fa-star" style="color:#f59e0b;"></i> Mark as Featured Listing
                            </label>
                        </div>
                        <div class="form-hint">Featured listings appear prominently on the homepage and search results.</div>
                    </div>
                </div>

                {{-- Read-only context info --}}
                <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:1rem;margin-bottom:1.25rem;">
                    <div style="font-size:.8125rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#94a3b8;margin-bottom:.75rem;">Read-only Info</div>
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:.75rem;font-size:.875rem;">
                        <div>
                            <span style="color:#64748b;">Owner:</span>
                            <span style="color:#1e293b;font-weight:500;margin-left:.375rem;">{{ $listing->user->name ?? '—' }}</span>
                        </div>
                        <div>
                            <span style="color:#64748b;">Business:</span>
                            <span style="color:#1e293b;font-weight:500;margin-left:.375rem;">{{ $listing->businessProfile->business_name ?? '—' }}</span>
                        </div>
                        <div>
                            <span style="color:#64748b;">Category:</span>
                            <span style="color:#1e293b;font-weight:500;margin-left:.375rem;">{{ $listing->category->name ?? '—' }}</span>
                        </div>
                        <div>
                            <span style="color:#64748b;">Price:</span>
                            <span style="color:#1e293b;font-weight:500;margin-left:.375rem;">
                                {{ $listing->price ? '₹' . number_format($listing->price, 2) : '—' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div style="display:flex;gap:.75rem;justify-content:flex-end;padding-top:.5rem;border-top:1px solid #e2e8f0;">
                    <a href="{{ route('admin.listings.show', $listing) }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
