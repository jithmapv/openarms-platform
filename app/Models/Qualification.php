<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Qualification extends Model
{
    protected $fillable = [
        'resource_person_profile_id',
        'title',
        'institution',
        'year_obtained',
        'certificate_path',
        'description',
    ];

    protected $casts = [
        'year_obtained' => 'integer',
    ];

    public function resourcePersonProfile(): BelongsTo
    {
        return $this->belongsTo(ResourcePersonProfile::class);
    }
}
