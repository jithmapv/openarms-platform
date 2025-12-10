<?php

namespace App\Observers;

use App\Models\Booking;
use App\Services\GoogleCalendarService;
use Illuminate\Support\Facades\Log;

class BookingObserver
{
    protected $googleCalendarService;

    public function __construct(GoogleCalendarService $googleCalendarService)
    {
        $this->googleCalendarService = $googleCalendarService;
    }

    /**
     * Handle the Booking "created" event.
     */
    public function created(Booking $booking): void
    {
        $this->createGoogleCalendarEvent($booking);
    }

    /**
     * Handle the Booking "updated" event.
     */
    public function updated(Booking $booking): void
    {
        // If booking time changed, update Google Calendar event
        if ($booking->isDirty(['scheduled_at', 'duration_minutes', 'status'])) {
            $this->updateGoogleCalendarEvent($booking);
        }
    }

    /**
     * Handle the Booking "deleted" event.
     */
    public function deleted(Booking $booking): void
    {
        $this->deleteGoogleCalendarEvent($booking);
    }

    /**
     * Create Google Calendar event for booking
     */
    protected function createGoogleCalendarEvent(Booking $booking): void
    {
        try {
            $serviceProgram = $booking->serviceProgram;
            $resourcePerson = $serviceProgram->resourcePerson;
            $profile = $resourcePerson->resourcePersonProfile;

            // Skip if Google Calendar not connected
            if (!$profile->google_access_token) {
                return;
            }

            // Ensure token is valid
            $tokenData = $this->googleCalendarService->ensureValidToken(
                $profile->google_access_token,
                $profile->google_refresh_token,
                $profile->google_token_expires_at
            );

            // Update token if refreshed
            if ($tokenData['access_token'] !== $profile->google_access_token) {
                $profile->update([
                    'google_access_token' => $tokenData['access_token'],
                    'google_token_expires_at' => $tokenData['expires_at'],
                ]);
            }

            $startTime = \DateTime::createFromFormat('Y-m-d H:i:s', $booking->scheduled_at->format('Y-m-d H:i:s'));
            $endTime = (clone $startTime)->modify("+{$serviceProgram->duration_minutes} minutes");

            $summary = "Session: {$serviceProgram->title} - {$booking->patient->name}";
            $description = "Booking #{$booking->id}\n"
                . "Service: {$serviceProgram->title}\n"
                . "Patient: {$booking->patient->name}\n"
                . "Duration: {$serviceProgram->duration_minutes} minutes\n"
                . "Price: {$serviceProgram->currency} {$serviceProgram->price}";

            $eventData = $this->googleCalendarService->createEvent(
                $tokenData['access_token'],
                $summary,
                $description,
                $startTime,
                $endTime,
                [$booking->patient->email]
            );

            // Save event ID and meet link to booking
            $booking->update([
                'google_calendar_event_id' => $eventData['event_id'],
                'google_meet_link' => $eventData['meet_link'],
                'meet_link_generated_at' => now(),
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to create Google Calendar event for booking ' . $booking->id . ': ' . $e->getMessage());
        }
    }

    /**
     * Update Google Calendar event for booking
     */
    protected function updateGoogleCalendarEvent(Booking $booking): void
    {
        try {
            // Skip if no Google event exists or booking is cancelled
            if (!$booking->google_calendar_event_id || $booking->status->value === 'cancelled') {
                if ($booking->status->value === 'cancelled') {
                    $this->deleteGoogleCalendarEvent($booking);
                }
                return;
            }

            $serviceProgram = $booking->serviceProgram;
            $resourcePerson = $serviceProgram->resourcePerson;
            $profile = $resourcePerson->resourcePersonProfile;

            if (!$profile->google_access_token) {
                return;
            }

            // Ensure token is valid
            $tokenData = $this->googleCalendarService->ensureValidToken(
                $profile->google_access_token,
                $profile->google_refresh_token,
                $profile->google_token_expires_at
            );

            $startTime = \DateTime::createFromFormat('Y-m-d H:i:s', $booking->scheduled_at->format('Y-m-d H:i:s'));
            $endTime = (clone $startTime)->modify("+{$serviceProgram->duration_minutes} minutes");

            $summary = "Session: {$serviceProgram->title} - {$booking->patient->name}";
            $description = "Booking #{$booking->id}\n"
                . "Service: {$serviceProgram->title}\n"
                . "Patient: {$booking->patient->name}\n"
                . "Duration: {$serviceProgram->duration_minutes} minutes\n"
                . "Price: {$serviceProgram->currency} {$serviceProgram->price}\n"
                . "Status: {$booking->status->value}";

            $this->googleCalendarService->updateEvent(
                $tokenData['access_token'],
                $booking->google_calendar_event_id,
                $summary,
                $description,
                $startTime,
                $endTime,
                [$booking->patient->email]
            );

        } catch (\Exception $e) {
            Log::error('Failed to update Google Calendar event for booking ' . $booking->id . ': ' . $e->getMessage());
        }
    }

    /**
     * Delete Google Calendar event for booking
     */
    protected function deleteGoogleCalendarEvent(Booking $booking): void
    {
        try {
            if (!$booking->google_calendar_event_id) {
                return;
            }

            $serviceProgram = $booking->serviceProgram;
            $resourcePerson = $serviceProgram->resourcePerson;
            $profile = $resourcePerson->resourcePersonProfile;

            if (!$profile->google_access_token) {
                return;
            }

            // Ensure token is valid
            $tokenData = $this->googleCalendarService->ensureValidToken(
                $profile->google_access_token,
                $profile->google_refresh_token,
                $profile->google_token_expires_at
            );

            $this->googleCalendarService->deleteEvent(
                $tokenData['access_token'],
                $booking->google_calendar_event_id
            );

        } catch (\Exception $e) {
            Log::error('Failed to delete Google Calendar event for booking ' . $booking->id . ': ' . $e->getMessage());
        }
    }
}
