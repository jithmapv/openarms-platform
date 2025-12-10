<?php

namespace App\Models;

use App\Enums\FeedbackCategory;
use App\Enums\FeedbackStatus;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
