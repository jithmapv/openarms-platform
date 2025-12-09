@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Booking Details #{{ $booking->id }}</h1>
        <a href="{{ route('admin.bookings.index') }}" class="text-blue-600 hover:text-blue-800">← Back to All Bookings</a>
    </div>

    <!-- Booking Status -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">Status</h2>
                <div class="mt-2">
                    <span @class([
                        'px-4 py-2 text-sm font-medium rounded-full',
                        'bg-yellow-100 text-yellow-800' => $booking->status->value === 'pending',
                        'bg-blue-100 text-blue-800' => $booking->status->value === 'confirmed',
                        'bg-green-100 text-green-800' => $booking->status->value === 'completed',
                        'bg-red-100 text-red-800' => $booking->status->value === 'cancelled',
                    ])>
                        {{ ucfirst($booking->status->value) }}
                    </span>
                </div>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-600">Scheduled For</p>
                <p class="text-lg font-semibold text-gray-900">{{ $booking->scheduled_at->format('F j, Y') }}</p>
                <p class="text-sm text-gray-600">{{ $booking->scheduled_at->format('g:i A') }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Patient Information -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Patient Information</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-600">Name</p>
                    <p class="font-medium text-gray-900">{{ $booking->patient->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Email</p>
                    <p class="text-gray-900">{{ $booking->patient->email }}</p>
                </div>
                @if($booking->patient->patientProfile)
                    <div>
                        <p class="text-sm text-gray-600">Phone</p>
                        <p class="text-gray-900">{{ $booking->patient->patientProfile->phone ?? 'N/A' }}</p>
                    </div>
                @endif
                <div class="pt-2">
                    <a href="{{ route('admin.users.show', $booking->patient) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                        View Full Profile →
                    </a>
                </div>
            </div>
        </div>

        <!-- Resource Person Information -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Resource Person</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-600">Name</p>
                    <p class="font-medium text-gray-900">{{ $booking->resourcePerson->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Email</p>
                    <p class="text-gray-900">{{ $booking->resourcePerson->email }}</p>
                </div>
                @if($booking->resourcePerson->resourcePersonProfile)
                    <div>
                        <p class="text-sm text-gray-600">Specialization</p>
                        <p class="text-gray-900">{{ $booking->resourcePerson->resourcePersonProfile->specialization ?? 'N/A' }}</p>
                    </div>
                @endif
                <div class="pt-2">
                    <a href="{{ route('admin.users.show', $booking->resourcePerson) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                        View Full Profile →
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Service & Payment -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Service & Payment</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <p class="text-sm text-gray-600">Service</p>
                <p class="font-medium text-gray-900">{{ $booking->serviceProgram->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Price</p>
                <p class="font-medium text-gray-900">${{ number_format($booking->serviceProgram->price, 2) }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Payment Status</p>
                @if($booking->payment)
                    <span @class([
                        'px-3 py-1 text-xs font-medium rounded-full',
                        'bg-green-100 text-green-800' => $booking->payment->status === 'completed',
                        'bg-yellow-100 text-yellow-800' => $booking->payment->status === 'pending',
                        'bg-gray-100 text-gray-800' => $booking->payment->status === 'refunded',
                    ])>
                        {{ ucfirst($booking->payment->status) }}
                    </span>
                @else
                    <span class="text-gray-500">No payment</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Notes -->
    @if($booking->patient_notes || $booking->resource_person_notes)
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Notes</h3>
            <div class="space-y-4">
                @if($booking->patient_notes)
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Patient Notes</p>
                        <p class="text-gray-700 p-3 bg-gray-50 rounded">{{ $booking->patient_notes }}</p>
                    </div>
                @endif
                @if($booking->resource_person_notes)
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Resource Person Notes</p>
                        <p class="text-gray-700 p-3 bg-gray-50 rounded">{{ $booking->resource_person_notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Reschedule History -->
    @if($booking->reschedules && $booking->reschedules->count() > 0)
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Reschedule History</h3>
            <div class="space-y-3">
                @foreach($booking->reschedules as $reschedule)
                    <div class="border-l-4 border-blue-400 pl-4 py-2">
                        <p class="text-sm text-gray-600">
                            Rescheduled by <strong>{{ $reschedule->initiator->name }}</strong> on {{ $reschedule->created_at->format('M j, Y') }}
                        </p>
                        <p class="text-sm text-gray-700 mt-1">
                            From: {{ $reschedule->old_scheduled_at->format('M j, Y g:i A') }} →
                            To: {{ $reschedule->new_scheduled_at->format('M j, Y g:i A') }}
                        </p>
                        @if($reschedule->reason)
                            <p class="text-sm text-gray-600 mt-1 italic">Reason: {{ $reschedule->reason }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Google Meet Info -->
    @if($booking->google_meet_link)
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-blue-900 mb-2">Google Meet Link</h3>
            <a href="{{ $booking->google_meet_link }}" target="_blank" class="text-blue-600 hover:text-blue-800 break-all">
                {{ $booking->google_meet_link }}
            </a>
            <p class="text-sm text-blue-700 mt-2">Generated: {{ $booking->meet_link_generated_at->diffForHumans() }}</p>
        </div>
    @endif
</div>
@endsection
