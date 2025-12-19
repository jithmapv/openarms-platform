<?php

namespace App\Console\Commands;

use App\Jobs\GeneratePrescriptionPdf;
use App\Models\Prescription;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Console\Command\Command as SymfonyCommand;

class TestPrescriptionPdf extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'prescription:test-pdf {prescription_id?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test prescription PDF generation';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        // Get prescription ID from argument or find the latest one
        $prescriptionId = $this->argument('prescription_id');

        if ($prescriptionId) {
            $prescription = Prescription::find($prescriptionId);
            if (!$prescription) {
                $this->error("Prescription with ID {$prescriptionId} not found.");
                return SymfonyCommand::FAILURE;
            }
        } else {
            $prescription = Prescription::latest()->first();
            if (!$prescription) {
                $this->error('No prescriptions found in the database.');
                $this->info('Run: php artisan db:seed --class=PrescriptionSeeder');
                return SymfonyCommand::FAILURE;
            }
        }

        $this->info("Testing PDF generation for prescription: {$prescription->prescription_code}");
        $this->info("Patient: {$prescription->patient->name}");
        $this->info("Doctor: {$prescription->doctor->name}");

        try {
            // Dispatch the job synchronously for testing
            GeneratePrescriptionPdf::dispatchSync($prescription);

            // Refresh to get updated data
            $prescription->refresh();

            if ($prescription->pdf_path) {
                $this->info("✓ PDF generated successfully!");
                $this->info("  Path: {$prescription->pdf_path}");
                $this->info("  Full path: " . storage_path("app/{$prescription->pdf_path}"));

                // Check if file exists
                if (Storage::exists($prescription->pdf_path)) {
                    $fileSize = Storage::size($prescription->pdf_path);
                    $this->info("  File size: " . number_format($fileSize / 1024, 2) . " KB");
                } else {
                    $this->warn("  Warning: File does not exist in storage!");
                }
            } else {
                $this->warn("PDF path not set in database.");
            }

            return SymfonyCommand::SUCCESS;

        } catch (\Exception $e) {
            $this->error("Failed to generate PDF: " . $e->getMessage());
            $this->error("Stack trace:");
            $this->line($e->getTraceAsString());
            return SymfonyCommand::FAILURE;
        }
    }
}
