@extends('layouts.app')

@php
    $fullBleed = true;
@endphp

@section('title', 'Prescription Details')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">
                        Prescription {{ $prescription->prescription_code }}
                    </h1>
                    <p class="mt-1 text-sm text-slate-600">
                        Issued on {{ $prescription->issued_at->format('F j, Y \a\t g:i A') }}
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    @if ($prescription->pdf_path)
                        <a href="{{ route('patient.prescriptions.download', $prescription) }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Download PDF
                        </a>
                    @endif
                    <a href="{{ route('resource-person.prescriptions.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-200 focus:outline-none focus:ring-4 focus:ring-slate-200">
                        Back to Prescriptions
                    </a>
                </div>
            </div>

            {{-- Status Badges --}}
            <div class="mb-6 flex flex-wrap items-center gap-2">
                <span
                    class="inline-flex items-center rounded-full px-4 py-2 text-sm font-semibold
                    @if ($prescription->status === 'issued') bg-emerald-100 text-emerald-800 ring-1 ring-emerald-600/20
                    @elseif($prescription->status === 'revoked')
                        bg-rose-100 text-rose-800 ring-1 ring-rose-600/20
                    @else
                        bg-amber-100 text-amber-800 ring-1 ring-amber-600/20 @endif
                ">
                    {{ ucfirst($prescription->status) }}
                </span>

                @if ($prescription->expires_at)
                    <span
                        class="inline-flex items-center rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 ring-1 ring-slate-300">
                        Expires: {{ $prescription->expires_at->format('M d, Y') }}
                    </span>
                @endif
            </div>

            {{-- Revoke Action --}}
            @if ($prescription->status === 'issued')
                <div class="mb-6">
                    <form action="{{ route('resource-person.prescriptions.revoke', $prescription) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to revoke this prescription? This action cannot be undone.');">
                        @csrf
                        @method('PUT')
                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700 focus:outline-none focus:ring-4 focus:ring-rose-200">
                            Revoke Prescription
                        </button>
                    </form>
                </div>
            @endif

            {{-- Prescription Information --}}
            <div class="mb-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h2 class="text-base font-semibold text-slate-900">Prescription Details</h2>
                </div>
                <div class="p-6">
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label
                                class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">Prescription
                                Code</label>
                            <p class="font-mono text-base font-semibold text-slate-900">
                                {{ $prescription->prescription_code }}</p>
                        </div>

                        <div>
                            <label
                                class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">Verification
                                Code</label>
                            <p class="font-mono text-base font-semibold text-slate-900">
                                {{ $prescription->verification_code }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Patient Information --}}
            <div class="mb-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h2 class="text-base font-semibold text-slate-900">Patient Information</h2>
                </div>
                <div class="p-6">
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label
                                class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">Name</label>
                            <p class="text-sm font-medium text-slate-900">{{ $prescription->patient->name }}</p>
                        </div>

                        <div>
                            <label
                                class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">Email</label>
                            <p class="text-sm font-medium text-slate-900">{{ $prescription->patient->email }}</p>
                        </div>

                        @if ($prescription->booking)
                            <div class="sm:col-span-2">
                                <label
                                    class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">Session</label>
                                <p class="text-sm font-medium">
                                    <a href="{{ route('resource-person.bookings.show', $prescription->booking) }}"
                                        class="text-emerald-600 transition hover:text-emerald-700 hover:underline">
                                        {{ $prescription->booking->serviceProgram->title ?? 'View Booking' }}
                                    </a>
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Clinical Information --}}
            @if (isset($prescription->data['diagnosis']) ||
                    isset($prescription->data['notes']) ||
                    isset($prescription->data['follow_up_instructions']))
                <div class="mb-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-4">
                        <h2 class="text-base font-semibold text-slate-900">Clinical Information</h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-6">
                            @if (isset($prescription->data['diagnosis']))
                                <div>
                                    <label
                                        class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">Diagnosis</label>
                                    <p class="text-sm leading-relaxed text-slate-900">
                                        {{ $prescription->data['diagnosis'] }}</p>
                                </div>
                            @endif

                            @if (isset($prescription->data['symptoms']) && is_array($prescription->data['symptoms']))
                                <div>
                                    <label
                                        class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">Symptoms</label>
                                    <ul class="ml-4 list-disc space-y-1 text-sm leading-relaxed text-slate-900">
                                        @foreach ($prescription->data['symptoms'] as $symptom)
                                            <li>{{ $symptom }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if (isset($prescription->data['notes']))
                                <div>
                                    <label
                                        class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">Notes</label>
                                    <p class="text-sm leading-relaxed text-slate-900">{{ $prescription->data['notes'] }}
                                    </p>
                                </div>
                            @endif

                            @if (isset($prescription->data['additional_notes']))
                                <div>
                                    <label
                                        class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">Additional
                                        Instructions</label>
                                    <p class="text-sm leading-relaxed text-slate-900">
                                        {{ $prescription->data['additional_notes'] }}</p>
                                </div>
                            @endif

                            @if (isset($prescription->data['follow_up_instructions']))
                                <div>
                                    <label
                                        class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-500">Follow-up
                                        Instructions</label>
                                    <p class="text-sm leading-relaxed text-slate-900">
                                        {{ $prescription->data['follow_up_instructions'] }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            {{-- Medications --}}
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-4">
                    <h2 class="text-base font-semibold text-slate-900">Prescribed Medications</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach ($prescription->items as $index => $item)
                            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                                <div class="p-5">
                                    <div class="mb-4">
                                        <h3 class="text-base font-semibold text-slate-900">
                                            {{ $index + 1 }}. {{ $item->drug_name }}
                                        </h3>
                                    </div>

                                    <div class="mb-4 grid gap-4 sm:grid-cols-3">
                                        <div>
                                            <label
                                                class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-500">Dosage</label>
                                            <p class="text-sm font-medium text-slate-900">{{ $item->dosage }}</p>
                                        </div>

                                        <div>
                                            <label
                                                class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-500">Frequency</label>
                                            <p class="text-sm font-medium text-slate-900">{{ $item->frequency }}</p>
                                        </div>

                                        <div>
                                            <label
                                                class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-500">Duration</label>
                                            <p class="text-sm font-medium text-slate-900">{{ $item->duration }}</p>
                                        </div>
                                    </div>

                                    @if ($item->notes)
                                        <div class="rounded-xl border-l-4 border-amber-500 bg-amber-50 p-4">
                                            <p class="text-sm leading-relaxed text-amber-900">
                                                <span class="font-semibold">⚠️ Important:</span> {{ $item->notes }}
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
