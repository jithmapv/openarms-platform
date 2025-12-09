<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'booking_id',
        'stripe_payment_intent_id',
        'amount',
        'currency',
        'platform_commission',
        'commission_percentage',
        'status',
        'paid_at',
        'refunded_at',
        'refund_amount',
        'refund_reason',
        'stripe_metadata',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'platform_commission' => 'decimal:2',
        'commission_percentage' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'refunded_at' => 'datetime',
        'stripe_metadata' => 'array',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function calculateCommission(float $amount, float $percentage = 20.00): void
    {
        $this->update([
            'platform_commission' => ($amount * $percentage) / 100,
            'commission_percentage' => $percentage,
        ]);
    }

    public function markAsSucceeded(): void
    {
        $this->update([
            'status' => 'succeeded',
            'paid_at' => now(),
        ]);
    }

    public function refund(float $amount, string $reason): void
    {
        $this->update([
            'status' => 'refunded',
            'refunded_at' => now(),
            'refund_amount' => $amount,
            'refund_reason' => $reason,
        ]);
    }

    public function scopeSucceeded($query)
    {
        return $query->where('status', 'succeeded');
    }
}
