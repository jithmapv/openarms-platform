@extends('layouts.app')

@php
    $fullBleed = true;
@endphp

@section('title', 'Booking Details')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-4xl px-4 py-8">

            <div class="mb-6">
                <h1 class="text-2xl font-semibold text-slate-900">Booking Details</h1>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
                <div>
                    <p class="text-sm text-slate-500">Professional</p>
                    <p class="text-base font-medium text-slate-900">
                        {{ $booking->resourcePerson?->user?->name ?? 'Professional' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Scheduled At</p>
                    <p class="text-base font-medium text-slate-900">
                        {{ $booking->scheduled_at->format('d M Y · h:i A') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Status</p>
                    <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-sm font-medium text-emerald-700">
                        {{ ucfirst($booking->status) }}
                    </span>
                </div>

                @if ($booking->notes)
                    <div>
                        <p class="text-sm text-slate-500">Notes</p>
                        <p class="text-sm text-slate-700">{{ $booking->notes }}</p>
                    </div>
                @endif

                <div class="pt-4 flex gap-3">
                    @if ($booking->canReschedule())
                        <a href="{{ route('patient.bookings.reschedule', $booking->id) }}"
                            class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                            Reschedule
                        </a>
                    @endif

                    @if ($booking->canReview())
                        <a href="{{ route('patient.bookings.review', $booking->id) }}"
                            class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">
                            Leave Review
                        </a>
                    @endif
                </div>
            </div>

        </div>
    </div>
@endsection
