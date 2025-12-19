<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $booking_id
 * @property \Illuminate\Support\Carbon $old_scheduled_at
 * @property \Illuminate\Support\Carbon $new_scheduled_at
 * @property string|null $reason
 * @property int $initiated_by
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Booking $booking
 * @property-read \App\Models\User $initiator
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingReschedule newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingReschedule newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingReschedule query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingReschedule whereBookingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingReschedule whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingReschedule whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingReschedule whereInitiatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingReschedule whereNewScheduledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingReschedule whereOldScheduledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingReschedule whereReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingReschedule whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BookingReschedule whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class BookingReschedule extends Model
{
    protected $fillable = [
        'booking_id',
        'old_scheduled_at',
        'new_scheduled_at',
        'reason',
        'initiated_by',
        'status',
    ];

    protected $casts = [
        'old_scheduled_at' => 'datetime',
        'new_scheduled_at' => 'datetime',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function initiator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'initiated_by');
    }
}
