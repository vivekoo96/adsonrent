<section style="margin-bottom:2rem;">
<h2 style="font-size:1rem;font-weight:700;margin-bottom:.25rem;">Profile Information</h2>
<p style="font-size:.875rem;color:#6b7280;margin-bottom:1.25rem;">Update your name, email and phone number.</p>
<form method="POST" action="{{ route('profile.update') }}">
    @csrf @method('patch')
    <div style="margin-bottom:1rem;">
        <label style="display:block;font-size:.875rem;font-weight:600;margin-bottom:.375rem;">Name</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required style="width:100%;padding:.625rem .875rem;border:1.5px solid #e5e7eb;border-radius:10px;font-size:.875rem;outline:none;font-family:inherit;">
        @error('name')<p style="color:#ef4444;font-size:.8rem;margin-top:.25rem;">{{ $message }}</p>@enderror
    </div>
    <div style="margin-bottom:1rem;">
        <label style="display:block;font-size:.875rem;font-weight:600;margin-bottom:.375rem;">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required style="width:100%;padding:.625rem .875rem;border:1.5px solid #e5e7eb;border-radius:10px;font-size:.875rem;outline:none;font-family:inherit;">
        @error('email')<p style="color:#ef4444;font-size:.8rem;margin-top:.25rem;">{{ $message }}</p>@enderror
    </div>
    <div style="margin-bottom:1.25rem;">
        <label style="display:block;font-size:.875rem;font-weight:600;margin-bottom:.375rem;">Phone</label>
        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" style="width:100%;padding:.625rem .875rem;border:1.5px solid #e5e7eb;border-radius:10px;font-size:.875rem;outline:none;font-family:inherit;" placeholder="+91 98765 43210">
    </div>
    <button type="submit" style="background:linear-gradient(135deg,#2563eb,#7c3aed);color:white;border:none;padding:.625rem 1.5rem;border-radius:10px;font-size:.875rem;font-weight:700;cursor:pointer;font-family:inherit;">Save Changes</button>
    @if(session('status')==='profile-updated')<span style="color:#10b981;font-size:.875rem;margin-left:1rem;"><i class="fas fa-check"></i> Saved!</span>@endif
</form>
</section>
