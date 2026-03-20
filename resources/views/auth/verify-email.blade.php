<x-layouts.guest title="Verify Email - Adsonrent">
<div style="text-align:center;">
    <div style="width:72px;height:72px;background:#eff6ff;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem;font-size:2rem;color:#2563eb;">
        <i class="fas fa-envelope-open-text"></i>
    </div>
    <h2 style="font-size:1.375rem;font-weight:700;margin-bottom:.5rem;color:#111827;">Verify your email</h2>
    <p style="color:#6b7280;font-size:.875rem;margin-bottom:1.5rem;">
        Thanks for signing up! Before getting started, please verify your email address by clicking the link we just sent to you. If you didn't receive the email, we'll gladly send you another.
    </p>
    @if(session('status') == 'verification-link-sent')
    <div class="alert-success" style="margin-bottom:1.25rem;">A new verification link has been sent to your email address.</div>
    @endif
    <form method="POST" action="{{ route('verification.send') }}" style="margin-bottom:1rem;">
        @csrf
        <button type="submit" class="btn-primary">Resend Verification Email</button>
    </form>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" style="background:none;border:none;color:#6b7280;font-size:.875rem;cursor:pointer;font-family:inherit;">Log Out</button>
    </form>
</div>
</x-layouts.guest>
