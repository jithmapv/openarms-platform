@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Reschedule Appointment</h1>
        <p class="mt-2 text-gray-600">Change your appointment time with {{ $booking->resourcePerson->name }}</p>
    </div>

    <!-- Booking Details -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">Current Booking Details</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-600">Service</p>
                <p class="font-medium">{{ $booking->serviceProgram->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Current Time</p>
                <p class="font-medium">{{ $booking->scheduled_at->format('F j, Y \a\t g:i A') }}</p>
            </div>
        </div>
    </div>

    <!-- Reschedule Form -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form action="{{ route('patient.bookings.reschedule.store', $booking) }}" method="POST">
            @csrf

            <div class="mb-6">
                <label for="scheduled_at" class="block text-sm font-medium text-gray-700 mb-2">
                    New Appointment Time *
                </label>
                <input
                    type="datetime-local"
                    name="scheduled_at"
                    id="scheduled_at"
                    required
                    min="{{ now()->addDay()->format('Y-m-d\TH:i') }}"
                    @class([
                        'w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent',
                        'border-red-300' => $errors->has('scheduled_at'),
                        'border-gray-300' => !$errors->has('scheduled_at'),
                    ])
                    value="{{ old('scheduled_at') }}">
                @error('scheduled_at')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="reason" class="block text-sm font-medium text-gray-700 mb-2">
                    Reason for Rescheduling (Optional)
                </label>
                <textarea
                    name="reason"
                    id="reason"
                    rows="3"
                    maxlength="500"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Let us know why you need to reschedule...">{{ old('reason') }}</textarea>
            </div>

            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">
                            Appointments can only be rescheduled at least 24 hours in advance. The resource person will be notified of this change.
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex gap-4">
                <button
                    type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Confirm Reschedule
                </button>
                <a
                    href="{{ route('patient.bookings.show', $booking) }}"
                    class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
