<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Listing extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'business_profile_id',
        'type',
        'title',
        'slug',
        'category_id',
        'description',
        'images',
        'price',
        'price_type',
        'location_city',
        'location_state',
        'location_country',
        'tags',
        'contact_methods',
        'views_count',
        'status',
        'is_featured',
        'expires_at',
        'approved_at',
        'approved_by',
    ];

    protected function casts(): array
    {
        return [
            'images'          => 'array',
            'tags'            => 'array',
            'contact_methods' => 'array',
            'is_featured'     => 'boolean',
            'expires_at'      => 'datetime',
            'approved_at'     => 'datetime',
        ];
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function businessProfile()
    {
        return $this->belongsTo(BusinessProfile::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function ads()
    {
        return $this->hasMany(Ad::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeNotExpired($query)
    {
        return $query->where(function($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        });
    }
}
