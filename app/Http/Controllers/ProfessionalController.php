<?php

namespace App\Http\Controllers;

use App\Models\ResourcePersonProfile;
use App\Models\Review;
use Illuminate\Http\Request;

class ProfessionalController extends Controller
{
    /**
     * Show professional profile page
     */
    public function show($id)
    {
        $profile = ResourcePersonProfile::with([
            'user',
            'qualifications',
            'services' => function ($query) {
                $query->where('is_active', true);
            }
        ])->where('user_id', $id)->firstOrFail();

        // Only show verified professionals to public
        if ($profile->verification_status->value !== 'verified') {
            abort(404, 'Professional not found');
        }

        // Get reviews (published only)
        $reviews = Review::where('resource_person_id', $profile->user_id)
            ->published()
            ->with(['patient', 'replies.user'])
            ->latest()
            ->paginate(10);

        // Get availability (for display purposes)
        $availabilitySlots = \App\Models\AvailabilitySlot::where('resource_person_id', $profile->user_id)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get()
            ->groupBy('day_of_week');

        return view('professional.show', compact('profile', 'reviews', 'availabilitySlots'));
    }
}
