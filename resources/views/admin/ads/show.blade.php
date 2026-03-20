@extends('layouts.admin')

@section('title', 'Ad #' . $ad->id . ' — ' . $ad->title)

@section('content')
<div class="content-header">
    <div>
        <div class="content-title">Ad #{{ $ad->id }}</div>
        <div class="content-subtitle">{{ $ad->title }}</div>
    </div>
    <div style="display:flex;gap:.75rem;">
        <a href="{{ route('admin.ads.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Ads
        </a>
        <a href="{{ route('admin.ads.edit', $ad) }}" class="btn btn-info">
            <i class="fas fa-edit"></i> Edit
        </a>
    </div>
</div>

{{-- Action Buttons Bar --}}
<div style="display:flex;gap:.75rem;flex-wrap:wrap;margin-bottom:1.5rem;">
    @if($ad->status !== 'active')
        <form action="{{ route('admin.ads.approve', $ad) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-success">
                <i class="fas fa-check"></i> Approve Ad
            </button>
        </form>
    @endif

    @if($ad->status !== 'rejected')
        <form action="{{ route('admin.ads.reject', $ad) }}" method="POST" id="rejectForm">
            @csrf
            <input type="hidden" name="reason" id="reject_reason" value="Does not meet guidelines">
            <button type="button" class="btn btn-warning" onclick="openRejectModal()">
                <i class="fas fa-times"></i> Reject Ad
            </button>
        </form>
    @endif

    <form action="{{ route('admin.ads.destroy', $ad) }}" method="POST"
          onsubmit="return confirm('Permanently delete this ad?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">
            <i class="fas fa-trash"></i> Delete Ad
        </button>
    </form>
</div>

