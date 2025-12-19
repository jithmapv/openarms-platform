<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property string $provider_email
 * @property string $access_token
 * @property string $refresh_token
 * @property \Illuminate\Support\Carbon $token_expires_at
 * @property array<array-key, mixed>|null $scopes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoogleAccount newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoogleAccount newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoogleAccount query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoogleAccount whereAccessToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoogleAccount whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoogleAccount whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoogleAccount whereProviderEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoogleAccount whereRefreshToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoogleAccount whereScopes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoogleAccount whereTokenExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoogleAccount whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|GoogleAccount whereUserId($value)
 * @mixin \Eloquent
 */
class GoogleAccount extends Model
{
    protected $fillable = [
        'user_id',
        'provider_email',
        'access_token',
        'refresh_token',
        'token_expires_at',
        'scopes',
    ];

    protected $casts = [
        'token_expires_at' => 'datetime',
        'scopes' => 'array',
    ];

    protected $hidden = [
        'access_token',
        'refresh_token',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isTokenExpired(): bool
    {
        return $this->token_expires_at->isPast();
    }

    public function updateTokens(string $accessToken, string $refreshToken, int $expiresIn): void
    {
        $this->update([
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken,
            'token_expires_at' => now()->addSeconds($expiresIn),
        ]);
    }
}
