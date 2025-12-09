<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CalendarEvent extends Model
{
    protected $fillable = [
        'booking_id',
        'calendar_event_id',
        'meet_join_url',
        'conference_id',
        'status',
        'error_details',
    ];

    protected $casts = [
        'error_details' => 'array',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function markAsCreated(string $meetUrl, string $conferenceId): void
    {
        $this->update([
            'meet_join_url' => $meetUrl,
            'conference_id' => $conferenceId,
            'status' => 'created',
            'error_details' => null,
        ]);
    }

    public function markAsFailed(array $errorDetails): void
    {
        $this->update([
            'status' => 'failed',
            'error_details' => $errorDetails,
        ]);
    }

    public function hasMeetLink(): bool
    {
        return !empty($this->meet_join_url);
    }
}
