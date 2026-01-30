@extends('layouts.app')

@php
    $fullBleed = true;

    $statusValue = is_object($booking->status)
        ? $booking->status->value ?? (string) $booking->status
        : (string) $booking->status;

    $statusLabel = method_exists($booking->status, 'label')
        ? $booking->status->label()
        : ucfirst(str_replace('_', ' ', $statusValue));

    $statusBadge = match ($statusValue) {
        'completed' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
        'confirmed' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
        'pending' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',
        'cancelled' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200',
        default => 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-200',
    };

    $professionalName = $booking->resourcePerson?->user?->name ?? ($booking->resourcePerson?->name ?? 'Professional');

    $programTitle = $booking->serviceProgram?->title ?? 'Session';
    $duration = $booking->serviceProgram?->duration_minutes ?? null;

    $deliveryModeRaw = $booking->serviceProgram?->delivery_mode ?? null;
    $deliveryMode = is_object($deliveryModeRaw)
        ? $deliveryModeRaw->value ?? (string) $deliveryModeRaw
        : (string) $deliveryModeRaw;
    $deliveryModeLabel = $deliveryMode ? str_replace('_', ' ', $deliveryMode) : null;

    $price = $booking->serviceProgram?->price ?? null;
@endphp

@section('title', 'Booking Details')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto w-full max-w-4xl px-4 py-8 lg:py-10">

            {{-- Header --}}
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div class="min-w-0">
                    <a href="{{ route('patient.bookings.index') }}"
                        class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Back to bookings
                    </a>

                    <h1 class="mt-3 truncate text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                        Booking details
                    </h1>
                    <p class="mt-1 text-sm text-slate-600">
                        Review your session information, status, and next actions.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2 sm:justify-end">
                    @if ($booking->canReschedule())
                        <a href="{{ route('patient.bookings.reschedule', $booking) }}"
                            class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-900 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-200">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Reschedule
                        </a>
                    @endif

                    @if ($booking->canReview())
                        <a href="{{ route('patient.bookings.review.create', $booking) }}"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5h10M11 9h7M11 13h10M11 17h7M4 7h.01M4 11h.01M4 15h.01M4 19h.01" />
                            </svg>
                            Write a review
                        </a>
                    @endif

                    @if ($booking->canCancel())
                        <form action="{{ route('patient.bookings.cancel', $booking) }}" method="POST"
                            onsubmit="return confirm('Cancel this booking?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-lg border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 shadow-sm transition hover:bg-rose-100 focus:outline-none focus:ring-4 focus:ring-rose-200">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Cancel Booking
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Main card --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Program</p>
                        <h2 class="mt-1 truncate text-base font-bold text-slate-900">{{ $programTitle }}</h2>

                        <div class="mt-2 flex flex-wrap items-center gap-2 text-sm text-slate-600">
                            @if ($duration)
                                <span>{{ $duration }} minutes</span>
                                <span class="text-slate-400">•</span>
                            @endif
                            @if ($deliveryModeLabel)
                                <span>{{ $deliveryModeLabel }}</span>
                            @endif
                        </div>

                        <p class="mt-3 text-sm text-slate-600">
                            <span class="font-semibold text-slate-900">Professional:</span>
                            {{ $professionalName }}
                        </p>
                    </div>

                    @if (!is_null($price))
                        <div class="shrink-0 text-right">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Price</p>
                            <p class="mt-1 text-lg font-bold text-emerald-700">${{ number_format((float) $price, 2) }}</p>
                        </div>
                    @endif
                </div>

                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Scheduled at</p>
                        <p class="mt-1 text-sm font-semibold text-slate-900">
                            {{ optional($booking->scheduled_at)->format('d M Y · h:i A') ?? 'Not scheduled' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status</p>
                        <div class="mt-1">
                            <span
                                class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold {{ $statusBadge }}">
                                {{ $statusLabel }}
                            </span>
                        </div>
                    </div>
                </div>

                @if (!empty($booking->notes))
                    <div class="mt-6 rounded-xl border border-slate-200 bg-white p-4">
                        <p class="text-sm font-semibold text-slate-900">Notes</p>
                        <p class="mt-1 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $booking->notes }}</p>
                    </div>
                @endif
            </div>

            {{-- Google Meet Link --}}
            @if ($booking->google_meet_link && in_array($statusValue, ['confirmed', 'completed']))
                <div
                    class="mt-6 rounded-2xl border border-emerald-200 bg-gradient-to-br from-emerald-50 to-teal-50 p-6 shadow-sm">
                    <div class="flex items-start gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white shadow-sm">
                            <svg class="h-6 w-6 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-lg font-bold text-slate-900">Video Meeting Link</h3>
                            <p class="mt-1 text-sm text-slate-600">
                                Join your consultation via Google Meet
                            </p>
                            <a href="{{ $booking->google_meet_link }}" target="_blank" rel="noopener noreferrer"
                                class="mt-4 inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-200">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                                Join Google Meet
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                            @if ($booking->meet_link_generated_at)
                                <p class="mt-2 text-xs text-slate-500">
                                    Link generated {{ $booking->meet_link_generated_at->diffForHumans() }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            {{-- Helpful info --}}
            <div class="mt-6 rounded-2xl border border-blue-200 bg-blue-50 p-5 text-blue-900">
                <div class="flex items-start gap-3">
                    <div class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-blue-100">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
                        </svg>
                    </div>
                    <p class="text-sm leading-6">
                        <span class="font-bold">Tip:</span> If you need changes outside the available options (e.g., longer
                        sessions),
                        request admin support.
                    </p>
                </div>
            </div>

        </div>
    </div>
@endsection
