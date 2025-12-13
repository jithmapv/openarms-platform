<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PatientPrescriptionController extends Controller
{
    /**
     * Display a listing of prescriptions for the patient.
     */
    public function index(Request $request)
    {
        $prescriptions = Prescription::where('patient_id', $request->user()->id)
            ->with(['doctor.resourcePersonProfile', 'booking.serviceProgram', 'items'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('patient.prescriptions.index', compact('prescriptions'));
    }

    /**
     * Display the specified prescription.
     */
    public function show(Prescription $prescription, Request $request)
    {
        Gate::authorize('view', $prescription);

        $prescription->load(['doctor.resourcePersonProfile', 'booking', 'items']);

        return view('patient.prescriptions.show', compact('prescription'));
    }

    /**
     * Download the prescription PDF.
     */
    public function download(Prescription $prescription, Request $request)
    {
        Gate::authorize('download', $prescription);

        if (!$prescription->pdf_path || !Storage::exists($prescription->pdf_path)) {
            return redirect()
                ->back()
                ->with('error', 'Prescription PDF is not yet available. Please try again later.');
        }

        return Storage::download(
            $prescription->pdf_path,
            'prescription-' . $prescription->prescription_code . '.pdf'
        );
    }
}
