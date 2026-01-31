<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ServiceProgram;
use App\Models\Booking;
use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Jobs\GenerateGoogleMeetLink;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get patients and professionals
        $patients = User::where('role', UserRole::PATIENT)->get();
        $professionals = User::where('role', UserRole::RESOURCE_PERSON)->get();

        if ($patients->isEmpty() || $professionals->isEmpty()) {
            $this->command->warn('No patients or professionals found. Please run UserSeeder first.');
            return;
        }

        // Create bookings with different statuses
        $bookings = [
            // Confirmed booking scheduled for tomorrow (should trigger Google Meet creation)
            [
                'patient_id' => $patients->first()->id,
                'resource_person_id' => $professionals->first()->id,
                'scheduled_at' => now()->addDays(2)->setTime(10, 0),
                'status' => BookingStatus::CONFIRMED,
                'patient_notes' => 'Looking forward to discussing anxiety management strategies.',
            ],
            // Confirmed booking scheduled for next week
            [
                'patient_id' => $patients->skip(1)->first()->id,
                'resource_person_id' => $professionals->skip(1)->first()->id,
                'scheduled_at' => now()->addDays(5)->setTime(14, 0),
                'status' => BookingStatus::CONFIRMED,
                'patient_notes' => 'Need help with relationship communication.',
            ],
            // Pending booking awaiting confirmation
            [
                'patient_id' => $patients->skip(2)->first()->id,
                'resource_person_id' => $professionals->first()->id,
                'scheduled_at' => now()->addDays(3)->setTime(16, 0),
                'status' => BookingStatus::PENDING,
                'patient_notes' => 'First time seeking therapy, a bit nervous.',
            ],
            // Completed booking from the past (with payment)
            [
                'patient_id' => $patients->first()->id,
                'resource_person_id' => $professionals->skip(2)->first()->id,
                'scheduled_at' => now()->subDays(7)->setTime(11, 0),
                'status' => BookingStatus::COMPLETED,
                'patient_notes' => 'Follow-up session for depression management.',
                'resource_person_notes' => 'Client showed significant progress. Recommend continued weekly sessions.',
            ],
            // Another completed booking from 3 days ago (with payment)
            [
                'patient_id' => $patients->skip(1)->first()->id,
                'resource_person_id' => $professionals->first()->id,
                'scheduled_at' => now()->subDays(3)->setTime(9, 30),
                'status' => BookingStatus::COMPLETED,
                'patient_notes' => 'Session to address work-related stress and burnout.',
                'resource_person_notes' => 'Discussed coping mechanisms and work-life balance. Patient is implementing new strategies.',
            ],
            // Recently completed booking (with payment)
            [
                'patient_id' => $patients->skip(2)->first()->id,
                'resource_person_id' => $professionals->skip(1)->first()->id,
                'scheduled_at' => now()->subDays(1)->setTime(15, 0),
                'status' => BookingStatus::COMPLETED,
                'patient_notes' => 'Need help with social anxiety.',
                'resource_person_notes' => 'Initial assessment completed. Recommended exposure therapy techniques.',
            ],
            // New completed booking with updated commission rate (testing commission changes)
            [
                'patient_id' => $patients->first()->id,
                'resource_person_id' => $professionals->skip(1)->first()->id,
                'scheduled_at' => now()->subHours(4),
                'status' => BookingStatus::COMPLETED,
                'patient_notes' => 'Follow-up session - testing new commission rate structure.',
                'resource_person_notes' => 'Excellent progress. Patient is responding well to treatment plan.',
            ],
            // Cancelled booking
            [
                'patient_id' => $patients->skip(3)->first()->id,
                'resource_person_id' => $professionals->skip(3)->first()->id,
                'scheduled_at' => now()->addDays(1)->setTime(13, 0),
                'status' => BookingStatus::CANCELLED,
                'patient_notes' => 'Need help with career transition anxiety.',
                'cancelled_at' => now()->subHours(2),
                'cancelled_by' => 'patient',
                'cancellation_reason' => 'Schedule conflict - need to reschedule',
            ],
        ];

        // Add booking for Jithma Hasara Pilana Vithanage
        $jithma = User::where('name', 'Jithma Hasara Pilana Vithanage')->first();
        if ($jithma) {
            $bookings[] = [
                'patient_id' => $jithma->id,
                'resource_person_id' => $professionals->first()->id,
                'scheduled_at' => now()->addDays(4)->setTime(15, 30),
                'status' => BookingStatus::CONFIRMED,
                'patient_notes' => 'First therapy session - looking for support with stress management and work-life balance.',
            ];
        }

        // Add booking for John Doe to test rescheduling functionality
        $johnDoe = User::where('email', 'john.doe@example.com')->first();
        if ($johnDoe) {
            $bookings[] = [
                'patient_id' => $johnDoe->id,
                'resource_person_id' => $professionals->skip(1)->first()->id ?? $professionals->first()->id,
                'scheduled_at' => now()->addDays(3)->setTime(14, 0),
                'status' => BookingStatus::CONFIRMED,
                'patient_notes' => 'Testing rescheduling feature - confirmed booking scheduled 3 days from now.',
            ];
        }

        foreach ($bookings as $bookingData) {
            // Get a service from the professional
            $service = ServiceProgram::where('resource_person_id', $bookingData['resource_person_id'])
                ->where('is_active', true)
                ->first();

            if (!$service) {
                continue;
            }

            $booking = Booking::create([
                'patient_id' => $bookingData['patient_id'],
                'resource_person_id' => $bookingData['resource_person_id'],
                'service_program_id' => $service->id,
                'scheduled_at' => $bookingData['scheduled_at'],
                'status' => $bookingData['status'],
                'patient_notes' => $bookingData['patient_notes'],
                'resource_person_notes' => $bookingData['resource_person_notes'] ?? null,
                'cancelled_at' => $bookingData['cancelled_at'] ?? null,
                'cancelled_by' => $bookingData['cancelled_by'] ?? null,
                'cancellation_reason' => $bookingData['cancellation_reason'] ?? null,
            ]);

            // Generate fake Google Meet link for confirmed bookings (for testing without Google API)
            if ($bookingData['status'] === BookingStatus::CONFIRMED) {
                // Option 1: Use real Google Meet link generation (requires API credentials)
                // GenerateGoogleMeetLink::dispatch($booking);

                // Option 2: Create fake Meet link for testing UI (no API required)
                $booking->update([
                    'google_meet_link' => 'https://meet.google.com/' . strtolower(substr(md5($booking->id . time()), 0, 10)),
                    'meet_link_generated_at' => now(),
                    'google_calendar_event_id' => 'fake_event_' . $booking->id . '_' . time(),
                ]);

                $this->command->info("Created test Google Meet link for booking #{$booking->id}");
            }
        }

        $this->command->info('Created ' . count($bookings) . ' sample bookings');
    }
}
