@props(['active' => false])
<a {{ $attributes->merge(['style' => 'text-decoration:none;font-size:.875rem;font-weight:500;color:'.($active ? '#2563eb' : '#374151').';padding:.25rem .5rem;border-radius:6px;transition:color .15s;']) }}>{{ $slot }}</a>
