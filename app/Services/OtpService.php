<?php

namespace App\Services;

use App\Models\OtpVerification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class OtpService
{
    /**
     * Generate and send OTP for email
     */
    public function sendEmailOtp(string $email, string $purpose = 'signup'): bool
    {
        // Generate 6-digit OTP
        $otpCode = $this->generateOtp();
        
        // Store OTP in database
        OtpVerification::create([
            'identifier' => $email,
            'otp_code' => $otpCode,
            'type' => 'email',
            'purpose' => $purpose,
            'expires_at' => now()->addMinutes(10),
            'created_at' => now(),
        ]);
        
        // Send email
        try {
            Mail::send('emails.otp', ['otp' => $otpCode], function ($message) use ($email) {
                $message->to($email)
                        ->subject('Your OTP Code');
            });
            return true;
        } catch (\Exception $e) {
            \Log::error('OTP Email Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Generate and send OTP for phone
     */
    public function sendPhoneOtp(string $phone, string $purpose = 'signup'): bool
    {
        // Generate 6-digit OTP
        $otpCode = $this->generateOtp();
        
        // Store OTP in database
        OtpVerification::create([
            'identifier' => $phone,
            'otp_code' => $otpCode,
            'type' => 'phone',
            'purpose' => $purpose,
            'expires_at' => now()->addMinutes(10),
            'created_at' => now(),
        ]);
        
        // TODO: Integrate with SMS gateway (Twilio, MSG91, etc.)
        // For now, log the OTP for development
        \Log::info("Phone OTP for {$phone}: {$otpCode}");
        
        return true;
    }
    
    /**
     * Verify OTP
     */
    public function verifyOtp(string $identifier, string $otpCode, string $type, string $purpose): bool
    {
        $otp = OtpVerification::where('identifier', $identifier)
            ->where('otp_code', $otpCode)
            ->where('type', $type)
            ->where('purpose', $purpose)
            ->whereNull('verified_at')
            ->first();
        
        if (!$otp) {
            return false;
        }
        
        if ($otp->isExpired()) {
            return false;
        }
        
        $otp->markAsVerified();
        return true;
    }
    
    /**
     * Generate 6-digit OTP
     */
    private function generateOtp(): string
    {
        return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }
    
    /**
     * Check rate limiting (max 3 OTPs per hour)
     */
    public function canSendOtp(string $identifier): bool
    {
        $count = OtpVerification::where('identifier', $identifier)
            ->where('created_at', '>', now()->subHour())
            ->count();
        
        return $count < 3;
    }
    
    /**
     * Clean up old OTPs
     */
    public function cleanupExpiredOtps(): int
    {
        return OtpVerification::where('expires_at', '<', now()->subDay())
            ->delete();
    }
}
