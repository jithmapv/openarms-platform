<?php

namespace App\Enums;

enum FeedbackStatus: string
{
    case NEW = 'new';
    case IN_REVIEW = 'in_review';
    case RESOLVED = 'resolved';

    public function label(): string
    {
        return match($this) {
            self::NEW => 'New',
            self::IN_REVIEW => 'In Review',
            self::RESOLVED => 'Resolved',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::NEW => 'blue',
            self::IN_REVIEW => 'yellow',
            self::RESOLVED => 'green',
        };
    }
}
