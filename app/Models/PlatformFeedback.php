<?php

namespace App\Models;

use App\Enums\FeedbackCategory;
use App\Enums\FeedbackStatus;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property UserRole $role
 * @property FeedbackCategory $category
 * @property int|null $rating
 * @property string $message
 * @property FeedbackStatus $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformFeedback byCategory(\App\Enums\FeedbackCategory $category)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformFeedback byStatus(\App\Enums\FeedbackStatus $status)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformFeedback newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformFeedback newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformFeedback query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformFeedback recent()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformFeedback whereCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformFeedback whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformFeedback whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformFeedback whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformFeedback whereRating($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformFeedback whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformFeedback whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformFeedback whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PlatformFeedback whereUserId($value)
 * @mixin \Eloquent
 */
class PlatformFeedback extends Model
{
    protected $table = 'platform_feedback';

    protected $fillable = [
        'user_id',
        'role',
        'category',
        'rating',
        'message',
        'status',
    ];

    protected $casts = [
        'role' => UserRole::class,
        'category' => FeedbackCategory::class,
        'status' => FeedbackStatus::class,
        'rating' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Mark as in review
    public function markInReview(): void
    {
        $this->update(['status' => FeedbackStatus::IN_REVIEW]);
    }

    // Mark as resolved
    public function resolve(): void
    {
        $this->update(['status' => FeedbackStatus::RESOLVED]);
    }

    // Scope: by category
    public function scopeByCategory($query, FeedbackCategory $category)
    {
        return $query->where('category', $category);
    }

    // Scope: by status
    public function scopeByStatus($query, FeedbackStatus $status)
    {
        return $query->where('status', $status);
    }

    // Scope: recent feedback
    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }
}
