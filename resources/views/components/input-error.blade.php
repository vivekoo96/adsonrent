@props(['messages'])
@if($messages && count($messages) > 0)
    @foreach ($messages as $message)
        <p style="color:#ef4444;font-size:.8125rem;margin-top:.25rem;">{{ $message }}</p>
    @endforeach
@endif
