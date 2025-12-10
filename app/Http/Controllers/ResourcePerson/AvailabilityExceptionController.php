<?php

namespace App\Http\Controllers\ResourcePerson;

use App\Http\Controllers\Controller;
use App\Models\AvailabilityException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvailabilityExceptionController extends Controller
{
    public function index()
    {
        $exceptions = AvailabilityException::where('user_id', Auth::id())
            ->orderBy('start_date', 'desc')
            ->get();

        return view('resource-person.availability.exceptions', compact('exceptions'));
    }

    public function create()
    {
        return view('resource-person.availability.create-exception');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:255',
            'notes' => 'nullable|string|max:500',
        ]);

        AvailabilityException::create([
            'resource_person_id' => Auth::id(),
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'reason' => $validated['reason'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('resource-person.availability.exceptions')
            ->with('success', 'Availability exception added successfully.');
    }

    public function destroy(AvailabilityException $exception)
    {
        // Authorize
        if ($exception->resource_person_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        $exception->delete();

        return redirect()->route('resource-person.availability.exceptions')
            ->with('success', 'Availability exception removed successfully.');
    }
}
