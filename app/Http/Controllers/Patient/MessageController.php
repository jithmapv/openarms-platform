<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index(Booking $booking)
    {
        // Authorize
        if ($booking->patient_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        $messages = Message::where('booking_id', $booking->id)
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark messages as read
        Message::where('booking_id', $booking->id)
            ->where('receiver_id', Auth::id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $booking->load(['serviceProgram', 'resourcePerson']);

        return view('patient.messages.index', compact('booking', 'messages'));
    }

    public function store(Request $request, Booking $booking)
    {
        // Authorize
        if ($booking->patient_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        $validated = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        Message::create([
            'booking_id' => $booking->id,
            'sender_id' => Auth::id(),
            'receiver_id' => $booking->resource_person_id,
            'message' => $validated['message'],
        ]);

        return back()->with('success', 'Message sent successfully.');
    }
}
