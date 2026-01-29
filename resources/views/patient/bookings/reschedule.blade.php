@extends('layouts.app')

@php
    $fullBleed = true;
    $oaPrimary = '#3FC787';
@endphp

@section('title', 'Reschedule Booking')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <div class="mx-auto max-w-4xl px-4 py-10">

            {{-- Header --}}
            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Reschedule Session</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Choose a new available time slot for your session with
                    <span class="font-semibold text-slate-900">{{ $booking->resourcePerson->name }}</span>.
                </p>
            </div>

            {{-- Current Booking Info --}}
            <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Current Booking</h2>
                <div class="mt-3 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600">Service</span>
                        <span class="text-sm font-semibold text-slate-900">{{ $booking->serviceProgram->title }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600">Professional</span>
                        <span class="text-sm font-semibold text-slate-900">{{ $booking->resourcePerson->name }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600">Current Date & Time</span>
                        <span class="text-sm font-semibold text-slate-900">
                            {{ $booking->scheduled_at->format('M d, Y - g:i A') }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600">Duration</span>
                        <span class="text-sm font-semibold text-slate-900">{{ $booking->serviceProgram->duration_minutes }}
                            minutes</span>
                    </div>
                </div>
            </div>

            {{-- Errors --}}
            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4">
                    <ul class="list-disc list-inside space-y-1 text-sm text-red-800">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Available Slots Form --}}
            <form method="POST" action="{{ route('patient.bookings.reschedule.store', $booking->id) }}" id="rescheduleForm"
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                @csrf

                @if (count($availableSlots) > 0)
                    <h2 class="mb-4 text-base font-semibold text-slate-900">Select New Date & Time</h2>

                    {{-- Date Selection --}}
                    <div class="mb-6">
                        <label class="mb-2 block text-sm font-medium text-slate-700">Choose a Date</label>
                        <select name="scheduled_date" id="dateSelect" required
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm
                                       focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="">Select a date...</option>
                            @foreach ($availableSlots as $date => $times)
                                <option value="{{ $date }}">
                                    {{ \Carbon\Carbon::parse($date)->format('l, F j, Y') }}
                                    ({{ count($times) }} {{ Str::plural('slot', count($times)) }} available)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Time Slots --}}
                    <div id="timeSlotsContainer" style="display: none;">
                        <label class="mb-3 block text-sm font-medium text-slate-700">Choose a Time</label>
                        <div id="timeSlots" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3"></div>
                        <input type="hidden" name="scheduled_time" id="selectedTime" required>
                    </div>

                    {{-- Reason (Optional) --}}
                    <div class="mt-6">
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Reason for Rescheduling (Optional)
                        </label>
                        <textarea name="reason" rows="3" placeholder="Let the professional know why you need to reschedule..."
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm
                                         focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
                        <p class="mt-1 text-xs text-slate-500">This helps professionals understand your situation better.
                        </p>
                    </div>

                    {{-- Submit Button --}}
                    <div class="mt-6 flex gap-3">
                        <button type="submit" id="submitBtn" disabled
                            class="flex-1 rounded-xl px-6 py-3 text-sm font-semibold text-white
                                       transition disabled:opacity-50 disabled:cursor-not-allowed"
                            style="background-color: {{ $oaPrimary }};">
                            Confirm Reschedule
                        </button>
                        <a href="{{ route('patient.bookings.show', $booking) }}"
                            class="rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-700
                                  hover:bg-slate-50 transition">
                            Cancel
                        </a>
                    </div>
                @else
                    <div class="py-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p class="mt-4 text-sm font-semibold text-slate-900">No Available Slots</p>
                        <p class="mt-1 text-sm text-slate-600">
                            There are no available time slots in the next 30 days.<br>
                            Please try again later or contact the professional directly.
                        </p>
                        <div class="mt-6">
                            <a href="{{ route('patient.bookings.show', $booking) }}"
                                class="inline-flex items-center rounded-xl px-6 py-3 text-sm font-semibold text-white"
                                style="background-color: {{ $oaPrimary }};">
                                Back to Booking
                            </a>
                        </div>
                    </div>
                @endif
            </form>

        </div>
    </div>

    @if (count($availableSlots) > 0)
        <script>
            // Available slots data
            const availableSlots = @json($availableSlots);

            const dateSelect = document.getElementById('dateSelect');
            const timeSlotsContainer = document.getElementById('timeSlotsContainer');
            const timeSlotsGrid = document.getElementById('timeSlots');
            const selectedTimeInput = document.getElementById('selectedTime');
            const submitBtn = document.getElementById('submitBtn');

            // Handle date selection
            dateSelect.addEventListener('change', function() {
                const selectedDate = this.value;

                if (!selectedDate) {
                    timeSlotsContainer.style.display = 'none';
                    selectedTimeInput.value = '';
                    submitBtn.disabled = true;
                    return;
                }

                const times = availableSlots[selectedDate] || [];

                // Clear previous slots
                timeSlotsGrid.innerHTML = '';
                selectedTimeInput.value = '';
                submitBtn.disabled = true;

                if (times.length === 0) {
                    timeSlotsContainer.style.display = 'none';
                    return;
                }

                // Show time slots
                timeSlotsContainer.style.display = 'block';

                // Create time slot buttons
                times.forEach(time => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className =
                        'time-slot rounded-lg border-2 border-slate-200 bg-white px-4 py-3 text-sm font-medium text-slate-700 hover:border-emerald-500 hover:bg-emerald-50 hover:text-emerald-700 transition';
                    button.textContent = formatTime(time);
                    button.dataset.time = time;

                    button.addEventListener('click', function() {
                        // Remove selection from all buttons
                        document.querySelectorAll('.time-slot').forEach(btn => {
                            btn.classList.remove('border-emerald-500', 'bg-emerald-50',
                                'text-emerald-700', 'ring-2', 'ring-emerald-500');
                            btn.classList.add('border-slate-200', 'text-slate-700');
                        });

                        // Add selection to clicked button
                        this.classList.remove('border-slate-200', 'text-slate-700');
                        this.classList.add('border-emerald-500', 'bg-emerald-50', 'text-emerald-700',
                            'ring-2', 'ring-emerald-500');

                        // Set hidden input value
                        selectedTimeInput.value = time;
                        submitBtn.disabled = false;
                    });

                    timeSlotsGrid.appendChild(button);
                });
            });

            // Format time (HH:MM to h:MM AM/PM)
            function formatTime(time) {
                const [hours, minutes] = time.split(':');
                const hour = parseInt(hours);
                const ampm = hour >= 12 ? 'PM' : 'AM';
                const displayHour = hour % 12 || 12;
                return `${displayHour}:${minutes} ${ampm}`;
            }
        </script>
    @endif
@endsection
