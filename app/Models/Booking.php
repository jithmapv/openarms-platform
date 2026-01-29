<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

/**
 * @property int $id
 * @property int $patient_id
 * @property int $resource_person_id
 * @property int $service_program_id
 * @property \Illuminate\Support\Carbon $scheduled_at
 * @property BookingStatus $status
 * @property string|null $patient_notes
 * @property string|null $resource_person_notes
 * @property \Illuminate\Support\Carbon|null $cancelled_at
 * @property string|null $cancelled_by
 * @property string|null $cancellation_reason
 * @property \Illuminate\Support\Carbon|null $rescheduled_from
 * @property string|null $reschedule_reason
 * @property string|null $google_calendar_event_id
 * @property string|null $google_meet_link
 * @property \Illuminate\Support\Carbon|null $meet_link_generated_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \App\Models\CalendarEvent|null $calendarEvent
 * @property-read Carbon $end_time
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Message> $messages
 * @property-read int|null $messages_count
 * @property-read \App\Models\User $patient
 * @property-read \App\Models\Payment|null $payment
 * @property-read \App\Models\Prescription|null $prescription
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\BookingReschedule> $reschedules
 * @property-read int|null $reschedules_count
 * @property-read \App\Models\User $resourcePerson
 * @property-read \App\Models\Review|null $review
 * @property-read \App\Models\ServiceProgram $serviceProgram
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking completed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking upcoming()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereCancellationReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereCancelledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereCancelledBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereGoogleCalendarEventId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereGoogleMeetLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereMeetLinkGeneratedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking wherePatientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking wherePatientNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereRescheduleReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereRescheduledFrom($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereResourcePersonId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereResourcePersonNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereScheduledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereServiceProgramId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Booking whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 */
class Booking extends Model
{
    protected $fillable = [
        'patient_id',
        'resource_person_id',
        'service_program_id',
        'scheduled_at',
        'status',
        'patient_notes',
        'resource_person_notes',
        'cancelled_at',
        'cancelled_by',
        'cancellation_reason',
        'rescheduled_from',
        'reschedule_reason',
        'google_calendar_event_id',
        'google_meet_link',
        'meet_link_generated_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'status' => BookingStatus::class,
        'cancelled_at' => 'datetime',
        'rescheduled_from' => 'datetime',
        'meet_link_generated_at' => 'datetime',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function resourcePerson(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resource_person_id');
    }

    public function serviceProgram(): BelongsTo
    {
        return $this->belongsTo(ServiceProgram::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function calendarEvent(): HasOne
    {
        return $this->hasOne(CalendarEvent::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function reschedules(): HasMany
    {
        return $this->hasMany(BookingReschedule::class);
    }

    public function prescription(): HasOne
    {
        return $this->hasOne(Prescription::class);
    }

    public function confirm(): void
    {
        $this->update(['status' => BookingStatus::CONFIRMED]);
    }

    public function complete(): void
    {
        $this->update(['status' => BookingStatus::COMPLETED]);

        // Fire event for review reminder
        event(new \App\Events\BookingCompleted($this));
    }

    public function cancel(string $cancelledBy, string $reason): void
    {
        $this->update([
            'status' => BookingStatus::CANCELLED,
            'cancelled_at' => now(),
            'cancelled_by' => $cancelledBy,
            'cancellation_reason' => $reason,
        ]);
    }

    public function markNoShow(): void
    {
        $this->update(['status' => BookingStatus::NO_SHOW]);
    }

    public function canBeReviewed(): bool
    {
        return $this->status === BookingStatus::COMPLETED && ! $this->review()->exists();
    }

    /**
     * Check if the booking time conflicts with another booking for the same resource person
     */
    public static function hasConflict(int $resourcePersonId, Carbon $startTime, ?int $excludeBookingId = null): bool
    {
        $endTime = $startTime->copy()->addHour(); // Fixed 1-hour duration

        $query = self::where('resource_person_id', $resourcePersonId)
            ->whereIn('status', [BookingStatus::PENDING, BookingStatus::CONFIRMED])
            ->where(function ($q) use ($startTime, $endTime) {
                // Check for any overlap
                $q->whereBetween('scheduled_at', [$startTime, $endTime->subSecond()])
                    ->orWhere(function ($q2) use ($startTime, $endTime) {
                        $endColumn = DB::raw('DATE_ADD(scheduled_at, INTERVAL 60 MINUTE)');
                        $q2->whereBetween($endColumn, [$startTime->addSecond(), $endTime])
                            ->orWhere(function ($q3) use ($startTime, $endTime) {
                                $q3->where('scheduled_at', '<=', $startTime)
                                    ->whereRaw('DATE_ADD(scheduled_at, INTERVAL 60 MINUTE) >= ?', [$endTime]);
                            });
                    });
            });

        if ($excludeBookingId) {
            $query->where('id', '!=', $excludeBookingId);
        }

        return $query->exists();
    }

    /**
     * Get the end time of the booking (start + 1 hour)
     */
    public function getEndTimeAttribute(): Carbon
    {
        return $this->scheduled_at->copy()->addHour();
    }

    public function scopeUpcoming($query)
    {
        return $query->where('scheduled_at', '>', now())
            ->whereIn('status', [BookingStatus::PENDING, BookingStatus::CONFIRMED]);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', BookingStatus::COMPLETED);
    }

    public function canReschedule(): bool
    {
        // must be confirmed
        if ($this->status !== BookingStatus::CONFIRMED) {
            return false;
        }

        // must be in the future
        $scheduledAt = $this->scheduled_at instanceof Carbon
            ? $this->scheduled_at
            : Carbon::parse($this->scheduled_at);

        if ($scheduledAt->isPast()) {
            return false;
        }

        // must respect platform window (default 24h)
        $rescheduleHours = (int) PlatformSetting::get('reschedule_hours', 24);

        // diffInHours(false) returns negative if scheduledAt is in the past
        $hoursUntil = now()->diffInHours($scheduledAt, false);

        if ($hoursUntil < $rescheduleHours) {
            return false;
        }

        // cannot reschedule more than once
        if ($this->relationLoaded('reschedules')) {
            return $this->reschedules->isEmpty();
        }

        return $this->reschedules()->count() === 0;
    }

    public function canReview(): bool
    {
        if ($this->status !== BookingStatus::COMPLETED) {
            return false;
        }

        // If relation already loaded, no query
        if ($this->relationLoaded('review')) {
            return $this->review === null;
        }

        return ! $this->review()->exists();
    }
    public function canCancel(): bool
{
    // support both enum + string status
    $statusValue = is_object($this->status)
        ? ($this->status->value ?? (string) $this->status)
        : (string) $this->status;

    // adjust statuses to your app
    $nonCancelable = ['cancelled', 'completed'];

    if (in_array($statusValue, $nonCancelable, true)) {
        return false;
    }

    // must be in the future (and not too close)
    if (!$this->scheduled_at) {
        return false;
    }

    // Example rule: allow cancel only if > 2 hours before session
    return Carbon::parse($this->scheduled_at)->isFuture()
        && Carbon::now()->diffInMinutes(Carbon::parse($this->scheduled_at), false) > 120;
}
}
