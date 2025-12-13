<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        return $this->status === BookingStatus::COMPLETED && !$this->review()->exists();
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
}
