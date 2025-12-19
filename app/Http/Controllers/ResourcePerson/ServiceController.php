<?php

namespace App\Http\Controllers\ResourcePerson;

use App\Enums\DeliveryMode;
use App\Http\Controllers\Controller;
use App\Models\ServiceProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $profile = $user->resourcePersonProfile;

        $services = ServiceProgram::where('resource_person_id', $user->id)
            ->orderBy('is_active', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('resource-person.services.index', [
            'vm' => [
                'title' => 'My Services',
                'services' => $services,
            ],
        ]);
    }

    public function create()
    {
        return view('resource-person.services.create', [
            'vm' => [
                'title' => 'Create Service',
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'price_per_session' => 'required|numeric|min:0',
            'delivery_mode' => 'required|in:online,in_person,both',
            'max_participants' => 'nullable|integer|min:1|max:100',
            'is_active' => 'boolean',
        ]);

        $user = Auth::user();
        $profile = $user->resourcePersonProfile;

        // Only verified professionals can create services
        if ($profile->verification_status->value !== 'verified') {
            return back()->with('error', 'You must be verified to create services.');
        }

        ServiceProgram::create([
            'resource_person_id' => $user->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'duration_minutes' => $validated['duration_minutes'],
            'price' => $validated['price_per_session'],
            'delivery_mode' => $validated['delivery_mode'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return redirect()->route('resource-person.services.index')
            ->with('success', 'Service created successfully!');
    }

    public function edit(ServiceProgram $service)
    {
        // Authorize: only the owner can edit
        if ($service->resource_person_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        return view('resource-person.services.edit', compact('service'));
    }

    public function update(Request $request, ServiceProgram $service)
    {
        // Authorize
        if ($service->resource_person_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'price_per_session' => 'required|numeric|min:0',
            'delivery_mode' => 'required|in:online,in_person,both',
            'max_participants' => 'nullable|integer|min:1|max:100',
            'is_active' => 'boolean',
        ]);

        $service->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'duration_minutes' => $validated['duration_minutes'],
            'price' => $validated['price_per_session'],
            'delivery_mode' => $validated['delivery_mode'],
            'is_active' => $validated['is_active'] ?? $service->is_active,
        ]);

        return redirect()->route('resource-person.services.index')
            ->with('success', 'Service updated successfully!');
    }

    public function destroy(ServiceProgram $service)
    {
        // Authorize
        if ($service->resource_person_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        // Check if service has active bookings
        $activeBookings = $service->bookings()
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();

        if ($activeBookings > 0) {
            return back()->with('error', 'Cannot delete service with active bookings.');
        }

        $service->delete();

        return redirect()->route('resource-person.services.index')
            ->with('success', 'Service deleted successfully!');
    }
}
