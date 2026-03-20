@props(['name', 'show' => false])
<div style="display:none;" id="modal-{{ $name }}">
    <div style="position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:50;display:flex;align-items:center;justify-content:center;padding:1rem;">
        <div style="background:white;border-radius:16px;padding:1.5rem;max-width:500px;width:100%;position:relative;">
            {{ $slot }}
        </div>
    </div>
</div>
