@extends('layouts.dashboard')

@section('title', 'My Ads')

@section('content')

@php
    $ads = auth()->user()->ads()->with('listing')->latest()->get();
@endphp

<style>
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
    }

    .page-header h1 { font-size: 1.4rem; font-weight: 700; color: var(--dark); }
    .page-header p  { font-size: .875rem; color: var(--gray); margin-top: 2px; }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: var(--gradient);
        color: #fff;
        border: none;
        border-radius: var(--radius-md);
        font-size: .875rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: opacity var(--transition), transform var(--transition);
        white-space: nowrap;
    }

    .btn-primary:hover { opacity: .9; transform: translateY(-1px); }

    /* Stats row */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        padding: 18px 20px;
        box-shadow: var(--shadow-sm);
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .stat-icon-blue   { background: var(--primary-100); color: var(--primary); }
    .stat-icon-purple { background: #f5f3ff; color: var(--secondary); }
    .stat-icon-green  { background: #ecfdf5; color: var(--success); }
    .stat-icon-amber  { background: #fffbeb; color: var(--warning); }

    .stat-value { font-size: 1.4rem; font-weight: 800; color: var(--dark); line-height: 1; }
    .stat-label { font-size: .78rem; color: var(--gray); margin-top: 3px; }

    /* Table */
    .table-card {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    .table-card-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--gray-100);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .table-card-header h2 { font-size: .9rem; font-weight: 600; color: var(--dark); }

    .data-table { width: 100%; border-collapse: collapse; }

    .data-table th {
        text-align: left;
        font-size: .75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: var(--gray-400);
        padding: 12px 16px;
        background: var(--gray-100);
        border-bottom: 1px solid var(--gray-200);
        white-space: nowrap;
    }

    .data-table td {
        padding: 14px 16px;
        font-size: .875rem;
        border-bottom: 1px solid var(--gray-100);
        vertical-align: middle;
    }

    .data-table tr:last-child td { border-bottom: none; }
    .data-table tr:hover td { background: var(--gray-100); }

    /* Ad type thumb */
    .ad-thumb {
        width: 48px;
        height: 48px;
        border-radius: var(--radius-md);
        object-fit: cover;
        border: 1px solid var(--gray-200);
        flex-shrink: 0;
    }

    .ad-thumb-placeholder {
        width: 48px;
        height: 48px;
        border-radius: var(--radius-md);
        background: linear-gradient(135deg, var(--primary-50), #f5f3ff);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        font-size: .9rem;
        flex-shrink: 0;
    }

    .ad-title-cell { display: flex; align-items: center; gap: 12px; }
    .ad-name { font-weight: 600; color: var(--dark); font-size: .875rem; }
    .ad-type-label { font-size: .75rem; color: var(--gray); margin-top: 2px; text-transform: capitalize; }

    /* Badges */
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 99px;
        font-size: .73rem;
        font-weight: 600;
    }

    .badge-active   { background: #ecfdf5; color: #065f46; }
    .badge-pending  { background: #fffbeb; color: #92400e; }
    .badge-draft    { background: var(--gray-100); color: var(--gray); }
    .badge-rejected { background: #fef2f2; color: #991b1b; }
    .badge-expired  { background: #f5f3ff; color: #5b21b6; }

    /* Metric display */
    .metric-value {
        font-weight: 700;
        color: var(--dark);
        font-size: .9rem;
    }

    .metric-label { font-size: .72rem; color: var(--gray); }

    /* Empty state */
    .empty-state {
        padding: 56px 32px;
        text-align: center;
    }

    .empty-icon {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: var(--primary-50);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        color: var(--primary);
        margin: 0 auto 16px;
    }

    .empty-state h2 { font-size: 1.1rem; font-weight: 700; color: var(--dark); margin-bottom: 6px; }
    .empty-state p  { font-size: .875rem; color: var(--gray); margin-bottom: 20px; }

    /* Info note */
    .info-note {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 16px;
        background: var(--primary-50);
        border: 1px solid var(--primary-100);
        border-radius: var(--radius-md);
        font-size: .8rem;
        color: #1e40af;
        margin-bottom: 20px;
    }

    .info-note i { flex-shrink: 0; margin-top: 1px; }

    @media (max-width: 900px) {
        .stats-row { grid-template-columns: 1fr 1fr; }
        .data-table .hide-mobile { display: none; }
    }

    @media (max-width: 480px) {
        .stats-row { grid-template-columns: 1fr; }
        .data-table td, .data-table th { padding: 10px 12px; }
    }
</style>

<div class="page-header">
    <div>
        <h1>My Ads</h1>
        <p>Manage your promotional ads and track their performance.</p>
    </div>
    <a href="{{ route('dashboard/ads.create') }}" class="btn-primary">
        <i class="fas fa-plus"></i> Create Ad
    </a>
</div>

{{-- Stats --}}
@php
    $totalImpressions = $ads->sum('impressions_count');
    $totalClicks      = $ads->sum('clicks_count');
    $activeAds        = $ads->where('status', 'active')->count();
    $pendingAds       = $ads->where('status', 'pending')->count();
@endphp

<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon stat-icon-blue"><i class="fas fa-rectangle-ad"></i></div>
        <div>
            <div class="stat-value">{{ $ads->count() }}</div>
            <div class="stat-label">Total Ads</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-green"><i class="fas fa-circle-check"></i></div>
        <div>
            <div class="stat-value">{{ $activeAds }}</div>
            <div class="stat-label">Active</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-amber"><i class="fas fa-eye"></i></div>
        <div>
            <div class="stat-value">{{ number_format($totalImpressions) }}</div>
            <div class="stat-label">Impressions</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-purple"><i class="fas fa-arrow-pointer"></i></div>
        <div>
            <div class="stat-value">{{ number_format($totalClicks) }}</div>
            <div class="stat-label">Clicks</div>
        </div>
    </div>
</div>

@if($pendingAds > 0)
    <div class="info-note">
        <i class="fas fa-clock"></i>
        <div>You have {{ $pendingAds }} ad{{ $pendingAds > 1 ? 's' : '' }} awaiting review. Ads are reviewed within 24 hours.</div>
    </div>
@endif

<div class="table-card">
    <div class="table-card-header">
        <h2>All Ads</h2>
        <span style="font-size:.8rem; color:var(--gray);">{{ $ads->count() }} total</span>
    </div>

    @if($ads->isEmpty())
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-rectangle-ad"></i></div>
            <h2>No Ads Yet</h2>
            <p>Create your first ad to start promoting your listings and reach more buyers.</p>
            <a href="{{ route('dashboard/ads.create') }}" class="btn-primary" style="margin:0 auto; width:fit-content;">
                <i class="fas fa-plus"></i> Create Your First Ad
            </a>
        </div>
    @else
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Ad</th>
                        <th class="hide-mobile">Type</th>
                        <th>Status</th>
                        <th class="hide-mobile">Impressions</th>
                        <th class="hide-mobile">Clicks</th>
                        <th class="hide-mobile">CTR</th>
                        <th class="hide-mobile">Expires</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ads as $ad)
                    <tr>
                        <td>
                            <div class="ad-title-cell">
                                @if($ad->image)
                                    <img src="{{ Storage::url($ad->image) }}" alt="" class="ad-thumb">
                                @else
                                    <div class="ad-thumb-placeholder">
                                        <i class="fas fa-rectangle-ad"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="ad-name">{{ Str::limit($ad->title, 38) }}</div>
                                    @if($ad->listing)
                                        <div class="ad-type-label">{{ Str::limit($ad->listing->title, 30) }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="hide-mobile">
                            <span style="font-size:.8rem; color:var(--dark-600); text-transform:capitalize;">
                                {{ str_replace('_', ' ', $ad->ad_type ?? 'standard') }}
                            </span>
                        </td>
                        <td>
                            @php
                                $st = $ad->status;
                                $bc = match($st) {
                                    'active'   => 'badge-active',
                                    'pending'  => 'badge-pending',
                                    'rejected' => 'badge-rejected',
                                    'expired'  => 'badge-expired',
                                    default    => 'badge-draft',
                                };
                            @endphp
                            <span class="badge {{ $bc }}">{{ ucfirst($st) }}</span>
                        </td>
                        <td class="hide-mobile">
                            <div class="metric-value">{{ number_format($ad->impressions_count ?? 0) }}</div>
                            <div class="metric-label">views</div>
                        </td>
                        <td class="hide-mobile">
                            <div class="metric-value">{{ number_format($ad->clicks_count ?? 0) }}</div>
                            <div class="metric-label">clicks</div>
                        </td>
                        <td class="hide-mobile">
                            @php
                                $ctr = ($ad->impressions_count > 0) ? round(($ad->clicks_count / $ad->impressions_count) * 100, 2) : 0;
                            @endphp
                            <div class="metric-value">{{ $ctr }}%</div>
                            <div class="metric-label">CTR</div>
                        </td>
                        <td class="hide-mobile" style="font-size:.8rem; color:var(--gray); white-space:nowrap;">
                            @if($ad->expires_at)
                                {{ $ad->expires_at->format('d M Y') }}
                                @if($ad->expires_at->isPast())
                                    <span style="color:var(--danger); font-size:.7rem;"> (Expired)</span>
                                @elseif($ad->expires_at->diffInDays() < 7)
                                    <span style="color:var(--warning); font-size:.7rem;"> (Soon)</span>
                                @endif
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            <div style="display:flex; gap:6px;">
                                <a href="{{ route('dashboard/ads.edit', $ad) }}" style="display:inline-flex; align-items:center; gap:5px; padding:6px 12px; border-radius:var(--radius-md); font-size:.78rem; font-weight:600; border:1.5px solid var(--gray-200); background:#fff; color:var(--dark-600); text-decoration:none; transition:background var(--transition);" onmouseover="this.style.background='var(--primary-50)'; this.style.borderColor='var(--primary)'; this.style.color='var(--primary)';" onmouseout="this.style.background='#fff'; this.style.borderColor='var(--gray-200)'; this.style.color='var(--dark-600)';">
                                    <i class="fas fa-pen"></i> Edit
                                </a>
                                <form method="POST" action="{{ route('dashboard/ads.destroy', $ad) }}"
                                      onsubmit="return confirm('Delete this ad?');" style="display:contents;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="display:inline-flex; align-items:center; gap:5px; padding:6px 10px; border-radius:var(--radius-md); font-size:.78rem; font-weight:600; border:1.5px solid var(--gray-200); background:#fff; color:var(--dark-600); cursor:pointer; transition:background var(--transition);" onmouseover="this.style.background='#fef2f2'; this.style.borderColor='var(--danger)'; this.style.color='var(--danger)';" onmouseout="this.style.background='#fff'; this.style.borderColor='var(--gray-200)'; this.style.color='var(--dark-600)';">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
