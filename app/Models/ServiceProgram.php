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
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Booking> $bookings
 * @property-read int|null $bookings_count
 * @property-read \App\Models\User $resourcePerson
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceProgram active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceProgram byResourcePerson(int $resourcePersonId)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceProgram newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceProgram newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceProgram query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceProgram whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceProgram whereCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceProgram whereDeliveryMode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceProgram whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceProgram whereDurationMinutes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceProgram whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceProgram whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceProgram wherePackageSessions($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceProgram wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceProgram whereResourcePersonId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceProgram whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ServiceProgram whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ServiceProgram extends Model
{
    // Platform settings
    const FIXED_DURATION_MINUTES = 60;
    const FIXED_DELIVERY_MODE = 'online';
    const DEFAULT_MIN_HOURLY_RATE = 2000;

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

    /**
     * Boot method to enforce platform settings
     */
    protected static function booted()
    {
        static::creating(function ($service) {
            // Force fixed duration and delivery mode
            $service->duration_minutes = self::FIXED_DURATION_MINUTES;
            $service->delivery_mode = DeliveryMode::ONLINE;
        });

        static::updating(function ($service) {
            // Prevent changes to duration and delivery mode
            $service->duration_minutes = self::FIXED_DURATION_MINUTES;
            $service->delivery_mode = DeliveryMode::ONLINE;
        });
    }

    /**
     * Get minimum hourly rate from platform settings
     */
    public static function getMinimumHourlyRate(): int
    {
        return PlatformSetting::get('min_hourly_rate', self::DEFAULT_MIN_HOURLY_RATE);
    }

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
