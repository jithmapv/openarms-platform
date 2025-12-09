<?php

namespace App\Enums;

enum UserRole: string
{
    case PATIENT = 'patient';
    case RESOURCE_PERSON = 'resource_person';
    case ADMIN = 'admin';

    public function label(): string
    {
        return match($this) {
            self::PATIENT => 'Patient',
            self::RESOURCE_PERSON => 'Resource Person',
            self::ADMIN => 'Admin',
        };
    }

    public function dashboardRoute(): string
    {
        return match($this) {
            self::PATIENT => 'patient.dashboard',
            self::RESOURCE_PERSON => 'resource-person.dashboard',
            self::ADMIN => 'admin.dashboard',
        };
    }
}
