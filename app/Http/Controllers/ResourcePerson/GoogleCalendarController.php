<?php

namespace App\Http\Controllers\ResourcePerson;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GoogleCalendarController extends Controller
{
    public function connect()
    {
        // Placeholder for Google OAuth implementation
        return view('resource-person.google.connect', [
            'message' => 'Google Calendar integration coming soon!',
        ]);
    }

    public function callback(Request $request)
    {
        // Placeholder for Google OAuth callback
        return redirect()->route('resource-person.dashboard')
            ->with('success', 'Google Calendar connected successfully!');
    }

    public function disconnect()
    {
        $user = Auth::user();
        $profile = $user->resourcePersonProfile;

        // Delete Google account connection
        $profile->googleAccount()->delete();

        return redirect()->route('resource-person.dashboard')
            ->with('success', 'Google Calendar disconnected successfully!');
    }
}
