@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="mb-6">
                <a href="{{ route('professional.show', $service->resourcePerson->resourcePersonProfile) }}"
                    class="text-primary hover:text-color-2 font-medium">
                    ← Back to Profile
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Booking Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-md p-8">
                        <h1 class="text-3xl font-bold text-gray-900 mb-6">Book a Session</h1>

                        @if (session('error'))
                            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6">
                                {{ session('error') }}
                            </div>
                        @endif

                        <form action="{{ route('booking.store', $service) }}" method="POST" id="bookingForm">
                            @csrf
                            <input type="hidden" name="service_id" value="{{ $service->id }}">

                            <!-- Service Info -->
                            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                                <h3 class="font-semibold text-gray-900 mb-2">{{ $service->title }}</h3>
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div class="flex items-center text-gray-700">
                                        <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        {{ $service->duration_minutes }} minutes
                                    </div>
                                    <div class="flex items-center text-gray-700">
                                        <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        ${{ number_format($service->price, 2) }}
                                    </div>
                                </div>
                            </div>

                            <!-- Date Selection -->
                            <div class="mb-6">
                                <label for="scheduled_date" class="block text-sm font-medium text-gray-700 mb-2">
                                    Select Date <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="scheduled_date" id="scheduled_date"
                                    min="{{ now()->addDay()->format('Y-m-d') }}"
                                    max="{{ now()->addDays(30)->format('Y-m-d') }}" @class([
                                        'w-full px-4 py-2 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent',
                                        'border border-red-500' => $errors->has('scheduled_date'),
                                        'border border-gray-300' => !$errors->has('scheduled_date'),
                                    ]) required
                                    onchange="loadTimeSlots()">
                                @error('scheduled_date')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Time Selection -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Select Time <span class="text-red-500">*</span>
                                </label>
                                <div id="timeSlotsContainer" class="text-gray-500">
                                    Please select a date first
                                </div>
                                <input type="hidden" name="scheduled_time" id="scheduled_time" required>
                                @error('scheduled_time')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Notes -->
                            <div class="mb-6">
                                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                                    Notes (Optional)
                                </label>
                                <textarea name="notes" id="notes" rows="3" @class([
                                    'w-full px-4 py-2 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent',
                                    'border border-red-500' => $errors->has('notes'),
                                    'border border-gray-300' => !$errors->has('notes'),
                                ])
                                    placeholder="Any specific concerns or topics you'd like to discuss...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                                <p class="text-gray-500 text-sm mt-1">Maximum 500 characters</p>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit"
                                class="w-full px-6 py-3 bg-primary hover:opacity-90 text-white rounded-lg font-medium transition">
                                Continue to Payment
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Summary Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-md p-6 sticky top-6">
                        <h3 class="font-bold text-gray-900 mb-4">Professional</h3>
                        <div class="flex items-center space-x-3 mb-6">
                            <div
                                class="w-12 h-12 bg-linear-to-br from-primary to-color-2 rounded-full flex items-center justify-center text-white font-bold">
                                {{ substr($service->resourcePerson->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $service->resourcePerson->name }}</p>
                                @if ($service->resourcePerson->resourcePersonProfile->professional_title)
                                    <p class="text-sm text-gray-600">
                                        {{ $service->resourcePerson->resourcePersonProfile->professional_title }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="border-t pt-4">
                            <h3 class="font-bold text-gray-900 mb-4">Important Information</h3>
                            <ul class="space-y-3 text-sm text-gray-700">
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-green-500 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Payment is required to confirm booking</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-green-500 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Google Meet link will be sent after confirmation</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-green-500 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Free cancellation up to 24 hours before session</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-yellow-500 shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    <span>Cancellations within 24 hours are non-refundable</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Available slots data from server
        const availableSlots = @json($availableSlots);

        function loadTimeSlots() {
            const dateInput = document.getElementById('scheduled_date');
            const timeSlotsContainer = document.getElementById('timeSlotsContainer');
            const timeInput = document.getElementById('scheduled_time');

            const selectedDate = dateInput.value;

            if (!selectedDate) {
                timeSlotsContainer.innerHTML = '<p class="text-gray-500">Please select a date first</p>';
                return;
            }

            const slots = availableSlots[selectedDate] || [];

            if (slots.length === 0) {
                timeSlotsContainer.innerHTML = '<p class="text-gray-500">No available time slots for this date</p>';
                return;
            }

            let html = '<div class="grid grid-cols-3 gap-2">';
            slots.forEach(time => {
                html += `
            <button type="button"
                    class="time-slot px-3 py-2 border border-gray-300 rounded-lg hover:border-primary hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-primary text-sm transition"
                    onclick="selectTime('${time}')">
                ${time}
            </button>
        `;
            });
            html += '</div>';

            timeSlotsContainer.innerHTML = html;
            timeInput.value = '';
        }

        function selectTime(time) {
            // Remove selected class from all slots
            document.querySelectorAll('.time-slot').forEach(slot => {
                slot.classList.remove('bg-primary', 'text-white', 'border-primary');
                slot.classList.add('border-gray-300');
            });

            // Add selected class to clicked slot
            event.target.classList.remove('border-gray-300');
            event.target.classList.add('bg-primary', 'text-white', 'border-primary');

            // Set hidden input value
            document.getElementById('scheduled_time').value = time;
        }

        // Form validation
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            const timeInput = document.getElementById('scheduled_time');
            if (!timeInput.value) {
                e.preventDefault();
                alert('Please select a time slot');
            }
        });
    </script>

    <style>
        :root {
            --primary: #3FC787;
            --color-2: #39AC9F;
        }

        .bg-primary {
            background-color: var(--primary);
        }

        .text-primary {
            color: var(--primary);
        }

        .border-primary {
            border-color: var(--primary);
        }

        .from-primary {
            --tw-gradient-from: var(--primary);
        }

        .to-color-2 {
            --tw-gradient-to: var(--color-2);
        }

        .hover\:text-color-2:hover {
            color: var(--color-2);
        }

        .focus\:ring-primary:focus {
            --tw-ring-color: var(--primary);
        }
    </style>
@endsection
