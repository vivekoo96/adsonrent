<x-layouts.guest title="Reset Password - Adsonrent">
<h2 style="font-size:1.375rem;font-weight:700;margin-bottom:.5rem;color:#111827;">Set new password</h2>
<p style="color:#6b7280;font-size:.875rem;margin-bottom:1.5rem;">Choose a strong password for your account.</p>
<form method="POST" action="{{ route('password.store') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $request->route('token') }}">
    <div class="form-group">
        <label for="email">Email Address</label>
        <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required placeholder="you@example.com">
        @error('email')<span class="error-msg">{{ $message }}</span>@enderror
    </div>
    <div class="form-group">
        <label for="password">New Password</label>
        <input id="password" type="password" name="password" required placeholder="Minimum 8 characters">
        @error('password')<span class="error-msg">{{ $message }}</span>@enderror
    </div>
    <div class="form-group">
        <label for="password_confirmation">Confirm Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required>
    </div>
    <button type="submit" class="btn-primary"><i class="fas fa-lock"></i> Reset Password</button>
</form>
</x-layouts.guest>
