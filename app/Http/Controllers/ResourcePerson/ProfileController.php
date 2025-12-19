<?php

namespace App\Http\Controllers\ResourcePerson;

use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $profile = $user->resourcePersonProfile;

        if (!$profile) {
            // Create profile if it doesn't exist
            $profile = $user->resourcePersonProfile()->create([
                'bio' => '',
                'specialization' => '',
                'years_of_experience' => 0,
                'verification_status' => VerificationStatus::PENDING,
            ]);
        }

        return view('resource-person.profile.edit', [
            'vm' => [
                'title' => 'Edit Profile',
                'profile' => $profile,
            ],
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'bio' => 'required|string|max:1000',
            'specialization' => 'required|string|max:255',
            'years_of_experience' => 'required|integer|min:0|max:100',
            'languages' => 'nullable|string|max:255',
            'education' => 'nullable|string|max:500',
            'certifications' => 'nullable|string|max:500',
            'hourly_rate' => 'nullable|numeric|min:0',
        ]);

        $user = Auth::user();
        $profile = $user->resourcePersonProfile;

        if (!$profile) {
            $profile = $user->resourcePersonProfile()->create($validated);
        } else {
            $profile->update($validated);
        }

        return redirect()->route('resource-person.profile.edit')
            ->with('success', 'Profile updated successfully!');
    }
}
