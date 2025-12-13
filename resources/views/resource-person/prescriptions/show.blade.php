@extends('layouts.app')

@section('title', 'Prescription Details')

@section('content')
<div class="container" style="padding: 40px 0; max-width: 900px;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 style="font-size: 28px; font-weight: bold; color: #111827; margin-bottom: 8px;">
                Prescription {{ $prescription->prescription_code }}
            </h1>
            <p style="color: #6b7280;">Issued on {{ $prescription->issued_at->format('F j, Y \a\t g:i A') }}</p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            @if($prescription->pdf_path)
                <a href="{{ route('patient.prescriptions.download', $prescription) }}"
                   class="btn btn-primary">
                    📥 Download PDF
                </a>
            @endif
            <a href="{{ route('resource-person.prescriptions.index') }}" class="btn btn-secondary">
                Back to Prescriptions
            </a>
        </div>
    </div>

    <!-- Status Badge -->
    <div style="margin-bottom: 24px;">
        <span style="display: inline-flex; align-items: center; padding: 8px 16px; border-radius: 20px; font-size: 14px; font-weight: 600;
            @if($prescription->status === 'issued')
                background: #d1fae5; color: #065f46; border: 1px solid var(--primary);
            @elseif($prescription->status === 'revoked')
                background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5;
            @else
                background: #fef3c7; color: #92400e; border: 1px solid #fbbf24;
            @endif
        ">
            {{ ucfirst($prescription->status) }}
        </span>

        @if($prescription->expires_at)
            <span style="display: inline-flex; align-items: center; padding: 8px 16px; border-radius: 20px; font-size: 14px; font-weight: 600; background: #f3f4f6; color: #374151; border: 1px solid #d1d5db; margin-left: 10px;">
                Expires: {{ $prescription->expires_at->format('M d, Y') }}
            </span>
        @endif
    </div>

    <!-- Actions -->
    @if($prescription->status === 'issued')
        <div style="margin-bottom: 24px;">
            <form action="{{ route('resource-person.prescriptions.revoke', $prescription) }}"
                  method="POST"
                  onsubmit="return confirm('Are you sure you want to revoke this prescription? This action cannot be undone.');">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-danger">
                    Revoke Prescription
                </button>
            </form>
        </div>
    @endif

    <!-- Prescription Information -->
    <div class="card" style="margin-bottom: 24px;">
        <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 20px;">Prescription Details</h2>

        <div style="display: grid; gap: 20px;">
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Prescription Code</label>
                <p style="color: #111827; font-weight: 600; font-family: monospace; font-size: 16px;">{{ $prescription->prescription_code }}</p>
            </div>

            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Verification Code</label>
                <p style="color: #111827; font-weight: 600; font-family: monospace; font-size: 16px;">{{ $prescription->verification_code }}</p>
            </div>
        </div>
    </div>

    <!-- Patient Information -->
    <div class="card" style="margin-bottom: 24px;">
        <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 20px;">Patient Information</h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Name</label>
                <p style="color: #111827; font-weight: 500;">{{ $prescription->patient->name }}</p>
            </div>

            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Email</label>
                <p style="color: #111827; font-weight: 500;">{{ $prescription->patient->email }}</p>
            </div>

            @if($prescription->booking)
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Session</label>
                    <p style="color: #111827; font-weight: 500;">
                        <a href="{{ route('resource-person.bookings.show', $prescription->booking) }}" style="color: var(--primary); text-decoration: none;">
                            {{ $prescription->booking->serviceProgram->title ?? 'View Booking' }}
                        </a>
                    </p>
                </div>
            @endif
        </div>
    </div>

    <!-- Clinical Information -->
    @if(isset($prescription->data['diagnosis']) || isset($prescription->data['notes']) || isset($prescription->data['follow_up_instructions']))
        <div class="card" style="margin-bottom: 24px;">
            <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 20px;">Clinical Information</h2>

            @if(isset($prescription->data['diagnosis']))
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Diagnosis</label>
                    <p style="color: #111827; line-height: 1.6;">{{ $prescription->data['diagnosis'] }}</p>
                </div>
            @endif

            @if(isset($prescription->data['symptoms']) && is_array($prescription->data['symptoms']))
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Symptoms</label>
                    <ul style="color: #111827; line-height: 1.8; padding-left: 20px;">
                        @foreach($prescription->data['symptoms'] as $symptom)
                            <li>{{ $symptom }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(isset($prescription->data['notes']))
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Notes</label>
                    <p style="color: #111827; line-height: 1.6;">{{ $prescription->data['notes'] }}</p>
                </div>
            @endif

            @if(isset($prescription->data['additional_notes']))
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Additional Instructions</label>
                    <p style="color: #111827; line-height: 1.6;">{{ $prescription->data['additional_notes'] }}</p>
                </div>
            @endif

            @if(isset($prescription->data['follow_up_instructions']))
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 6px;">Follow-up Instructions</label>
                    <p style="color: #111827; line-height: 1.6;">{{ $prescription->data['follow_up_instructions'] }}</p>
                </div>
            @endif
        </div>
    @endif

    <!-- Medications -->
    <div class="card">
        <h2 style="font-size: 20px; font-weight: bold; color: #111827; margin-bottom: 20px;">Prescribed Medications</h2>

        <div style="display: grid; gap: 16px;">
            @foreach($prescription->items as $index => $item)
                <div style="padding: 20px; background: #f9fafb; border-radius: 8px; border: 1px solid #e5e7eb;">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px;">
                        <h3 style="font-size: 18px; font-weight: 600; color: #111827; margin: 0;">
                            {{ $index + 1 }}. {{ $item->drug_name }}
                        </h3>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 16px; margin-bottom: 12px;">
                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #6b7280; margin-bottom: 4px;">DOSAGE</label>
                            <p style="color: #111827; font-weight: 500;">{{ $item->dosage }}</p>
                        </div>

                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #6b7280; margin-bottom: 4px;">FREQUENCY</label>
                            <p style="color: #111827; font-weight: 500;">{{ $item->frequency }}</p>
                        </div>

                        <div>
                            <label style="display: block; font-size: 12px; font-weight: 600; color: #6b7280; margin-bottom: 4px;">DURATION</label>
                            <p style="color: #111827; font-weight: 500;">{{ $item->duration }}</p>
                        </div>
                    </div>

                    @if($item->notes)
                        <div style="padding: 12px; background: #fef3c7; border-left: 3px solid #f59e0b; border-radius: 4px;">
                            <p style="color: #92400e; font-size: 14px; line-height: 1.6; margin: 0;">
                                <strong>⚠️ Important:</strong> {{ $item->notes }}
                            </p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>

<style>
.card {
    background: white;
    border-radius: 8px;
    padding: 24px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.btn {
    padding: 10px 20px;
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
}

.btn-danger:hover {
    background-color: #dc2626;
}
</style>
@endsection
