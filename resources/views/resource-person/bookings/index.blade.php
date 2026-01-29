@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">My Bookings</h1>
                <p class="text-gray-600 mt-2">Manage your client appointments and sessions</p>
            </div>

            <!-- Success Message -->
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Upcoming Bookings -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
                <div class="px-6 py-4 bg-primary border-b">
                    <h2 class="text-xl font-bold text-white">Upcoming Bookings</h2>
                </div>

                @if (!is_countable($upcomingBookings) || count($upcomingBookings) === 0)
                    <div class="p-8 text-center text-gray-500">
                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p>No upcoming bookings</p>
                    </div>
                @else
                    <div class="divide-y divide-gray-200">
                        @foreach ($upcomingBookings as $booking)
                            <div class="p-6 hover:bg-gray-50 transition">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <!-- Service & Patient Info -->
                                        <div class="flex items-start space-x-4">
                                            <div class="shrink-0">
                                                <div
                                                    class="w-12 h-12 bg-linear-to-br from-primary to-color-2 rounded-full flex items-center justify-center text-white text-xl font-bold">
                                                    {{ substr($booking->patient->name, 0, 1) }}
                                                </div>
                                            </div>
                                            <div class="flex-1">
                                                <h3 class="text-lg font-semibold text-gray-900">
                                                    {{ $booking->serviceProgram->title }}</h3>
                                                <p class="text-sm text-gray-600 mt-1">Patient: {{ $booking->patient->name }}
                                                </p>
                                                <p class="text-sm text-gray-500 mt-1">{{ $booking->patient->email }}</p>
                                            </div>
                                        </div>

                                        <!-- Booking Details -->
                                        <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                                            <div>
                                                <p class="text-xs text-gray-500 uppercase">Date & Time</p>
                                                <p class="text-sm text-gray-900 font-medium mt-1">
                                                    {{ $booking->scheduled_at->format('M d, Y \a\t g:i A') }}
                                                </p>
                                            </div>
                                            <div>
                                                <p class="text-xs text-gray-500 uppercase">Duration</p>
                                                <p class="text-sm text-gray-900 font-medium mt-1">
                                                    {{ $booking->serviceProgram->duration_minutes }} minutes
                                                </p>
                                            </div>
                                            <div>
                                                <p class="text-xs text-gray-500 uppercase">Status</p>
                                                @php
                                                    $statusColors = [
                                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                                        'confirmed' => 'bg-blue-100 text-blue-800',
                                                    ];
                                                    $statusColor =
                                                        $statusColors[$booking->status->value] ??
                                                        'bg-gray-100 text-gray-800';
                                                @endphp
                                                <span
                                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold mt-1 {{ $statusColor }}">
                                                    {{ ucfirst($booking->status->value) }}
                                                </span>
                                            </div>
                                        </div>

                                        @if ($booking->patient_notes)
                                            <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                                                <p class="text-xs text-gray-500 uppercase mb-1">Patient Notes</p>
                                                <p class="text-sm text-gray-900">{{ $booking->patient_notes }}</p>
                                            </div>
                                        @endif

                                        <!-- Google Meet Link -->
                                        @if ($booking->google_meet_link && $booking->status->value === 'confirmed')
                                            <div class="mt-4">
                                                <a href="{{ $booking->google_meet_link }}" target="_blank"
                                                    class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition">
                                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                                        <path
                                                            d="M15 12c0 1.654-1.346 3-3 3s-3-1.346-3-3 1.346-3 3-3 3 1.346 3 3zm9-.449s-4.252 8.449-11.985 8.449c-7.18 0-12.015-8.449-12.015-8.449s4.446-7.551 12.015-7.551c7.694 0 11.985 7.551 11.985 7.551zm-7 .449c0-2.757-2.243-5-5-5s-5 2.243-5 5 2.243 5 5 5 5-2.243 5-5z" />
                                                    </svg>
                                                    Join Google Meet
                                                </a>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Actions -->
                                    <div class="ml-6 flex flex-col space-y-2">
                                        <a href="{{ route('resource-person.bookings.show', $booking) }}"
                                            class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-lg text-sm font-medium text-center transition">
                                            View Details
                                        </a>
                                        @if ($booking->status->value === 'pending')
                                            <form action="{{ route('resource-person.bookings.updateStatus', $booking) }}"
                                                method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="confirmed">
                                                <button type="submit"
                                                    class="w-full px-4 py-2 bg-primary hover:opacity-90 text-white rounded-lg text-sm font-medium transition">
                                                    Confirm
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Past Bookings -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 bg-gray-700 border-b">
                    <h2 class="text-xl font-bold text-white">Past Bookings</h2>
                </div>

                @if (!is_countable($pastBookings) || count($pastBookings) === 0)
                    <div class="p-8 text-center text-gray-500">
                        <p>No past bookings</p>
                    </div>
                @else
                    <div class="divide-y divide-gray-200">
                        @foreach ($pastBookings as $booking)
                            <div class="p-6 hover:bg-gray-50 transition">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <!-- Service & Patient Info -->
                                        <div class="flex items-start space-x-4">
                                            <div class="shrink-0">
                                                <div
                                                    class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center text-gray-600 text-xl font-bold">
                                                    {{ substr($booking->patient->name, 0, 1) }}
                                                </div>
                                            </div>
                                            <div class="flex-1">
                                                <h3 class="text-lg font-semibold text-gray-900">
                                                    {{ $booking->serviceProgram->title }}</h3>
                                                <p class="text-sm text-gray-600 mt-1">Patient:
                                                    {{ $booking->patient->name }}</p>
                                            </div>
                                        </div>

                                        <!-- Booking Details -->
                                        <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                                            <div>
                                                <p class="text-xs text-gray-500 uppercase">Date & Time</p>
                                                <p class="text-sm text-gray-900 font-medium mt-1">
                                                    {{ $booking->scheduled_at->format('M d, Y \a\t g:i A') }}
                                                </p>
                                            </div>
                                            <div>
                                                <p class="text-xs text-gray-500 uppercase">Duration</p>
                                                <p class="text-sm text-gray-900 font-medium mt-1">
                                                    {{ $booking->serviceProgram->duration_minutes }} minutes
                                                </p>
                                            </div>
                                            <div>
                                                <p class="text-xs text-gray-500 uppercase">Status</p>
                                                @php
                                                    $statusColors = [
                                                        'completed' => 'bg-green-100 text-green-800',
                                                        'cancelled' => 'bg-red-100 text-red-800',
                                                        'no_show' => 'bg-gray-100 text-gray-800',
                                                    ];
                                                    $statusColor =
                                                        $statusColors[$booking->status->value] ??
                                                        'bg-gray-100 text-gray-800';
                                                @endphp
                                                <span
                                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold mt-1 {{ $statusColor }}">
                                                    {{ ucfirst(str_replace('_', ' ', $booking->status->value)) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Actions -->
                                    <div class="ml-6">
                                        <a href="{{ route('resource-person.bookings.show', $booking) }}"
                                            class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-lg text-sm font-medium transition">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        :root {
            --primary: #3FC787;
            --color-2: #39AC9F;
            --color-3: #3DB5A9;
            --color-4: #28C1A3;
            --color-5: #3DC7AE;
        }

        .bg-primary {
            background-color: var(--primary);
        }

        .from-primary {
            --tw-gradient-from: var(--primary);
        }

        .to-color-2 {
            --tw-gradient-to: var(--color-2);
        }
    </style>
@endsection
