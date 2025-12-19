<?php

namespace App\Http\Controllers;

use App\Models\ResourcePersonProfile;
use App\Models\Specialization;
use App\Models\Language;
use Illuminate\Http\Request;

class ProfessionalSearchController extends Controller
{
    /**
     * Search for verified professionals
     */
    public function index(Request $request)
    {
        $query = ResourcePersonProfile::query()
            ->verified() // IMPORTANT: Only show verified professionals
            ->with([
                'user',
                'specializations',
                'languagesList',
                'services' => function($q) {
                    $q->active();
                }
            ]);

        // Filter by specialization
        if ($request->has('specialization_id')) {
            $query->whereHas('specializations', function($q) use ($request) {
                $q->where('specialization_id', $request->specialization_id);
            });
        }

        // Filter by language
        if ($request->has('language_id')) {
            $query->whereHas('languagesList', function($q) use ($request) {
                $q->where('language_id', $request->language_id);
            });
        }

        // Filter by minimum rating
        if ($request->has('min_rating')) {
            $query->where('average_rating', '>=', $request->min_rating);
        }

        // Filter by price range
        if ($request->has('max_price')) {
            $query->whereHas('services', function($q) use ($request) {
                $q->where('price', '<=', $request->max_price);
            });
        }

        // Search by name or bio
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('bio', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Sort options
        $sortBy = $request->get('sort_by', 'rating');
        switch ($sortBy) {
            case 'rating':
                $query->orderByDesc('average_rating');
                break;
            case 'reviews':
                $query->orderByDesc('total_reviews');
                break;
            case 'price_low':
                $query->orderBy('hourly_rate');
                break;
            case 'price_high':
                $query->orderByDesc('hourly_rate');
                break;
            default:
                $query->latest();
        }

        $professionals = $query->paginate(12);

        // Get filter options
        $specializations = Specialization::orderBy('name')->get();
        $languages = Language::orderBy('name')->get();

        return view('search.professionals', compact('professionals', 'specializations', 'languages'));
    }

    /**
     * Show individual professional profile
     */
    public function show(int $id)
    {
        $profile = ResourcePersonProfile::query()
            ->verified() // IMPORTANT: Only show if verified
            ->with([
                'user',
                'specializations',
                'languagesList',
                'educationalQualifications',
                'professionalQualifications',
                'certifications',
                'services' => function($q) {
                    $q->active();
                },
                'reviews' => function($q) {
                    $q->latest()->limit(10);
                }
            ])
            ->findOrFail($id);

        return view('professionals.show', compact('profile'));
    }

    /**
     * Get available time slots for booking
     */
    public function availableSlots(Request $request, int $resourcePersonId)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
        ]);

        // Verify the professional is verified before showing slots
        $profile = ResourcePersonProfile::verified()->findOrFail($resourcePersonId);

        $date = $request->date;

        // Get existing bookings for this date
        $existingBookings = $profile->user->resourcePersonBookings()
            ->whereDate('scheduled_at', $date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->pluck('scheduled_at')
            ->map(function($time) {
                return $time->format('H:i');
            })
            ->toArray();

        // Generate available slots (e.g., 9 AM to 5 PM)
        $slots = [];
        $startHour = 9;
        $endHour = 17;

        for ($hour = $startHour; $hour < $endHour; $hour++) {
            $timeSlot = sprintf('%02d:00', $hour);

            // Check if slot is not already booked
            if (!in_array($timeSlot, $existingBookings)) {
                $slots[] = [
                    'time' => $timeSlot,
                    'available' => true,
                ];
            }
        }

        return response()->json([
            'date' => $date,
            'slots' => $slots,
        ]);
    }

    /**
     * Featured professionals for homepage
     */
    public function featured()
    {
        $featured = ResourcePersonProfile::query()
            ->verified() // IMPORTANT: Only verified professionals
            ->where('average_rating', '>=', 4.5)
            ->where('total_reviews', '>=', 10)
            ->with(['user', 'specializations'])
            ->inRandomOrder()
            ->limit(6)
            ->get();

        return view('home.featured', compact('featured'));
    }
}
