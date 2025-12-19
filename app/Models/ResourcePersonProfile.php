<?php

namespace App\Models;

use App\Enums\DeliveryMode;
use App\Enums\VerificationStatus;
use App\Enums\DocumentType;
use App\Enums\DocumentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property int $user_id
 * @property string|null $bio
 * @property array<array-key, mixed>|null $modalities
 * @property array<array-key, mixed>|null $languages
 * @property int|null $years_experience
 * @property VerificationStatus $verification_status
 * @property string|null $verification_notes
 * @property \Illuminate\Support\Carbon|null $verified_at
 * @property int|null $verified_by
 * @property numeric|null $hourly_rate
 * @property string $currency
 * @property DeliveryMode $delivery_mode
 * @property numeric $average_rating
 * @property int $total_reviews
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property bool $can_prescribe
 * @property string|null $license_number
 * @property string|null $clinic_name
 * @property string|null $signature_path
 * @property string|null $google_access_token
 * @property string|null $google_refresh_token
 * @property \Illuminate\Support\Carbon|null $google_token_expires_at
 * @property-read \App\Models\BankAccount|null $bankAccount
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Certification> $certifications
 * @property-read int|null $certifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\EducationalQualification> $educationalQualifications
 * @property-read int|null $educational_qualifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Language> $languagesList
 * @property-read int|null $languages_list_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Prescription> $prescriptions
 * @property-read int|null $prescriptions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProfessionalQualification> $professionalQualifications
 * @property-read int|null $professional_qualifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Qualification> $qualifications
 * @property-read int|null $qualifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Review> $reviews
 * @property-read int|null $reviews_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ServiceProgram> $services
 * @property-read int|null $services_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Specialization> $specializations
 * @property-read int|null $specializations_count
 * @property-read \App\Models\User $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\VerificationDocument> $verificationDocuments
 * @property-read int|null $verification_documents_count
 * @property-read \App\Models\User|null $verifier
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile pendingVerification()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile verified()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereAverageRating($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereBio($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereCanPrescribe($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereClinicName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereDeliveryMode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereGoogleAccessToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereGoogleRefreshToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereGoogleTokenExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereHourlyRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereLanguages($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereLicenseNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereModalities($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereSignaturePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereTotalReviews($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereVerificationNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereVerificationStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereVerifiedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereYearsExperience($value)
 * @property \Illuminate\Support\Carbon|null $date_of_birth
 * @property string|null $profile_photo_path
 * @property string|null $country
 * @property string|null $city
 * @property string $timezone
 * @property string|null $street_address
 * @property string|null $postal_code
 * @property bool $profile_complete
 * @property int $verification_score
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereDateOfBirth($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile wherePostalCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereProfileComplete($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereProfilePhotoPath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereStreetAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereTimezone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ResourcePersonProfile whereVerificationScore($value)
 * @mixin \Eloquent
 */
class ResourcePersonProfile extends Model
{
    protected $fillable = [
        'user_id',
        'bio',
        'date_of_birth',
        'profile_photo_path',
        'country',
        'city',
        'timezone',
        'street_address',
        'postal_code',
        'profile_complete',
        'verification_status',
        'verification_score',
        'modalities',
        'languages',
        'years_experience',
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
        'date_of_birth' => 'date',
        'years_experience' => 'integer',
        'verification_status' => VerificationStatus::class,
        'profile_complete' => 'boolean',
        'verification_score' => 'integer',
        'verified_at' => 'datetime',
        'hourly_rate' => 'decimal:2',
        'delivery_mode' => DeliveryMode::class,
        'average_rating' => 'decimal:2',
        'total_reviews' => 'integer',
        'google_token_expires_at' => 'datetime',
        'can_prescribe' => 'boolean',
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

    // New relationships for verification system
    public function verificationDocuments(): HasMany
    {
        return $this->hasMany(VerificationDocument::class);
    }

    public function educationalQualifications(): HasMany
    {
        return $this->hasMany(EducationalQualification::class)->orderBy('order_index');
    }

    public function professionalQualifications(): HasMany
    {
        return $this->hasMany(ProfessionalQualification::class)->orderBy('order_index');
    }

    public function certifications(): HasMany
    {
        return $this->hasMany(Certification::class)->orderBy('order_index');
    }

    public function bankAccount(): HasOne
    {
        return $this->hasOne(BankAccount::class);
    }

    public function specializations(): BelongsToMany
    {
        return $this->belongsToMany(Specialization::class, 'resource_person_specialization');
    }

    public function languagesList(): BelongsToMany
    {
        return $this->belongsToMany(Language::class, 'resource_person_language');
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

    /**
     * Submit profile for admin review
     */
    public function submitForReview(): void
    {
        if ($this->calculateVerificationScore() >= 100) {
            $this->update([
                'profile_complete' => true,
                'verification_status' => VerificationStatus::PENDING_ADMIN_REVIEW,
            ]);
        }
    }

    /**
     * Calculate verification progress percentage (0-100)
     */
    public function calculateVerificationScore(): int
    {
        $score = 0;
        $weights = [
            'basic_info' => 15,          // bio, DOB, photo, address
            'languages' => 10,            // at least 1 language
            'specializations' => 10,      // at least 1 specialization
            'education' => 15,            // at least 1 educational qualification
            'professional' => 10,         // at least 1 professional qualification
            'services' => 10,             // at least 1 service with valid rate
            'documents' => 30,            // all required documents uploaded and approved
        ];

        // Basic info (15 points)
        $basicFields = ['bio', 'date_of_birth', 'profile_photo_path', 'street_address', 'city', 'postal_code'];
        $filledBasicFields = collect($basicFields)->filter(fn($field) => !empty($this->$field))->count();
        $score += ($filledBasicFields / count($basicFields)) * $weights['basic_info'];

        // Languages (10 points)
        if ($this->languagesList()->count() > 0) {
            $score += $weights['languages'];
        }

        // Specializations (10 points)
        if ($this->specializations()->count() > 0) {
            $score += $weights['specializations'];
        }

        // Education (15 points)
        if ($this->educationalQualifications()->count() > 0) {
            $score += $weights['education'];
        }

        // Professional qualifications (10 points)
        if ($this->professionalQualifications()->count() > 0) {
            $score += $weights['professional'];
        }

        // Services (10 points)
        if ($this->services()->count() > 0) {
            $score += $weights['services'];
        }

        // Documents (30 points)
        $requiredDocs = [
            DocumentType::NIC,
            DocumentType::MEDICAL_LICENSE,
            DocumentType::UTILITY_BILL,
            DocumentType::BANK_STATEMENT,
        ];

        $approvedDocs = $this->verificationDocuments()
            ->where('status', DocumentStatus::APPROVED)
            ->get()
            ->pluck('type')
            ->toArray();

        $approvedCount = collect($requiredDocs)->filter(
            fn($docType) => in_array($docType, $approvedDocs)
        )->count();

        $score += ($approvedCount / count($requiredDocs)) * $weights['documents'];

        return (int) round($score);
    }

    /**
     * Update and return the verification score
     */
    public function updateVerificationScore(): int
    {
        $score = $this->calculateVerificationScore();
        $this->update(['verification_score' => $score]);
        return $score;
    }

    /**
     * Check if profile is ready for verification
     */
    public function isReadyForVerification(): bool
    {
        return $this->calculateVerificationScore() >= 100;
    }

    /**
     * Get verification checklist with completion status
     */
    public function getVerificationChecklist(): array
    {
        return [
            'basic_info' => [
                'completed' => !empty($this->bio) && !empty($this->date_of_birth) &&
                              !empty($this->profile_photo_path) && !empty($this->street_address),
                'label' => 'Basic Information',
            ],
            'languages' => [
                'completed' => $this->languagesList()->count() > 0,
                'label' => 'Languages',
            ],
            'specializations' => [
                'completed' => $this->specializations()->count() > 0,
                'label' => 'Specializations',
            ],
            'education' => [
                'completed' => $this->educationalQualifications()->count() > 0,
                'label' => 'Educational Qualifications',
            ],
            'professional' => [
                'completed' => $this->professionalQualifications()->count() > 0,
                'label' => 'Professional Experience',
            ],
            'services' => [
                'completed' => $this->services()->count() > 0,
                'label' => 'Services & Hourly Rate',
            ],
            'documents' => [
                'completed' => $this->hasAllRequiredDocuments(),
                'label' => 'Verification Documents',
            ],
        ];
    }

    /**
     * Check if all required documents are uploaded and approved
     */
    public function hasAllRequiredDocuments(): bool
    {
        $requiredDocs = [
            DocumentType::NIC,
            DocumentType::MEDICAL_LICENSE,
            DocumentType::UTILITY_BILL,
            DocumentType::BANK_STATEMENT,
        ];

        $approvedDocs = $this->verificationDocuments()
            ->where('status', DocumentStatus::APPROVED)
            ->get()
            ->pluck('type')
            ->toArray();

        return collect($requiredDocs)->every(
            fn($docType) => in_array($docType, $approvedDocs)
        );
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
        return $query->where('verification_status', VerificationStatus::VERIFIED)
            ->where('profile_complete', true);
    }

    public function scopePendingVerification($query)
    {
        return $query->where('verification_status', VerificationStatus::PENDING_ADMIN_REVIEW);
    }
}