{{-- Two-column layout --}}
<div class="two-col">

    {{-- Left: Ad Details --}}
    <div class="card">
        <div class="card-header">
            <span class="section-title" style="margin:0;padding:0;border:none;">
                <i class="fas fa-ad" style="color:#3b82f6;"></i> Ad Details
            </span>
        </div>
        <div class="card-body">

            @if($ad->image)
                <div style="margin-bottom:1.25rem;">
                    <img src="{{ Storage::url($ad->image) }}"
                         alt="{{ $ad->title }}"
                         style="max-height:200px;border-radius:8px;border:1px solid #e2e8f0;max-width:100%;">
                </div>
            @endif

            <div class="detail-grid">

                <div class="detail-item">
                    <div class="detail-label">Title</div>
                    <div class="detail-value" style="font-weight:700;">{{ $ad->title }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Ad Type</div>
                    <div class="detail-value">
                        @php
                            $typeBadge = match($ad->ad_type) {
                                'featured' => 'badge-info',
                                'banner'   => 'badge-purple',
                                'homepage' => 'badge-warning',
                                'category' => 'badge-gray',
                                default    => 'badge-gray',
                            };
                        @endphp
                        <span class="badge {{ $typeBadge }}" style="text-transform:capitalize;">
                            {{ str_replace('_', ' ', $ad->ad_type) }}
                        </span>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        @php
                            $statusBadge = match($ad->status) {
                                'active'   => 'badge-success',
                                'pending'  => 'badge-warning',
                                'rejected' => 'badge-danger',
                                'expired'  => 'badge-gray',
                                default    => 'badge-gray',
                            };
                        @endphp
                        <span class="badge {{ $statusBadge }}" style="text-transform:capitalize;font-size:.875rem;">
                            {{ $ad->status }}
                        </span>
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Target URL</div>
                    <div class="detail-value">
                        @if($ad->target_url)
                            <a href="{{ $ad->target_url }}" target="_blank" rel="noopener noreferrer" style="color:#3b82f6;word-break:break-all;">
                                {{ $ad->target_url }}
                                <i class="fas fa-external-link-alt" style="font-size:.75rem;margin-left:.25rem;"></i>
                            </a>
                        @else
                            <span style="color:#94a3b8;">—</span>
                        @endif
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Location Targeting</div>
                    <div class="detail-value">
                        @if($ad->location_targeting && count($ad->location_targeting))
                            {{ implode(', ', $ad->location_targeting) }}
                        @else
                            <span style="color:#94a3b8;">All India</span>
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
                        {{ $ad->starts_at ? $ad->starts_at->format('d M Y, H:i') : '—' }}
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Expires At</div>
                    <div class="detail-value">
                        @if($ad->expires_at)
                            <span style="{{ $ad->expires_at->isPast() ? 'color:#ef4444;font-weight:600;' : '' }}">
                                {{ $ad->expires_at->format('d M Y, H:i') }}
                                @if($ad->expires_at->isPast())
                                    <span class="badge badge-danger" style="margin-left:.375rem;">Expired</span>
                                @endif
                            </span>
                        @else
                            <span style="color:#94a3b8;">—</span>
                        @endif
                    </div>
                </div>

                @if($ad->approved_at)
                    <div class="detail-item">
                        <div class="detail-label">Approved At</div>
                        <div class="detail-value">{{ $ad->approved_at->format('d M Y, H:i') }}</div>
                    </div>
                @endif

                @if($ad->approvedBy)
                    <div class="detail-item">
                        <div class="detail-label">Approved By</div>
                        <div class="detail-value">{{ $ad->approvedBy->name }}</div>
                    </div>
                @endif

                @if($ad->rejection_reason)
                    <div class="detail-item" style="grid-column:1/-1;">
                        <div class="detail-label">Rejection Reason</div>
                        <div class="detail-value" style="color:#ef4444;">{{ $ad->rejection_reason }}</div>
                    </div>
                @endif

                <div class="detail-item">
                    <div class="detail-label">Created</div>
                    <div class="detail-value" style="color:#64748b;font-size:.8125rem;">
                        {{ $ad->created_at->format('d M Y, H:i:s') }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Right: Advertiser + Linked Listing --}}
    <div style="display:flex;flex-direction:column;gap:1.5rem;">

        {{-- Advertiser Card --}}
        <div class="card">
            <div class="card-header">
                <span class="section-title" style="margin:0;padding:0;border:none;">
                    <i class="fas fa-user" style="color:#64748b;"></i> Advertiser
                </span>
            </div>
            <div class="card-body">
                @if($ad->user)
                    <div class="detail-grid" style="grid-template-columns:1fr 1fr;">
                        <div class="detail-item">
                            <div class="detail-label">Name</div>
                            <div class="detail-value">
                                <a href="{{ route('admin.users.show', $ad->user) }}" style="color:#3b82f6;">
                                    {{ $ad->user->name }}
                                </a>
                            </div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Email</div>
                            <div class="detail-value">
                                <a href="mailto:{{ $ad->user->email }}" style="color:#3b82f6;word-break:break-all;">
                                    {{ $ad->user->email }}
                                </a>
                            </div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Phone</div>
                            <div class="detail-value">{{ $ad->user->phone ?? '—' }}</div>
                        </div>
                    </div>
                @else
                    <p style="color:#94a3b8;margin:0;">User not found.</p>
                @endif
            </div>
        </div>

        {{-- Linked Listing Card --}}
        @if($ad->listing)
            <div class="card">
                <div class="card-header">
                    <span class="section-title" style="margin:0;padding:0;border:none;">
                        <i class="fas fa-store" style="color:#64748b;"></i> Linked Listing
                    </span>
                </div>
                <div class="card-body">
                    <div class="detail-grid" style="grid-template-columns:1fr 1fr;">
                        <div class="detail-item">
                            <div class="detail-label">Title</div>
                            <div class="detail-value" style="font-weight:700;">{{ $ad->listing->title }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Status</div>
                            <div class="detail-value">
                                <span class="badge badge-gray" style="text-transform:capitalize;">
                                    {{ $ad->listing->status ?? '—' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div style="margin-top:1rem;">
                        <a href="{{ route('admin.listings.show', $ad->listing) }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-external-link-alt"></i> View Listing
                        </a>
                    </div>
                </div>
            </div>
        @endif

    </div>

</div>

{{-- Reject Modal --}}
<div id="reject-overlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:white;border-radius:12px;padding:1.5rem;width:100%;max-width:480px;margin:1rem;">
        <div class="section-title" style="margin-bottom:1rem;">
            <i class="fas fa-times-circle" style="color:#f59e0b;"></i> Reject Ad
        </div>
        <div class="form-group">
            <label for="rejectReasonInput" class="form-label">Reason for rejection</label>
            <textarea id="rejectReasonInput" class="form-control" rows="3"
                      placeholder="Explain why this ad is being rejected…">Does not meet guidelines</textarea>
        </div>
        <div style="display:flex;gap:.75rem;justify-content:flex-end;margin-top:1rem;">
            <button type="button" class="btn btn-secondary" onclick="closeRejectModal()">Cancel</button>
            <button type="button" class="btn btn-warning" id="confirmRejectBtn">
                <i class="fas fa-times"></i> Confirm Rejection
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openRejectModal() {
        document.getElementById('rejectReasonInput').value = 'Does not meet guidelines';
        const overlay = document.getElementById('reject-overlay');
        overlay.style.display = 'flex';
    }

    function closeRejectModal() {
        document.getElementById('reject-overlay').style.display = 'none';
    }

    document.getElementById('confirmRejectBtn').addEventListener('click', function () {
        const reason = document.getElementById('rejectReasonInput').value.trim();
        document.getElementById('reject_reason').value = reason || 'Does not meet guidelines';
        document.getElementById('rejectForm').submit();
    });

    document.getElementById('reject-overlay').addEventListener('click', function (e) {
        if (e.target === this) closeRejectModal();
    });
</script>
@endpush
