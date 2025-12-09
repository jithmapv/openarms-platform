<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $resource_person_id
 * @property int $day_of_week
 * @property string $start_time
 * @property string $end_time
 * @property string $timezone
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class AvailabilitySlot extends Model
{
    protected $fillable = [
        'resource_person_id',
        'day_of_week',
        'start_time',
        'end_time',
        'timezone',
    ];

    protected $casts = [
        'day_of_week' => 'integer',
    ];

    public function resourcePerson(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resource_person_id');
    }

    public function scopeForDay($query, int $dayOfWeek)
    {
        return $query->where('day_of_week', $dayOfWeek);
    }

    public function scopeForResourcePerson($query, int $resourcePersonId)
    {
        return $query->where('resource_person_id', $resourcePersonId);
    }
}
