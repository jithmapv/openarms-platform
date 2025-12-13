<?php

namespace App\Console\Commands;

use App\Models\Prescription;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Symfony\Component\Console\Command\Command as SymfonyCommand;

class ExpirePrescriptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'prescriptions:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark expired prescriptions as expired';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Checking for expired prescriptions...');

        $expiredCount = Prescription::where('status', 'issued')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', Carbon::now())
            ->update(['status' => 'expired']);

        $this->info("Marked {$expiredCount} prescription(s) as expired.");

        return SymfonyCommand::SUCCESS;
    }
}
