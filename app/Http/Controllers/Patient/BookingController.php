<?php

namespace App\Http\Controllers\Patient;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\AvailabilitySlot;
use App\Models\Booking;
use App\Models\BookingReschedule;
use App\Models\Review;
use App\Models\ServiceProgram;
use App\Models\PlatformSetting;
use App\Notifications\BookingRescheduled;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $profile = $user->patientProfile;

        $upcomingBookings = Booking::where('patient_id', $user->id)
            ->whereIn('status', [BookingStatus::PENDING, BookingStatus::CONFIRMED])
            ->where('scheduled_at', '>=', now())
            ->with(['serviceProgram', 'resourcePerson'])
            ->orderBy('scheduled_at')
            ->get();

        $pastBookings = Booking::where('patient_id', $user->id)
            ->whereIn('status', [BookingStatus::COMPLETED, BookingStatus::CANCELLED, BookingStatus::NO_SHOW])
            ->orWhere(function ($query) use ($user) {
                $query->where('patient_id', $user->id)
                    ->where('scheduled_at', '<', now());
            })
            ->with(['serviceProgram', 'resourcePerson', 'review'])
            ->orderBy('scheduled_at', 'desc')
            ->get();

        return view('patient.bookings.index', compact('upcomingBookings', 'pastBookings'));
    }

    public function show(Booking $booking)
    {
        // Authorize: only the patient who made the booking can view it
        if ($booking->patient_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        $booking->load(['serviceProgram', 'resourcePerson', 'payment', 'review.replies.user']);

        return view('patient.bookings.show', compact('booking'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:service_programs,id',
            'scheduled_at' => 'required|date|after:now',
            'delivery_mode' => 'required|in:online,in_person,both',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();
        $profile = $user->patientProfile;
        $service = ServiceProgram::findOrFail($validated['service_id']);

        // Create booking within transaction
        $booking = DB::transaction(function () use ($user, $service, $validated) {
            return Booking::create([
                'patient_id' => $user->id,
                'resource_person_id' => $service->resource_person_id,
                'service_program_id' => $service->id,
                'scheduled_at' => $validated['scheduled_at'],
                'status' => BookingStatus::PENDING,
                'patient_notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()->route('patient.bookings.show', $booking)
            ->with('success', 'Booking request sent successfully! Waiting for confirmation.');
    }

    public function cancel(Booking $booking)
    {
        // Authorize
        if ($booking->patient_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        // Cannot cancel completed or cancelled bookings
        if (in_array($booking->status, [BookingStatus::COMPLETED, BookingStatus::CANCELLED])) {
            return back()->with('error', 'This booking cannot be cancelled.');
        }

        $scheduledAt = $booking->scheduled_at;

        // Check if within 24-hour cancellation window
        $hoursUntilBooking = \Carbon\Carbon::now()->diffInHours($scheduledAt, false);
        $isEligibleForRefund = $hoursUntilBooking >= 24;

        DB::transaction(function () use ($booking, $isEligibleForRefund) {
            // Update booking status
            $booking->update([
                'status' => BookingStatus::CANCELLED,
                'cancelled_at' => now(),
                'cancellation_reason' => request('reason'),
            ]);

            // Process refund if eligible and payment exists
            if ($isEligibleForRefund && $booking->payment && $booking->payment->status === 'completed') {
                try {
                    \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

                    $refund = \Stripe\Refund::create([
                        'payment_intent' => $booking->payment->stripe_payment_intent_id,
                        'amount' => round($booking->payment->amount * 100), // Full refund in cents
                        'reason' => 'requested_by_customer',
                        'metadata' => [
                            'booking_id' => $booking->id,
                        ],
                    ]);

                    // Update payment record
                    $booking->payment->update([
                        'status' => 'refunded',
                        'refunded_at' => now(),
                        'refund_amount' => $booking->payment->amount,
                        'refund_reason' => request('reason'),
                    ]);

                    \Illuminate\Support\Facades\Log::info('Booking cancelled with refund', [
                        'booking_id' => $booking->id,
                        'refund_id' => $refund->id,
                    ]);
                } catch (\Stripe\Exception\ApiErrorException $e) {
                    \Illuminate\Support\Facades\Log::error('Refund failed', [
                        'booking_id' => $booking->id,
                        'error' => $e->getMessage(),
                    ]);
                    throw $e;
                }
            }

            // Delete Google Calendar event if exists
            if ($booking->google_calendar_event_id) {
                try {
                    $client = new \Google_Client();
                    $client->setAuthConfig(config('services.google.credentials_path'));
                    $client->addScope(\Google\Service\Calendar::CALENDAR);
                    $accessToken = config('services.google.access_token');
                    if ($accessToken) {
                        $client->setAccessToken($accessToken);
                    }

                    $service = new \Google\Service\Calendar($client);
                    $calendarId = config('services.google.calendar_id', 'primary');
                    $service->events->delete($calendarId, $booking->google_calendar_event_id);
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::warning('Failed to delete Google Calendar event', [
                        'booking_id' => $booking->id,
                        'event_id' => $booking->google_calendar_event_id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        });

        $message = $isEligibleForRefund
            ? 'Booking cancelled successfully. Full refund will be processed within 5-10 business days.'
            : 'Booking cancelled. No refund available as cancellation is within 24 hours of scheduled time.';

        return redirect()->route('patient.bookings.index')
            ->with('success', $message);
    }

    public function showReschedule(Booking $booking)
    {
        // Authorize
        if ($booking->patient_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        // Can only reschedule confirmed bookings
        if ($booking->status !== BookingStatus::CONFIRMED) {
            return back()->with('error', 'Only confirmed bookings can be rescheduled.');
        }

        // Check if within reschedule window
        $rescheduleHours = PlatformSetting::get('reschedule_hours', 24);
        $hoursUntilBooking = \Carbon\Carbon::now()->diffInHours($booking->scheduled_at, false);

        if ($hoursUntilBooking < $rescheduleHours) {
            return back()->with('error', "Bookings can only be rescheduled at least {$rescheduleHours} hours in advance.");
        }

        $booking->load(['serviceProgram', 'resourcePerson']);

        // Get available time slots for the next 30 days (excluding current booking)
        $availableSlots = $this->getAvailableSlotsForReschedule(
            $booking->resource_person_id,
            $booking->serviceProgram->duration_minutes,
            $booking->id
        );

        return view('patient.bookings.reschedule', compact('booking', 'availableSlots'));
    }

    public function reschedule(Request $request, Booking $booking)
    {
        // Authorize
        if ($booking->patient_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        // Check if can reschedule
        if (!$booking->canReschedule()) {
            return back()->with('error', 'This booking cannot be rescheduled. It may have already been rescheduled once or is outside the reschedule window.');
        }

        $validated = $request->validate([
            'scheduled_date' => 'required|date|after:now',
            'scheduled_time' => 'required|string',
            'reason' => 'nullable|string|max:500',
        ]);

        // Check if within reschedule window
        $rescheduleHours = PlatformSetting::get('reschedule_hours', 24);
        $hoursUntilBooking = \Carbon\Carbon::now()->diffInHours($booking->scheduled_at, false);

        if ($hoursUntilBooking < $rescheduleHours) {
            return back()->with('error', "Bookings can only be rescheduled at least {$rescheduleHours} hours in advance.");
        }

        // Combine date and time
        $newScheduledAt = \Carbon\Carbon::parse($validated['scheduled_date'] . ' ' . $validated['scheduled_time']);

        // Ensure new time is in the future
        if ($newScheduledAt->isPast()) {
            return back()->with('error', 'The selected date and time must be in the future.');
        }

        // Validate the new slot is available (excluding current booking)
        if (!$this->isSlotAvailableForReschedule($booking->resource_person_id, $newScheduledAt, $booking->serviceProgram->duration_minutes, $booking->id)) {
            return back()->with('error', 'This time slot is no longer available. Please select another time.');
        }

        $oldScheduledAt = $booking->scheduled_at;

        DB::transaction(function () use ($booking, $newScheduledAt, $validated, $oldScheduledAt) {
            // Create reschedule record
            BookingReschedule::create([
                'booking_id' => $booking->id,
                'old_scheduled_at' => $oldScheduledAt,
                'new_scheduled_at' => $newScheduledAt,
                'reason' => $validated['reason'] ?? null,
                'initiated_by' => Auth::id(),
                'status' => 'approved',
            ]);

            // Update booking
            $booking->update([
                'scheduled_at' => $newScheduledAt,
            ]);

            // Notify the resource person (doctor)
            $booking->resourcePerson->notify(new BookingRescheduled(
                $booking,
                $oldScheduledAt,
                $validated['reason'] ?? null
            ));

            // Update Google Calendar event if exists
            if ($booking->google_calendar_event_id) {
                try {
                    $client = new \Google_Client();
                    $client->setAuthConfig(config('services.google.credentials_path'));
                    $client->addScope(\Google\Service\Calendar::CALENDAR);
                    $accessToken = config('services.google.access_token');
                    if ($accessToken) {
                        $client->setAccessToken($accessToken);
                    }

                    $service = new \Google\Service\Calendar($client);
                    $calendarId = config('services.google.calendar_id', 'primary');

                    $event = $service->events->get($calendarId, $booking->google_calendar_event_id);
                    $event->setStart(new \Google\Service\Calendar\EventDateTime([
                        'dateTime' => $newScheduledAt->toRfc3339String(),
                    ]));
                    $event->setEnd(new \Google\Service\Calendar\EventDateTime([
                        'dateTime' => $newScheduledAt->copy()->addMinutes($booking->serviceProgram->duration_minutes)->toRfc3339String(),
                    ]));

                    $service->events->update($calendarId, $booking->google_calendar_event_id, $event);
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::warning('Failed to update Google Calendar event', [
                        'booking_id' => $booking->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        });

        return redirect()->route('patient.bookings.show', $booking)
            ->with('success', 'Booking rescheduled successfully!');
    }

    /**
     * Get available time slots for rescheduling (excluding the current booking)
     */
    private function getAvailableSlotsForReschedule($resourcePersonId, $durationMinutes, $excludeBookingId, $days = 30)
    {
        $slots = [];
        $now = \Carbon\Carbon::now();

        // Get professional's weekly availability
        $weeklySlots = AvailabilitySlot::where('resource_person_id', $resourcePersonId)
            ->get();

        // If professional has no availability slots defined, return empty
        if ($weeklySlots->isEmpty()) {
            return $slots;
        }

        $weeklySlots = $weeklySlots->groupBy('day_of_week');

        // Get availability exceptions (days marked as unavailable)
        $exceptions = \App\Models\AvailabilityException::where('resource_person_id', $resourcePersonId)
            ->where('exception_date', '>=', $now->format('Y-m-d'))
            ->where('exception_date', '<=', $now->copy()->addDays($days)->format('Y-m-d'))
            ->get()
            ->keyBy(function ($exception) {
                return $exception->exception_date->format('Y-m-d');
            });

        // Get existing bookings (excluding the one being rescheduled)
        $existingBookings = Booking::where('resource_person_id', $resourcePersonId)
            ->whereIn('status', [BookingStatus::PENDING, BookingStatus::CONFIRMED])
            ->where('id', '!=', $excludeBookingId)
            ->where('scheduled_at', '>=', $now)
            ->where('scheduled_at', '<=', $now->copy()->addDays($days))
            ->with('serviceProgram')
            ->get();

        // Generate slots for next 30 days
        for ($i = 0; $i < $days; $i++) {
            $date = $now->copy()->addDays($i);
            $dayOfWeek = $date->dayOfWeek; // 0 = Sunday, 6 = Saturday
            $dateKey = $date->format('Y-m-d');

            // Check if this day has an exception (unavailable)
            if (isset($exceptions[$dateKey]) && $exceptions[$dateKey]->type === 'unavailable') {
                continue; // Skip this entire day
            }

            if (!isset($weeklySlots[$dayOfWeek])) {
                continue; // No availability for this day
            }

            foreach ($weeklySlots[$dayOfWeek] as $slot) {
                // Use custom hours if exception exists for this day
                if (isset($exceptions[$dateKey]) && $exceptions[$dateKey]->type === 'custom_hours') {
                    $slotStart = \Carbon\Carbon::parse($dateKey . ' ' . $exceptions[$dateKey]->start_time);
                    $slotEnd = \Carbon\Carbon::parse($dateKey . ' ' . $exceptions[$dateKey]->end_time);
                } else {
                    // Create time slots from start to end time
                    $slotStart = \Carbon\Carbon::parse($dateKey . ' ' . $slot->start_time);
                    $slotEnd = \Carbon\Carbon::parse($dateKey . ' ' . $slot->end_time);
                }

                while ($slotStart->copy()->addMinutes($durationMinutes) <= $slotEnd) {
                    // Skip if in the past
                    if ($slotStart < $now) {
                        $slotStart->addMinutes(30);
                        continue;
                    }

                    // Check if this slot conflicts with existing bookings
                    $hasConflict = $existingBookings->contains(function ($booking) use ($slotStart, $durationMinutes) {
                        $bookingStart = \Carbon\Carbon::parse($booking->scheduled_at);
                        $bookingEnd = $bookingStart->copy()->addMinutes($booking->serviceProgram->duration_minutes);
                        $slotEnd = $slotStart->copy()->addMinutes($durationMinutes);

                        return ($slotStart >= $bookingStart && $slotStart < $bookingEnd) ||
                               ($slotEnd > $bookingStart && $slotEnd <= $bookingEnd) ||
                               ($slotStart <= $bookingStart && $slotEnd >= $bookingEnd);
                    });

                    if (!$hasConflict) {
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
     * Check if time slot is available for rescheduling (excluding current booking)
     */
    private function isSlotAvailableForReschedule($resourcePersonId, $scheduledAt, $durationMinutes, $excludeBookingId)
    {
        $slotEnd = $scheduledAt->copy()->addMinutes($durationMinutes);

        // Get all confirmed/pending bookings for this resource person (excluding current)
        $existingBookings = Booking::where('resource_person_id', $resourcePersonId)
            ->whereIn('status', [BookingStatus::PENDING, BookingStatus::CONFIRMED])
            ->where('id', '!=', $excludeBookingId)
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

    public function showReview(Booking $booking)
    {
        // Authorize
        if ($booking->patient_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        // Can only review completed bookings
        if ($booking->status !== BookingStatus::COMPLETED) {
            return back()->with('error', 'Only completed sessions can be reviewed.');
        }

        // Check if already reviewed
        $existingReview = Review::where('booking_id', $booking->id)->first();
        if ($existingReview) {
            return back()->with('error', 'You have already reviewed this session.');
        }

        $booking->load(['serviceProgram', 'resourcePerson']);

        return view('patient.bookings.review', compact('booking'));
    }

    public function storeReview(Request $request, Booking $booking)
    {
        // Authorize
        if ($booking->patient_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        // Can only review completed bookings
        if ($booking->status !== BookingStatus::COMPLETED) {
            return back()->with('error', 'Only completed sessions can be reviewed.');
        }

        // Check if already reviewed
        $existingReview = Review::where('booking_id', $booking->id)->first();
        if ($existingReview) {
            return back()->with('error', 'You have already reviewed this session.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Review::create([
            'booking_id' => $booking->id,
            'patient_id' => Auth::id(),
            'resource_person_id' => $booking->resource_person_id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('patient.bookings.show', $booking)
            ->with('success', 'Thank you for your review! It will be published after moderation.');
    }
}
