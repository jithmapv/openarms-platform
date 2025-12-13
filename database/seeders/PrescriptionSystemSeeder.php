<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ResourcePersonProfile;
use App\Enums\UserRole;
use Illuminate\Database\Seeder;

class PrescriptionSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * This seeder helps set up the prescription system by:
     * 1. Enabling prescription rights for specific resource persons
     * 2. Adding required fields (license number, clinic name)
     */
    public function run(): void
    {
        $this->command->info('Setting up prescription system...');

        // Find all resource persons who should have prescription rights
        $resourcePersons = User::where('role', UserRole::RESOURCE_PERSON)
            ->with('resourcePersonProfile')
            ->get();

        $this->command->info("Found {$resourcePersons->count()} resource persons.");

        foreach ($resourcePersons as $user) {
            if (!$user->resourcePersonProfile) {
                $this->command->warn("User {$user->name} has no resource person profile. Skipping.");
                continue;
            }

            // Ask if this user should have prescription rights
            $shouldPrescribe = $this->command->confirm(
                "Enable prescription rights for {$user->name} ({$user->email})?",
                false
            );

            if ($shouldPrescribe) {
                $licenseNumber = $this->command->ask("Enter license number for {$user->name}");
                $clinicName = $this->command->ask("Enter clinic/organization name for {$user->name}");

                $user->resourcePersonProfile->update([
                    'can_prescribe' => true,
                    'license_number' => $licenseNumber,
                    'clinic_name' => $clinicName,
                ]);

                $this->command->info("✓ Prescription rights enabled for {$user->name}");
            }
        }

        $this->command->info('Prescription system setup complete!');

        // Summary
        $enabledCount = ResourcePersonProfile::where('can_prescribe', true)->count();
        $this->command->info("\nSummary:");
        $this->command->info("- {$enabledCount} resource person(s) can now create prescriptions");
        $this->command->info("- They can access prescription features at /resource-person/prescriptions");
    }
}
