<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MembershipPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'duration_days',
        'is_lifetime',
        'features',
        'max_listings',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_lifetime' => 'boolean',
        'is_active' => 'boolean',
        'features' => 'array',
        'max_listings' => 'integer',
        'sort_order' => 'integer',
    ];

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
