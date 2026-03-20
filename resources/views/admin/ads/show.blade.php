@extends('layouts.admin')

@section('title', 'Ad #' . $ad->id . ' — ' . $ad->title)

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Ad #{{ $ad->id }}</h1>
            <p class="text-muted small mb-0">{{ $ad->title }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.ads.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Ads
            </a>
            <a href="{{ route('admin.ads.edit', $ad) }}" class="btn btn-outline-primary">
                <i class="fas fa-edit me-1"></i> Edit
            </a>
        </div>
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

    {{-- Action Buttons --}}
    <div class="d-flex gap-2 mb-4 flex-wrap">
        @if($ad->status !== 'active')
            <form action="{{ route('admin.ads.approve', $ad) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check me-1"></i> Approve Ad
                </button>
            </form>
        @endif

        @if($ad->status !== 'rejected')
            <form action="{{ route('admin.ads.reject', $ad) }}" method="POST"
                  id="rejectForm">
                @csrf
                <input type="hidden" name="reason" id="reject_reason" value="Does not meet guidelines">
                <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#rejectModal">
                    <i class="fas fa-times me-1"></i> Reject Ad
                </button>
            </form>
        @endif

        <form action="{{ route('admin.ads.destroy', $ad) }}" method="POST"
              onsubmit="return confirm('Permanently delete this ad?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash me-1"></i> Delete Ad
            </button>
        </form>
    </div>

    <div class="row g-4">

        {{-- Ad Details --}}
        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">
                    <i class="fas fa-ad me-2 text-primary"></i>Ad Details
                </div>
                <div class="card-body">

                    @if($ad->image)
                        <div class="mb-3">
                            <img src="{{ Storage::url($ad->image) }}"
                                 alt="{{ $ad->title }}"
                                 class="img-fluid rounded border"
                                 style="max-height:200px;">
                        </div>
                    @endif

                    <dl class="row mb-0">

                        <dt class="col-sm-4 text-muted">Title</dt>
                        <dd class="col-sm-8 fw-semibold">{{ $ad->title }}</dd>

                        <dt class="col-sm-4 text-muted">Ad Type</dt>
                        <dd class="col-sm-8">
                            @php
                                $typeColors = [
                                    'featured'  => 'primary',
                                    'banner'    => 'info',
                                    'homepage'  => 'warning',
                                    'category'  => 'secondary',
                                ];
                                $typeColor = $typeColors[$ad->ad_type] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $typeColor }} text-capitalize">
                                {{ str_replace('_', ' ', $ad->ad_type) }}
                            </span>
                        </dd>

                        <dt class="col-sm-4 text-muted">Status</dt>
                        <dd class="col-sm-8">
                            @php
                                $statusColors = [
                                    'active'   => 'success',
                                    'pending'  => 'warning',
                                    'rejected' => 'danger',
                                    'expired'  => 'secondary',
                                ];
                                $sColor = $statusColors[$ad->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $sColor }} text-capitalize fs-6">
                                {{ $ad->status }}
                            </span>
                        </dd>

                        <dt class="col-sm-4 text-muted">Target URL</dt>
                        <dd class="col-sm-8">
                            @if($ad->target_url)
                                <a href="{{ $ad->target_url }}" target="_blank" rel="noopener noreferrer">
                                    {{ $ad->target_url }}
                                    <i class="fas fa-external-link-alt ms-1 small"></i>
                                </a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </dd>

                        <dt class="col-sm-4 text-muted">Location Targeting</dt>
                        <dd class="col-sm-8">
                            @if($ad->location_targeting && count($ad->location_targeting))
                                {{ implode(', ', $ad->location_targeting) }}
                            @else
                                <span class="text-muted">All India</span>
                            @endif
                        </dd>

                        <dt class="col-sm-4 text-muted">Impressions</dt>
                        <dd class="col-sm-8">{{ number_format($ad->impressions_count ?? 0) }}</dd>

                        <dt class="col-sm-4 text-muted">Clicks</dt>
                        <dd class="col-sm-8">{{ number_format($ad->clicks_count ?? 0) }}</dd>

                        <dt class="col-sm-4 text-muted">Starts At</dt>
                        <dd class="col-sm-8">
                            {{ $ad->starts_at ? $ad->starts_at->format('d M Y, H:i') : '—' }}
                        </dd>

                        <dt class="col-sm-4 text-muted">Expires At</dt>
                        <dd class="col-sm-8">
                            @if($ad->expires_at)
                                <span class="{{ $ad->expires_at->isPast() ? 'text-danger' : '' }}">
                                    {{ $ad->expires_at->format('d M Y, H:i') }}
                                    @if($ad->expires_at->isPast())
                                        <span class="badge bg-danger ms-1">Expired</span>
                                    @endif
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </dd>

                        @if($ad->approved_at)
                            <dt class="col-sm-4 text-muted">Approved At</dt>
                            <dd class="col-sm-8">{{ $ad->approved_at->format('d M Y, H:i') }}</dd>
                        @endif

                        @if($ad->approvedBy)
                            <dt class="col-sm-4 text-muted">Approved By</dt>
                            <dd class="col-sm-8">{{ $ad->approvedBy->name }}</dd>
                        @endif

                        @if($ad->rejection_reason)
                            <dt class="col-sm-4 text-muted">Rejection Reason</dt>
                            <dd class="col-sm-8 text-danger">{{ $ad->rejection_reason }}</dd>
                        @endif

                        <dt class="col-sm-4 text-muted">Created</dt>
                        <dd class="col-sm-8 small text-muted">
                            {{ $ad->created_at->format('d M Y, H:i:s') }}
                        </dd>

                    </dl>
                </div>
            </div>
        </div>

        {{-- User & Listing --}}
        <div class="col-lg-5">

            {{-- User Card --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">
                    <i class="fas fa-user me-2 text-secondary"></i>Advertiser
                </div>
                <div class="card-body">
                    @if($ad->user)
                        <dl class="row mb-0">
                            <dt class="col-sm-4 text-muted">Name</dt>
                            <dd class="col-sm-8">
                                <a href="{{ route('admin.users.show', $ad->user) }}">
                                    {{ $ad->user->name }}
                                </a>
                            </dd>
                            <dt class="col-sm-4 text-muted">Email</dt>
                            <dd class="col-sm-8">
                                <a href="mailto:{{ $ad->user->email }}">{{ $ad->user->email }}</a>
                            </dd>
                            <dt class="col-sm-4 text-muted">Phone</dt>
                            <dd class="col-sm-8">{{ $ad->user->phone ?? '—' }}</dd>
                        </dl>
                    @else
                        <p class="text-muted mb-0">User not found.</p>
                    @endif
                </div>
            </div>

            {{-- Linked Listing --}}
            @if($ad->listing)
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-semibold">
                        <i class="fas fa-store me-2 text-secondary"></i>Linked Listing
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4 text-muted">Title</dt>
                            <dd class="col-sm-8 fw-semibold">{{ $ad->listing->title }}</dd>

                            <dt class="col-sm-4 text-muted">Status</dt>
                            <dd class="col-sm-8">
                                <span class="badge bg-secondary text-capitalize">
                                    {{ $ad->listing->status ?? '—' }}
                                </span>
                            </dd>
                        </dl>
                        <div class="mt-3">
                            <a href="{{ route('admin.listings.show', $ad->listing) }}"
                               class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-external-link-alt me-1"></i> View Listing
                            </a>
                        </div>
                    </div>
                </div>
            @endif

        </div>

    </div>

</div>

{{-- Reject Modal --}}
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectModalLabel">Reject Ad</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <label for="rejectReasonInput" class="form-label fw-semibold">
                    Reason for rejection
                </label>
                <textarea id="rejectReasonInput" class="form-control" rows="3"
                          placeholder="Explain why this ad is being rejected…">Does not meet guidelines</textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" id="confirmRejectBtn">
                    <i class="fas fa-times me-1"></i> Confirm Rejection
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('confirmRejectBtn').addEventListener('click', function () {
        const reason = document.getElementById('rejectReasonInput').value.trim();
        document.getElementById('reject_reason').value = reason || 'Does not meet guidelines';
        document.getElementById('rejectForm').submit();
    });
</script>
@endpush
