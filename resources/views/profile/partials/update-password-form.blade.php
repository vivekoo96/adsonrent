<section style="margin-bottom:2rem;">
<h2 style="font-size:1rem;font-weight:700;margin-bottom:.25rem;">Update Password</h2>
<p style="font-size:.875rem;color:#6b7280;margin-bottom:1.25rem;">Use a strong, unique password for your account.</p>
<form method="POST" action="{{ route('password.update') }}">
    @csrf @method('put')
    <div style="margin-bottom:1rem;">
        <label style="display:block;font-size:.875rem;font-weight:600;margin-bottom:.375rem;">Current Password</label>
        <input type="password" name="current_password" style="width:100%;padding:.625rem .875rem;border:1.5px solid #e5e7eb;border-radius:10px;font-size:.875rem;outline:none;font-family:inherit;">
        @error('current_password','updatePassword')<p style="color:#ef4444;font-size:.8rem;">{{ $message }}</p>@enderror
    </div>
    <div style="margin-bottom:1rem;">
        <label style="display:block;font-size:.875rem;font-weight:600;margin-bottom:.375rem;">New Password</label>
        <input type="password" name="password" style="width:100%;padding:.625rem .875rem;border:1.5px solid #e5e7eb;border-radius:10px;font-size:.875rem;outline:none;font-family:inherit;">
        @error('password','updatePassword')<p style="color:#ef4444;font-size:.8rem;">{{ $message }}</p>@enderror
    </div>
    <div style="margin-bottom:1.25rem;">
        <label style="display:block;font-size:.875rem;font-weight:600;margin-bottom:.375rem;">Confirm Password</label>
        <input type="password" name="password_confirmation" style="width:100%;padding:.625rem .875rem;border:1.5px solid #e5e7eb;border-radius:10px;font-size:.875rem;outline:none;font-family:inherit;">
    </div>
    <button type="submit" style="background:linear-gradient(135deg,#2563eb,#7c3aed);color:white;border:none;padding:.625rem 1.5rem;border-radius:10px;font-size:.875rem;font-weight:700;cursor:pointer;font-family:inherit;">Update Password</button>
    @if(session('status')==='password-updated')<span style="color:#10b981;font-size:.875rem;margin-left:1rem;"><i class="fas fa-check"></i> Updated!</span>@endif
</form>
</section>
