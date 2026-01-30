<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ResourcePersonProfileSeeder::class,
            PatientProfileSeeder::class,
            QualificationSeeder::class,
            ServiceProgramSeeder::class,
            AvailabilitySlotSeeder::class,
            BookingSeeder::class,
            PaymentSeeder::class, // Create payments for bookings
            E2ETestSeeder::class,
            LanguageSeeder::class,
            PlatformFeedbackSeeder::class,
            PrescriptionSeeder::class,
            PrescriptionSystemSeeder::class,
            SpecializationSeeder::class,
        ]);
    }
}
