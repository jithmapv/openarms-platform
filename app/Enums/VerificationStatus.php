<?php

namespace App\Enums;

enum VerificationStatus: string
{
    case PENDING = 'pending'; // Legacy/default status
    case PENDING_PROFILE = 'pending_profile';
    case PENDING_ADMIN_REVIEW = 'pending_admin_review';
    case VERIFIED = 'verified';
    case REJECTED = 'rejected';

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Pending Verification',
            self::PENDING_PROFILE => 'Pending Profile Completion',
            self::PENDING_ADMIN_REVIEW => 'Pending Admin Review',
            self::VERIFIED => 'Verified',
            self::REJECTED => 'Rejected',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::PENDING => 'yellow',
            self::PENDING_PROFILE => 'yellow',
            self::PENDING_ADMIN_REVIEW => 'blue',
            self::VERIFIED => 'green',
            self::REJECTED => 'red',
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::PENDING => 'badge-warning',
            self::PENDING_PROFILE => 'badge-warning',
            self::PENDING_ADMIN_REVIEW => 'badge-info',
            self::VERIFIED => 'badge-success',
            self::REJECTED => 'badge-danger',
        };
    }
}
