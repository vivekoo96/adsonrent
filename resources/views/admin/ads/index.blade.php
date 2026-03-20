@extends('layouts.admin')

@section('title', 'Ads')

@section('content')
<div class="container-fluid px-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Ads</h1>
            <p class="text-muted small mb-0">Review and moderate advertising on Adsonrent</p>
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

    {{-- Filters --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body py-2">
            <form method="GET" action="{{ route('admin.ads.index') }}" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <input type="text" name="q" class="form-control form-control-sm"
                           placeholder="Search by title or user name…"
                           value="{{ $search ?? '' }}">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All Statuses</option>
                        <option value="pending"  {{ ($status ?? '') === 'pending'  ? 'selected' : '' }}>Pending</option>
                        <option value="active"   {{ ($status ?? '') === 'active'   ? 'selected' : '' }}>Active</option>
                        <option value="rejected" {{ ($status ?? '') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="expired"  {{ ($status ?? '') === 'expired'  ? 'selected' : '' }}>Expired</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="fas fa-search me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.ads.index') }}" class="btn btn-sm btn-outline-secondary ms-1">
                        Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>User</th>
                            <th>Status</th>
                            <th>Starts At</th>
                            <th>Expires At</th>
                            <th class="text-end pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ads as $ad)
                            <tr>
                                <td class="ps-3 text-muted small">{{ $ad->id }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $ad->title }}</div>
                                    @if($ad->listing)
                                        <div class="text-muted small">
                                            <i class="fas fa-link me-1"></i>{{ $ad->listing->title ?? '—' }}
                                        </div>
                                    @endif
                                </td>
                                <td>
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
                                </td>
                                <td>
                                    @if($ad->user)
                                        <div class="fw-semibold small">{{ $ad->user->name }}</div>
                                        <div class="text-muted small">{{ $ad->user->email }}</div>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'active'   => 'success',
                                            'pending'  => 'warning',
                                            'rejected' => 'danger',
                                            'expired'  => 'secondary',
                                        ];
                                        $sColor = $statusColors[$ad->status] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $sColor }} text-capitalize">
                                        {{ $ad->status }}
                                    </span>
                                </td>
                                <td class="small text-muted">
                                    {{ $ad->starts_at ? $ad->starts_at->format('d M Y') : '—' }}
                                </td>
                                <td class="small text-muted">
                                    @if($ad->expires_at)
                                        <span class="{{ $ad->expires_at->isPast() ? 'text-danger' : '' }}">
                                            {{ $ad->expires_at->format('d M Y') }}
                                        </span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('admin.ads.show', $ad) }}"
                                       class="btn btn-sm btn-outline-primary me-1"
                                       title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    @if($ad->status === 'pending')
                                        <form action="{{ route('admin.ads.approve', $ad) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-success me-1"
                                                    title="Approve">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.ads.reject', $ad) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-warning me-1"
                                                    title="Reject"
                                                    onclick="return confirm('Reject this ad?')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('admin.ads.destroy', $ad) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Delete this ad permanently?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="fas fa-ad fa-2x mb-2 d-block"></i>
                                    No ads found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($ads->hasPages())
            <div class="card-footer bg-white d-flex justify-content-end">
                {{ $ads->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
