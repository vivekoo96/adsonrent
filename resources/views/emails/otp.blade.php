<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adsonrent — Verification Code</title>
</head>
<body style="font-family:Arial,sans-serif;background:#f3f4f6;padding:2rem;margin:0;">

    <div style="max-width:500px;margin:0 auto;background:white;border-radius:12px;padding:2rem;box-shadow:0 4px 12px rgba(0,0,0,.08);">

        {{-- Header --}}
        <div style="text-align:center;margin-bottom:1.5rem;">
            <div style="display:inline-block;background:linear-gradient(135deg,#2563eb,#7c3aed);padding:10px 24px;border-radius:8px;">
                <span style="font-family:'Arial Black',Arial,sans-serif;font-size:1.25rem;font-weight:800;color:#fff;letter-spacing:.02em;">Adsonrent</span>
            </div>
        </div>

        <h2 style="color:#2563eb;margin-bottom:1rem;font-size:1.25rem;font-weight:700;">Verification Code</h2>

        <p style="color:#374151;margin-bottom:1.5rem;line-height:1.6;">
            Hi there! Use the one-time password (OTP) below to verify your Adsonrent account. This code is valid for <strong>10 minutes</strong>.
        </p>

        {{-- OTP Box --}}
        <div style="background:#eff6ff;border:2px dashed #2563eb;border-radius:12px;padding:1.5rem;text-align:center;margin-bottom:1.5rem;">
            <div style="font-size:2.5rem;font-weight:800;letter-spacing:.5rem;color:#2563eb;font-family:'Arial Black',Arial,sans-serif;">{{ $otp }}</div>
        </div>

        <p style="color:#6b7280;font-size:.875rem;margin-bottom:.75rem;line-height:1.6;">
            <strong style="color:#374151;">Never share this OTP with anyone.</strong> Adsonrent will never ask for your OTP over phone or email. If you did not request this, please ignore this email or <a href="mailto:support@adsonrent.com" style="color:#2563eb;text-decoration:none;">contact our support team</a>.
        </p>

        {{-- Divider --}}
        <div style="height:1px;background:#e5e7eb;margin:1.5rem 0;"></div>

        <p style="color:#6b7280;font-size:.875rem;margin-bottom:.5rem;">
            This email was sent to you because an account verification was requested on <a href="https://adsonrent.com" style="color:#2563eb;text-decoration:none;">adsonrent.com</a>.
        </p>

        <p style="color:#6b7280;font-size:.875rem;margin-bottom:0;">
            &mdash; Team Adsonrent
        </p>

        {{-- Footer --}}
        <div style="margin-top:2rem;padding-top:1.25rem;border-top:1px solid #e5e7eb;text-align:center;">
            <p style="font-size:.75rem;color:#9ca3af;margin:0 0 6px;">
                &copy; {{ date('Y') }} Adsonrent. India's Professional Business Directory.
            </p>
            <p style="font-size:.75rem;color:#9ca3af;margin:0;">
                WeWork Prestige Atlanta, Koramangala, Bengaluru, Karnataka 560034, India
            </p>
        </div>

    </div>

</body>
</html>
