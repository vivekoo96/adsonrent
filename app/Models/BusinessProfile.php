<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Services\ProfileCompletenessService;

class BusinessProfile extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'business_name',
        'slug',
        'description',
        'logo',
        'cover_image',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'phone',
        'email',
        'website',
        'whatsapp_link',
        'facebook_link',
        'instagram_link',
        'linkedin_link',
        'twitter_link',
        'years_in_business',
        'business_type',
        'status',
        'approved_at',
        'approved_by',
        'is_verified',
        'completeness_score',
        'ai_visibility_score',
        'services',
        'gallery',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'is_verified' => 'boolean',
        'services' => 'array',
        'gallery' => 'array',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'business_profile_category');
    }

    public function listings()
    {
        return $this->hasMany(Listing::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }

    /**
     * Get profile completeness score
     */
    public function getCompletenessScore(): array
    {
        $service = app(ProfileCompletenessService::class);
        return $service->calculateBusinessScore($this);
    }

    /**
     * Get AI visibility score
     */
    public function getAiVisibilityScore(): int
    {
        // Calculate based on multiple factors
        $score = 0;

        // Completeness factor (40 points max)
        $completeness = $this->getCompletenessScore();
        $score += ($completeness['percentage'] * 0.4);

        // Reviews factor (20 points max)
        $reviewCount = $this->reviews()->count();
        $avgRating = $this->reviews()->avg('rating') ?? 0;
        $score += min(20, ($reviewCount * 2) + ($avgRating * 2));

        // Freshness factor (15 points) - recently updated
        if ($this->updated_at->isWithinLastWeek()) {
            $score += 15;
        } elseif ($this->updated_at->isWithinLastMonth()) {
            $score += 10;
        } elseif ($this->updated_at->isWithinLastThreeMonths()) {
            $score += 5;
        }

        // Verification factor (15 points)
        if ($this->is_verified) {
            $score += 15;
        }

        // Status factor (10 points)
        if ($this->status === 'approved') {
            $score += 10;
        }

        return (int) min(100, $score);
    }

    /**
     * Update completeness score
     */
    public function updateCompletenessScore(): void
    {
        $completeness = $this->getCompletenessScore();
        $this->completeness_score = $completeness['percentage'];
        $this->ai_visibility_score = $this->getAiVisibilityScore();
        $this->saveQuietly();
    }

    /**
     * Get average rating
     */
    public function getAverageRating(): float
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    /**
     * Get review count
     */
    public function getReviewCount(): int
    {
        return $this->reviews()->count();
    }
}
