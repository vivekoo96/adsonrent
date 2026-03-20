<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inquiry extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'business_profile_id',
        'listing_id',
        'user_id',
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'status',
        'replied_at',
        'reply_message',
        'ip_address',
    ];

    protected $casts = [
        'replied_at' => 'datetime',
    ];

    // Relationships
    public function businessProfile()
    {
        return $this->belongsTo(BusinessProfile::class);
    }

    public function listing()
    {
        return $this->belongsTo(Listing::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }

    public function scopeUnread($query)
    {
        return $query->whereIn('status', ['new']);
    }

    // Helper methods
    public function markAsRead()
    {
        $this->update(['status' => 'read']);
    }

    public function reply($message)
    {
        $this->update([
            'status' => 'replied',
            'replied_at' => now(),
            'reply_message' => $message,
        ]);
    }
}
