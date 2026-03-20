@extends('layouts.admin')

@section('title', 'Ads')

@section('content')
<div class="content-header">
    <div>
        <div class="content-title">Ads</div>
        <div class="content-subtitle">Review and moderate advertising on Adsonrent</div>
    </div>
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('admin.ads.index') }}">
    <div class="filter-bar">
        <input type="text" name="q" class="form-control" style="max-width:320px;"
               placeholder="Search by title or user name…"
               value="{{ $search ?? '' }}">
        <select name="status" class="form-control" style="max-width:180px;">
            <option value="">All Statuses</option>
            <option value="pending"  {{ ($status ?? '') === 'pending'  ? 'selected' : '' }}>Pending</option>
            <option value="active"   {{ ($status ?? '') === 'active'   ? 'selected' : '' }}>Active</option>
            <option value="rejected" {{ ($status ?? '') === 'rejected' ? 'selected' : '' }}>Rejected</option>
            <option value="expired"  {{ ($status ?? '') === 'expired'  ? 'selected' : '' }}>Expired</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">
            <i class="fas fa-search"></i> Filter
        </button>
        <a href="{{ route('admin.ads.index') }}" class="btn btn-secondary btn-sm">
            Clear
        </a>
    </div>
</form>

{{-- Table --}}
<div class="card">
    <div class="card-body" style="padding:0;">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>User</th>
                    <th>Status</th>
                    <th>Starts At</th>
                    <th>Expires At</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ads as $ad)
                    <tr>
                        <td style="color:#94a3b8;font-size:.8125rem;">{{ $ad->id }}</td>
                        <td>
                            <div style="font-weight:600;color:#1e293b;">{{ $ad->title }}</div>
                            @if($ad->listing)
                                <div style="font-size:.8125rem;color:#64748b;margin-top:.125rem;">
                                    <i class="fas fa-link" style="margin-right:.25rem;"></i>
                                    <a href="{{ route('admin.listings.show', $ad->listing) }}" style="color:#64748b;text-decoration:none;">
                                        {{ $ad->listing->title ?? '—' }}
                                    </a>
                                </div>
                            @endif
                        </td>
                        <td>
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
                        </td>
                        <td>
                            @if($ad->user)
                                <div style="font-weight:600;font-size:.8125rem;color:#1e293b;">{{ $ad->user->name }}</div>
                                <div style="font-size:.8125rem;color:#64748b;">{{ $ad->user->email }}</div>
                            @else
                                <span style="color:#94a3b8;">—</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $statusBadge = match($ad->status) {
                                    'active'   => 'badge-success',
                                    'pending'  => 'badge-warning',
                                    'rejected' => 'badge-danger',
                                    'expired'  => 'badge-gray',
                                    default    => 'badge-gray',
                                };
                            @endphp
                            <span class="badge {{ $statusBadge }}" style="text-transform:capitalize;">
                                {{ $ad->status }}
                            </span>
                        </td>
                        <td style="font-size:.8125rem;color:#64748b;">
                            {{ $ad->starts_at ? $ad->starts_at->format('d M Y') : '—' }}
                        </td>
                        <td style="font-size:.8125rem;">
                            @if($ad->expires_at)
                                <span style="{{ $ad->expires_at->isPast() ? 'color:#ef4444;font-weight:600;' : 'color:#64748b;' }}">
                                    {{ $ad->expires_at->format('d M Y') }}
                                </span>
                            @else
                                <span style="color:#94a3b8;">—</span>
                            @endif
                        </td>
                        <td style="text-align:right;">
                            <div style="display:inline-flex;gap:.375rem;flex-wrap:wrap;justify-content:flex-end;">
                                <a href="{{ route('admin.ads.show', $ad) }}" class="btn btn-sm btn-info" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>

                                @if($ad->status === 'pending')
                                    <form action="{{ route('admin.ads.approve', $ad) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" title="Approve">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.ads.reject', $ad) }}" method="POST" style="display:inline;" id="reject-form-{{ $ad->id }}">
                                        @csrf
                                        <input type="hidden" name="reason" class="reject-reason-input" value="Does not meet guidelines">
                                        <button type="button" class="btn btn-sm btn-warning" title="Reject"
                                                onclick="rejectAd({{ $ad->id }})">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('admin.ads.destroy', $ad) }}" method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Delete this ad permanently?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center;padding:3rem 1rem;color:#94a3b8;">
                            <i class="fas fa-ad" style="font-size:2rem;display:block;margin-bottom:.75rem;"></i>
                            No ads found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($ads->hasPages())
        <div style="padding:1rem 1.5rem;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;">
            <ul class="pagination">
                {{ $ads->links() }}
            </ul>
        </div>
    @endif
</div>

{{-- Inline Reject Dialog --}}
<div id="reject-overlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:white;border-radius:12px;padding:1.5rem;width:100%;max-width:440px;margin:1rem;">
        <div class="section-title" style="margin-bottom:1rem;">
            <i class="fas fa-times-circle" style="color:#f59e0b;"></i> Reject Ad
        </div>
        <div class="form-group">
            <label class="form-label">Reason for rejection</label>
            <textarea id="global-reject-reason" class="form-control" rows="3"
                      placeholder="Explain why this ad is being rejected…">Does not meet guidelines</textarea>
        </div>
        <div style="display:flex;gap:.75rem;justify-content:flex-end;margin-top:1rem;">
            <button type="button" class="btn btn-secondary" onclick="closeRejectDialog()">Cancel</button>
            <button type="button" class="btn btn-warning" id="confirm-reject-btn">
                <i class="fas fa-times"></i> Confirm Rejection
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let activeRejectFormId = null;

    function rejectAd(adId) {
        activeRejectFormId = adId;
        document.getElementById('global-reject-reason').value = 'Does not meet guidelines';
        const overlay = document.getElementById('reject-overlay');
        overlay.style.display = 'flex';
    }

    function closeRejectDialog() {
        document.getElementById('reject-overlay').style.display = 'none';
        activeRejectFormId = null;
    }

    document.getElementById('confirm-reject-btn').addEventListener('click', function () {
        if (!activeRejectFormId) return;
        const reason = document.getElementById('global-reject-reason').value.trim();
        const form = document.getElementById('reject-form-' + activeRejectFormId);
        form.querySelector('.reject-reason-input').value = reason || 'Does not meet guidelines';
        form.submit();
    });

    document.getElementById('reject-overlay').addEventListener('click', function (e) {
        if (e.target === this) closeRejectDialog();
    });
</script>
@endpush
