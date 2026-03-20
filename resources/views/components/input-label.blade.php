@props(['value' => '', 'for' => ''])
<label for="{{ $for }}" {{ $attributes->merge(['style' => 'display:block;font-size:.875rem;font-weight:600;color:#374151;margin-bottom:.375rem;']) }}>{{ $value ?? $slot }}</label>
