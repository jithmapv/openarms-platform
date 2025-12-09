<?php

namespace App\Models;

use App\Enums\DeliveryMode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $resource_person_id
 * @property string $title
 * @property string $description
 * @property int $duration_minutes
 * @property float $price
 * @property string $currency
 * @property DeliveryMode|string $delivery_mode
 * @property int|null $package_sessions
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class ServiceProgram extends Model
{
    protected $fillable = [
        'resource_person_id',
        'title',
        'description',
        'duration_minutes',
        'price',
        'currency',
        'delivery_mode',
        'package_sessions',
        'is_active',
    ];

    protected $casts = [
        'duration_minutes' => 'integer',
        'price' => 'decimal:2',
        'package_sessions' => 'integer',
        'delivery_mode' => DeliveryMode::class,
        'is_active' => 'boolean',
    ];

    public function resourcePerson(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resource_person_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function isPackage(): bool
    {
        return $this->package_sessions !== null && $this->package_sessions > 1;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByResourcePerson($query, int $resourcePersonId)
    {
        return $query->where('resource_person_id', $resourcePersonId);
    }
}
