<?php

namespace App\Services;

use App\Models\User;
use App\Models\BusinessProfile;
use App\Models\Listing;

class ProfileCompletenessService
{
    /**
     * Calculate user profile completeness score
     */
    public function calculateUserScore(User $user): array
    {
        $score = 0;
        $maxScore = 100;
        $details = [];

        // Basic profile fields (40 points)
        $basicFields = [
            'name' => 10,
            'email' => 5, // Always filled
            'phone' => 10,
            'avatar' => 15,
        ];

        foreach ($basicFields as $field => $points) {
            if (!empty($user->$field)) {
                $score += $points;
                $details[$field] = [
                    'status' => 'complete',
                    'points' => $points,
                ];
            } else {
                $details[$field] = [
                    'status' => 'missing',
                    'points' => 0,
                    'max_points' => $points,
                ];
            }
        }

        // Email verification (10 points)
        if ($user->email_verified_at) {
            $score += 10;
            $details['email_verified'] = ['status' => 'complete', 'points' => 10];
        } else {
            $details['email_verified'] = ['status' => 'missing', 'points' => 0, 'max_points' => 10];
        }

        // Phone verification (10 points)
        if ($user->phone_verified_at) {
            $score += 10;
            $details['phone_verified'] = ['status' => 'complete', 'points' => 10];
        } else {
            $details['phone_verified'] = ['status' => 'missing', 'points' => 0, 'max_points' => 10];
        }

        // Membership status (20 points)
        if (!$user->isFreeMember()) {
            $score += 20;
            $details['membership'] = ['status' => 'complete', 'points' => 20, 'tier' => $user->membership_type];
        } else {
            $details['membership'] = ['status' => 'free', 'points' => 0, 'max_points' => 20];
        }

        // Business profiles (20 points max)
        $businessProfilesCount = $user->businessProfiles()->where('status', 'approved')->count();
        if ($businessProfilesCount > 0) {
            $bpPoints = min(20, $businessProfilesCount * 10);
            $score += $bpPoints;
            $details['business_profiles'] = [
                'status' => 'complete',
                'points' => $bpPoints,
                'count' => $businessProfilesCount
            ];
        } else {
            $details['business_profiles'] = ['status' => 'missing', 'points' => 0, 'max_points' => 20];
        }

        $percentage = round(($score / $maxScore) * 100);

        return [
            'score' => $score,
            'max_score' => $maxScore,
            'percentage' => $percentage,
            'details' => $details,
            'level' => $this->getScoreLevel($percentage),
            'missing_items' => $this->getMissingItems($details),
        ];
    }

