<?php

namespace App\Enums;

enum FeedbackCategory: string
{
    case BUG = 'bug';
    case FEATURE = 'feature';
    case COMPLIMENT = 'compliment';
    case OTHER = 'other';

    public function label(): string
    {
        return match($this) {
            self::BUG => 'Bug Report',
            self::FEATURE => 'Feature Request',
            self::COMPLIMENT => 'Compliment',
            self::OTHER => 'Other',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::BUG => '🐛',
            self::FEATURE => '💡',
            self::COMPLIMENT => '❤️',
            self::OTHER => '💬',
        };
    }
}
