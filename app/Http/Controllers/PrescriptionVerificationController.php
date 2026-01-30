<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use Illuminate\Http\Request;

class PrescriptionVerificationController extends Controller
{
    /**
     * Show the prescription verification form.
     */
    public function showForm()
    {
        return view('prescriptions.verify-form');
    }

    /**
     * Verify a prescription by its verification code.
     */
    public function verify(string $code)
    {
        $prescription = Prescription::where('verification_code', $code)
            ->with(['doctor.resourcePersonProfile', 'patient'])
            ->first();

        if (!$prescription) {
            return view('prescriptions.verify', [
                'found' => false,
                'message' => 'Invalid verification code. This prescription does not exist.',
            ]);
        }

        // Check if expired
        if ($prescription->isExpired()) {
            $prescription->markAsExpired();
        }

        return view('prescriptions.verify', [
            'found' => true,
            'prescription' => $prescription,
            'isValid' => $prescription->isValid(),
        ]);
    }

    /**
     * Verify by prescription code (alternative method)
     */
    public function verifyByCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $prescription = Prescription::where('prescription_code', $request->code)
            ->orWhere('verification_code', $request->code)
            ->with(['doctor.resourcePersonProfile', 'patient'])
            ->first();

        if (!$prescription) {
            return back()->with('error', 'Invalid prescription code.');
        }

        return redirect()->route('prescriptions.verify', $prescription->verification_code);
    }
}
