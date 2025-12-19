<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $resource_person_id
 * @property \Illuminate\Support\Carbon $exception_date
 * @property string|null $start_time
 * @property string|null $end_time
 * @property string $type
 * @property string|null $reason
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $resourcePerson
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AvailabilityException customHours()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AvailabilityException forDate(string $date)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AvailabilityException newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AvailabilityException newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AvailabilityException query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AvailabilityException unavailable()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AvailabilityException whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AvailabilityException whereEndTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AvailabilityException whereExceptionDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AvailabilityException whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AvailabilityException whereReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AvailabilityException whereResourcePersonId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AvailabilityException whereStartTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AvailabilityException whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AvailabilityException whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class AvailabilityException extends Model
{
    protected $fillable = [
        'resource_person_id',
        'exception_date',
        'start_time',
        'end_time',
        'type',
        'reason',
    ];

    protected $casts = [
        'exception_date' => 'date',
    ];

    public function resourcePerson(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resource_person_id');
    }

    public function scopeForDate($query, string $date)
    {
        return $query->where('exception_date', $date);
    }

    public function scopeUnavailable($query)
    {
        return $query->where('type', 'unavailable');
    }

    public function scopeCustomHours($query)
    {
        return $query->where('type', 'custom_hours');
    }
}
