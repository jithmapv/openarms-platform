<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $booking_id
 * @property string $calendar_event_id
 * @property string|null $meet_join_url
 * @property string|null $conference_id
 * @property string $status
 * @property array<array-key, mixed>|null $error_details
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Booking $booking
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereBookingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereCalendarEventId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereConferenceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereErrorDetails($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereMeetJoinUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CalendarEvent whereUpdatedAt($value)
 * @mixin \Eloquent
 */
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
