<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read \App\Models\ResourcePersonProfile|null $resourcePersonProfile
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfessionalQualification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfessionalQualification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfessionalQualification query()
 * @property int $id
 * @property int $resource_person_profile_id
 * @property string $title
 * @property string $organization
 * @property string|null $location
 * @property \Illuminate\Support\Carbon|null $start_date
 * @property \Illuminate\Support\Carbon|null $end_date
 * @property bool $currently_working
 * @property string|null $description
 * @property int $order_index
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfessionalQualification whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfessionalQualification whereCurrentlyWorking($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfessionalQualification whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfessionalQualification whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfessionalQualification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfessionalQualification whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfessionalQualification whereOrderIndex($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfessionalQualification whereOrganization($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfessionalQualification whereResourcePersonProfileId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfessionalQualification whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfessionalQualification whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfessionalQualification whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ProfessionalQualification extends Model
{
    use HasFactory;

    protected $fillable = [
        'resource_person_profile_id',
        'title',
        'organization',
        'location',
        'start_date',
        'end_date',
        'currently_working',
        'description',
        'order_index',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'currently_working' => 'boolean',
        'order_index' => 'integer',
    ];

    public function resourcePersonProfile(): BelongsTo
    {
        return $this->belongsTo(ResourcePersonProfile::class);
    }
}