    /**
     * Calculate business profile completeness score
     */
    public function calculateBusinessScore(BusinessProfile $profile): array
    {
        $score = 0;
        $maxScore = 100;
        $details = [];

        // Basic Information (30 points)
        $basicFields = [
            'business_name' => 5,
            'description' => 10,
            'email' => 5,
            'phone' => 5,
            'website' => 5,
        ];

        foreach ($basicFields as $field => $points) {
            if (!empty($profile->$field)) {
                $score += $points;
                $details[$field] = ['status' => 'complete', 'points' => $points];
            } else {
                $details[$field] = ['status' => 'missing', 'points' => 0, 'max_points' => $points];
            }
        }

        // Description word count bonus (10 points)
        if (!empty($profile->description)) {
            $wordCount = str_word_count(strip_tags($profile->description));
            if ($wordCount >= 300) {
                $score += 10;
                $details['description_quality'] = ['status' => 'complete', 'points' => 10, 'word_count' => $wordCount];
            } elseif ($wordCount >= 150) {
                $score += 5;
                $details['description_quality'] = ['status' => 'partial', 'points' => 5, 'word_count' => $wordCount, 'max_points' => 10];
            } else {
                $details['description_quality'] = ['status' => 'insufficient', 'points' => 0, 'word_count' => $wordCount, 'max_points' => 10];
            }
        }

        // Images (20 points)
        if (!empty($profile->logo)) {
            $score += 10;
            $details['logo'] = ['status' => 'complete', 'points' => 10];
        } else {
            $details['logo'] = ['status' => 'missing', 'points' => 0, 'max_points' => 10];
        }

        if (!empty($profile->cover_image)) {
            $score += 10;
            $details['cover_image'] = ['status' => 'complete', 'points' => 10];
        } else {
            $details['cover_image'] = ['status' => 'missing', 'points' => 0, 'max_points' => 10];
        }

        // Location (15 points)
        $locationFields = ['city', 'country'];
        $locationComplete = 0;
        foreach ($locationFields as $field) {
            if (!empty($profile->$field)) {
                $locationComplete++;
            }
        }
        $locationPoints = ($locationComplete / count($locationFields)) * 15;
        $score += $locationPoints;
        $details['location'] = [
            'status' => $locationComplete === count($locationFields) ? 'complete' : 'partial',
            'points' => $locationPoints,
            'max_points' => 15,
            'fields_complete' => $locationComplete
        ];

        // Categories (10 points)
        $categoriesCount = $profile->categories()->count();
        if ($categoriesCount > 0) {
            $score += 10;
            $details['categories'] = ['status' => 'complete', 'points' => 10, 'count' => $categoriesCount];
        } else {
            $details['categories'] = ['status' => 'missing', 'points' => 0, 'max_points' => 10];
        }

        // Social Media (10 points)
        $socialFields = ['facebook_link', 'twitter_link', 'linkedin_link', 'instagram_link', 'whatsapp_link'];
        $socialComplete = 0;
        foreach ($socialFields as $field) {
            if (!empty($profile->$field)) {
                $socialComplete++;
            }
        }
        if ($socialComplete > 0) {
            $socialPoints = min(10, $socialComplete * 2);
            $score += $socialPoints;
            $details['social_media'] = [
                'status' => 'partial',
                'points' => $socialPoints,
                'count' => $socialComplete
            ];
        } else {
            $details['social_media'] = ['status' => 'missing', 'points' => 0, 'max_points' => 10];
        }

        // Verification status (5 points)
        if ($profile->status === 'approved') {
            $score += 5;
            $details['verification'] = ['status' => 'complete', 'points' => 5];
        } else {
            $details['verification'] = ['status' => 'pending', 'points' => 0, 'max_points' => 5];
        }

        $percentage = round(($score / $maxScore) * 100);

        return [
            'score' => $score,
            'max_score' => $maxScore,
            'percentage' => $percentage,
            'details' => $details,
            'level' => $this->getScoreLevel($percentage),
            'missing_items' => $this->getMissingItems($details),
        ];
    }

