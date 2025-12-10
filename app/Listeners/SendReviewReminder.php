<?php

namespace App\Listeners;

use App\Events\BookingCompleted;
use App\Models\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendReviewReminder implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(BookingCompleted $event): void
    {
        $booking = $event->booking;
        $patient = $booking->patient;

        // Create in-app notification
        Notification::create([
            'user_id' => $patient->id,
            'type' => 'review_reminder',
            'title' => 'Rate Your Session',
            'message' => "How was your session with {$booking->resourcePerson->name}? Share your experience!",
            'data' => json_encode([
                'booking_id' => $booking->id,
                'action_url' => route('patient.bookings.review.create', $booking),
            ]),
        ]);

        // TODO: Send email notification
        // Mail::to($patient->email)->send(new ReviewReminderMail($booking));
    }
}
