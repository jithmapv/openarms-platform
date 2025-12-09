<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['patient', 'resourcePerson', 'serviceProgram', 'payment']);

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Search by patient or resource person name
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('resourcePerson', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $bookings = $query->orderBy('scheduled_at', 'desc')->paginate(20);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load([
            'patient.patientProfile',
            'resourcePerson.resourcePersonProfile',
            'serviceProgram',
            'payment',
            'reschedules.initiator',
        ]);

        return view('admin.bookings.show', compact('booking'));
    }
}
