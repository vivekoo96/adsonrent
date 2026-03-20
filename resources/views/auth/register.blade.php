<x-layouts.guest title="Create Account - Adsonrent">
<h2 style="font-size:1.5rem;font-weight:700;margin-bottom:.25rem;color:#111827;">Create your account</h2>
<p style="color:#6b7280;font-size:.875rem;margin-bottom:1.5rem;">Join thousands of businesses on Adsonrent</p>

<form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="form-group">
        <label for="name">Full Name</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Your full name">
        @error('name')<span class="error-msg">{{ $message }}</span>@enderror
    </div>
    <div class="form-group">
        <label for="email">Email Address</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com">
        @error('email')<span class="error-msg">{{ $message }}</span>@enderror
    </div>
    <div class="form-group">
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required placeholder="Minimum 8 characters">
        @error('password')<span class="error-msg">{{ $message }}</span>@enderror
    </div>
    <div class="form-group">
        <label for="password_confirmation">Confirm Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Repeat your password">
    </div>
    <div style="margin-bottom:1.25rem;font-size:.8125rem;color:#6b7280;">
        By registering, you agree to our <a href="{{ route('terms') }}">Terms of Service</a> and <a href="{{ route('privacy') }}">Privacy Policy</a>.
    </div>
    <button type="submit" class="btn-primary"><i class="fas fa-user-plus"></i> Create Account</button>
</form>

<p style="text-align:center;margin-top:1.25rem;font-size:.875rem;color:#6b7280;">
    Already have an account? <a href="{{ route('login') }}" style="font-weight:600;">Sign in</a>
</p>
</x-layouts.guest>
