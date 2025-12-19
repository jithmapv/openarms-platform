<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $profile = Auth::user()->patientProfile;

        $ageRanges = [
            '18-25' => '18-25 years',
            '26-35' => '26-35 years',
            '36-45' => '36-45 years',
            '46-55' => '46-55 years',
            '56-65' => '56-65 years',
            '65+' => '65+ years',
        ];

        $availableConcerns = [
            'anxiety',
            'depression',
            'stress',
            'relationships',
            'career',
            'family',
            'trauma',
            'grief',
            'addiction',
            'self_esteem',
            'anger_management',
            'sleep_issues',
        ];

        $availableLanguages = [
            'english',
            'spanish',
            'french',
            'german',
            'mandarin',
            'hindi',
            'arabic',
            'portuguese',
        ];

        $timezones = timezone_identifiers_list();

        return view('patient.profile.edit', [
            'vm' => [
                'title' => 'Edit Profile',
                'profile' => $profile,
                'ageRanges' => $ageRanges,
                'availableConcerns' => $availableConcerns,
                'availableLanguages' => $availableLanguages,
                'timezones' => $timezones,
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
