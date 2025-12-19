<?php

namespace App\Models;

use App\Enums\DocumentStatus;
use App\Enums\DocumentType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

/**
 * @property DocumentType $type
 * @property DocumentStatus $status
 * @property-read \App\Models\ResourcePersonProfile|null $resourcePersonProfile
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationDocument expired()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationDocument expiringSoon()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationDocument newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationDocument newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationDocument query()
 * @property int $id
 * @property int $resource_person_profile_id
 * @property string $file_path
 * @property \Illuminate\Support\Carbon|null $start_date
 * @property \Illuminate\Support\Carbon|null $end_date
 * @property string|null $admin_notes
 * @property \Illuminate\Support\Carbon|null $reminder_sent_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationDocument whereAdminNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationDocument whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationDocument whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationDocument whereFilePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationDocument whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationDocument whereReminderSentAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationDocument whereResourcePersonProfileId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationDocument whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationDocument whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationDocument whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationDocument whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class VerificationDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'resource_person_profile_id',
        'type',
        'file_path',
        'start_date',
        'end_date',
        'status',
        'admin_notes',
        'reminder_sent_at',
    ];

    protected $casts = [
        'type' => DocumentType::class,
        'status' => DocumentStatus::class,
        'start_date' => 'date',
        'end_date' => 'date',
        'reminder_sent_at' => 'datetime',
    ];

    public function resourcePersonProfile(): BelongsTo
    {
        return $this->belongsTo(ResourcePersonProfile::class);
    }

    /**
     * Check if the document is expiring soon (within 30 days)
     */
    public function isExpiringSoon(): bool
    {
        if (!$this->end_date || !$this->type->hasExpiry()) {
            return false;
        }

        return $this->end_date->isBetween(
            Carbon::now(),
            Carbon::now()->addDays(30)
        ) && $this->status === DocumentStatus::APPROVED;
    }

    /**
     * Check if the document is expired
     */
    public function isExpired(): bool
    {
        if (!$this->end_date || !$this->type->hasExpiry()) {
            return false;
        }

        return $this->end_date->isPast();
    }

    /**
     * Scope to get documents expiring soon
     */
    public function scopeExpiringSoon($query)
    {
        return $query->whereIn('type', [DocumentType::MEDICAL_LICENSE->value, DocumentType::PRACTICE_LICENSE->value])
            ->where('status', DocumentStatus::APPROVED->value)
            ->whereBetween('end_date', [Carbon::now(), Carbon::now()->addDays(30)])
            ->whereNull('reminder_sent_at');
    }

    /**
     * Scope to get expired documents
     */
    public function scopeExpired($query)
    {
        return $query->whereIn('type', [DocumentType::MEDICAL_LICENSE->value, DocumentType::PRACTICE_LICENSE->value])
            ->where('end_date', '<', Carbon::now());
    }
}
