<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'booking_id',
        'patient_id',
        'resource_person_id',
        'rating',
        'comment',
        'is_published',
        'unpublished_at',
        'unpublished_by',
        'unpublish_reason',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_published' => 'boolean',
        'unpublished_at' => 'datetime',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function resourcePerson(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resource_person_id');
    }

    public function unpublisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'unpublished_by');
    }

    public function unpublish(User $admin, string $reason): void
    {
        $this->update([
            'is_published' => false,
            'unpublished_at' => now(),
            'unpublished_by' => $admin->id,
            'unpublish_reason' => $reason,
        ]);
    }

    public function publish(): void
    {
        $this->update([
            'is_published' => true,
            'unpublished_at' => null,
            'unpublished_by' => null,
            'unpublish_reason' => null,
        ]);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeForResourcePerson($query, int $resourcePersonId)
    {
        return $query->where('resource_person_id', $resourcePersonId);
    }
}
