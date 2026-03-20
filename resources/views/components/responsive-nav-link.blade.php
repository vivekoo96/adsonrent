@props(['active' => false])
<a {{ $attributes->merge(['style' => 'display:block;padding:.625rem 1rem;font-size:.875rem;font-weight:'.($active ? '700' : '500').';color:'.($active ? '#2563eb' : '#374151').';text-decoration:none;']) }}>{{ $slot }}</a>
