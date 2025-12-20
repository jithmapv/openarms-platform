<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
{
    $user = Auth::user();
    $profile = $user->patientProfile;

    return view('patient.profile.edit', [
        'profile' => $profile,

        // REQUIRED for selects
        'availableLanguages' => ['English', 'Sinhala', 'Tamil'],
        'timezones' => timezone_identifiers_list(),
        'ageRanges' => [
            '18-24' => '18–24',
            '25-34' => '25–34',
            '35-44' => '35–44',
            '45-54' => '45–54',
            '55+'   => '55+',
        ],
        'availableConcerns' => [
            'Stress',
            'Anxiety',
            'Depression',
            'Relationship issues',
            'Career concerns',
            'Sleep problems',
        ],
    ]);
}


    public function update(Request $request)
    {
        $validated = $request->validate([
            'age_range' => ['required', 'string'],
            'main_concerns' => ['required', 'array', 'min:1'],
            'languages' => ['required', 'array', 'min:1'],
            'timezone' => ['required', 'string', 'timezone'],
            'emergency_contact_name' => ['nullable', 'string', 'max:255'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:255'],
        ]);
        $profile = Auth::user()->patientProfile;
        $profile->update($validated);
        $profile->update($validated);
        $profile->markAsCompleted();

        return redirect()->route('patient.dashboard')
            ->with('success', 'Profile updated successfully!');
    }
}
