<?php

namespace App\Console\Commands;

use App\Models\VerificationDocument;
use App\Models\User;
use App\Notifications\LicenseExpiring;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;
use Symfony\Component\Console\Command\Command as SymfonyCommand;

class CheckExpiringLicenses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'licenses:check-expiring';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for expiring licenses and send notifications';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expiring licenses...');

        // Get documents expiring within 30 days
        $expiringDocuments = VerificationDocument::expiringSoon()->get();

        if ($expiringDocuments->isEmpty()) {
            $this->info('No expiring licenses found.');
            return SymfonyCommand::SUCCESS;
        }

        $count = 0;
        foreach ($expiringDocuments as $document) {
            $resourcePerson = $document->resourcePersonProfile->user;

            // Notify the resource person
            $resourcePerson->notify(new LicenseExpiring($document));

            // Notify admins
            $admins = User::whereHas('roles', function($q) {
                $q->where('name', 'admin');
            })->get();

            Notification::send($admins, new LicenseExpiring($document));

            // Mark reminder as sent
            $document->update(['reminder_sent_at' => now()]);

            $count++;
            $this->info("Notification sent for {$document->type->label()} (ID: {$document->id})");
        }

        $this->info("Total notifications sent: {$count}");
        return SymfonyCommand::SUCCESS;
    }
}
