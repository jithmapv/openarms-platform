<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Models\AvailabilitySlot;
use App\Models\Booking;
use App\Models\ServiceProgram;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    /**
     * Show booking form for a service
     */
    public function create(ServiceProgram $serviceProgram)
        {
        // Always eager-load what you actually use in the view
        $serviceProgram->load([
            'resourcePerson:id,name,email',
            'resourcePerson.resourcePersonProfile',
        ]);

        // Validate service is active
        if (!$serviceProgram->is_active) {
            return redirect()->back()->with('error', 'This service is currently not available for booking.');
        }

        // Validate professional is verified (null-safe)
        $profile = $serviceProgram->resourcePerson?->resourcePersonProfile;

        if (!$profile || $profile->verification_status?->value !== 'verified') {
            return redirect()->back()->with('error', 'This professional is not yet verified.');
        }

        // OPTIONAL: prevent professionals/admins booking (if your app requires patient-only booking)
        // If you don't want this, remove it.
        // if (!Auth::user()?->hasRole(\App\Enums\UserRole::Patient)) {
        //     abort(403, 'Only patients can create bookings.');
        // }

        // Get available time slots for the next 30 days
        $availableSlots = $this->getAvailableTimeSlots(
            $serviceProgram->resource_person_id,
            $serviceProgram->duration_minutes
        );

        $resourcePerson = $serviceProgram->resourcePerson;

        // ✅ Your views are here now:
        // resources/views/patient/bookings/create.blade.php
        return view('patient.bookings.create', compact('serviceProgram', 'resourcePerson', 'availableSlots'));
    }

    /**
     * Get available time slots
     */
    private function getAvailableTimeSlots($resourcePersonId, $durationMinutes, $days = 30)
    {
        $slots = [];
        $now = Carbon::now();

        // Get professional's weekly availability
        $weeklySlots = AvailabilitySlot::where('resource_person_id', $resourcePersonId)
            ->get()
            ->groupBy('day_of_week');

        // Get existing bookings
        $existingBookings = Booking::where('resource_person_id', $resourcePersonId)
            ->whereIn('status', [BookingStatus::PENDING, BookingStatus::CONFIRMED])
            ->where('scheduled_at', '>=', $now)
            ->where('scheduled_at', '<=', $now->copy()->addDays($days))
            ->get();

        // Generate slots for next 30 days
        for ($i = 0; $i < $days; $i++) {
            $date = $now->copy()->addDays($i);
            $dayOfWeek = $date->dayOfWeek; // 0 = Sunday, 6 = Saturday

            if (!isset($weeklySlots[$dayOfWeek])) {
                continue; // No availability for this day
            }

            foreach ($weeklySlots[$dayOfWeek] as $slot) {
                // Create time slots from start to end time
                $slotStart = Carbon::parse($date->format('Y-m-d') . ' ' . $slot->start_time);
                $slotEnd = Carbon::parse($date->format('Y-m-d') . ' ' . $slot->end_time);

                while ($slotStart->copy()->addMinutes($durationMinutes) <= $slotEnd) {
                    // Skip if in the past
                    if ($slotStart < $now) {
                        $slotStart->addMinutes(30);
                        continue;
                    }

                    // Check if this slot conflicts with existing bookings
                    $hasConflict = $existingBookings->contains(function ($booking) use ($slotStart, $durationMinutes) {
                        $bookingStart = Carbon::parse($booking->scheduled_at);
                        $bookingEnd = $bookingStart->copy()->addMinutes($booking->serviceProgram->duration_minutes);
                        $slotEnd = $slotStart->copy()->addMinutes($durationMinutes);

                        return ($slotStart >= $bookingStart && $slotStart < $bookingEnd) ||
                               ($slotEnd > $bookingStart && $slotEnd <= $bookingEnd) ||
                               ($slotStart <= $bookingStart && $slotEnd >= $bookingEnd);
                    });

                    if (!$hasConflict) {
                        $dateKey = $date->format('Y-m-d');
                        if (!isset($slots[$dateKey])) {
                            $slots[$dateKey] = [];
                        }
                        $slots[$dateKey][] = $slotStart->format('H:i');
                    }

                    $slotStart->addMinutes(30); // 30-minute intervals
                }
            }
        }

        return $slots;
    }

    /**
     * Store booking and redirect to checkout
     */
    public function store(Request $request, ServiceProgram $serviceProgram)
    {
        $validated = $request->validate([
            'scheduled_date' => 'required|date|after:today',
            'scheduled_time' => 'required',
            'notes' => 'nullable|string|max:500',
        ]);

        $service = $serviceProgram->load('resourcePerson.resourcePersonProfile');

        // Validate service is active
        if (!$service->is_active) {
            return back()->with('error', 'This service is currently not available.');
        }

        // Validate professional is verified
        if ($service->resourcePerson->resourcePersonProfile->verification_status->value !== 'verified') {
            return back()->with('error', 'This professional is not yet verified.');
        }

        // Combine date and time
        $scheduledAt = Carbon::parse($validated['scheduled_date'] . ' ' . $validated['scheduled_time']);

        // Validate slot is still available
        if (!$this->isSlotAvailable($service->resource_person_id, $scheduledAt, $service->duration_minutes)) {
            return back()->with('error', 'This time slot is no longer available. Please select another time.');
        }

        // Create booking with pending status
        $booking = Booking::create([
            'patient_id' => Auth::id(),
            'resource_person_id' => $service->resource_person_id,
            'service_program_id' => $service->id,
            'scheduled_at' => $scheduledAt,
            'status' => BookingStatus::PENDING,
            'patient_notes' => $validated['notes'] ?? null,
        ]);

        // Redirect to checkout
        return redirect()->route('booking.checkout', $booking);
    }

    /**
     * Check if time slot is available
     */
    private function isSlotAvailable($resourcePersonId, $scheduledAt, $durationMinutes)
    {
        $slotEnd = $scheduledAt->copy()->addMinutes($durationMinutes);

        // Get all confirmed/pending bookings for this resource person
        $existingBookings = Booking::where('resource_person_id', $resourcePersonId)
            ->whereIn('status', [BookingStatus::PENDING, BookingStatus::CONFIRMED])
            ->with('serviceProgram')
            ->get();

        // Check for time conflicts
        foreach ($existingBookings as $booking) {
            $existingStart = $booking->scheduled_at;
            $existingEnd = $existingStart->copy()->addMinutes($booking->serviceProgram->duration_minutes);

            // Check if slots overlap
            if ($scheduledAt < $existingEnd && $slotEnd > $existingStart) {
                return false; // Conflict found
            }
        }

        return true; // No conflicts
    }

    /**
     * Show checkout page
     */
    public function checkout(Booking $booking)
    {
        // Authorize
        if ($booking->patient_id !== Auth::id()) {
            abort(403);
        }

        // Must be pending
        if ($booking->status !== BookingStatus::PENDING) {
            return redirect()->route('patient.bookings.show', $booking)
                ->with('info', 'This booking has already been processed.');
        }

        $booking->load(['serviceProgram', 'resourcePerson']);

        return view('patient.bookings.checkout', compact('booking'));
    }
}