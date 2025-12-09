<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PatientProfile;
use App\Enums\UserRole;
use Illuminate\Database\Seeder;

class PatientProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $patients = User::where('role', UserRole::PATIENT)->get();

        $profiles = [
            [
                'age_range' => '25-34',
                'main_concerns' => ['Anxiety', 'Stress Management'],
                'languages' => ['english'],
                'timezone' => 'America/New_York',
                'preferred_language' => 'en',
                'main_concern' => 'Managing work-related stress and anxiety',
                'emergency_contact_name' => 'Mary Doe',
                'emergency_contact_phone' => '+1-555-0101',
                'profile_completed' => true,
            ],
            [
                'age_range' => '35-44',
                'main_concerns' => ['Depression', 'Relationship Issues'],
                'languages' => ['english', 'spanish'],
                'timezone' => 'America/Los_Angeles',
                'preferred_language' => 'en',
                'main_concern' => 'Dealing with relationship challenges and low mood',
                'emergency_contact_name' => 'John Smith Sr.',
                'emergency_contact_phone' => '+1-555-0102',
                'profile_completed' => true,
            ],
            [
                'age_range' => '18-24',
                'main_concerns' => ['Career Guidance', 'Self-Esteem'],
                'languages' => ['english'],
                'timezone' => 'America/Chicago',
                'preferred_language' => 'en',
                'main_concern' => 'Career direction and building confidence',
                'emergency_contact_name' => 'Susan Brown',
                'emergency_contact_phone' => '+1-555-0103',
                'profile_completed' => true,
            ],
            [
                'age_range' => '45-54',
                'main_concerns' => ['Life Transitions', 'Grief'],
                'languages' => ['english', 'spanish'],
                'timezone' => 'America/Denver',
                'preferred_language' => 'en',
                'main_concern' => 'Processing grief and navigating major life changes',
                'emergency_contact_name' => 'Carlos Garcia',
                'emergency_contact_phone' => '+1-555-0104',
                'profile_completed' => true,
            ],
            [
                'age_range' => '25-34',
                'main_concerns' => ['ADHD', 'Focus Issues'],
                'languages' => ['english'],
                'timezone' => 'America/New_York',
                'preferred_language' => 'en',
                'main_concern' => 'ADHD management and improving focus',
                'emergency_contact_name' => 'Jennifer Lee',
                'emergency_contact_phone' => '+1-555-0105',
                'profile_completed' => true,
            ],
            [
                'age_range' => '35-44',
                'main_concerns' => ['Parenting', 'Stress Management'],
                'languages' => ['english'],
                'timezone' => 'Europe/London',
                'preferred_language' => 'en',
                'main_concern' => 'Parenting support and managing household stress',
                'emergency_contact_name' => 'Robert Wilson',
                'emergency_contact_phone' => '+44-20-5550-0106',
                'profile_completed' => true,
            ],
            [
                'age_range' => '55-64',
                'main_concerns' => ['Retirement Planning', 'Life Purpose'],
                'languages' => ['english', 'french'],
                'timezone' => 'America/Los_Angeles',
                'preferred_language' => 'en',
                'main_concern' => 'Finding purpose in retirement and new life chapter',
                'emergency_contact_name' => 'Sofia Martinez',
                'emergency_contact_phone' => '+1-555-0107',
                'profile_completed' => true,
            ],
            [
                'age_range' => '18-24',
                'main_concerns' => ['Social Anxiety', 'College Stress'],
                'languages' => ['english'],
                'timezone' => 'America/Chicago',
                'preferred_language' => 'en',
                'main_concern' => 'Overcoming social anxiety and managing academic pressure',
                'emergency_contact_name' => 'Patricia Taylor',
                'emergency_contact_phone' => '+1-555-0108',
                'profile_completed' => true,
            ],
        ];

        foreach ($patients as $index => $user) {
            if (isset($profiles[$index])) {
                PatientProfile::create(array_merge(
                    ['user_id' => $user->id],
                    $profiles[$index]
                ));
            }
        }
    }
}
