<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtpVerification extends Model
{
    public $timestamps = false;
    
    protected $fillable = [
        'identifier',
        'otp_code',
        'type',
        'purpose',
        'expires_at',
        'verified_at',
        'created_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'verified_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    // Check if OTP is expired
    public function isExpired()
    {
        return $this->expires_at < now();
    }

    // Check if OTP is verified
    public function isVerified()
    {
        return !is_null($this->verified_at);
    }

    // Mark OTP as verified
    public function markAsVerified()
    {
        $this->update(['verified_at' => now()]);
    }
}
