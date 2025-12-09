<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
