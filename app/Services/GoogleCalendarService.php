<?php

namespace App\Services;

use Google\Client as GoogleClient;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;
use Google\Service\Calendar\EventDateTime;
use Google\Service\Calendar\ConferenceData;
use Google\Service\Calendar\CreateConferenceRequest;
use Google\Service\Calendar\ConferenceSolutionKey;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GoogleCalendarService
{
    protected $client;

    public function __construct()
    {
        $this->client = new GoogleClient();
        $this->client->setClientId(config('services.google.client_id'));
        $this->client->setClientSecret(config('services.google.client_secret'));
        $this->client->setRedirectUri(config('services.google.redirect_uri'));
        $this->client->addScope(Calendar::CALENDAR_EVENTS);
        $this->client->setAccessType('offline');
        $this->client->setPrompt('consent');
    }

    /**
     * Get the OAuth authorization URL
     */
    public function getAuthUrl(): string
    {
        return $this->client->createAuthUrl();
    }

    /**
     * Authenticate and get access tokens
     */
    public function authenticate(string $code): array
    {
        $token = $this->client->fetchAccessTokenWithAuthCode($code);

        if (isset($token['error'])) {
            throw new \Exception('Error fetching access token: ' . $token['error_description']);
        }

        return $token;
    }

    /**
     * Refresh an expired access token
     */
    public function refreshToken(string $refreshToken): array
    {
        $this->client->refreshToken($refreshToken);
        return $this->client->getAccessToken();
    }

    /**
     * Revoke access token
     */
    public function revokeToken(string $accessToken): void
    {
        try {
            Http::post('https://oauth2.googleapis.com/revoke', [
                'token' => $accessToken,
            ]);
        } catch (\Exception $e) {
            Log::warning('Failed to revoke Google token: ' . $e->getMessage());
        }
    }

    /**
     * Create a calendar event with Google Meet link
     */
    public function createEvent(
        string $accessToken,
        string $summary,
        string $description,
        \DateTime $startTime,
        \DateTime $endTime,
        array $attendees = []
    ): array {
        $this->client->setAccessToken($accessToken);
        $calendar = new Calendar($this->client);

        // Create event with conference data (Google Meet)
        $event = new Event([
            'summary' => $summary,
            'description' => $description,
            'start' => new EventDateTime([
                'dateTime' => $startTime->format(\DateTime::RFC3339),
                'timeZone' => config('app.timezone'),
            ]),
            'end' => new EventDateTime([
                'dateTime' => $endTime->format(\DateTime::RFC3339),
                'timeZone' => config('app.timezone'),
            ]),
            'conferenceData' => new ConferenceData([
                'createRequest' => new CreateConferenceRequest([
                    'requestId' => Str::uuid()->toString(),
                    'conferenceSolutionKey' => new ConferenceSolutionKey([
                        'type' => 'hangoutsMeet',
                    ]),
                ]),
            ]),
        ]);

        // Add attendees if provided
        if (!empty($attendees)) {
            $eventAttendees = [];
            foreach ($attendees as $email) {
                $eventAttendees[] = ['email' => $email];
            }
            $event->setAttendees($eventAttendees);
        }

        // Create the event with conference data
        $createdEvent = $calendar->events->insert(
            config('services.google.calendar_id'),
            $event,
            ['conferenceDataVersion' => 1, 'sendUpdates' => 'all']
        );

        return [
            'event_id' => $createdEvent->getId(),
            'html_link' => $createdEvent->getHtmlLink(),
            'meet_link' => $createdEvent->getHangoutLink(),
        ];
    }

    /**
     * Update an existing calendar event
     */
    public function updateEvent(
        string $accessToken,
        string $eventId,
        string $summary,
        string $description,
        \DateTime $startTime,
        \DateTime $endTime,
        array $attendees = []
    ): array {
        $this->client->setAccessToken($accessToken);
        $calendar = new Calendar($this->client);

        // Get existing event
        $event = $calendar->events->get(config('services.google.calendar_id'), $eventId);

        // Update event details
        $event->setSummary($summary);
        $event->setDescription($description);
        $event->setStart(new EventDateTime([
            'dateTime' => $startTime->format(\DateTime::RFC3339),
            'timeZone' => config('app.timezone'),
        ]));
        $event->setEnd(new EventDateTime([
            'dateTime' => $endTime->format(\DateTime::RFC3339),
            'timeZone' => config('app.timezone'),
        ]));

        // Update attendees if provided
        if (!empty($attendees)) {
            $eventAttendees = [];
            foreach ($attendees as $email) {
                $eventAttendees[] = ['email' => $email];
            }
            $event->setAttendees($eventAttendees);
        }

        // Update the event
        $updatedEvent = $calendar->events->update(
            config('services.google.calendar_id'),
            $eventId,
            $event,
            ['sendUpdates' => 'all']
        );

        return [
            'event_id' => $updatedEvent->getId(),
            'html_link' => $updatedEvent->getHtmlLink(),
            'meet_link' => $updatedEvent->getHangoutLink(),
        ];
    }

    /**
     * Delete a calendar event
     */
    public function deleteEvent(string $accessToken, string $eventId): void
    {
        $this->client->setAccessToken($accessToken);
        $calendar = new Calendar($this->client);

        $calendar->events->delete(
            config('services.google.calendar_id'),
            $eventId,
            ['sendUpdates' => 'all']
        );
    }

    /**
     * Check if token is expired and refresh if needed
     */
    public function ensureValidToken(string $accessToken, ?string $refreshToken, ?\DateTime $expiresAt): array
    {
        if (!$expiresAt || now()->greaterThan($expiresAt)) {
            if (!$refreshToken) {
                throw new \Exception('No refresh token available');
            }

            $newToken = $this->refreshToken($refreshToken);
            return [
                'access_token' => $newToken['access_token'],
                'expires_at' => now()->addSeconds($newToken['expires_in']),
            ];
        }

        return [
            'access_token' => $accessToken,
            'expires_at' => $expiresAt,
        ];
    }
}
