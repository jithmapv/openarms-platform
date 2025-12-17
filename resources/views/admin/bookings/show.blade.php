@extends('layouts.admin')

@section('title', 'Admin - Booking Details')

@section('content')
@php
    $oaPrimary = '#3FC787';

    $statusBadges = [
        'pending'   => 'bg-yellow-100 text-yellow-800 ring-1 ring-yellow-200',
        'confirmed' => 'bg-blue-100 text-blue-800 ring-1 ring-blue-200',
        'completed' => 'bg-emerald-100 text-emerald-800 ring-1 ring-emerald-200',
        'cancelled' => 'bg-red-100 text-red-800 ring-1 ring-red-200',
        'no_show'   => 'bg-gray-100 text-gray-800 ring-1 ring-gray-200',
    ];

    $paymentBadges = [
        'completed' => 'bg-emerald-100 text-emerald-800 ring-1 ring-emerald-200',
        'pending'   => 'bg-yellow-100 text-yellow-800 ring-1 ring-yellow-200',
        'refunded'  => 'bg-gray-100 text-gray-800 ring-1 ring-gray-200',
        'failed'    => 'bg-red-100 text-red-800 ring-1 ring-red-200',
    ];

    $statusKey = $booking->status->value ?? 'pending';
    $statusCls = $statusBadges[$statusKey] ?? 'bg-gray-100 text-gray-800 ring-1 ring-gray-200';

    $payKey = $booking->payment->status ?? null;
    $payCls = $payKey ? ($paymentBadges[$payKey] ?? 'bg-gray-100 text-gray-800 ring-1 ring-gray-200') : null;

    $serviceName = $booking->serviceProgram->title ?? $booking->serviceProgram->name ?? '—';
@endphp

{{-- Page header --}}
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Bookings</p>
        <h1 class="mt-1 text-2xl sm:text-3xl font-semibold text-gray-900">
            Booking Details <span class="text-gray-400">#{{ $booking->id }}</span>
        </h1>
        <p class="mt-1 text-sm text-gray-500">Review status, participants, service, and history.</p>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.bookings.index') }}"
           class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back
        </a>

        <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium {{ $statusCls }}">
            {{ ucfirst(str_replace('_',' ', $statusKey)) }}
        </span>

        @if($booking->payment)
            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium {{ $payCls }}">
                Payment: {{ ucfirst($booking->payment->status) }}
            </span>
        @endif
    </div>
</div>

{{-- Summary strip --}}
<div class="rounded-2xl border border-gray-200 bg-white shadow-sm mb-6">
    <div class="px-5 py-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
            <div class="h-10 w-10 rounded-xl flex items-center justify-center"
                 style="background-color: rgba(63, 199, 135, 0.14); color: {{ $oaPrimary }};">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>

            <div>
                <p class="text-sm font-semibold text-gray-900">
                    {{ optional($booking->scheduled_at)->format('F j, Y') ?? '—' }}
                </p>
                <p class="text-sm text-gray-500">
                    {{ optional($booking->scheduled_at)->format('g:i A') ?? '—' }}
                    <span class="text-gray-300 px-2">•</span>
                    {{ $serviceName }}
                </p>
            </div>
        </div>

        <div class="text-sm text-gray-600">
            <span class="font-semibold text-gray-900">${{ number_format($booking->serviceProgram->price ?? 0, 2) }}</span>
            <span class="text-gray-300 px-2">•</span>
            {{ $booking->serviceProgram->duration_minutes ?? '—' }} min
        </div>
    </div>
</div>

