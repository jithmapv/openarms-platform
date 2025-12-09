<?php

namespace Database\Seeders;

use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@consultancy.test',
            'password' => Hash::make('password'),
            'role' => UserRole::ADMIN,
            'email_verified_at' => now(),
        ]);

        // Resource Persons (Professionals)
        $resourcePersons = [
            [
                'name' => 'Dr. Sarah Johnson',
                'email' => 'sarah.johnson@consultancy.test',
            ],
            [
                'name' => 'Dr. Michael Chen',
                'email' => 'michael.chen@consultancy.test',
            ],
            [
                'name' => 'Dr. Emily Rodriguez',
                'email' => 'emily.rodriguez@consultancy.test',
            ],
            [
                'name' => 'Dr. James Williams',
                'email' => 'james.williams@consultancy.test',
            ],
            [
                'name' => 'Dr. Lisa Anderson',
                'email' => 'lisa.anderson@consultancy.test',
            ],
        ];

        foreach ($resourcePersons as $person) {
            User::create([
                'name' => $person['name'],
                'email' => $person['email'],
                'password' => Hash::make('password'),
                'role' => UserRole::RESOURCE_PERSON,
                'email_verified_at' => now(),
            ]);
        }

        // Patients
        $patients = [
            [
                'name' => 'John Doe',
                'email' => 'john.doe@example.com',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane.smith@example.com',
            ],
            [
                'name' => 'Robert Brown',
                'email' => 'robert.brown@example.com',
            ],
            [
                'name' => 'Maria Garcia',
                'email' => 'maria.garcia@example.com',
            ],
            [
                'name' => 'David Lee',
                'email' => 'david.lee@example.com',
            ],
            [
                'name' => 'Emma Wilson',
                'email' => 'emma.wilson@example.com',
            ],
            [
                'name' => 'Thomas Martinez',
                'email' => 'thomas.martinez@example.com',
            ],
            [
                'name' => 'Olivia Taylor',
                'email' => 'olivia.taylor@example.com',
            ],
        ];

        foreach ($patients as $patient) {
            User::create([
                'name' => $patient['name'],
                'email' => $patient['email'],
                'password' => Hash::make('password'),
                'role' => UserRole::PATIENT,
                'email_verified_at' => now(),
            ]);
        }
    }
}
