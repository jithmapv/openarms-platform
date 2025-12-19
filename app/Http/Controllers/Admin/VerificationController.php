<?php

namespace App\Http\Controllers\Admin;

use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\ResourcePersonProfile;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function index()
    {
        $profiles = ResourcePersonProfile::where('verification_status', VerificationStatus::PENDING)
            ->with(['user', 'qualifications'])
            ->orderBy('created_at')
            ->paginate(20);

        return view('admin.verifications.index', [
            'vm' => [
                'title' => 'Pending Verifications',
                'profiles' => $profiles,
            ],
        ]);
    }

    public function show(ResourcePersonProfile $profile)
    {
        $profile->load(['user', 'qualifications']);

        return view('admin.verifications.show', [
            'vm' => [
                'title' => 'Verification Details',
                'profile' => $profile,
            ],
        ]);
    }

    public function approve(Request $request, ResourcePersonProfile $profile)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $profile->update([
            'verification_status' => VerificationStatus::VERIFIED,
            'verified_at' => now(),
            'verification_notes' => $validated['notes'] ?? 'Approved',
        ]);

        // TODO: Send notification to the resource person

        return redirect()->route('admin.verifications.index')
            ->with('success', 'Resource person verified successfully!');
    }

    public function reject(Request $request, ResourcePersonProfile $profile)
    {
        $validated = $request->validate([
            'notes' => 'required|string|max:500',
        ]);

        $profile->update([
            'verification_status' => VerificationStatus::REJECTED,
            'verification_notes' => $validated['notes'],
        ]);

        // TODO: Send notification to the resource person

        return redirect()->route('admin.verifications.index')
            ->with('success', 'Verification rejected with feedback sent to the professional.');
    }
}
