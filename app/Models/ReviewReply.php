<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $review_id
 * @property int $user_id
 * @property string $reply
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Review $review
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReviewReply newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReviewReply newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReviewReply query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReviewReply whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReviewReply whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReviewReply whereReply($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReviewReply whereReviewId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReviewReply whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ReviewReply whereUserId($value)
 * @mixin \Eloquent
 */
class ReviewReply extends Model
{
    protected $fillable = [
        'review_id',
        'user_id',
        'reply',
    ];

    public function review(): BelongsTo
    {
        return $this->belongsTo(Review::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
