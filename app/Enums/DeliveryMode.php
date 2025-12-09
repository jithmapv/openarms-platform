<?php

namespace App\Enums;

enum DeliveryMode: string
{
    case ONLINE = 'online';
    case IN_PERSON = 'in_person';
    case BOTH = 'both';

    public function label(): string
    {
        return match($this) {
            self::ONLINE => 'Online',
            self::IN_PERSON => 'In Person',
            self::BOTH => 'Both',
        };
    }
}
