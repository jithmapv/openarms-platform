<?php

namespace App\Console\Commands;

use App\Models\ResourcePersonProfile;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Command\Command as SymfonyCommand;

class CheckVerificationStatuses extends Command
{
    protected $signature = 'verification:check-statuses';
    protected $description = 'Check all verification_status values in the database';

    public function handle()
    {
        $this->info('Checking verification_status values...');
        $this->newLine();

        // Get distinct values from database
        $statuses = DB::table('resource_person_profiles')
            ->select('verification_status', DB::raw('count(*) as count'))
            ->groupBy('verification_status')
            ->get();

        $this->table(
            ['Status', 'Count'],
            $statuses->map(fn($s) => [$s->verification_status ?? 'NULL', $s->count])
        );

        $this->newLine();
        $this->info('Testing enum casting...');

        try {
            $profiles = ResourcePersonProfile::limit(10)->get();
            $this->info("✓ Successfully loaded {$profiles->count()} profiles without enum errors");

            foreach ($profiles as $profile) {
                $this->line("  Profile #{$profile->id}: {$profile->verification_status->value} ({$profile->verification_status->label()})");
            }
        } catch (\Exception $e) {
            $this->error("✗ Enum casting error: " . $e->getMessage());
            return SymfonyCommand::FAILURE;
        }

        $this->newLine();
        $this->info('All checks passed! ✓');
        return SymfonyCommand::SUCCESS;
    }
}
