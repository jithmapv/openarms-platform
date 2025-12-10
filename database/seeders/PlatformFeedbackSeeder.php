<?php

namespace Database\Seeders;

use App\Enums\FeedbackCategory;
use App\Enums\FeedbackStatus;
use App\Enums\UserRole;
use App\Models\PlatformFeedback;
use App\Models\User;
use Illuminate\Database\Seeder;

class PlatformFeedbackSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get a patient user (or create one if doesn't exist)
        $patient = User::where('role', UserRole::PATIENT)->first();

        if (!$patient) {
            echo "No patient user found. Please run the user seeder first.\n";
            return;
        }

        // Create various feedback examples
        $feedbacks = [
            [
                'user_id' => $patient->id,
                'role' => UserRole::PATIENT,
                'category' => FeedbackCategory::COMPLIMENT,
                'rating' => 5,
                'message' => 'The booking process was incredibly smooth and easy to use. I really appreciate how simple it is to schedule sessions with professionals. The calendar integration is fantastic!',
                'status' => FeedbackStatus::NEW,
            ],
            [
                'user_id' => $patient->id,
                'role' => UserRole::PATIENT,
                'category' => FeedbackCategory::FEATURE,
                'rating' => 4,
                'message' => 'It would be great to have a mobile app for easier access to my bookings and messages. Also, push notifications for upcoming sessions would be very helpful.',
                'status' => FeedbackStatus::IN_REVIEW,
            ],
            [
                'user_id' => $patient->id,
                'role' => UserRole::PATIENT,
                'category' => FeedbackCategory::BUG,
                'rating' => 3,
                'message' => 'I noticed that sometimes the Google Meet link doesn\'t appear immediately after the booking is confirmed. I have to refresh the page to see it.',
                'status' => FeedbackStatus::NEW,
            ],
            [
                'user_id' => $patient->id,
                'role' => UserRole::PATIENT,
                'category' => FeedbackCategory::COMPLIMENT,
                'rating' => 5,
                'message' => 'Love the review system! It helps me make informed decisions when choosing a therapist. The transparency is much appreciated.',
                'status' => FeedbackStatus::RESOLVED,
            ],
            [
                'user_id' => $patient->id,
                'role' => UserRole::PATIENT,
                'category' => FeedbackCategory::FEATURE,
                'rating' => 4,
                'message' => 'Can we get email reminders 24 hours before our scheduled sessions? That would help me never miss an appointment.',
                'status' => FeedbackStatus::NEW,
            ],
        ];

        foreach ($feedbacks as $feedback) {
            PlatformFeedback::create($feedback);
        }

        $this->command->info('Platform feedback seeded successfully!');
    }
}
