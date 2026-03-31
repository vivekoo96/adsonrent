<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Services\ProfileCompletenessService;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'avatar',
        'membership_type',
        'membership_expires_at',
        'account_status',
        'is_admin',
        'phone_verified_at',
        'completeness_score',
        'ip_address',
        'login_attempts',
        'locked_until',
        'email_otp',
        'email_otp_expires_at',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'membership_expires_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'locked_until' => 'datetime',
        ];
    }

    // Relationships
    public function businessProfiles()
    {
        return $this->hasMany(BusinessProfile::class);
    }

    public function listings()
    {
        return $this->hasMany(Listing::class);
    }

    public function ads()
    {
        return $this->hasMany(Ad::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }


    public function isPaidMember()
    {
        return $this->membership_type !== 'free';
    }

    public function hasActiveMembership()
    {
        // Lifetime doesn't expire
        if (strpos($this->membership_type, 'lifetime') !== false) {
            return true;
        }

        if ($this->isFreeMember()) {
            return true;
        }

        return $this->membership_expires_at && $this->membership_expires_at->isFuture();
    }

    public function isFreeMember()
    {
        return $this->membership_type === 'free';
    }

    public function isAdmin()
    {
        return $this->is_admin === true;
    }

    /**
     * Get profile completeness score
     */
    public function getCompletenessScore(): array
    {
        $service = app(ProfileCompletenessService::class);
        return $service->calculateUserScore($this);
    }

    /**
     * Update completeness score
     */
    public function updateCompletenessScore(): void
    {
        $completeness = $this->getCompletenessScore();
        $this->completeness_score = $completeness['percentage'];
        $this->saveQuietly();
    }

    /**
     * Check if account is locked
     */
    public function isLocked(): bool
    {
        return $this->locked_until && $this->locked_until->isFuture();
    }

    /**
     * Increment login attempts
     */
    public function incrementLoginAttempts(): void
    {
        $this->increment('login_attempts');
        
        // Lock after 3 attempts for 30 minutes
        if ($this->login_attempts >= 3) {
            $this->locked_until = now()->addMinutes(30);
            $this->save();
        }
    }

    /**
     * Reset login attempts
     */
    public function resetLoginAttempts(): void
    {
        $this->login_attempts = 0;
        $this->locked_until = null;
        $this->ip_address = request()->ip();
        $this->save();
    }
}
