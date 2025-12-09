@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Platform Analytics</h1>
            <p class="text-gray-600 mt-2">Comprehensive statistics and performance metrics</p>
        </div>

        <!-- Overview Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Users -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-primary">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 uppercase">Total Users</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($stats['total_users']) }}</p>
                        <div class="mt-2 text-xs text-gray-500">
                            <span class="font-medium">{{ number_format($stats['total_patients']) }}</span> Patients
                            · <span class="font-medium">{{ number_format($stats['total_resource_persons']) }}</span> Professionals
                        </div>
                    </div>
                    <div class="w-12 h-12 bg-linear-to-br from-primary to-color-2 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Verified Professionals -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 uppercase">Verified Professionals</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($stats['verified_professionals']) }}</p>
                        @if($stats['pending_verifications'] > 0)
                        <div class="mt-2 text-xs text-orange-600">
                            <span class="font-medium">{{ number_format($stats['pending_verifications']) }}</span> Pending
                        </div>
                        @endif
                    </div>
                    <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Bookings -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 uppercase">Total Bookings</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($stats['total_bookings']) }}</p>
                        <div class="mt-2 text-xs text-gray-500">
                            <span class="font-medium text-green-600">{{ number_format($stats['completed_bookings']) }}</span> Completed
                        </div>
                    </div>
                    <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Revenue -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 uppercase">Total Revenue</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">${{ number_format($stats['total_revenue'], 2) }}</p>
                        <div class="mt-2 text-xs text-gray-500">
                            From {{ number_format($stats['completed_bookings']) }} completed sessions
                        </div>
                    </div>
                    <div class="w-12 h-12 bg-purple-500 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Booking Status Distribution -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Booking Status Distribution</h3>
                <div class="space-y-3">
                    @foreach($bookingStatusDistribution as $status)
                    @php
                        $percentage = $stats['total_bookings'] > 0 ? ($status->count / $stats['total_bookings']) * 100 : 0;
                        $statusColors = [
                            'pending' => 'bg-yellow-500',
                            'confirmed' => 'bg-blue-500',
                            'completed' => 'bg-green-500',
                            'cancelled' => 'bg-red-500',
                            'no_show' => 'bg-gray-500',
                        ];
                        $barColor = $statusColors[$status->status->value] ?? 'bg-gray-400';
                    @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-medium text-gray-700 capitalize">{{ str_replace('_', ' ', $status->status->value) }}</span>
                            <span class="text-gray-600">{{ number_format($status->count) }} ({{ number_format($percentage, 1) }}%)</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="{{ $barColor }} h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Delivery Mode Distribution -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Service Delivery Modes</h3>
                <div class="space-y-3">
                    @foreach($deliveryModeDistribution as $mode)
                    @php
                        $percentage = $stats['total_services'] > 0 ? ($mode->count / $stats['total_services']) * 100 : 0;
                        $modeColors = [
                            'online' => 'bg-blue-500',
                            'in_person' => 'bg-green-500',
                            'both' => 'bg-purple-500',
                        ];
                        $barColor = $modeColors[$mode->delivery_mode] ?? 'bg-gray-400';
                    @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-medium text-gray-700 capitalize">{{ str_replace('_', ' ', $mode->delivery_mode) }}</span>
                            <span class="text-gray-600">{{ number_format($mode->count) }} ({{ number_format($percentage, 1) }}%)</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="{{ $barColor }} h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Top Performers -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Top Services -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 bg-primary border-b">
                    <h3 class="text-lg font-bold text-white">Top Service Programs</h3>
                </div>
                <div class="p-6">
                    @if($topServices->isEmpty())
                    <p class="text-gray-500 text-center py-4">No services available yet</p>
                    @else
                    <div class="space-y-3">
                        @foreach($topServices as $index => $service)
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0 w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-sm font-bold text-gray-600">
                                {{ $index + 1 }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $service->title }}</p>
                                <p class="text-xs text-gray-500">${{ number_format($service->price, 2) }} · {{ $service->duration_minutes }} min</p>
                            </div>
                            <div class="flex-shrink-0">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-primary text-white">
                                    {{ $service->bookings_count }} bookings
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>

            <!-- Top Resource Persons -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 bg-color-2 border-b">
                    <h3 class="text-lg font-bold text-white">Top Resource Persons</h3>
                </div>
                <div class="p-6">
                    @if($topResourcePersons->isEmpty())
                    <p class="text-gray-500 text-center py-4">No resource persons available yet</p>
                    @else
                    <div class="space-y-3">
                        @foreach($topResourcePersons as $index => $resourcePerson)
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0 w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-sm font-bold text-gray-600">
                                {{ $index + 1 }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $resourcePerson->name }}</p>
                                <p class="text-xs text-gray-500">{{ $resourcePerson->email }}</p>
                            </div>
                            <div class="flex-shrink-0">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                    {{ $resourcePerson->resource_person_bookings_count }} completed
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-gray-700 border-b">
                <h3 class="text-lg font-bold text-white">Recent Bookings</h3>
            </div>
            <div class="overflow-x-auto">
                @if($recentBookings->isEmpty())
                <div class="p-8 text-center text-gray-500">
                    <p>No bookings yet</p>
                </div>
                @else
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Professional</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($recentBookings as $booking)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $booking->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $booking->patient->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $booking->resourcePerson->name }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ Str::limit($booking->serviceProgram->title, 30) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'confirmed' => 'bg-blue-100 text-blue-800',
                                        'completed' => 'bg-green-100 text-green-800',
                                        'cancelled' => 'bg-red-100 text-red-800',
                                        'no_show' => 'bg-gray-100 text-gray-800',
                                    ];
                                    $statusColor = $statusColors[$booking->status->value] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $statusColor }}">
                                    {{ ucfirst($booking->status->value) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                                ${{ number_format($booking->serviceProgram->price, 2) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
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

.border-primary {
    border-color: var(--primary);
}

.from-primary {
    --tw-gradient-from: var(--primary);
}

.to-color-2 {
    --tw-gradient-to: var(--color-2);
}

.bg-color-2 {
    background-color: var(--color-2);
}

.text-primary {
    color: var(--primary);
}
</style>
@endsection
