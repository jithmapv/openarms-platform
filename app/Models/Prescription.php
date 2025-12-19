<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int $booking_id
 * @property int $patient_id
 * @property int $resource_person_id
 * @property string $prescription_code
 * @property string $verification_code
 * @property array $data
 * @property string|null $pdf_path
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $issued_at
 * @property \Illuminate\Support\Carbon|null $expires_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \App\Models\Booking $booking
 * @property-read \App\Models\User $doctor
 * @property-read string $verification_url
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PrescriptionItem> $items
 * @property-read int|null $items_count
 * @property-read \App\Models\User $patient
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Prescription newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Prescription newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Prescription query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Prescription whereBookingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Prescription whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Prescription whereData($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Prescription whereExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Prescription whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Prescription whereIssuedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Prescription wherePatientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Prescription wherePdfPath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Prescription wherePrescriptionCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Prescription whereResourcePersonId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Prescription whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Prescription whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Prescription whereVerificationCode($value)
 * @mixin \Eloquent
 */
class Prescription extends Model
{
    protected $fillable = [
        'booking_id',
        'patient_id',
        'resource_person_id',
        'prescription_code',
        'verification_code',
        'data',
        'pdf_path',
        'status',
        'issued_at',
        'expires_at',
    ];

    protected $casts = [
        'data' => 'array',
        'issued_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($prescription) {
            if (empty($prescription->prescription_code)) {
                $prescription->prescription_code = static::generatePrescriptionCode();
            }
            if (empty($prescription->verification_code)) {
                $prescription->verification_code = static::generateVerificationCode();
            }
            if (empty($prescription->issued_at)) {
                $prescription->issued_at = now();
            }
        });
    }

    /**
     * Generate unique prescription code (e.g., MC-2025-000123)
     */
    public static function generatePrescriptionCode(): string
    {
        do {
            $year = now()->year;
            $lastPrescription = static::whereYear('created_at', $year)
                ->orderBy('id', 'desc')
                ->first();

            $number = $lastPrescription ? ($lastPrescription->id + 1) : 1;
            $code = 'MC-' . $year . '-' . str_pad($number, 6, '0', STR_PAD_LEFT);
        } while (static::where('prescription_code', $code)->exists());

        return $code;
    }

    /**
     * Generate unique verification code
     */
    public static function generateVerificationCode(): string
    {
        do {
            $code = strtoupper(Str::random(10));
        } while (static::where('verification_code', $code)->exists());

        return $code;
    }

    /**
     * Get the booking that owns the prescription
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the patient that owns the prescription
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    /**
     * Get the resource person (doctor) that created the prescription
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resource_person_id');
    }

    /**
     * Get the prescription items
     */
    public function items(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    /**
     * Check if prescription is valid
     */
    public function isValid(): bool
    {
        if ($this->status !== 'issued') {
            return false;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        return true;
    }

    /**
     * Check if prescription is expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Revoke the prescription
     */
    public function revoke(): void
    {
        $this->update(['status' => 'revoked']);
    }

    /**
     * Mark as expired
     */
    public function markAsExpired(): void
    {
        $this->update(['status' => 'expired']);
    }

    /**
     * Get the verification URL
     */
    public function getVerificationUrlAttribute(): string
    {
        return route('prescriptions.verify', ['code' => $this->verification_code]);
    }
}
