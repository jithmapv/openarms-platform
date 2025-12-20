@extends('layouts.app')

@section('title', 'My Prescriptions')

@section('content')
<div class="min-h-screen bg-slate-50">
    <div class="mx-auto w-full max-w-6xl px-4 py-8 lg:py-10">

        {{-- Header --}}
        <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">My Prescriptions</h1>
                <p class="mt-1 text-sm text-slate-600">
                    View issued prescriptions, download PDFs, and review medication details.
                </p>
            </div>
        </div>

        {{-- Alerts --}}
        @if(session('success'))
            <div class="mb-4 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
                <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div class="text-sm leading-6">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-900">
                <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-rose-100">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="text-sm leading-6">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        {{-- List --}}
        @if($prescriptions->count() > 0)
            <div class="grid gap-4">
                @foreach($prescriptions as $prescription)
                    @php
                        $status = $prescription->status;

                        $leftBorderClass = match ($status) {
                            'issued'  => 'border-l-emerald-500',
                            'revoked' => 'border-l-rose-500',
                            default   => 'border-l-amber-500',
                        };

                        $badgeClass = match ($status) {
                            'issued'  => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
                            'revoked' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200',
                            default   => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',
                        };
                    @endphp

                    <div class="group rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:shadow-md">
                        <div class="border-l-4 {{ $leftBorderClass }} rounded-2xl p-5">
                            <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="truncate text-base font-bold text-slate-900 sm:text-lg">
                                            {{ $prescription->prescription_code }}
                                        </h3>
                                        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $badgeClass }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </div>

                                    <div class="mt-3 space-y-1.5 text-sm text-slate-700">
                                        <p class="text-slate-700">
                                            <span class="font-semibold text-slate-900">Prescribed by:</span>
                                            {{ $prescription->doctor->name }}
                                            @if(optional($prescription->doctor->resourcePersonProfile)->clinic_name)
                                                <span class="text-slate-500">• {{ $prescription->doctor->resourcePersonProfile->clinic_name }}</span>
                                            @endif
                                        </p>

                                        @if($prescription->booking && $prescription->booking->serviceProgram)
                                            <p>
                                                <span class="font-semibold text-slate-900">Program:</span>
                                                {{ $prescription->booking->serviceProgram->title }}
                                            </p>
                                        @endif

                                        @if($prescription->issued_at)
                                            <p>
                                                <span class="font-semibold text-slate-900">Issued:</span>
                                                {{ $prescription->issued_at->format('M d, Y') }}
                                            </p>
                                        @endif

                                        @if(isset($prescription->data['diagnosis']))
                                            <p class="line-clamp-2">
                                                <span class="font-semibold text-slate-900">Diagnosis:</span>
                                                {{ $prescription->data['diagnosis'] }}
                                            </p>
                                        @endif

                                        <p>
                                            <span class="font-semibold text-slate-900">Medications:</span>
                                            {{ $prescription->items->count() }} item(s)
                                        </p>
                                    </div>
                                </div>

                                <div class="flex shrink-0 flex-col gap-2 md:items-end">
                                    <a href="{{ route('patient.prescriptions.show', $prescription) }}"
                                       class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        View details
                                    </a>

                                    @if($prescription->pdf_path && $prescription->status === 'issued')
                                        <a href="{{ route('patient.prescriptions.download', $prescription) }}"
                                           class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-900 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"/>
                                            </svg>
                                            Download PDF
                                        </a>
                                    @elseif($prescription->status === 'issued')
                                        <span class="inline-flex items-center justify-center rounded-lg bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-800 ring-1 ring-inset ring-amber-200">
                                            PDF generating…
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
                <div class="mx-auto mb-3 inline-flex h-12 w-12 items-center justify-center rounded-full bg-slate-100">
                    <svg class="h-6 w-6 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m2 10H7a2 2 0 01-2-2V4a2 2 0 012-2h7l5 5v13a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h2 class="text-base font-bold text-slate-900">No prescriptions yet</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Once a doctor issues a prescription, it will appear here.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection
