<?php

namespace App\Http\Controllers\ResourcePerson;

use App\Http\Controllers\Controller;
use App\Services\GoogleCalendarService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class GoogleCalendarController extends Controller
{
    protected $googleCalendarService;

    public function __construct(GoogleCalendarService $googleCalendarService)
    {
        $this->googleCalendarService = $googleCalendarService;
    }

    public function connect()
    {
        $user = Auth::user();
        $profile = $user->resourcePersonProfile;

        // Check if Google OAuth is configured with valid credentials
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');

        if (!$clientId || !$clientSecret ||
            str_contains($clientId, 'your-client-id') ||
            str_contains($clientSecret, 'your-client-secret')) {
            return view('resource-person.google.connect', [
                'authUrl' => null,
                'isConnected' => false,
                'configurationMissing' => true,
            ]);
        }

        // Check if already connected
        if ($profile->google_access_token) {
            return redirect()->route('resource-person.dashboard')
                ->with('info', 'Google Calendar is already connected.');
        }

        // Generate OAuth URL
        try {
            $authUrl = $this->googleCalendarService->getAuthUrl();
        } catch (\Exception $e) {
            Log::error('Failed to generate Google OAuth URL: ' . $e->getMessage());
            return view('resource-person.google.connect', [
                'authUrl' => null,
                'isConnected' => false,
                'configurationMissing' => true,
            ]);
        }

        return view('resource-person.google.connect', [
            'authUrl' => $authUrl,
            'isConnected' => false,
            'configurationMissing' => false,
        ]);
    }

    public function callback(Request $request)
    {
        $user = Auth::user();
        $profile = $user->resourcePersonProfile;

        if ($request->has('error')) {
            return redirect()->route('resource-person.dashboard')
                ->with('error', 'Google Calendar connection was cancelled.');
        }

        if (!$request->has('code')) {
            return redirect()->route('resource-person.dashboard')
                ->with('error', 'Authorization code not received.');
        }

        try {
            // Exchange authorization code for access token
            $tokens = $this->googleCalendarService->authenticate($request->code);

            // Store tokens in profile
            $profile->update([
                'google_access_token' => $tokens['access_token'],
                'google_refresh_token' => $tokens['refresh_token'] ?? null,
                'google_token_expires_at' => now()->addSeconds($tokens['expires_in']),
            ]);

            return redirect()->route('resource-person.dashboard')
                ->with('success', 'Google Calendar connected successfully! Meeting links will now be automatically created.');
        } catch (\Exception $e) {
            Log::error('Google Calendar OAuth Error: ' . $e->getMessage());

            return redirect()->route('resource-person.dashboard')
                ->with('error', 'Failed to connect Google Calendar. Please try again.');
        }
    }

    public function disconnect()
    {
        $user = Auth::user();
        $profile = $user->resourcePersonProfile;

        try {
            // Revoke Google access
            if ($profile->google_access_token) {
                $this->googleCalendarService->revokeToken($profile->google_access_token);
            }

            // Clear tokens from profile
            $profile->update([
                'google_access_token' => null,
                'google_refresh_token' => null,
                'google_token_expires_at' => null,
            ]);

            return redirect()->route('resource-person.dashboard')
                ->with('success', 'Google Calendar disconnected successfully!');
        } catch (\Exception $e) {
            Log::error('Google Calendar Disconnect Error: ' . $e->getMessage());

            return redirect()->route('resource-person.dashboard')
                ->with('error', 'Failed to disconnect Google Calendar. Please try again.');
        }
    }
}
