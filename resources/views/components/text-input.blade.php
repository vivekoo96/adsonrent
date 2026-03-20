@props(['disabled' => false])
<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['style' => 'width:100%;padding:.625rem .875rem;border:1.5px solid #e5e7eb;border-radius:10px;font-size:.875rem;font-family:inherit;outline:none;transition:border-color .2s;background:white;color:#1e293b;']) !!}>