    /**
     * Calculate listing completeness score
     */
    public function calculateListingScore(Listing $listing): array
    {
        $score = 0;
        $maxScore = 100;
        $details = [];

        // Basic Information (35 points)
        $basicFields = [
            'title' => 10,
            'description' => 15,
            'price' => 10,
        ];

        foreach ($basicFields as $field => $points) {
            if (!empty($listing->$field)) {
                $score += $points;
                $details[$field] = ['status' => 'complete', 'points' => $points];
            } else {
                $details[$field] = ['status' => 'missing', 'points' => 0, 'max_points' => $points];
            }
        }

        // Description word count bonus (15 points)
        if (!empty($listing->description)) {
            $wordCount = str_word_count(strip_tags($listing->description));
            if ($wordCount >= 300) {
                $score += 15;
                $details['description_quality'] = ['status' => 'complete', 'points' => 15, 'word_count' => $wordCount];
            } elseif ($wordCount >= 150) {
                $score += 8;
                $details['description_quality'] = ['status' => 'partial', 'points' => 8, 'word_count' => $wordCount, 'max_points' => 15];
            } else {
                $details['description_quality'] = ['status' => 'insufficient', 'points' => 0, 'word_count' => $wordCount, 'max_points' => 15];
            }
        }

        // Images (20 points)
        $images = $listing->images ?? [];
        $imageCount = is_array($images) ? count($images) : 0;
        if ($imageCount > 0) {
            $imagePoints = min(20, $imageCount * 5);
            $score += $imagePoints;
            $details['images'] = ['status' => 'complete', 'points' => $imagePoints, 'count' => $imageCount];
        } else {
            $details['images'] = ['status' => 'missing', 'points' => 0, 'max_points' => 20];
        }

        // Location (10 points)
        if (!empty($listing->location_city) || !empty($listing->location_country)) {
            $score += 10;
            $details['location'] = ['status' => 'complete', 'points' => 10];
        } else {
            $details['location'] = ['status' => 'missing', 'points' => 0, 'max_points' => 10];
        }

        // Category (10 points)
        if (!empty($listing->category_id)) {
            $score += 10;
            $details['category'] = ['status' => 'complete', 'points' => 10];
        } else {
            $details['category'] = ['status' => 'missing', 'points' => 0, 'max_points' => 10];
        }

        // Tags (5 points)
        $tags = $listing->tags ?? [];
        $tagCount = is_array($tags) ? count($tags) : 0;
        if ($tagCount > 0) {
            $score += 5;
            $details['tags'] = ['status' => 'complete', 'points' => 5, 'count' => $tagCount];
        } else {
            $details['tags'] = ['status' => 'missing', 'points' => 0, 'max_points' => 5];
        }

        // Featured status (5 points bonus)
        if ($listing->is_featured) {
            $score += 5;
            $details['featured'] = ['status' => 'complete', 'points' => 5];
        }

        $percentage = round(($score / $maxScore) * 100);

        return [
            'score' => $score,
            'max_score' => $maxScore,
            'percentage' => $percentage,
            'details' => $details,
            'level' => $this->getScoreLevel($percentage),
            'missing_items' => $this->getMissingItems($details),
        ];
    }

    /**
     * Get score level label
     */
    protected function getScoreLevel(int $percentage): string
    {
        if ($percentage >= 90) {
            return 'excellent';
        } elseif ($percentage >= 75) {
            return 'good';
        } elseif ($percentage >= 50) {
            return 'fair';
        } elseif ($percentage >= 25) {
            return 'poor';
        } else {
            return 'incomplete';
        }
    }

    /**
     * Get list of missing items
     */
    protected function getMissingItems(array $details): array
    {
        $missing = [];
        foreach ($details as $field => $info) {
            if (isset($info['status']) && in_array($info['status'], ['missing', 'insufficient'])) {
                $missing[] = [
                    'field' => $field,
                    'max_points' => $info['max_points'] ?? $info['points'] ?? 0,
                ];
            }
        }
        return $missing;
    }

    /**
     * Get improvement suggestions
     */
    public function getImprovementSuggestions(array $scoreData): array
    {
        $suggestions = [];

        foreach ($scoreData['missing_items'] as $item) {
            $field = $item['field'];
            $suggestion = $this->getSuggestionForField($field);
            if ($suggestion) {
                $suggestions[] = $suggestion;
            }
        }

        return $suggestions;
    }

    /**
     * Get suggestion for specific field
     */
    protected function getSuggestionForField(string $field): ?string
    {
        $suggestions = [
            'avatar' => 'Add a profile picture to build trust with visitors.',
            'phone' => 'Add your phone number for better contact options.',
            'phone_verified' => 'Verify your phone number to increase trust.',
            'email_verified' => 'Verify your email address for account security.',
            'membership' => 'Upgrade to a paid plan for more features and visibility.',
            'business_profiles' => 'Create a business profile to showcase your services.',
            'logo' => 'Add a logo to strengthen your brand identity.',
            'cover_image' => 'Add a cover image to make your profile visually appealing.',
            'description_quality' => 'Expand your description to at least 300 words for better SEO.',
            'location' => 'Add your business location to appear in local searches.',
            'categories' => 'Select relevant categories to help customers find you.',
            'social_media' => 'Add social media links to build credibility.',
            'images' => 'Add images to showcase your products or services.',
            'tags' => 'Add relevant tags to improve discoverability.',
            'category' => 'Select a category for your listing.',
        ];

        return $suggestions[$field] ?? null;
    }
}
