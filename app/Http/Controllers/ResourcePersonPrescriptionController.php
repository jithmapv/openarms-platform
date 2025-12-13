<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePrescriptionRequest;
use App\Jobs\GeneratePrescriptionPdf;
use App\Models\Booking;
use App\Models\Prescription;
use App\Enums\BookingStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ResourcePersonPrescriptionController extends Controller
{
    /**
     * Display a listing of prescriptions created by the doctor.
     */
    public function index(Request $request)
    {
        $prescriptions = Prescription::where('resource_person_id', $request->user()->id)
            ->with(['patient', 'booking.serviceProgram', 'items'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('resource-person.prescriptions.index', compact('prescriptions'));
    }

    /**
     * Show the form for creating a new prescription.
     */
    public function create(Booking $booking, Request $request)
    {
        // Check if user can prescribe
        if (!$request->user()->resourcePersonProfile?->can_prescribe) {
            abort(403, 'You do not have permission to create prescriptions.');
        }

        // Check if booking belongs to this doctor
        if ($booking->resource_person_id !== $request->user()->id) {
            abort(403, 'This booking does not belong to you.');
        }

        // Check if booking is completed
        if ($booking->status !== BookingStatus::COMPLETED) {
            abort(403, 'Prescriptions can only be created for completed bookings.');
        }

        // Check if prescription already exists
        if ($booking->prescription()->exists()) {
            return redirect()
                ->route('resource-person.bookings.show', $booking)
                ->with('error', 'A prescription already exists for this booking.');
        }

        return view('resource-person.prescriptions.create', compact('booking'));
    }

    /**
     * Store a newly created prescription.
     */
    public function store(StorePrescriptionRequest $request, Booking $booking)
    {
        // Check if user can prescribe
        if (!$request->user()->resourcePersonProfile?->can_prescribe) {
            abort(403, 'You do not have permission to create prescriptions.');
        }

        // Check if booking belongs to this doctor
        if ($booking->resource_person_id !== $request->user()->id) {
            abort(403, 'This booking does not belong to you.');
        }

        // Check if booking is completed
        if ($booking->status !== BookingStatus::COMPLETED) {
            abort(403, 'Prescriptions can only be created for completed bookings.');
        }

        // Check if prescription already exists
        if ($booking->prescription()->exists()) {
            return redirect()
                ->route('resource-person.bookings.show', $booking)
                ->with('error', 'A prescription already exists for this booking.');
        }

        // Create prescription
        $prescription = Prescription::create([
            'booking_id' => $booking->id,
            'patient_id' => $booking->patient_id,
            'resource_person_id' => $request->user()->id,
            'data' => [
                'diagnosis' => $request->diagnosis,
                'notes' => $request->notes,
                'follow_up_instructions' => $request->follow_up_instructions,
                'patient_name' => $booking->patient->name,
                'patient_dob' => $booking->patient->patientProfile?->date_of_birth,
            ],
            'expires_at' => $request->expires_at,
        ]);

        // Create prescription items
        foreach ($request->items as $item) {
            $prescription->items()->create([
                'drug_name' => $item['drug_name'],
                'dosage' => $item['dosage'],
                'frequency' => $item['frequency'],
                'duration' => $item['duration'],
                'notes' => $item['notes'] ?? null,
            ]);
        }

        // Dispatch job to generate PDF
        GeneratePrescriptionPdf::dispatch($prescription);

        return redirect()
            ->route('resource-person.bookings.show', $booking)
            ->with('success', 'Prescription created successfully. PDF is being generated.');
    }

    /**
     * Display the specified prescription.
     */
    public function show(Prescription $prescription, Request $request)
    {
        Gate::authorize('view', $prescription);

        $prescription->load(['patient', 'doctor', 'booking', 'items']);

        return view('resource-person.prescriptions.show', compact('prescription'));
    }

    /**
     * Revoke the specified prescription.
     */
    public function revoke(Prescription $prescription, Request $request)
    {
        Gate::authorize('revoke', $prescription);

        $prescription->revoke();

        return redirect()
            ->back()
            ->with('success', 'Prescription has been revoked successfully.');
    }
}
