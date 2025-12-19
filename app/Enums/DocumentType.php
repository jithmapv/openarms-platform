<?php

namespace App\Enums;

enum DocumentType: string
{
    case NIC = 'nic';
    case MEDICAL_LICENSE = 'medical_license';
    case PRACTICE_LICENSE = 'practice_license';
    case UTILITY_BILL = 'utility_bill';
    case BANK_STATEMENT = 'bank_statement';

    public function label(): string
    {
        return match($this) {
            self::NIC => 'National Identity Card',
            self::MEDICAL_LICENSE => 'Medical License',
            self::PRACTICE_LICENSE => 'Practice License',
            self::UTILITY_BILL => 'Utility Bill',
            self::BANK_STATEMENT => 'Bank Statement',
        };
    }

    public function hasExpiry(): bool
    {
        return match($this) {
            self::MEDICAL_LICENSE, self::PRACTICE_LICENSE => true,
            default => false,
        };
    }
}
