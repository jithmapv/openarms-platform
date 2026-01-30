@extends('layouts.app')

@php
    $fullBleed = true;
@endphp

@section('title', 'Create Prescription')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Create Prescription</h1>
                    <p class="mt-1 text-sm text-slate-600">
                        For booking #{{ $booking->id }} - {{ $booking->patient->name }}
                    </p>
                </div>
                <a href="{{ route('resource-person.bookings.show', $booking) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-200 focus:outline-none focus:ring-4 focus:ring-slate-200">
                    Cancel
                </a>
            </div>

            {{-- Error Messages --}}
            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4">
                    <div class="mb-2 font-semibold text-rose-900">Please fix the following errors:</div>
                    <ul class="ml-5 list-disc space-y-1 text-sm text-rose-800">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('resource-person.prescriptions.store', $booking) }}" method="POST"
                id="prescriptionForm">
                @csrf

                {{-- Session Information --}}
                <div class="mb-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 bg-slate-50 px-6 py-4">
                        <h2 class="text-base font-semibold text-slate-900">Session Information</h2>
                    </div>
                    <div class="p-6">
                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label
                                    class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-500">Patient</label>
                                <p class="text-sm font-medium text-slate-900">{{ $booking->patient->name }}</p>
                            </div>
                            <div>
                                <label
                                    class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-500">Service</label>
                                <p class="text-sm font-medium text-slate-900">{{ $booking->serviceProgram->title }}</p>
                            </div>
                            <div>
                                <label
                                    class="mb-1 block text-xs font-semibold uppercase tracking-wider text-slate-500">Session
                                    Date</label>
                                <p class="text-sm font-medium text-slate-900">{{ $booking->scheduled_at->format('M d, Y') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Clinical Information --}}
                <div class="mb-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-6 py-4">
                        <h2 class="text-base font-semibold text-slate-900">Clinical Information</h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-5">
                            {{-- Diagnosis --}}
                            <div>
                                <label for="diagnosis" class="mb-1.5 block text-sm font-semibold text-slate-900">
                                    Diagnosis
                                </label>
                                <textarea name="diagnosis" id="diagnosis" rows="3"
                                    class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200 @error('diagnosis') border-rose-500 @enderror"
                                    placeholder="Enter primary diagnosis...">{{ old('diagnosis') }}</textarea>
                                @error('diagnosis')
                                    <p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Clinical Notes --}}
                            <div>
                                <label for="notes" class="mb-1.5 block text-sm font-semibold text-slate-900">
                                    Clinical Notes
                                </label>
                                <textarea name="notes" id="notes" rows="4"
                                    class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200 @error('notes') border-rose-500 @enderror"
                                    placeholder="Additional clinical observations, patient history, etc...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Follow-up Instructions --}}
                            <div>
                                <label for="follow_up_instructions"
                                    class="mb-1.5 block text-sm font-semibold text-slate-900">
                                    Follow-up Instructions
                                </label>
                                <textarea name="follow_up_instructions" id="follow_up_instructions" rows="3"
                                    class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200 @error('follow_up_instructions') border-rose-500 @enderror"
                                    placeholder="When to follow up, what to monitor, etc...">{{ old('follow_up_instructions') }}</textarea>
                                @error('follow_up_instructions')
                                    <p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Expiration Date --}}
                            <div>
                                <label for="expires_at" class="mb-1.5 block text-sm font-semibold text-slate-900">
                                    Expiration Date (Optional)
                                </label>
                                <input type="date" name="expires_at" id="expires_at"
                                    class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200 @error('expires_at') border-rose-500 @enderror"
                                    value="{{ old('expires_at', now()->addMonths(3)->format('Y-m-d')) }}"
                                    min="{{ now()->addDay()->format('Y-m-d') }}">
                                @error('expires_at')
                                    <p class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Medications --}}
                <div class="mb-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                        <h2 class="text-base font-semibold text-slate-900">Medications</h2>
                        <button type="button" onclick="addMedication()"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Add Medication
                        </button>
                    </div>
                    <div class="p-6">
                        <div id="medications-container" class="space-y-4">
                            <!-- Medications will be added here -->
                        </div>
                        @error('items')
                            <p class="mt-3 text-sm text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex justify-end gap-3">
                    <a href="{{ route('resource-person.bookings.show', $booking) }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-100 px-6 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-200 focus:outline-none focus:ring-4 focus:ring-slate-200">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                        Create Prescription
                    </button>
                </div>
            </form>
        </div>
    </div>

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
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-50" id="medication-${index}">
                <div class="p-5">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="text-base font-semibold text-slate-900">Medication ${index + 1}</h3>
                        <button type="button" onclick="removeMedication(${index})"
                            class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm transition hover:bg-rose-700 focus:outline-none focus:ring-4 focus:ring-rose-200">
                            Remove
                        </button>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-slate-900">
                                Drug Name <span class="text-rose-600">*</span>
                            </label>
                            <input type="text" name="items[${index}][drug_name]" required
                                class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200"
                                placeholder="e.g., Sertraline (Zoloft)">
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-900">
                                    Dosage <span class="text-rose-600">*</span>
                                </label>
                                <input type="text" name="items[${index}][dosage]" required
                                    class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200"
                                    placeholder="e.g., 50mg">
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-900">
                                    Frequency <span class="text-rose-600">*</span>
                                </label>
                                <input type="text" name="items[${index}][frequency]" required
                                    class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200"
                                    placeholder="e.g., Once daily">
                            </div>

                            <div>
                                <label class="mb-1.5 block text-sm font-semibold text-slate-900">
                                    Duration <span class="text-rose-600">*</span>
                                </label>
                                <input type="text" name="items[${index}][duration]" required
                                    class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200"
                                    placeholder="e.g., 30 days">
                            </div>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-semibold text-slate-900">
                                Special Instructions / Notes
                            </label>
                            <textarea name="items[${index}][notes]" rows="2"
                                class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-200"
                                placeholder="e.g., Take with food. May cause drowsiness."></textarea>
                        </div>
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
            const medications = document.querySelectorAll('#medications-container > div');
            medications.forEach((med, idx) => {
                const header = med.querySelector('h3');
                if (header) {
                    header.textContent = `Medication ${idx + 1}`;
                }
            });
        }
    </script>
@endsection
