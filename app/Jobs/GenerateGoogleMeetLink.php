<?php

namespace App\Jobs;

use App\Models\Booking;
use Google\Service\Calendar;
use Google\Service\Calendar\ConferenceData;
use Google\Service\Calendar\ConferenceSolutionKey;
use Google\Service\Calendar\CreateConferenceRequest;
use Google\Service\Calendar\Event;
use Google\Service\Calendar\EventDateTime;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateGoogleMeetLink implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = [60, 180, 300]; // Retry after 1min, 3min, 5min

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Booking $booking
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Initialize Google Client
            $client = new \Google_Client();
            $client->setAuthConfig(config('services.google.credentials_path'));
            $client->addScope(Calendar::CALENDAR);
            $client->setAccessType('offline');

            // Use service account or refresh token
            $accessToken = config('services.google.access_token');
            if ($accessToken) {
                $client->setAccessToken($accessToken);

                // Refresh token if expired
                if ($client->isAccessTokenExpired()) {
                    $refreshToken = config('services.google.refresh_token');
                    if ($refreshToken) {
                        $client->fetchAccessTokenWithRefreshToken($refreshToken);
                        // TODO: Store new access token
                    }
                }
            }

            $service = new Calendar($client);

            // Calculate event end time
            $startDateTime = $this->booking->scheduled_at;
            $endDateTime = $startDateTime->copy()->addMinutes($this->booking->serviceProgram->duration_minutes);

            // Create conference request for Google Meet
            $conferenceRequest = new CreateConferenceRequest();
            $conferenceRequest->setRequestId(uniqid('meet-', true));
            $conferenceSolutionKey = new ConferenceSolutionKey();
            $conferenceSolutionKey->setType('hangoutsMeet');
            $conferenceRequest->setConferenceSolutionKey($conferenceSolutionKey);

            $conferenceData = new ConferenceData();
            $conferenceData->setCreateRequest($conferenceRequest);

            // Create calendar event
            $event = new Event([
                'summary' => "Consultation: {$this->booking->serviceProgram->title}",
                'description' => "Professional consultation with {$this->booking->resourcePerson->name}\n\nService: {$this->booking->serviceProgram->title}\nPatient: {$this->booking->patient->name}",
                'start' => new EventDateTime([
                    'dateTime' => $startDateTime->toRfc3339String(),
                    'timeZone' => config('app.timezone'),
                ]),
                'end' => new EventDateTime([
                    'dateTime' => $endDateTime->toRfc3339String(),
                    'timeZone' => config('app.timezone'),
                ]),
                'attendees' => [
                    ['email' => $this->booking->patient->email, 'displayName' => $this->booking->patient->name],
                    ['email' => $this->booking->resourcePerson->email, 'displayName' => $this->booking->resourcePerson->name],
                ],
                'conferenceData' => $conferenceData,
                'reminders' => [
                    'useDefault' => false,
                    'overrides' => [
                        ['method' => 'email', 'minutes' => 24 * 60], // 1 day before
                        ['method' => 'popup', 'minutes' => 30], // 30 minutes before
                    ],
                ],
            ]);

            // Insert event with conference creation
            // CRITICAL: Must set conferenceDataVersion=1 or Google ignores conference request
            $calendarId = config('services.google.calendar_id', 'primary');
            $createdEvent = $service->events->insert(
                $calendarId,
                $event,
                ['conferenceDataVersion' => 1, 'sendUpdates' => 'all']
            );

            // Store event ID immediately
            $eventId = $createdEvent->getId();
            $this->booking->update([
                'google_calendar_event_id' => $eventId,
            ]);

            // Extract Google Meet link from conferenceData.entryPoints
            $meetLink = $this->extractMeetLink($createdEvent);

            // Conference data generation is asynchronous - may not be ready immediately
            if (!$meetLink) {
                Log::info('Meet link not ready, will retry fetching event', [
                    'booking_id' => $this->booking->id,
                    'event_id' => $eventId,
                    'conference_status' => $createdEvent->getConferenceData()?->getConferenceId() ?? 'pending',
                ]);

                // Retry fetching the event to get conference data
                $retries = 0;
                $maxRetries = 5;

                while (!$meetLink && $retries < $maxRetries) {
                    sleep(2 + $retries); // Exponential backoff: 2s, 3s, 4s, 5s, 6s

                    $fetchedEvent = $service->events->get($calendarId, $eventId);
                    $meetLink = $this->extractMeetLink($fetchedEvent);

                    $retries++;

                    if ($meetLink) {
                        Log::info('Meet link retrieved on retry', [
                            'booking_id' => $this->booking->id,
                            'retry_attempt' => $retries,
                        ]);
                        break;
                    }
                }

                if (!$meetLink) {
                    throw new \Exception('Conference data still pending after retries. Will retry job later.');
                }
            }

            // Update booking with Google Meet link
            $this->booking->update([
                'google_meet_link' => $meetLink,
                'meet_link_generated_at' => now(),
            ]);

            Log::info('Google Meet link generated successfully', [
                'booking_id' => $this->booking->id,
                'event_id' => $eventId,
                'meet_link' => $meetLink,
            ]);

            // TODO: Send email notification with Meet link

        } catch (\Exception $e) {
            Log::error('Failed to generate Google Meet link', [
                'booking_id' => $this->booking->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Rethrow to trigger retry
            throw $e;
        }
    }

    /**
     * Extract Google Meet link from conferenceData.entryPoints
     *
     * @param Event $event
     * @return string|null
     */
    private function extractMeetLink(Event $event): ?string
    {
        $conferenceData = $event->getConferenceData();

        if (!$conferenceData) {
            return null;
        }

        // Check if conference is ready (status.statusCode == "success")
        $conferenceStatus = $conferenceData->getConferenceId();
        if (!$conferenceStatus) {
            Log::debug('Conference data exists but no conferenceId yet', [
                'booking_id' => $this->booking->id,
            ]);
            return null;
        }

        // Find the video entry point (Google Meet link)
        $entryPoints = $conferenceData->getEntryPoints();
        if (!$entryPoints || empty($entryPoints)) {
            return null;
        }

        foreach ($entryPoints as $entryPoint) {
            // Look for entryPointType == "video"
            if ($entryPoint->getEntryPointType() === 'video') {
                $uri = $entryPoint->getUri();
                if ($uri) {
                    Log::debug('Found Google Meet link in entryPoints', [
                        'booking_id' => $this->booking->id,
                        'uri' => $uri,
                    ]);
                    return $uri;
                }
            }
        }

        return null;
    }
}
