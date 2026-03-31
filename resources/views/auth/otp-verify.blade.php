<x-layouts.guest title="Verify Email - Adsonrent">
<div style="text-align:center;margin-bottom:1.5rem;">
    <div style="width:56px;height:56px;background:linear-gradient(135deg,#2563eb,#7c3aed);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
        <i class="fas fa-envelope-open-text" style="color:#fff;font-size:1.4rem;"></i>
    </div>
    <h2 style="font-size:1.4rem;font-weight:700;margin-bottom:.25rem;color:#111827;">Check your email</h2>
    <p style="color:#6b7280;font-size:.875rem;">
        We sent a 6-digit code to<br>
        <strong style="color:#111827;">{{ auth()->user()->email }}</strong>
    </p>
</div>

@if(session('success'))
    <div style="background:#ecfdf5;border:1px solid #6ee7b7;border-radius:8px;padding:.75rem 1rem;margin-bottom:1.25rem;color:#065f46;font-size:.875rem;display:flex;align-items:center;gap:.5rem;">
        <i class="fas fa-circle-check"></i> {{ session('success') }}
    </div>
@endif

<form method="POST" action="{{ route('otp.verify') }}">
    @csrf
    <div class="form-group">
        <label for="otp" style="text-align:center;display:block;">Enter 6-digit code</label>
        <input
            id="otp"
            type="text"
            name="otp"
            maxlength="6"
            inputmode="numeric"
            pattern="[0-9]{6}"
            autocomplete="one-time-code"
            autofocus
            placeholder="000000"
            style="text-align:center;font-size:1.75rem;font-weight:700;letter-spacing:.5rem;padding:.75rem 1rem;"
            value="{{ old('otp') }}"
        >
        @error('otp')
            <span class="error-msg">{{ $message }}</span>
        @enderror
    </div>

    <button type="submit" class="btn-primary" style="width:100%;justify-content:center;">
        <i class="fas fa-shield-check"></i> Verify Email
    </button>
</form>

<div style="text-align:center;margin-top:1.25rem;">
    <p style="color:#6b7280;font-size:.875rem;margin-bottom:.5rem;">Didn't receive the code?</p>
    <form method="POST" action="{{ route('otp.resend') }}" style="display:inline;">
        @csrf
        <button type="submit" style="background:none;border:none;color:#2563eb;font-weight:600;font-size:.875rem;cursor:pointer;text-decoration:underline;padding:0;">
            Resend code
        </button>
    </form>
</div>

<div style="text-align:center;margin-top:1rem;">
    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
        @csrf
        <button type="submit" style="background:none;border:none;color:#9ca3af;font-size:.8rem;cursor:pointer;">
            Sign out and use a different account
        </button>
    </form>
</div>
</x-layouts.guest>
