<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

