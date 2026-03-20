<section>
<h2 style="font-size:1rem;font-weight:700;margin-bottom:.25rem;color:#ef4444;">Delete Account</h2>
<p style="font-size:.875rem;color:#6b7280;margin-bottom:1.25rem;">Once deleted, all data will be permanently removed. This cannot be undone.</p>
<form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Are you absolutely sure? This cannot be undone.');">
    @csrf @method('delete')
    <div style="margin-bottom:1.25rem;">
        <label style="display:block;font-size:.875rem;font-weight:600;margin-bottom:.375rem;">Confirm with your password</label>
        <input type="password" name="password" placeholder="Your current password" style="width:100%;max-width:360px;padding:.625rem .875rem;border:1.5px solid #fca5a5;border-radius:10px;font-size:.875rem;outline:none;font-family:inherit;">
        @error('password','userDeletion')<p style="color:#ef4444;font-size:.8rem;">{{ $message }}</p>@enderror
    </div>
    <button type="submit" style="background:#ef4444;color:white;border:none;padding:.625rem 1.5rem;border-radius:10px;font-size:.875rem;font-weight:700;cursor:pointer;font-family:inherit;">Delete My Account</button>
</form>
</section>
