@extends('layouts.admin')
@section('title', 'Reports & Spam')
@section('content')
<div class="content-header">
    <div>
        <h1 class="content-title">Reports & Spam Alerts</h1>
        <p class="content-subtitle">Review user-submitted reports @if($pendingCount > 0)— <span style="color:#ef4444;font-weight:700;">{{ $pendingCount }} pending</span>@endif</p>
    </div>
</div>
<form method="GET" style="display:flex;gap:.75rem;margin-bottom:1.5rem;">
    <select name="status" class="form-control" style="width:160px;" onchange="this.form.submit()">
        <option value="pending"  {{ request('status','pending')=='pending'  ?'selected':'' }}>Pending</option>
        <option value="resolved" {{ request('status')=='resolved'?'selected':'' }}>Resolved</option>
        <option value="dismissed"{{ request('status')=='dismissed'?'selected':'' }}>Dismissed</option>
        <option value=""         {{ request()->has('status')&&request('status')===''?'selected':'' }}>All</option>
    </select>
    <select name="reason" class="form-control" style="width:180px;" onchange="this.form.submit()">
        <option value="">All Reasons</option>
        <option value="spam"          {{ request('reason')=='spam'?'selected':'' }}>Spam</option>
        <option value="inappropriate" {{ request('reason')=='inappropriate'?'selected':'' }}>Inappropriate</option>
        <option value="fake"          {{ request('reason')=='fake'?'selected':'' }}>Fake</option>
        <option value="scam"          {{ request('reason')=='scam'?'selected':'' }}>Scam</option>
        <option value="other"         {{ request('reason')=='other'?'selected':'' }}>Other</option>
    </select>
</form>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="card"><div class="card-body" style="padding:0;">
@if($reports->count() > 0)
<table class="table">
<thead><tr><th>#</th><th>Item</th><th>Reason</th><th>Reporter</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
@foreach($reports as $report)
<tr>
<td style="color:#64748b;font-size:.8rem;">{{ $report->id }}</td>
<td><div style="font-size:.875rem;font-weight:600;">{{ class_basename($report->reportable_type ?? '') }} #{{ $report->reportable_id }}</div><div style="font-size:.8rem;color:#64748b;max-width:260px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $report->description }}</div></td>
<td><span class="badge badge-warning">{{ ucfirst($report->reason) }}</span></td>
<td style="font-size:.875rem;">{{ $report->reporter->name ?? 'Guest' }}</td>
<td style="font-size:.8rem;color:#64748b;">{{ $report->created_at->diffForHumans() }}</td>
<td><span class="badge {{ $report->status==='pending'?'badge-warning':($report->status==='resolved'?'badge-success':'badge-gray') }}">{{ ucfirst($report->status) }}</span></td>
<td>@if($report->status==='pending')
<div style="display:flex;gap:.5rem;">
<form method="POST" action="{{ route('admin.reports.resolve',$report) }}">@csrf<button class="btn btn-success btn-sm"><i class="fas fa-check"></i> Resolve</button></form>
<form method="POST" action="{{ route('admin.reports.dismiss',$report) }}">@csrf<button class="btn btn-secondary btn-sm"><i class="fas fa-times"></i> Dismiss</button></form>
</div>
@else<span style="font-size:.8rem;color:#64748b;">{{ $report->reviewed_at?->diffForHumans() }}</span>@endif</td>
</tr>
@endforeach
</tbody></table>
<div style="padding:1rem;">{{ $reports->withQueryString()->links() }}</div>
@else
<div style="text-align:center;padding:4rem;color:#64748b;"><i class="fas fa-flag" style="font-size:2rem;opacity:.3;display:block;margin-bottom:1rem;"></i><p style="font-weight:600;">No reports found.</p></div>
@endif
</div></div>
@endsection
