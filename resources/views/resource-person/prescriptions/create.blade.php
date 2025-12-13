@extends('layouts.app')

@section('title', 'Create Prescription')

@section('content')
<div class="container" style="padding: 40px 0; max-width: 900px;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px;">
        <div>
            <h1 style="font-size: 28px; font-weight: bold; color: #111827; margin-bottom: 8px;">Create Prescription</h1>
            <p style="color: #6b7280;">For booking #{{ $booking->id }} - {{ $booking->patient->name }}</p>
        </div>
        <a href="{{ route('resource-person.bookings.show', $booking) }}" class="btn btn-secondary">
            Cancel
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom: 24px;">
            <strong>Please fix the following errors:</strong>
            <ul style="margin: 10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('resource-person.prescriptions.store', $booking) }}" method="POST" id="prescriptionForm">
        @csrf

        <!-- Session Information -->
        <div class="card" style="margin-bottom: 24px; background: #f9fafb;">
            <h2 style="font-size: 18px; font-weight: bold; color: #111827; margin-bottom: 16px;">Session Information</h2>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 4px;">Patient</label>
                    <p style="color: #111827; font-weight: 500;">{{ $booking->patient->name }}</p>
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 4px;">Service</label>
                    <p style="color: #111827; font-weight: 500;">{{ $booking->serviceProgram->title }}</p>
                </div>
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 4px;">Session Date</label>
                    <p style="color: #111827; font-weight: 500;">{{ $booking->scheduled_at->format('M d, Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Clinical Information -->
        <div class="card" style="margin-bottom: 24px;">
            <h2 style="font-size: 18px; font-weight: bold; color: #111827; margin-bottom: 16px;">Clinical Information</h2>

            <div style="margin-bottom: 20px;">
                <label for="diagnosis" style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                    Diagnosis
                </label>
                <textarea name="diagnosis" id="diagnosis" rows="3"
                          class="form-control"
                          placeholder="Enter primary diagnosis..."
                          style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;">{{ old('diagnosis') }}</textarea>
                @error('diagnosis')
                    <p style="color: #ef4444; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label for="notes" style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                    Clinical Notes
                </label>
                <textarea name="notes" id="notes" rows="4"
                          class="form-control"
                          placeholder="Additional clinical observations, patient history, etc..."
                          style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;">{{ old('notes') }}</textarea>
                @error('notes')
                    <p style="color: #ef4444; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label for="follow_up_instructions" style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                    Follow-up Instructions
                </label>
                <textarea name="follow_up_instructions" id="follow_up_instructions" rows="3"
                          class="form-control"
                          placeholder="When to follow up, what to monitor, etc..."
                          style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;">{{ old('follow_up_instructions') }}</textarea>
                @error('follow_up_instructions')
                    <p style="color: #ef4444; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="expires_at" style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                    Expiration Date (Optional)
                </label>
                <input type="date" name="expires_at" id="expires_at"
                       class="form-control"
                       value="{{ old('expires_at', now()->addMonths(3)->format('Y-m-d')) }}"
                       min="{{ now()->addDay()->format('Y-m-d') }}"
                       style="padding: 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;">
                @error('expires_at')
                    <p style="color: #ef4444; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Medications -->
        <div class="card" style="margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h2 style="font-size: 18px; font-weight: bold; color: #111827; margin: 0;">Medications</h2>
                <button type="button" onclick="addMedication()" class="btn btn-primary" style="padding: 8px 16px; font-size: 14px;">
                    + Add Medication
                </button>
            </div>

            <div id="medications-container">
                <!-- Medications will be added here -->
            </div>

            @error('items')
                <p style="color: #ef4444; font-size: 13px; margin-top: 10px;">{{ $message }}</p>
            @enderror
        </div>

        <!-- Actions -->
        <div style="display: flex; gap: 12px; justify-content: flex-end;">
            <a href="{{ route('resource-person.bookings.show', $booking) }}" class="btn btn-secondary">
                Cancel
            </a>
            <button type="submit" class="btn btn-primary">
                Create Prescription
            </button>
        </div>
    </form>
</div>

<style>
.card {
    background: white;
    border-radius: 8px;
    padding: 24px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s;
    display: inline-block;
}

.btn-primary {
    background-color: var(--primary);
    color: white;
}

.btn-primary:hover {
    background-color: #059669;
}

.btn-secondary {
    background-color: #e5e7eb;
    color: #374151;
}

.btn-secondary:hover {
    background-color: #d1d5db;
}

.btn-danger {
    background-color: #ef4444;
    color: white;
    padding: 6px 12px;
    font-size: 13px;
}

.btn-danger:hover {
    background-color: #dc2626;
}

.alert {
    padding: 16px 20px;
    border-radius: 6px;
    font-weight: 500;
}

.alert-danger {
    background-color: #fee2e2;
    color: #991b1b;
    border: 1px solid #fca5a5;
}

.form-control:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}

.medication-item {
    padding: 20px;
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    margin-bottom: 16px;
    position: relative;
}

.medication-item:last-child {
    margin-bottom: 0;
}
</style>

<script>
let medicationCount = 0;

// Add first medication on page load
document.addEventListener('DOMContentLoaded', function() {
    addMedication();
});

function addMedication() {
    const container = document.getElementById('medications-container');
    const index = medicationCount++;

    const medicationHtml = `
        <div class="medication-item" id="medication-${index}">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h3 style="font-size: 16px; font-weight: 600; color: #111827; margin: 0;">Medication ${index + 1}</h3>
                <button type="button" onclick="removeMedication(${index})" class="btn btn-danger" style="padding: 6px 12px; font-size: 13px;">
                    Remove
                </button>
            </div>

            <div style="display: grid; gap: 16px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                        Drug Name <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" name="items[${index}][drug_name]" required
                           class="form-control"
                           placeholder="e.g., Sertraline (Zoloft)"
                           style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;">
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 16px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                            Dosage <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="text" name="items[${index}][dosage]" required
                               class="form-control"
                               placeholder="e.g., 50mg"
                               style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;">
                    </div>

                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                            Frequency <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="text" name="items[${index}][frequency]" required
                               class="form-control"
                               placeholder="e.g., Once daily"
                               style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;">
                    </div>

                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                            Duration <span style="color: #ef4444;">*</span>
                        </label>
                        <input type="text" name="items[${index}][duration]" required
                               class="form-control"
                               placeholder="e.g., 30 days"
                               style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;">
                    </div>
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">
                        Special Instructions / Notes
                    </label>
                    <textarea name="items[${index}][notes]" rows="2"
                              class="form-control"
                              placeholder="e.g., Take with food. May cause drowsiness."
                              style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;"></textarea>
                </div>
            </div>
        </div>
    `;

    container.insertAdjacentHTML('beforeend', medicationHtml);
}

function removeMedication(index) {
    const element = document.getElementById(`medication-${index}`);
    if (element) {
        element.remove();
        // Renumber remaining medications
        updateMedicationNumbers();
    }
}

function updateMedicationNumbers() {
    const medications = document.querySelectorAll('.medication-item');
    medications.forEach((med, idx) => {
        const header = med.querySelector('h3');
        if (header) {
            header.textContent = `Medication ${idx + 1}`;
        }
    });
}
</script>
@endsection
