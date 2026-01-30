<?php

namespace App\Jobs;

use App\Models\Prescription;
use App\Notifications\PrescriptionReady;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class GeneratePrescriptionPdf implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Prescription $prescription
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Load relationships
        $this->prescription->load([
            'patient.patientProfile',
            'doctor.resourcePersonProfile',
            'booking.serviceProgram',
            'items'
        ]);

        DB::transaction(function () {
            // Generate PDF
            $pdf = Pdf::loadView('prescriptions.pdf', [
                'prescription' => $this->prescription,
            ]);

            // Set paper size and orientation
            $pdf->setPaper('a4', 'portrait');

            // Generate file path
            $path = 'prescriptions/' . $this->prescription->prescription_code . '.pdf';

            // Save PDF to storage
            Storage::put($path, $pdf->output());

            // Update prescription with PDF path
            $this->prescription->update(['pdf_path' => $path]);

            // Notify patient that prescription is ready
            $this->prescription->patient->notify(new PrescriptionReady($this->prescription));
        });
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Failed to generate prescription PDF', [
            'prescription_id' => $this->prescription->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
