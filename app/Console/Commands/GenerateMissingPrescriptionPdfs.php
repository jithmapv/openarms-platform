<?php

namespace App\Console\Commands;

use App\Jobs\GeneratePrescriptionPdf;
use App\Models\Prescription;
use Illuminate\Console\Command;

class GenerateMissingPrescriptionPdfs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'prescriptions:generate-missing-pdfs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate PDFs for prescriptions that don\'t have them yet';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $prescriptions = Prescription::whereNull('pdf_path')
            ->where('status', 'issued')
            ->with(['patient', 'doctor', 'items'])
            ->get();

        if ($prescriptions->isEmpty()) {
            $this->info('No prescriptions without PDFs found.');
            return 0;
        }

        $this->info("Found {$prescriptions->count()} prescription(s) without PDFs.");

        $bar = $this->output->createProgressBar($prescriptions->count());
        $bar->start();

        foreach ($prescriptions as $prescription) {
            try {
                GeneratePrescriptionPdf::dispatchSync($prescription);
                $this->newLine();
                $this->info("✓ Generated PDF for {$prescription->prescription_code}");
                $bar->advance();
            } catch (\Exception $e) {
                $this->newLine();
                $this->error("✗ Failed to generate PDF for {$prescription->prescription_code}: {$e->getMessage()}");
                $bar->advance();
            }
        }

        $bar->finish();
        $this->newLine();
        $this->info('PDF generation complete!');

        return 0;
    }
}
