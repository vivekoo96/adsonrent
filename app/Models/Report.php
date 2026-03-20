<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Report extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'reportable_type',
        'reportable_id',
        'reporter_id',
        'reason',
        'description',
        'status',
        'reviewed_by',
        'reviewed_at',
        'admin_notes',
        'ip_address',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    // Reason constants
    const REASON_SPAM = 'spam';
    const REASON_INAPPROPRIATE = 'inappropriate';
    const REASON_FAKE = 'fake';
    const REASON_SCAM = 'scam';
    const REASON_OTHER = 'other';

    const REASONS = [
        self::REASON_SPAM,
        self::REASON_INAPPROPRIATE,
        self::REASON_FAKE,
        self::REASON_SCAM,
        self::REASON_OTHER,
    ];

    // Relationships
    public function reportable()
    {
        return $this->morphTo();
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    // Helper methods
    public function resolve($adminNotes, $userId)
    {
        $this->update([
            'status' => 'resolved',
            'reviewed_by' => $userId,
            'reviewed_at' => now(),
            'admin_notes' => $adminNotes,
        ]);
    }

    public function dismiss($adminNotes, $userId)
    {
        $this->update([
            'status' => 'dismissed',
            'reviewed_by' => $userId,
            'reviewed_at' => now(),
            'admin_notes' => $adminNotes,
        ]);
    }
}
