<?php

namespace App\Enums;

enum ReviewStatus: string
{
    case PENDING = 'pending';
    case PUBLISHED = 'published';
    case HIDDEN = 'hidden';

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Pending Review',
            self::PUBLISHED => 'Published',
            self::HIDDEN => 'Hidden',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::PENDING => 'yellow',
            self::PUBLISHED => 'green',
            self::HIDDEN => 'red',
        };
    }
}
