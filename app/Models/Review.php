<?php

namespace App\Models;

use App\Enums\ReviewStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $booking_id
 * @property int $patient_id
 * @property int $resource_person_id
 * @property int $rating
 * @property string|null $comment
 * @property ReviewStatus $status
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \App\Models\Booking $booking
 * @property-read \App\Models\User $patient
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ReviewReply> $replies
 * @property-read int|null $replies_count
 * @property-read \App\Models\User $resourcePerson
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review forResourcePerson(int $resourcePersonId)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review published()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review recent()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereBookingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereComment($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review wherePatientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereRating($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereResourcePersonId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Review whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Review extends Model
{
    protected $fillable = [
        'booking_id',
        'patient_id',
        'resource_person_id',
        'rating',
        'comment',
        'status',
    ];

    protected $casts = [
        'rating' => 'integer',
        'status' => ReviewStatus::class,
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

    public function replies(): HasMany
    {
        return $this->hasMany(ReviewReply::class)->latest();
    }

    // Publish the review
    public function publish(): void
    {
        $this->update(['status' => ReviewStatus::PUBLISHED]);
    }

    // Hide the review
    public function hide(): void
    {
        $this->update(['status' => ReviewStatus::HIDDEN]);
    }

    // Mark as pending
    public function markPending(): void
    {
        $this->update(['status' => ReviewStatus::PENDING]);
    }

    // Scope: only published reviews
    public function scopePublished($query)
    {
        return $query->where('status', ReviewStatus::PUBLISHED);
    }

    // Scope: for specific resource person
    public function scopeForResourcePerson($query, int $resourcePersonId)
    {
        return $query->where('resource_person_id', $resourcePersonId);
    }

    // Scope: recent reviews
    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    // Check if review is editable (within 7 days)
    public function isEditable(): bool
    {
        return $this->created_at->diffInDays(now()) <= 7;
    }
}