{{-- Two columns --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Left: Participants + notes/history --}}
    <div class="lg:col-span-2 space-y-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Patient --}}
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-5 py-4">
                    <h3 class="text-base font-semibold text-gray-900">Patient</h3>
                    <p class="mt-1 text-sm text-gray-500">Basic contact information.</p>
                </div>

                <div class="p-5 space-y-3">
                    <div>
                        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Name</p>
                        <p class="mt-1 font-semibold text-gray-900">{{ $booking->patient->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Email</p>
                        <p class="mt-1 text-sm text-gray-700">{{ $booking->patient->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Phone</p>
                        <p class="mt-1 text-sm text-gray-700">
                            {{ $booking->patient->patientProfile->phone ?? 'N/A' }}
                        </p>
                    </div>

                    @if(Route::has('admin.users.show'))
                        <div class="pt-2">
                            <a href="{{ route('admin.users.show', $booking->patient) }}"
                               class="inline-flex items-center gap-2 text-sm font-semibold hover:underline"
                               style="color: {{ $oaPrimary }};">
                                View profile
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Professional --}}
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-5 py-4">
                    <h3 class="text-base font-semibold text-gray-900">Professional</h3>
                    <p class="mt-1 text-sm text-gray-500">Provider details.</p>
                </div>

                <div class="p-5 space-y-3">
                    <div>
                        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Name</p>
                        <p class="mt-1 font-semibold text-gray-900">{{ $booking->resourcePerson->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Email</p>
                        <p class="mt-1 text-sm text-gray-700">{{ $booking->resourcePerson->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Specialization</p>
                        <p class="mt-1 text-sm text-gray-700">
                            {{ $booking->resourcePerson->resourcePersonProfile->specialization ?? 'N/A' }}
                        </p>
                    </div>

                    @if(Route::has('admin.users.show'))
                        <div class="pt-2">
                            <a href="{{ route('admin.users.show', $booking->resourcePerson) }}"
                               class="inline-flex items-center gap-2 text-sm font-semibold hover:underline"
                               style="color: {{ $oaPrimary }};">
                                View profile
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Notes --}}
        @if($booking->patient_notes || $booking->resource_person_notes)
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-5 py-4">
                    <h3 class="text-base font-semibold text-gray-900">Notes</h3>
                    <p class="mt-1 text-sm text-gray-500">Context shared by patient/provider.</p>
                </div>

                <div class="p-5 space-y-4">
                    @if($booking->patient_notes)
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                            <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase mb-2">Patient notes</p>
                            <p class="text-sm text-gray-700 whitespace-pre-line">{{ $booking->patient_notes }}</p>
                        </div>
                    @endif

                    @if($booking->resource_person_notes)
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                            <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase mb-2">Professional notes</p>
                            <p class="text-sm text-gray-700 whitespace-pre-line">{{ $booking->resource_person_notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- Reschedule history --}}
        @if($booking->reschedules && $booking->reschedules->count() > 0)
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-5 py-4">
                    <h3 class="text-base font-semibold text-gray-900">Reschedule History</h3>
                    <p class="mt-1 text-sm text-gray-500">Changes to the scheduled time.</p>
                </div>

                <div class="p-5 space-y-3">
                    @foreach($booking->reschedules as $reschedule)
                        <div class="rounded-xl border border-gray-200 bg-white p-4">
                            <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <p class="text-sm text-gray-700">
                                        Rescheduled by <span class="font-semibold text-gray-900">{{ $reschedule->initiator->name }}</span>
                                        <span class="text-gray-300 px-2">•</span>
                                        <span class="text-gray-500">{{ $reschedule->created_at->format('M j, Y') }}</span>
                                    </p>

                                    <p class="mt-2 text-sm text-gray-700">
                                        <span class="text-gray-500">From:</span>
                                        <span class="font-semibold">{{ $reschedule->old_scheduled_at->format('M j, Y g:i A') }}</span>
                                        <span class="text-gray-300 px-2">→</span>
                                        <span class="text-gray-500">To:</span>
                                        <span class="font-semibold">{{ $reschedule->new_scheduled_at->format('M j, Y g:i A') }}</span>
                                    </p>

                                    @if($reschedule->reason)
                                        <p class="mt-2 text-sm text-gray-500 italic">Reason: {{ $reschedule->reason }}</p>
                                    @endif
                                </div>

                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium"
                                      style="background-color: rgba(63, 199, 135, 0.14); color: #0f3d2a;">
                                    Rescheduled
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- Right: Service/Payment + Meet --}}
    <div class="space-y-6">

        {{-- Service & Payment --}}
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-5 py-4">
                <h3 class="text-base font-semibold text-gray-900">Service & Payment</h3>
                <p class="mt-1 text-sm text-gray-500">Pricing and payment information.</p>
            </div>

            <div class="p-5 space-y-4">
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                    <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Service</p>
                    <p class="mt-1 font-semibold text-gray-900">{{ $serviceName }}</p>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ $booking->serviceProgram->duration_minutes ?? '—' }} min
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-xl border border-gray-200 bg-white p-4">
                        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Price</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">
                            ${{ number_format($booking->serviceProgram->price ?? 0, 2) }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-gray-200 bg-white p-4">
                        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Payment</p>
                        @if($booking->payment)
                            <span class="mt-2 inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium {{ $payCls }}">
                                {{ ucfirst($booking->payment->status) }}
                            </span>
                        @else
                            <p class="mt-2 text-sm text-gray-400">No payment</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Google Meet --}}
        @if($booking->google_meet_link)
            <div class="rounded-2xl border border-blue-200 bg-blue-50 shadow-sm">
                <div class="border-b border-blue-200 px-5 py-4">
                    <h3 class="text-base font-semibold text-blue-900">Google Meet</h3>
                    <p class="mt-1 text-sm text-blue-700">Session link & metadata.</p>
                </div>

                <div class="p-5">
                    <a href="{{ $booking->google_meet_link }}" target="_blank"
                       class="block break-all rounded-xl bg-white px-4 py-3 text-sm font-semibold text-blue-700 hover:underline">
                        {{ $booking->google_meet_link }}
                    </a>

                    @if($booking->meet_link_generated_at)
                        <p class="mt-3 text-sm text-blue-700">
                            Generated {{ $booking->meet_link_generated_at->diffForHumans() }}
                        </p>
                    @endif
                </div>
            </div>
        @endif

    </div>
</div>

<div class="h-8"></div>
@endsection
