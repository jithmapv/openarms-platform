<?php

namespace App\Notifications;

use App\Models\VerificationDocument;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LicenseExpiring extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public VerificationDocument $document
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $daysUntilExpiry = now()->diffInDays($this->document->end_date);

        return (new MailMessage)
            ->subject('License Expiring Soon')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Your ' . $this->document->type->label() . ' is expiring soon.')
            ->line('Expiry Date: ' . $this->document->end_date->format('F j, Y'))
            ->line('Days remaining: ' . $daysUntilExpiry)
            ->action('Update License', url('/resource-person/profile/documents'))
            ->line('Please upload a renewed license document to maintain your verified status.');
    }

    public function toArray($notifiable): array
    {
        return [
            'document_id' => $this->document->id,
            'document_type' => $this->document->type->value,
            'document_label' => $this->document->type->label(),
            'expiry_date' => $this->document->end_date->format('Y-m-d'),
            'days_until_expiry' => now()->diffInDays($this->document->end_date),
            'message' => 'Your ' . $this->document->type->label() . ' is expiring soon.',
        ];
    }
}
