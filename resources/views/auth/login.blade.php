<x-layouts.guest title="Sign In - Adsonrent">
<h2 style="font-size:1.5rem;font-weight:700;margin-bottom:.25rem;color:#111827;">Welcome back</h2>
<p style="color:#6b7280;font-size:.875rem;margin-bottom:1.5rem;">Sign in to your Adsonrent account</p>

<x-auth-session-status :status="session('status')" />

@if(session('warning'))
<div class="alert-error"><i class="fas fa-exclamation-triangle"></i> {{ session('warning') }}</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="form-group">
        <label for="email">Email Address</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="you@example.com">
        @error('email')<span class="error-msg">{{ $message }}</span>@enderror
    </div>
    <div class="form-group">
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required placeholder="••••••••">
        @error('password')<span class="error-msg">{{ $message }}</span>@enderror
    </div>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem;">
        <label style="display:flex;align-items:center;gap:.5rem;font-weight:400;cursor:pointer;">
            <input type="checkbox" name="remember"> Remember me
        </label>
        @if(Route::has('password.request'))
        <a href="{{ route('password.request') }}" style="font-size:.875rem;">Forgot password?</a>
        @endif
    </div>
    <button type="submit" class="btn-primary"><i class="fas fa-sign-in-alt"></i> Sign In</button>
</form>

@if(Route::has('register'))
<p style="text-align:center;margin-top:1.25rem;font-size:.875rem;color:#6b7280;">
    Don't have an account? <a href="{{ route('register') }}" style="font-weight:600;">Create one free</a>
</p>
@endif
</x-layouts.guest>
