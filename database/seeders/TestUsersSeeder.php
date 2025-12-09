<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PatientProfile;
use App\Models\ResourcePersonProfile;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Enums\DeliveryMode;
use Illuminate\Database\Seeder;

class TestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => UserRole::ADMIN,
            'email_verified_at' => now(),
        ]);

        // Resource Person - Verified
        $therapist1 = User::create([
            'name' => 'Dr. Jane Smith',
            'email' => 'therapist@example.com',
            'password' => bcrypt('password'),
            'role' => UserRole::RESOURCE_PERSON,
            'email_verified_at' => now(),
        ]);

        ResourcePersonProfile::create([
            'user_id' => $therapist1->id,
            'bio' => 'Licensed therapist with 10 years of experience specializing in cognitive behavioral therapy and mindfulness-based interventions.',
            'modalities' => ['CBT', 'DBT', 'EMDR', 'Mindfulness'],
            'languages' => ['english', 'spanish'],
            'years_experience' => 10,
            'hourly_rate' => 150.00,
            'currency' => 'USD',
            'delivery_mode' => DeliveryMode::BOTH,
            'verification_status' => VerificationStatus::VERIFIED,
            'verified_at' => now(),
            'average_rating' => 4.8,
            'total_reviews' => 127,
        ]);

        // Resource Person - Pending Verification
        $therapist2 = User::create([
            'name' => 'Dr. Michael Brown',
            'email' => 'michael@example.com',
            'password' => bcrypt('password'),
            'role' => UserRole::RESOURCE_PERSON,
            'email_verified_at' => now(),
        ]);

        ResourcePersonProfile::create([
            'user_id' => $therapist2->id,
            'bio' => 'Clinical psychologist specializing in trauma and PTSD treatment.',
            'modalities' => ['Trauma-Focused CBT', 'EMDR', 'Somatic Experiencing'],
            'languages' => ['english'],
            'years_experience' => 7,
            'hourly_rate' => 175.00,
            'currency' => 'USD',
            'delivery_mode' => DeliveryMode::ONLINE,
            'verification_status' => VerificationStatus::PENDING,
        ]);

        // Patient 1 - Complete Profile
        $patient1 = User::create([
            'name' => 'John Doe',
            'email' => 'patient@example.com',
            'password' => bcrypt('password'),
            'role' => UserRole::PATIENT,
            'email_verified_at' => now(),
        ]);

        PatientProfile::create([
            'user_id' => $patient1->id,
            'age_range' => '26-35',
            'main_concerns' => ['anxiety', 'stress', 'work_life_balance'],
            'languages' => ['english'],
            'timezone' => 'America/New_York',
            'emergency_contact_name' => 'Jane Doe',
            'emergency_contact_phone' => '+1 (555) 123-4567',
            'profile_completed' => true,
        ]);

        // Patient 2 - Incomplete Profile
        $patient2 = User::create([
            'name' => 'Sarah Johnson',
            'email' => 'sarah@example.com',
            'password' => bcrypt('password'),
            'role' => UserRole::PATIENT,
            'email_verified_at' => now(),
        ]);

        PatientProfile::create([
            'user_id' => $patient2->id,
            'profile_completed' => false,
        ]);

        $this->command->info('✅ Test users created successfully!');
        $this->command->newLine();
        $this->command->info('Login credentials:');
        $this->command->info('Admin: admin@example.com / password');
        $this->command->info('Therapist (Verified): therapist@example.com / password');
        $this->command->info('Therapist (Pending): michael@example.com / password');
        $this->command->info('Patient (Complete): patient@example.com / password');
        $this->command->info('Patient (Incomplete): sarah@example.com / password');
    }
}

