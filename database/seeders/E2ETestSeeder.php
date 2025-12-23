<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\User;
use App\Models\PatientProfile as Patient;
use App\Models\ResourcePersonProfile as ResourcePerson;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class E2ETestSeeder extends Seeder
{
    /**
     * Run the E2E test database seeds.
     * Creates deterministic test accounts for Playwright tests.
     */
    public function run(): void
    {
        // 1) Admin Account
        User::updateOrCreate(
            ['email' => 'admin@e2e.test'],
            [
                'name' => 'Test Admin',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => UserRole::ADMIN->value,
            ]
        );

        // 2) Patient Account
        $patientUser = User::updateOrCreate(
            ['email' => 'patient@e2e.test'],
            [
                'name' => 'Test Patient',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => UserRole::PATIENT->value,
            ]
        );

        Patient::updateOrCreate(
            ['user_id' => $patientUser->id],
            [
                'age_range' => '25-34',
                'main_concerns' => json_encode(['Anxiety', 'Stress Management']),
                'languages' => json_encode(['English', 'Sinhala']),
                'timezone' => 'Asia/Colombo',
                'profile_completed' => true,
            ]
        );

        // 3) Verified Doctor (ready for booking)
        $verifiedDoctorUser = User::updateOrCreate(
            ['email' => 'doctor_verified@e2e.test'],
            [
                'name' => 'Dr Verified Doctor',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => UserRole::RESOURCE_PERSON->value,
            ]
        );

        ResourcePerson::updateOrCreate(
            ['user_id' => $verifiedDoctorUser->id],
            [
                'bio' => 'Experienced clinical psychologist specializing in CBT and anxiety disorders.',
                'date_of_birth' => '1985-03-20',
                'profile_photo_path' => 'profiles/verified-doctor.jpg',
                'country' => 'Sri Lanka',
                'city' => 'Colombo',
                'timezone' => 'Asia/Colombo',
                'profile_complete' => true,

                'languages' => json_encode(['English', 'Sinhala']),
                'modalities' => json_encode(['Anxiety Disorders', 'CBT', 'Depression']),
                'years_experience' => 15,

                'hourly_rate' => 2500.00,
                'currency' => 'LKR',
                'delivery_mode' => 'both',

                'verification_status' => VerificationStatus::VERIFIED->value,
                'verification_score' => 100,
                'verified_at' => now(),
            ]
        );

        // 4) Doctor pending admin review
        $pendingDoctorUser = User::updateOrCreate(
            ['email' => 'doctor_unverified@e2e.test'],
            [
                'name' => 'Dr Unverified Doctor',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => UserRole::RESOURCE_PERSON->value,
            ]
        );

        ResourcePerson::updateOrCreate(
            ['user_id' => $pendingDoctorUser->id],
            [
                'bio' => 'Psychiatrist with experience in treating depression and anxiety.',
                'date_of_birth' => '1990-08-10',
                'profile_photo_path' => null,
                'country' => 'Sri Lanka',
                'city' => 'Kandy',
                'timezone' => 'Asia/Colombo',
                'profile_complete' => true,

                'languages' => json_encode(['English', 'Tamil']),
                'modalities' => json_encode(['Depression', 'Anxiety']),
                'years_experience' => 8,

                'hourly_rate' => 2000.00,
                'currency' => 'LKR',
                'delivery_mode' => 'online',

                'verification_status' => VerificationStatus::PENDING_ADMIN_REVIEW->value,
                'verification_score' => 60,
            ]
        );

        // 5) New Doctor (just registered, profile incomplete)
        $newDoctorUser = User::updateOrCreate(
            ['email' => 'doctor_new@e2e.test'],
            [
                'name' => 'Dr New Doctor',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role' => UserRole::RESOURCE_PERSON->value,
            ]
        );

        ResourcePerson::updateOrCreate(
            ['user_id' => $newDoctorUser->id],
            [
                'bio' => null,
                'date_of_birth' => null,
                'profile_photo_path' => null,
                'country' => null,
                'city' => null,
                'timezone' => 'Asia/Colombo',
                'profile_complete' => false,

                'languages' => null,
                'modalities' => null,
                'years_experience' => null,

                'hourly_rate' => 2000.00,
                'currency' => 'LKR',
                'delivery_mode' => 'online',

                'verification_status' => VerificationStatus::PENDING_PROFILE->value,
                'verification_score' => 0,
            ]
        );

        $this->command?->info('E2E test accounts created/updated successfully!');
    }
}