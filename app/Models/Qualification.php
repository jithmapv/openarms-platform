<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $resource_person_profile_id
 * @property string $title
 * @property string|null $institution
 * @property int|null $year_obtained
 * @property string|null $certificate_path
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ResourcePersonProfile $resourcePersonProfile
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereCertificatePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereInstitution($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereResourcePersonProfileId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Qualification whereYearObtained($value)
 * @mixin \Eloquent
 */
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
