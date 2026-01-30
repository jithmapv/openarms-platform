@extends('layouts.app')

@php
    $fullBleed = true;

    // SAFETY: guarantee collections
    $upcomingBookings = $upcomingBookings ?? collect();
    $pastBookings = $pastBookings ?? collect();
@endphp

@section('title', 'My Bookings')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

            <div class="mb-6">
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">My Bookings</h1>
                <p class="mt-1 text-sm text-slate-600">
                    View and manage your upcoming and past sessions.
                </p>
            </div>

            {{-- Upcoming Bookings --}}
            @if ($upcomingBookings->isNotEmpty())
                <div class="mb-6">
                    <h2 class="mb-4 text-lg font-semibold text-slate-900">Upcoming Sessions</h2>

                    <div class="grid gap-4">
                        @foreach ($upcomingBookings as $booking)
                            @php
                                $professional = $booking->resourcePerson;
                            @endphp

                            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                                    <div>
                                        <h3 class="text-base font-semibold text-slate-900">
                                            {{ $booking->serviceProgram->title ?? 'Session' }}
                                        </h3>

                                        <p class="mt-1 text-sm text-slate-600">
                                            with {{ $professional->name ?? 'Professional' }}
                                        </p>

                                        <p class="mt-1 text-sm font-medium text-slate-900">
                                            {{ $booking->scheduled_at?->format('D, M j, Y · g:i A') ?? '—' }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-500">
                                            Status:
                                            <span
                                                class="font-medium capitalize {{ $booking->status->value === 'confirmed' ? 'text-emerald-700' : 'text-amber-700' }}">
                                                {{ ucfirst($booking->status->value) }}
                                            </span>
                                        </p>

                                        @if ($booking->google_meet_link && $booking->status->value === 'confirmed')
                                            <div class="mt-2">
                                                <a href="{{ $booking->google_meet_link }}" target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700 hover:text-emerald-800">
                                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                    </svg>
                                                    Google Meet Link
                                                </a>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex gap-2">
                                        <a href="{{ route('patient.bookings.show', $booking->id) }}"
                                            class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                                            View
                                        </a>

                                        @if ($booking->canReschedule())
                                            <a href="{{ route('patient.bookings.reschedule', $booking->id) }}"
                                                class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                                                Reschedule
                                            </a>
                                        @endif
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Past Bookings --}}
            @if ($pastBookings->isNotEmpty())
                <div>
                    <h2 class="mb-4 text-lg font-semibold text-slate-900">Past Sessions</h2>

                    <div class="grid gap-4">
                        @foreach ($pastBookings as $booking)
                            @php
                                $professional = $booking->resourcePerson;
                            @endphp

                            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                                    <div>
                                        <h3 class="text-base font-semibold text-slate-900">
                                            {{ $booking->serviceProgram->title ?? 'Session' }}
                                        </h3>

                                        <p class="mt-1 text-sm text-slate-600">
                                            with {{ $professional->name ?? 'Professional' }}
                                        </p>

                                        <p class="mt-1 text-sm text-slate-700">
                                            {{ $booking->scheduled_at?->format('D, M j, Y · g:i A') ?? '—' }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-500">
                                            Status:
                                            <span class="font-medium capitalize">
                                                {{ ucfirst(str_replace('_', ' ', $booking->status->value)) }}
                                            </span>
                                        </p>
                                    </div>

                                    <div class="flex gap-2">
                                        <a href="{{ route('patient.bookings.show', $booking->id) }}"
                                            class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                                            View
                                        </a>
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- No bookings state --}}
            @if ($upcomingBookings->isEmpty() && $pastBookings->isEmpty())
                <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm">
                    <h3 class="text-base font-semibold text-slate-900">No bookings yet</h3>
                    <p class="mt-2 text-sm text-slate-600">
                        Browse professionals and book your first session.
                    </p>
                </div>
            @endif

        </div>
    </div>
@endsection
