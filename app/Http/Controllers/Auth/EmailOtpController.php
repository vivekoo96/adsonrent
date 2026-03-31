<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\EmailOtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailOtpController extends Controller
{
    public function show()
    {
        if (auth()->user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        return view('auth.otp-verify');
    }

    public function verify(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);

        $user = auth()->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        if (
            !$user->email_otp ||
            $user->email_otp !== $request->otp ||
            now()->isAfter($user->email_otp_expires_at)
        ) {
            return back()->withErrors(['otp' => 'Invalid or expired code. Please try again or resend.']);
        }

        $user->email_verified_at   = now();
        $user->email_otp           = null;
        $user->email_otp_expires_at = null;
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Email verified! Welcome to Adsonrent.');
    }

    public function resend(Request $request)
    {
        $user = auth()->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->email_otp            = $otp;
        $user->email_otp_expires_at = now()->addMinutes(10);
        $user->save();

        Mail::to($user->email)->send(new EmailOtpMail($otp, $user->name));

        return back()->with('success', 'A new verification code has been sent to ' . $user->email);
    }
}
