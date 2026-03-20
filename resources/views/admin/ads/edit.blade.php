@extends('layouts.admin')

@section('title', 'Edit Ad #' . $ad->id)

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Edit Ad #{{ $ad->id }}</h1>
            <p class="text-muted small mb-0">{{ $ad->title }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.ads.show', $ad) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Ad
            </a>
            <a href="{{ route('admin.ads.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-list me-1"></i> All Ads
            </a>
        </div>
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

    <div class="row g-4">

        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-semibold">
                    <i class="fas fa-edit me-2 text-primary"></i>Edit Ad Details
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.ads.update', $ad) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">

                            {{-- Title --}}
                            <div class="col-12">
                                <label for="title" class="form-label fw-semibold">
                                    Ad Title <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="title" id="title"
                                       class="form-control @error('title') is-invalid @enderror"
                                       value="{{ old('title', $ad->title) }}"
                                       required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Ad Type --}}
                            <div class="col-md-6">
                                <label for="ad_type" class="form-label fw-semibold">
                                    Ad Type <span class="text-danger">*</span>
                                </label>
                                <select name="ad_type" id="ad_type"
                                        class="form-select @error('ad_type') is-invalid @enderror"
                                        required>
                                    @foreach(['featured' => 'Featured', 'banner' => 'Banner', 'homepage' => 'Homepage', 'category' => 'Category'] as $val => $label)
                                        <option value="{{ $val }}"
                                            {{ old('ad_type', $ad->ad_type) === $val ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('ad_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="col-md-6">
                                <label for="status" class="form-label fw-semibold">
                                    Status <span class="text-danger">*</span>
                                </label>
                                <select name="status" id="status"
                                        class="form-select @error('status') is-invalid @enderror"
                                        required>
                                    @foreach(['pending' => 'Pending', 'active' => 'Active', 'rejected' => 'Rejected', 'expired' => 'Expired'] as $val => $label)
                                        <option value="{{ $val }}"
                                            {{ old('status', $ad->status) === $val ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>{{-- end .row --}}

                        <hr class="my-4">

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-1"></i> Update Ad
                            </button>
                            <a href="{{ route('admin.ads.show', $ad) }}" class="btn btn-outline-secondary px-4">
                                Cancel
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        {{-- Current Ad Info Sidebar --}}
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-semibold">
                    <i class="fas fa-info-circle me-2 text-secondary"></i>Current Ad Info
                </div>
                <div class="card-body">

                    @if($ad->image)
                        <div class="mb-3">
                            <img src="{{ Storage::url($ad->image) }}"
                                 alt="{{ $ad->title }}"
                                 class="img-fluid rounded border"
                                 style="max-height:150px;">
                        </div>
                    @endif

                    <dl class="row mb-0 small">
                        <dt class="col-sm-5 text-muted">Advertiser</dt>
                        <dd class="col-sm-7">{{ $ad->user->name ?? '—' }}</dd>

                        <dt class="col-sm-5 text-muted">Target URL</dt>
                        <dd class="col-sm-7">
                            @if($ad->target_url)
                                <a href="{{ $ad->target_url }}" target="_blank" class="text-truncate d-block" style="max-width:160px;">
                                    {{ $ad->target_url }}
                                </a>
                            @else
                                —
                            @endif
                        </dd>

                        <dt class="col-sm-5 text-muted">Impressions</dt>
                        <dd class="col-sm-7">{{ number_format($ad->impressions_count ?? 0) }}</dd>

                        <dt class="col-sm-5 text-muted">Clicks</dt>
                        <dd class="col-sm-7">{{ number_format($ad->clicks_count ?? 0) }}</dd>

                        <dt class="col-sm-5 text-muted">Starts At</dt>
                        <dd class="col-sm-7">
                            {{ $ad->starts_at ? $ad->starts_at->format('d M Y') : '—' }}
                        </dd>

                        <dt class="col-sm-5 text-muted">Expires At</dt>
                        <dd class="col-sm-7">
                            {{ $ad->expires_at ? $ad->expires_at->format('d M Y') : '—' }}
                        </dd>

                        <dt class="col-sm-5 text-muted">Created</dt>
                        <dd class="col-sm-7">{{ $ad->created_at->format('d M Y') }}</dd>
                    </dl>

                    <hr>

                    <div class="d-flex gap-2">
                        @if($ad->status === 'pending')
                            <form action="{{ route('admin.ads.approve', $ad) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="fas fa-check me-1"></i> Approve
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('admin.ads.destroy', $ad) }}" method="POST"
                              onsubmit="return confirm('Permanently delete this ad?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash me-1"></i> Delete
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>

    </div>

</div>
@endsection
