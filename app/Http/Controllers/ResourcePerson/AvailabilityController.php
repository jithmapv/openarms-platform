<?php

namespace App\Http\Controllers\ResourcePerson;

use App\Http\Controllers\Controller;
use App\Models\AvailabilitySlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvailabilityController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $profile = $user->resourcePersonProfile;

        $slots = AvailabilitySlot::where('resource_person_id', $user->id)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        // Group by day of week
        $slotsByDay = $slots->groupBy('day_of_week');

        return view('resource-person.availability.index', compact('slotsByDay'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'day_of_week' => 'required|integer|between:0,6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $user = Auth::user();
        $profile = $user->resourcePersonProfile;

        AvailabilitySlot::create([
            'resource_person_id' => $user->id,
            'day_of_week' => $validated['day_of_week'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
        ]);

        return redirect()->route('resource-person.availability.index')
            ->with('success', 'Availability slot added successfully!');
    }

    public function destroy(AvailabilitySlot $slot)
    {
        // Authorize
        if ($slot->resource_person_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        $slot->delete();

        return redirect()->route('resource-person.availability.index')
            ->with('success', 'Availability slot deleted successfully!');
    }
}
