<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingRescheduled extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Booking $booking,
        public \Carbon\Carbon $oldScheduledAt,
        public ?string $reason = null
    ) {}

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('Booking Rescheduled - ' . $this->booking->patient->name)
            ->greeting('Hello Dr. ' . $notifiable->name . ',')
            ->line('A patient has rescheduled their booking with you.')
            ->line('**Patient:** ' . $this->booking->patient->name)
            ->line('**Service:** ' . $this->booking->serviceProgram->title)
            ->line('**Previous Time:** ' . $this->oldScheduledAt->format('l, F j, Y \a\t g:i A'))
            ->line('**New Time:** ' . $this->booking->scheduled_at->format('l, F j, Y \a\t g:i A'));

        if ($this->reason) {
            $mail->line('**Reason:** ' . $this->reason);
        }

        $mail->action('View Booking Details', route('resource-person.bookings.show', $this->booking))
            ->line('Please check your calendar for the updated appointment time.');

        return $mail;
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'booking_id' => $this->booking->id,
            'patient_name' => $this->booking->patient->name,
            'service_title' => $this->booking->serviceProgram->title,
            'old_scheduled_at' => $this->oldScheduledAt->toDateTimeString(),
            'new_scheduled_at' => $this->booking->scheduled_at->toDateTimeString(),
            'reason' => $this->reason,
            'message' => $this->booking->patient->name . ' has rescheduled their ' . $this->booking->serviceProgram->title . ' session from ' .
                         $this->oldScheduledAt->format('M j, Y g:i A') . ' to ' .
                         $this->booking->scheduled_at->format('M j, Y g:i A'),
        ];
    }
}
