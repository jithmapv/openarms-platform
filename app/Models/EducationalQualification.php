<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read \App\Models\ResourcePersonProfile|null $resourcePersonProfile
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalQualification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalQualification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalQualification query()
 * @property int $id
 * @property int $resource_person_profile_id
 * @property string $institution_name
 * @property string $degree
 * @property string|null $field_of_study
 * @property \Illuminate\Support\Carbon|null $start_date
 * @property \Illuminate\Support\Carbon|null $end_date
 * @property bool $currently_studying
 * @property string|null $description
 * @property int $order_index
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalQualification whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalQualification whereCurrentlyStudying($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalQualification whereDegree($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalQualification whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalQualification whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalQualification whereFieldOfStudy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalQualification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalQualification whereInstitutionName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalQualification whereOrderIndex($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalQualification whereResourcePersonProfileId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalQualification whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EducationalQualification whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class EducationalQualification extends Model
{
    use HasFactory;

    protected $fillable = [
        'resource_person_profile_id',
        'institution_name',
        'degree',
        'field_of_study',
        'start_date',
        'end_date',
        'currently_studying',
        'description',
        'order_index',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'currently_studying' => 'boolean',
        'order_index' => 'integer',
    ];

    public function resourcePersonProfile(): BelongsTo
    {
        return $this->belongsTo(ResourcePersonProfile::class);
    }
}
