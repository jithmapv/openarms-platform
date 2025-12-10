<?php

namespace App\Http\Controllers\ResourcePerson;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $profile = $user->resourcePersonProfile;

        $upcomingBookings = Booking::where('resource_person_id', $user->id)
            ->whereIn('status', [BookingStatus::PENDING, BookingStatus::CONFIRMED])
            ->where('scheduled_at', '>=', now())
            ->with(['serviceProgram', 'patient'])
            ->orderBy('scheduled_at')
            ->get();

        $pastBookings = Booking::where('resource_person_id', $user->id)
            ->whereIn('status', [BookingStatus::COMPLETED, BookingStatus::CANCELLED, BookingStatus::NO_SHOW])
            ->orWhere(function ($query) use ($user) {
                $query->where('resource_person_id', $user->id)
                    ->where('scheduled_at', '<', now());
            })
            ->with(['serviceProgram', 'patient'])
            ->orderBy('scheduled_at', 'desc')
            ->get();

        return view('resource-person.bookings.index', compact('upcomingBookings', 'pastBookings'));
    }

    public function show(Booking $booking)
    {
        // Authorize
        if ($booking->resource_person_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        $booking->load(['serviceProgram', 'patient', 'payment', 'review.replies.user']);

        return view('resource-person.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        // Authorize
        if ($booking->resource_person_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        $validated = $request->validate([
            'status' => 'required|in:confirmed,completed,cancelled,no_show',
        ]);

        $booking->update(['status' => BookingStatus::from($validated['status'])]);

        return back()->with('success', 'Booking status updated successfully!');
    }
}
