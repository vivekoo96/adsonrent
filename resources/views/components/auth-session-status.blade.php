@props(['status'])
@if($status)
<div style="background:#dcfce7;color:#166534;padding:.75rem 1rem;border-radius:10px;margin-bottom:1rem;font-size:.875rem;">
    {{ $status }}
</div>
@endif
