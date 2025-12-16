<?php

namespace App\Notifications;

use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReportResolved extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Report $report,
        public string $outcome // 'resolved' or 'dismissed'
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $title = $this->outcome === 'resolved'
            ? 'Your Report Has Been Resolved'
            : 'Report Status Update';

        $message = $this->outcome === 'resolved'
            ? 'Thank you for bringing this matter to our attention. Our moderation team has reviewed your report and taken appropriate action.'
            : 'Thank you for your report. After careful review, our team has determined that no action is required at this time.';

        return (new MailMessage)
            ->subject($title)
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line($message)
            ->line('Report ID: #' . $this->report->id)
            ->line('Report Type: ' . ucfirst(str_replace('_', ' ', $this->report->report_type)))
            ->action('View Your Reports', route('reports.index'))
            ->line('If you have any questions or concerns, please don\'t hesitate to contact our support team.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'report_id' => $this->report->id,
            'outcome' => $this->outcome,
            'message' => $this->outcome === 'resolved'
                ? 'Your report has been reviewed and resolved by our moderation team.'
                : 'Your report has been reviewed. No action was required.',
        ];
    }
}
