@extends('layouts.admin')

@section('title', 'Edit Ad #' . $ad->id)

@section('content')
<div class="content-header">
    <div>
        <div class="content-title">Edit Ad #{{ $ad->id }}</div>
        <div class="content-subtitle">{{ $ad->title }}</div>
    </div>
    <div style="display:flex;gap:.75rem;">
        <a href="{{ route('admin.ads.show', $ad) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Ad
        </a>
        <a href="{{ route('admin.ads.index') }}" class="btn btn-secondary">
            <i class="fas fa-list"></i> All Ads
        </a>
    </div>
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

<div class="two-col">

    {{-- Left: Edit Form --}}
    <div class="card">
        <div class="card-header">
            <span class="section-title" style="margin:0;padding:0;border:none;">
                <i class="fas fa-edit" style="color:#3b82f6;"></i> Edit Ad Details
            </span>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.ads.update', $ad) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Title --}}
                <div class="form-group">
                    <label for="title" class="form-label">
                        Ad Title <span style="color:#ef4444;">*</span>
                    </label>
                    <input type="text" name="title" id="title"
                           class="form-control"
                           value="{{ old('title', $ad->title) }}"
                           required>
                    @error('title')
                        <div style="color:#ef4444;font-size:.8125rem;margin-top:.25rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">

                    {{-- Ad Type --}}
                    <div class="form-group">
                        <label for="ad_type" class="form-label">
                            Ad Type <span style="color:#ef4444;">*</span>
                        </label>
                        <select name="ad_type" id="ad_type" class="form-control" required>
                            @foreach(['featured' => 'Featured', 'banner' => 'Banner', 'homepage' => 'Homepage', 'category' => 'Category'] as $val => $label)
                                <option value="{{ $val }}"
                                    {{ old('ad_type', $ad->ad_type) === $val ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('ad_type')
                            <div style="color:#ef4444;font-size:.8125rem;margin-top:.25rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="form-group">
                        <label for="status" class="form-label">
                            Status <span style="color:#ef4444;">*</span>
                        </label>
                        <select name="status" id="status" class="form-control" required>
                            @foreach(['pending' => 'Pending', 'active' => 'Active', 'rejected' => 'Rejected', 'expired' => 'Expired'] as $val => $label)
                                <option value="{{ $val }}"
                                    {{ old('status', $ad->status) === $val ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <div style="color:#ef4444;font-size:.8125rem;margin-top:.25rem;">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr style="border:none;border-top:1px solid #e2e8f0;margin:1.5rem 0;">

                <div style="display:flex;gap:.75rem;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Ad
                    </button>
                    <a href="{{ route('admin.ads.show', $ad) }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>

    {{-- Right: Current Ad Info Sidebar --}}
    <div class="card">
        <div class="card-header">
            <span class="section-title" style="margin:0;padding:0;border:none;">
                <i class="fas fa-info-circle" style="color:#64748b;"></i> Current Ad Info
            </span>
        </div>
        <div class="card-body">

            @if($ad->image)
                <div style="margin-bottom:1.25rem;">
                    <img src="{{ Storage::url($ad->image) }}"
                         alt="{{ $ad->title }}"
                         style="max-height:150px;border-radius:8px;border:1px solid #e2e8f0;max-width:100%;">
                </div>
            @endif

            <div style="display:flex;flex-direction:column;gap:.875rem;font-size:.875rem;">

                <div class="detail-item">
                    <div class="detail-label">Advertiser</div>
                    <div class="detail-value">{{ $ad->user->name ?? '—' }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Target URL</div>
                    <div class="detail-value">
                        @if($ad->target_url)
                            <a href="{{ $ad->target_url }}" target="_blank" style="color:#3b82f6;word-break:break-all;display:block;max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                {{ $ad->target_url }}
                            </a>
                        @else
                            <span style="color:#94a3b8;">—</span>
                        @endif
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Impressions</div>
                    <div class="detail-value">{{ number_format($ad->impressions_count ?? 0) }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Clicks</div>
                    <div class="detail-value">{{ number_format($ad->clicks_count ?? 0) }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Starts At</div>
                    <div class="detail-value">
                        {{ $ad->starts_at ? $ad->starts_at->format('d M Y') : '—' }}
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Expires At</div>
                    <div class="detail-value">
                        {{ $ad->expires_at ? $ad->expires_at->format('d M Y') : '—' }}
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Created</div>
                    <div class="detail-value">{{ $ad->created_at->format('d M Y') }}</div>
                </div>

            </div>

            <hr style="border:none;border-top:1px solid #e2e8f0;margin:1.25rem 0;">

            <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
                @if($ad->status === 'pending')
                    <form action="{{ route('admin.ads.approve', $ad) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success">
                            <i class="fas fa-check"></i> Approve
                        </button>
                    </form>
                @endif

                <form action="{{ route('admin.ads.destroy', $ad) }}" method="POST"
                      onsubmit="return confirm('Permanently delete this ad?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>

        </div>
    </div>

</div>
@endsection
