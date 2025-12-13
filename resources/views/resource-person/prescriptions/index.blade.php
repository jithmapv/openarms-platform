@extends('layouts.app')

@section('title', 'My Prescriptions')

@section('content')
<div class="container" style="padding: 40px 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 style="margin: 0; color: #2d3748;">Prescriptions I've Created</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom: 20px;">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger" style="margin-bottom: 20px;">{{ session('error') }}</div>
    @endif

    @if($prescriptions->count() > 0)
        <div style="display: grid; gap: 20px;">
            @foreach($prescriptions as $prescription)
                <div class="card" style="border-left: 4px solid
                    @if($prescription->status === 'issued') var(--primary)
                    @elseif($prescription->status === 'revoked') #ef4444
                    @else #f59e0b @endif
                ">
                    <div style="display: grid; grid-template-columns: 1fr auto; gap: 20px; align-items: start;">
                        <div>
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                                <h3 style="margin: 0; color: #2d3748; font-size: 18px;">
                                    {{ $prescription->prescription_code }}
                                </h3>
                                <span style="display: inline-block; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;
                                    @if($prescription->status === 'issued')
                                        background-color: #d1fae5; color: var(--primary);
                                    @elseif($prescription->status === 'revoked')
                                        background-color: #fee2e2; color: #ef4444;
                                    @else
                                        background-color: #fef3c7; color: #f59e0b;
                                    @endif
                                ">
                                    {{ ucfirst($prescription->status) }}
                                </span>
                            </div>

                            <p style="margin: 5px 0; color: #718096;">
                                <strong>Patient:</strong> {{ $prescription->patient->name }}
                            </p>

                            @if($prescription->booking && $prescription->booking->serviceProgram)
                                <p style="margin: 5px 0; color: #718096;">
                                    <strong>Session:</strong> {{ $prescription->booking->serviceProgram->title }}
                                </p>
                            @endif

                            <p style="margin: 5px 0; color: #718096;">
                                <strong>Issued:</strong> {{ $prescription->issued_at->format('M d, Y \a\t g:i A') }}
                                @if($prescription->expires_at)
                                    | <strong>Expires:</strong> {{ $prescription->expires_at->format('M d, Y') }}
                                @endif
                            </p>

                            @if(isset($prescription->data['diagnosis']))
                                <p style="margin: 5px 0; color: #718096;">
                                    <strong>Diagnosis:</strong> {{ $prescription->data['diagnosis'] }}
                                </p>
                            @endif

                            <p style="margin: 10px 0 0 0; color: #718096;">
                                <strong>Medications:</strong> {{ $prescription->items->count() }} item(s)
                            </p>
                        </div>

                        <div style="text-align: right; display: flex; flex-direction: column; gap: 8px;">
                            <a href="{{ route('resource-person.prescriptions.show', $prescription) }}"
                               class="btn btn-primary" style="display: inline-block; white-space: nowrap;">
                                View Details
                            </a>

                            @if($prescription->pdf_path)
                                <a href="{{ route('patient.prescriptions.download', $prescription) }}"
                                   class="btn btn-secondary" style="display: inline-block; white-space: nowrap;">
                                    📥 Download PDF
                                </a>
                            @endif

                            @if($prescription->status === 'issued')
                                <form action="{{ route('resource-person.prescriptions.revoke', $prescription) }}"
                                      method="POST" style="display: inline-block;"
                                      onsubmit="return confirm('Are you sure you want to revoke this prescription? This action cannot be undone.');">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-danger" style="width: 100%; background-color: #ef4444; color: white;">
                                        Revoke
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($prescriptions->hasPages())
            <div style="margin-top: 30px;">
                {{ $prescriptions->links() }}
            </div>
        @endif
    @else
        <div class="card" style="text-align: center; padding: 60px 20px;">
            <div style="font-size: 48px; margin-bottom: 20px;">📋</div>
            <h3 style="color: #2d3748; margin-bottom: 10px;">No Prescriptions Yet</h3>
            <p style="color: #718096; margin-bottom: 20px;">
                You haven't created any prescriptions yet. Create prescriptions for your completed sessions.
            </p>
        </div>
    @endif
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
    border: none;
}

.btn-danger:hover {
    background-color: #dc2626;
}

.alert {
    padding: 16px 20px;
    border-radius: 6px;
    font-weight: 500;
}

.alert-success {
    background-color: #d1fae5;
    color: #065f46;
    border: 1px solid var(--primary);
}

.alert-danger {
    background-color: #fee2e2;
    color: #991b1b;
    border: 1px solid #fca5a5;
}
</style>
@endsection
