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

        // Check if already connected
        if ($profile->google_access_token) {
            return redirect()->route('resource-person.dashboard')
                ->with('info', 'Google Calendar is already connected.');
        }

        // Generate OAuth URL
        $authUrl = $this->googleCalendarService->getAuthUrl();

        return view('resource-person.google.connect', [
            'authUrl' => $authUrl,
            'isConnected' => false,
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
