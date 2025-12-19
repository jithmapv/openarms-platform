<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property string|null $age_range
 * @property array<array-key, mixed>|null $main_concerns
 * @property array<array-key, mixed>|null $languages
 * @property string|null $timezone
 * @property string|null $emergency_contact_name
 * @property string|null $emergency_contact_phone
 * @property bool $profile_completed
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string $preferred_language
 * @property string|null $main_concern
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientProfile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientProfile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientProfile query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientProfile whereAgeRange($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientProfile whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientProfile whereEmergencyContactName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientProfile whereEmergencyContactPhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientProfile whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientProfile whereLanguages($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientProfile whereMainConcern($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientProfile whereMainConcerns($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientProfile wherePreferredLanguage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientProfile whereProfileCompleted($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientProfile whereTimezone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientProfile whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PatientProfile whereUserId($value)
 * @mixin \Eloquent
 */
class PatientProfile extends Model
{
    protected $fillable = [
        'user_id',
        'age_range',
        'main_concerns',
        'languages',
        'timezone',
        'preferred_language',
        'main_concern',
        'emergency_contact_name',
        'emergency_contact_phone',
        'profile_completed',
    ];

    protected $casts = [
        'main_concerns' => 'array',
        'languages' => 'array',
        'profile_completed' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function markAsCompleted(): void
    {
        $this->update([
            'profile_completed' => $this->hasRequiredFields(),
        ]);
    }

    protected function hasRequiredFields(): bool
    {
        return !empty($this->age_range)
            && !empty($this->main_concerns)
            && !empty($this->languages)
            && !empty($this->timezone)
            && !empty($this->preferred_language)
            && !empty($this->main_concern);
    }
}

