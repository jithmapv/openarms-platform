<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AvailabilitySlot;
use App\Enums\UserRole;
use Illuminate\Database\Seeder;

class AvailabilitySlotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $resourcePersons = User::where('role', UserRole::RESOURCE_PERSON)->get();

        // Common availability patterns
        $patterns = [
            // Full-time schedule (Monday-Friday, 9 AM - 5 PM)
            [
                ['day_of_week' => 1, 'start_time' => '09:00', 'end_time' => '12:00', 'timezone' => 'America/New_York'],
                ['day_of_week' => 1, 'start_time' => '13:00', 'end_time' => '17:00', 'timezone' => 'America/New_York'],
                ['day_of_week' => 2, 'start_time' => '09:00', 'end_time' => '12:00', 'timezone' => 'America/New_York'],
                ['day_of_week' => 2, 'start_time' => '13:00', 'end_time' => '17:00', 'timezone' => 'America/New_York'],
                ['day_of_week' => 3, 'start_time' => '09:00', 'end_time' => '12:00', 'timezone' => 'America/New_York'],
                ['day_of_week' => 3, 'start_time' => '13:00', 'end_time' => '17:00', 'timezone' => 'America/New_York'],
                ['day_of_week' => 4, 'start_time' => '09:00', 'end_time' => '12:00', 'timezone' => 'America/New_York'],
                ['day_of_week' => 4, 'start_time' => '13:00', 'end_time' => '17:00', 'timezone' => 'America/New_York'],
                ['day_of_week' => 5, 'start_time' => '09:00', 'end_time' => '12:00', 'timezone' => 'America/New_York'],
                ['day_of_week' => 5, 'start_time' => '13:00', 'end_time' => '17:00', 'timezone' => 'America/New_York'],
            ],
            // Flexible schedule (including evenings)
            [
                ['day_of_week' => 1, 'start_time' => '10:00', 'end_time' => '14:00', 'timezone' => 'America/Los_Angeles'],
                ['day_of_week' => 1, 'start_time' => '17:00', 'end_time' => '20:00', 'timezone' => 'America/Los_Angeles'],
                ['day_of_week' => 2, 'start_time' => '10:00', 'end_time' => '14:00', 'timezone' => 'America/Los_Angeles'],
                ['day_of_week' => 3, 'start_time' => '10:00', 'end_time' => '14:00', 'timezone' => 'America/Los_Angeles'],
                ['day_of_week' => 3, 'start_time' => '17:00', 'end_time' => '20:00', 'timezone' => 'America/Los_Angeles'],
                ['day_of_week' => 4, 'start_time' => '10:00', 'end_time' => '14:00', 'timezone' => 'America/Los_Angeles'],
                ['day_of_week' => 5, 'start_time' => '10:00', 'end_time' => '14:00', 'timezone' => 'America/Los_Angeles'],
                ['day_of_week' => 6, 'start_time' => '09:00', 'end_time' => '12:00', 'timezone' => 'America/Los_Angeles'],
            ],
            // Part-time with weekend availability
            [
                ['day_of_week' => 1, 'start_time' => '14:00', 'end_time' => '18:00', 'timezone' => 'Europe/London'],
                ['day_of_week' => 3, 'start_time' => '14:00', 'end_time' => '18:00', 'timezone' => 'Europe/London'],
                ['day_of_week' => 5, 'start_time' => '14:00', 'end_time' => '18:00', 'timezone' => 'Europe/London'],
                ['day_of_week' => 6, 'start_time' => '10:00', 'end_time' => '16:00', 'timezone' => 'Europe/London'],
                ['day_of_week' => 0, 'start_time' => '10:00', 'end_time' => '14:00', 'timezone' => 'Europe/London'],
            ],
            // Traditional business hours
            [
                ['day_of_week' => 1, 'start_time' => '08:00', 'end_time' => '16:00', 'timezone' => 'America/Chicago'],
                ['day_of_week' => 2, 'start_time' => '08:00', 'end_time' => '16:00', 'timezone' => 'America/Chicago'],
                ['day_of_week' => 3, 'start_time' => '08:00', 'end_time' => '16:00', 'timezone' => 'America/Chicago'],
                ['day_of_week' => 4, 'start_time' => '08:00', 'end_time' => '16:00', 'timezone' => 'America/Chicago'],
                ['day_of_week' => 5, 'start_time' => '08:00', 'end_time' => '12:00', 'timezone' => 'America/Chicago'],
            ],
            // Evening-focused schedule
            [
                ['day_of_week' => 1, 'start_time' => '15:00', 'end_time' => '21:00', 'timezone' => 'America/Denver'],
                ['day_of_week' => 2, 'start_time' => '15:00', 'end_time' => '21:00', 'timezone' => 'America/Denver'],
                ['day_of_week' => 3, 'start_time' => '15:00', 'end_time' => '21:00', 'timezone' => 'America/Denver'],
                ['day_of_week' => 4, 'start_time' => '15:00', 'end_time' => '21:00', 'timezone' => 'America/Denver'],
                ['day_of_week' => 5, 'start_time' => '15:00', 'end_time' => '21:00', 'timezone' => 'America/Denver'],
            ],
        ];

        foreach ($resourcePersons as $index => $user) {
            $patternIndex = $index % count($patterns);
            foreach ($patterns[$patternIndex] as $slot) {
                AvailabilitySlot::create(array_merge(
                    ['resource_person_id' => $user->id],
                    $slot
                ));
            }
        }
    }
}
