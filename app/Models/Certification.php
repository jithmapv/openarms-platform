<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read \App\Models\ResourcePersonProfile|null $resourcePersonProfile
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Certification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Certification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Certification query()
 * @property int $id
 * @property int $resource_person_profile_id
 * @property string $name
 * @property string $issuing_organization
 * @property \Illuminate\Support\Carbon|null $issue_date
 * @property \Illuminate\Support\Carbon|null $expiration_date
 * @property string|null $credential_id
 * @property string|null $credential_url
 * @property int $order_index
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Certification whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Certification whereCredentialId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Certification whereCredentialUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Certification whereExpirationDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Certification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Certification whereIssueDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Certification whereIssuingOrganization($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Certification whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Certification whereOrderIndex($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Certification whereResourcePersonProfileId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Certification whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Certification extends Model
{
    use HasFactory;

    protected $fillable = [
        'resource_person_profile_id',
        'name',
        'issuing_organization',
        'issue_date',
        'expiration_date',
        'credential_id',
        'credential_url',
        'order_index',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiration_date' => 'date',
        'order_index' => 'integer',
    ];

    public function resourcePersonProfile(): BelongsTo
    {
        return $this->belongsTo(ResourcePersonProfile::class);
    }
}
