<?php

namespace App\Models;

use App\Enums\DeliveryMode;
use App\Enums\VerificationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ResourcePersonProfile extends Model
{
    protected $fillable = [
        'user_id',
        'bio',
        'modalities',
        'languages',
        'years_experience',
        'verification_status',
        'verification_notes',
        'verified_at',
        'verified_by',
        'hourly_rate',
        'currency',
        'delivery_mode',
        'average_rating',
        'total_reviews',
        'google_access_token',
        'google_refresh_token',
        'google_token_expires_at',
        'can_prescribe',
        'license_number',
        'clinic_name',
        'signature_path',
    ];

    protected $casts = [
        'modalities' => 'array',
        'languages' => 'array',
        'years_experience' => 'integer',
        'verification_status' => VerificationStatus::class,
        'verified_at' => 'datetime',
        'hourly_rate' => 'decimal:2',
        'delivery_mode' => DeliveryMode::class,
        'average_rating' => 'decimal:2',
        'total_reviews' => 'integer',
        'google_token_expires_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function qualifications(): HasMany
    {
        return $this->hasMany(Qualification::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(ServiceProgram::class, 'resource_person_id', 'user_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'resource_person_id', 'user_id');
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'resource_person_id', 'user_id');
    }

    public function isVerified(): bool
    {
        return $this->verification_status === VerificationStatus::VERIFIED;
    }

    public function verify(User $admin, ?string $notes = null): void
    {
        $this->update([
            'verification_status' => VerificationStatus::VERIFIED,
            'verified_at' => now(),
            'verified_by' => $admin->id,
            'verification_notes' => $notes,
        ]);
    }

    public function reject(User $admin, string $reason): void
    {
        $this->update([
            'verification_status' => VerificationStatus::REJECTED,
            'verified_by' => $admin->id,
            'verification_notes' => $reason,
        ]);
    }

    public function updateRating(float $newRating, int $totalReviews): void
    {
        $this->update([
            'average_rating' => $newRating,
            'total_reviews' => $totalReviews,
        ]);
    }

    public function scopeVerified($query)
    {
        return $query->where('verification_status', VerificationStatus::VERIFIED);
    }
}
