<x-layouts.guest title="Confirm Password - Adsonrent">
<h2 style="font-size:1.375rem;font-weight:700;margin-bottom:.5rem;color:#111827;">Confirm your password</h2>
<p style="color:#6b7280;font-size:.875rem;margin-bottom:1.5rem;">This is a secure area. Please confirm your password before continuing.</p>
<form method="POST" action="{{ route('password.confirm') }}">
    @csrf
    <div class="form-group">
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required autofocus placeholder="Your current password">
        @error('password')<span class="error-msg">{{ $message }}</span>@enderror
    </div>
    <button type="submit" class="btn-primary">Confirm</button>
</form>
</x-layouts.guest>
