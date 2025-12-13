<?php

namespace App\Notifications;

use App\Models\Prescription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PrescriptionReady extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Prescription $prescription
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
        return (new MailMessage)
            ->subject('Your Prescription is Ready')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Your prescription from Dr. ' . $this->prescription->doctor->name . ' is now ready.')
            ->line('Prescription Code: ' . $this->prescription->prescription_code)
            ->line('Issued on: ' . $this->prescription->issued_at->format('F d, Y'))
            ->action('View Prescription', route('patient.prescriptions.show', $this->prescription))
            ->line('You can download the prescription PDF from your account.')
            ->line('Thank you for using MindCare!');
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'prescription_id' => $this->prescription->id,
            'prescription_code' => $this->prescription->prescription_code,
            'doctor_name' => $this->prescription->doctor->name,
            'issued_at' => $this->prescription->issued_at->toDateTimeString(),
            'message' => 'Your prescription from Dr. ' . $this->prescription->doctor->name . ' is ready to download.',
        ];
    }
}
