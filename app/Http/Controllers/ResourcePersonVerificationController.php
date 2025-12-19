<?php

namespace App\Http\Controllers;

use App\Models\ResourcePersonProfile;
use App\Models\VerificationDocument;
use App\Enums\DocumentStatus;
use App\Enums\VerificationStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ResourcePersonVerificationController extends Controller
{
    /**
     * Show the verification dashboard
     */

    public function index()
    {
        $profile = Auth::user()->resourcePersonProfile;

        if (!$profile) {
            return redirect()->route('resource-person.profile.create');
        }

        $checklist = $profile->getVerificationChecklist();
        $score = $profile->verification_score;
        $documents = $profile->verificationDocuments;

        return view('resource-person.verification.index', compact('profile', 'checklist', 'score', 'documents'));
    }

    /**
     * Upload a verification document
     */
    public function uploadDocument(Request $request)
    {
        $request->validate([
            'document_type' => 'required|in:nic,medical_license,practice_license,utility_bill,bank_statement',
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
        ]);

        $profile = Auth::user()->resourcePersonProfile;

        // Store the file
        $path = $request->file('file')->store('verification-documents', 'private');

        // Create document record
        $document = VerificationDocument::create([
            'resource_person_profile_id' => $profile->id,
            'type' => $request->document_type,
            'file_path' => $path,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => DocumentStatus::PENDING,
        ]);

        // Update verification score
        $profile->updateVerificationScore();

        return redirect()->back()->with('success', 'Document uploaded successfully. Pending admin review.');
    }

    /**
     * Submit profile for admin review
     */
    public function submitForReview()
    {
        $profile = Auth::user()->resourcePersonProfile;

        if (!$profile->isReadyForVerification()) {
            return redirect()->back()->with('error', 'Please complete all required sections before submitting for review.');
        }

        $profile->submitForReview();

        // Notify admins (you can create a notification for this)

        return redirect()->back()->with('success', 'Your profile has been submitted for admin review.');
    }

    /**
     * Admin: Approve a verification document
     */
    public function approveDocument(Request $request, VerificationDocument $document)
    {
        $this->authorize('approve-verifications'); // Add this to your policy

        $request->validate([
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $document->update([
            'status' => DocumentStatus::APPROVED,
            'admin_notes' => $request->admin_notes,
        ]);

        // Update verification score
        $document->resourcePersonProfile->updateVerificationScore();

        return redirect()->back()->with('success', 'Document approved successfully.');
    }

    /**
     * Admin: Reject a verification document
     */
    public function rejectDocument(Request $request, VerificationDocument $document)
    {
        $this->authorize('approve-verifications');

        $request->validate([
            'admin_notes' => 'required|string|max:500',
        ]);

        $document->update([
            'status' => DocumentStatus::REJECTED,
            'admin_notes' => $request->admin_notes,
        ]);

        return redirect()->back()->with('success', 'Document rejected. Reason sent to resource person.');
    }

    /**
     * Admin: Verify the entire profile
     */
    public function verifyProfile(Request $request, ResourcePersonProfile $profile)
    {
        $this->authorize('approve-verifications');

        $request->validate([
            'verification_notes' => 'nullable|string|max:1000',
        ]);

        $profile->verify(Auth::user(), $request->verification_notes);

        // Send notification to resource person

        return redirect()->back()->with('success', 'Resource person profile verified successfully.');
    }

    /**
     * Admin: Reject the profile
     */
    public function rejectProfile(Request $request, ResourcePersonProfile $profile)
    {
        $this->authorize('approve-verifications');

        $request->validate([
            'verification_notes' => 'required|string|max:1000',
        ]);

        $profile->reject(Auth::user(), $request->verification_notes);

        // Send notification to resource person

        return redirect()->back()->with('success', 'Profile rejected. Reason sent to resource person.');
    }
}
