@extends('layouts.app')

@php
    $fullBleed = true;
@endphp

@section('title', 'My Prescriptions')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="mb-6">
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Prescriptions I've Created</h1>
                <p class="mt-1 text-sm text-slate-600">
                    View and manage all prescriptions you've issued to patients.
                </p>
            </div>

            {{-- Success Message --}}
            @if (session('success'))
                <div
                    class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900">
                    <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="text-sm font-medium">{{ session('success') }}</div>
                </div>
            @endif

            {{-- Error Message --}}
            @if (session('error'))
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-900">
                    <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-rose-100">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <div class="text-sm font-medium">{{ session('error') }}</div>
                </div>
            @endif

            @if ($prescriptions->count() > 0)
                <div class="space-y-4">
                    @foreach ($prescriptions as $prescription)
                        <div
                            class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm
                            @if ($prescription->status === 'issued') border-l-4 border-l-emerald-500
                            @elseif($prescription->status === 'revoked') border-l-4 border-l-rose-500
                            @else border-l-4 border-l-amber-500 @endif
                        ">
                            <div class="p-6">
                                <div class="grid grid-cols-1 gap-6 lg:grid-cols-[1fr_auto]">
                                    {{-- Prescription Info --}}
                                    <div class="space-y-3">
                                        <div class="flex flex-wrap items-center gap-3">
                                            <h3 class="text-lg font-semibold text-slate-900">
                                                {{ $prescription->prescription_code }}
                                            </h3>
                                            <span
                                                class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold
                                                @if ($prescription->status === 'issued') bg-emerald-100 text-emerald-800 ring-1 ring-emerald-600/20
                                                @elseif($prescription->status === 'revoked')
                                                    bg-rose-100 text-rose-800 ring-1 ring-rose-600/20
                                                @else
                                                    bg-amber-100 text-amber-800 ring-1 ring-amber-600/20 @endif
                                            ">
                                                {{ ucfirst($prescription->status) }}
                                            </span>
                                        </div>

                                        <div class="space-y-1 text-sm text-slate-600">
                                            <p><span class="font-medium text-slate-900">Patient:</span>
                                                {{ $prescription->patient->name }}</p>

                                            @if ($prescription->booking && $prescription->booking->serviceProgram)
                                                <p><span class="font-medium text-slate-900">Session:</span>
                                                    {{ $prescription->booking->serviceProgram->title }}</p>
                                            @endif

                                            <p>
                                                <span class="font-medium text-slate-900">Issued:</span>
                                                {{ $prescription->issued_at->format('M d, Y \a\t g:i A') }}
                                                @if ($prescription->expires_at)
                                                    <span class="text-slate-400">|</span>
                                                    <span class="font-medium text-slate-900">Expires:</span>
                                                    {{ $prescription->expires_at->format('M d, Y') }}
                                                @endif
                                            </p>

                                            @if (isset($prescription->data['diagnosis']))
                                                <p><span class="font-medium text-slate-900">Diagnosis:</span>
                                                    {{ $prescription->data['diagnosis'] }}</p>
                                            @endif

                                            <p class="mt-2 pt-2 border-t border-slate-100">
                                                <span class="font-medium text-slate-900">Medications:</span>
                                                {{ $prescription->items->count() }} item(s)
                                            </p>
                                        </div>
                                    </div>

                                    {{-- Actions --}}
                                    <div class="flex flex-col gap-2 lg:items-end">
                                        <a href="{{ route('resource-person.prescriptions.show', $prescription) }}"
                                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                                            View Details
                                        </a>

                                        @if ($prescription->pdf_path)
                                            <a href="{{ route('patient.prescriptions.download', $prescription) }}"
                                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-200 focus:outline-none focus:ring-4 focus:ring-slate-200">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                Download PDF
                                            </a>
                                        @endif

                                        @if ($prescription->status === 'issued')
                                            <form
                                                action="{{ route('resource-person.prescriptions.revoke', $prescription) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to revoke this prescription? This action cannot be undone.');">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit"
                                                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700 focus:outline-none focus:ring-4 focus:ring-rose-200">
                                                    Revoke
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if ($prescriptions->hasPages())
                    <div class="mt-6">
                        {{ $prescriptions->links() }}
                    </div>
                @endif
            @else
                <div class="rounded-3xl border border-slate-200 bg-white p-12 text-center shadow-sm">
                    <div class="mx-auto mb-4 inline-flex h-16 w-16 items-center justify-center rounded-full bg-slate-100">
                        <svg class="h-8 w-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="mb-2 text-lg font-semibold text-slate-900">No Prescriptions Yet</h3>
                    <p class="text-sm text-slate-600">
                        You haven't created any prescriptions yet. Create prescriptions for your completed sessions.
                    </p>
                </div>
            @endif
        </div>
    </div>
@endsection
