<x-layouts.guest title="Forgot Password - Adsonrent">
<h2 style="font-size:1.375rem;font-weight:700;margin-bottom:.5rem;color:#111827;">Reset your password</h2>
<p style="color:#6b7280;font-size:.875rem;margin-bottom:1.5rem;">Enter your email and we'll send you a password reset link.</p>
@if(session('status'))
<div class="alert-success">{{ session('status') }}</div>
@endif
<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="form-group">
        <label for="email">Email Address</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="you@example.com">
        @error('email')<span class="error-msg">{{ $message }}</span>@enderror
    </div>
    <button type="submit" class="btn-primary"><i class="fas fa-paper-plane"></i> Send Reset Link</button>
</form>
<p style="text-align:center;margin-top:1.25rem;font-size:.875rem;">
    <a href="{{ route('login') }}"><i class="fas fa-arrow-left"></i> Back to login</a>
</p>
</x-layouts.guest>
