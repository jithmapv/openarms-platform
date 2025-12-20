@extends('layouts.app')

@section('title', 'Prescription Details')

@section('content')
<div class="min-h-screen bg-slate-50">
    <div class="mx-auto w-full max-w-4xl px-4 py-8 lg:py-10">

        {{-- Top row --}}
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="min-w-0">
                <a href="{{ route('patient.prescriptions.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back to prescriptions
                </a>

                <h1 class="mt-3 truncate text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    Prescription {{ $prescription->prescription_code }}
                </h1>

                <p class="mt-1 text-sm text-slate-600">
                    @if($prescription->issued_at)
                        Issued on {{ $prescription->issued_at->format('F j, Y') }}
                    @else
                        Not issued yet
                    @endif
                </p>
            </div>

            <div class="flex flex-wrap gap-2 sm:justify-end">
                @if($prescription->pdf_path && $prescription->status === 'issued')
                    <a href="{{ route('patient.prescriptions.download', $prescription) }}"
                       class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"/>
                        </svg>
                        Download PDF
                    </a>
                @endif

                <a href="{{ route('patient.prescriptions.index') }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-900 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12h18"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6h18M3 18h18"/>
                    </svg>
                    All prescriptions
                </a>
            </div>
        </div>

        @php
            $status = $prescription->status;

            $statusBadge = match ($status) {
                'issued'  => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
                'revoked' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200',
                default   => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',
            };
        @endphp

        {{-- Status row --}}
        <div class="mb-6 flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold {{ $statusBadge }}">
                {{ ucfirst($status) }}
            </span>

            @if($prescription->expires_at)
                <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold text-slate-700 ring-1 ring-inset ring-slate-200">
                    Expires: {{ $prescription->expires_at->format('M d, Y') }}
                </span>
            @endif
        </div>

        {{-- Details --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center justify-between gap-3">
                <h2 class="text-lg font-bold text-slate-900">Prescription details</h2>
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Prescription code</p>
                    <p class="mt-1 font-mono text-sm font-semibold text-slate-900">{{ $prescription->prescription_code }}</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Prescribed by</p>
                    <p class="mt-1 text-sm font-semibold text-slate-900">{{ $prescription->doctor->name }}</p>
                    @if(optional($prescription->doctor->resourcePersonProfile)->clinic_name)
                        <p class="mt-1 text-sm text-slate-600">{{ $prescription->doctor->resourcePersonProfile->clinic_name }}</p>
                    @endif
                </div>

                @if($prescription->booking && $prescription->booking->serviceProgram)
                    <div class="sm:col-span-2">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Program</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">{{ $prescription->booking->serviceProgram->title }}</p>
                    </div>
                @endif
            </div>

            <div class="mt-6 border-t border-slate-200 pt-6">
                <div class="grid gap-5">
                    @if(isset($prescription->data['diagnosis']))
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Diagnosis</p>
                            <p class="mt-1 text-sm leading-6 text-slate-900">{{ $prescription->data['diagnosis'] }}</p>
                        </div>
                    @endif

                    @if(isset($prescription->data['symptoms']) && is_array($prescription->data['symptoms']))
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Symptoms</p>
                            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm leading-6 text-slate-900">
                                @foreach($prescription->data['symptoms'] as $symptom)
                                    <li>{{ $symptom }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(isset($prescription->data['notes']))
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Notes</p>
                            <p class="mt-1 text-sm leading-6 text-slate-900">{{ $prescription->data['notes'] }}</p>
                        </div>
                    @endif

                    @if(isset($prescription->data['additional_notes']))
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Additional instructions</p>
                            <p class="mt-1 text-sm leading-6 text-slate-900">{{ $prescription->data['additional_notes'] }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Medications --}}
        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center justify-between gap-3">
                <h2 class="text-lg font-bold text-slate-900">Medications</h2>
                <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold text-slate-700 ring-1 ring-inset ring-slate-200">
                    {{ $prescription->items->count() }} item(s)
                </span>
            </div>

            <div class="grid gap-4">
                @foreach($prescription->items as $item)
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <h3 class="text-base font-bold text-slate-900">{{ $item->medication_name }}</h3>
                                @if($item->dosage)
                                    <p class="mt-1 text-sm text-slate-600">{{ $item->dosage }}</p>
                                @endif
                            </div>

                            <div class="mt-2 flex flex-wrap gap-2 sm:mt-0 sm:justify-end">
                                @if($item->frequency)
                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 ring-1 ring-inset ring-slate-200">
                                        {{ $item->frequency }}
                                    </span>
                                @endif
                                @if($item->duration)
                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 ring-1 ring-inset ring-slate-200">
                                        {{ $item->duration }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if($item->instructions)
                            <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <p class="text-sm font-semibold text-slate-900">Instructions</p>
                                <p class="mt-1 text-sm leading-6 text-slate-700">{{ $item->instructions }}</p>
                            </div>
                        @endif

                        @if($item->notes)
                            <div class="mt-4 flex gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-900">
                                <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-amber-100">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <p class="text-sm leading-6">
                                    <span class="font-bold">Important:</span> {{ $item->notes }}
                                </p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Advisory --}}
        @if($prescription->status === 'issued')
            <div class="mt-6 flex gap-3 rounded-2xl border border-blue-200 bg-blue-50 p-5 text-blue-900">
                <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-blue-100">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/>
                    </svg>
                </div>
                <p class="text-sm leading-6">
                    <span class="font-bold">Important:</span>
                    Take all medications as prescribed. Do not share this prescription with others.
                    Contact your doctor if you experience any adverse effects or have questions about your medication.
                </p>
            </div>
        @endif

    </div>
</div>
@endsection
