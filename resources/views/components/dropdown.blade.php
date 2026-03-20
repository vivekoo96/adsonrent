@props(['align' => 'right', 'width' => '48'])
<div style="position:relative;display:inline-block;">
    <div>
        <div>{{ $trigger }}</div>
        <div style="position:absolute;right:0;top:calc(100% + .5rem);background:white;border:1px solid #e5e7eb;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.12);min-width:200px;z-index:50;padding:.5rem 0;">
            {{ $content }}
        </div>
    </div>
</div>
