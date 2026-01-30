@extends('layouts.app')

@php
    $fullBleed = true;

    $status = $prescription->status ?? null;

    $statusTone = match ($status) {
        'issued' => [
            'title' => 'Valid prescription',
            'badge' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
            'iconBg' => 'bg-emerald-100',
            'iconText' => 'text-emerald-700',
            'icon' => 'M5 13l4 4L19 7',
        ],
        'revoked' => [
            'title' => 'Revoked prescription',
            'badge' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200',
            'iconBg' => 'bg-rose-100',
            'iconText' => 'text-rose-700',
            'icon' => 'M6 18L18 6M6 6l12 12',
        ],
        'expired' => [
            'title' => 'Expired prescription',
            'badge' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',
            'iconBg' => 'bg-amber-100',
            'iconText' => 'text-amber-700',
            'icon' => 'M12 9v4m0 4h.01',
        ],
        default => [
            'title' => 'Prescription status',
            'badge' => 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-200',
            'iconBg' => 'bg-slate-100',
            'iconText' => 'text-slate-700',
            'icon' => 'M13 16h-1v-4h-1m1-4h.01',
        ],
    };
@endphp

@section('title', 'Prescription Verification')

@section('content')
    <x-guest-navbar />

    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto w-full max-w-4xl px-4 py-10 lg:py-14">

            {{-- Header --}}
            <div class="mb-6 text-center">
                <div
                    class="mx-auto inline-flex items-center justify-center rounded-2xl bg-white px-4 py-2 shadow-sm ring-1 ring-slate-200">
                    <span class="text-sm font-bold tracking-tight text-slate-900">OpenArms</span>
                    <span class="mx-2 h-4 w-px bg-slate-200"></span>
                    <span class="text-sm font-semibold text-slate-600">Prescription verification</span>
                </div>
                <h1 class="mt-4 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Verify a prescription</h1>
                <p class="mt-2 text-sm text-slate-600">
                    This page confirms whether a prescription code exists and its validity status.
                </p>
            </div>

            {{-- Body --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                @if (!$found)
                    {{-- Not found --}}
                    <div class="flex flex-col items-center text-center">
                        <div
                            class="mb-4 inline-flex h-14 w-14 items-center justify-center rounded-full bg-amber-100 text-amber-700">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v4m0 4h.01M10.29 3.86l-7.4 12.8A2 2 0 004.62 20h14.76a2 2 0 001.73-3.34l-7.4-12.8a2 2 0 00-3.42 0z" />
                            </svg>
                        </div>

                        <h2 class="text-xl font-bold text-slate-900">Prescription not found</h2>
                        <p class="mt-2 text-sm text-slate-600">{{ $message }}</p>

                        <div class="mt-6 w-full rounded-2xl border border-amber-200 bg-amber-50 p-5 text-amber-900">
                            <p class="text-sm leading-6">
                                <span class="font-bold">Note:</span> If you believe this is an error, double-check the
                                verification code,
                                or contact OpenArms support / the prescribing doctor.
                            </p>
                        </div>
                    </div>
                @else
                    {{-- Found --}}
                    <div class="flex flex-col gap-6">

                        {{-- Status row --}}
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div class="flex items-start gap-3">
                                <div
                                    class="mt-0.5 inline-flex h-11 w-11 items-center justify-center rounded-full {{ $statusTone['iconBg'] }}">
                                    <svg class="h-6 w-6 {{ $statusTone['iconText'] }}" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="{{ $statusTone['icon'] }}" />
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <h2 class="text-xl font-bold text-slate-900">
                                        {{ $isValid ? 'Valid prescription' : 'Invalid prescription' }}</h2>
                                    <p class="mt-1 text-sm text-slate-600">
                                        {{ $isValid ? 'This prescription exists and is currently valid.' : 'This prescription exists, but is not valid for use.' }}
                                    </p>
                                </div>
                            </div>

                            <div class="shrink-0">
                                <span
                                    class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold {{ $statusTone['badge'] }}">
                                    {{ strtoupper($prescription->status) }}
                                </span>
                            </div>
                        </div>

                        {{-- Details --}}
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Prescription code
                                </p>
                                <p class="mt-1 text-sm font-bold text-slate-900">{{ $prescription->prescription_code }}</p>
                            </div>

                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Issued at</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">
                                    {{ $prescription->issued_at->format('F d, Y') }}</p>
                            </div>

                            @if ($prescription->expires_at)
                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Valid until</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-900">
                                        {{ $prescription->expires_at->format('F d, Y') }}</p>
                                </div>
                            @endif

                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Doctor</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ $prescription->doctor->name }}</p>
                                @if ($prescription->doctor->resourcePersonProfile->license_number)
                                    <p class="mt-1 text-xs text-slate-600">
                                        License: <span
                                            class="font-semibold">{{ $prescription->doctor->resourcePersonProfile->license_number }}</span>
                                    </p>
                                @endif
                            </div>
                        </div>

                        {{-- Patient disclosure --}}
                        <div class="rounded-2xl border border-blue-200 bg-blue-50 p-5 text-blue-900">
                            <div class="flex items-start gap-3">
                                <div
                                    class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-blue-100">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
                                    </svg>
                                </div>
                                <p class="text-sm leading-6">
                                    <span class="font-bold">Privacy notice:</span>
                                    This verification confirms status and basic metadata only. Full medical details are
                                    accessible only to the patient and prescribing doctor.
                                </p>
                            </div>
                        </div>

                    </div>
                @endif

                {{-- Footer --}}
                <div class="mt-8 text-center text-xs text-slate-500">
                    &copy; {{ date('Y') }} OpenArms Platform. All rights reserved. •
                    <span class="font-semibold">Support:</span> support@OpenArms.com
                </div>
            </div>

        </div>
    </div>
@endsection
