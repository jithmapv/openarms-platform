@extends('layouts.admin')

@section('title', 'Admin Analytics')

@section('content')
    @php
        $oaPrimary = '#3fc787';
        $oa1 = '#39AC9F';
        $oa2 = '#3DB5A9';
        $oa3 = '#28C1A3';
        $oa4 = '#3DC7AE';

        $bookingBarColors = [
            'pending' => 'bg-yellow-500',
            'confirmed' => 'bg-blue-600',
            'completed' => 'bg-emerald-600',
            'cancelled' => 'bg-red-600',
            'no_show' => 'bg-gray-500',
        ];

        $modeBarColors = [
            'online' => 'bg-blue-600',
            'in_person' => 'bg-emerald-600',
            'both' => 'bg-purple-600',
        ];

        $statusBadges = [
            'pending' => 'bg-yellow-100 text-yellow-800 ring-1 ring-yellow-200',
            'confirmed' => 'bg-blue-100 text-blue-800 ring-1 ring-blue-200',
            'completed' => 'bg-emerald-100 text-emerald-800 ring-1 ring-emerald-200',
            'cancelled' => 'bg-red-100 text-red-800 ring-1 ring-red-200',
            'no_show' => 'bg-gray-100 text-gray-800 ring-1 ring-gray-200',
        ];

        $statCard = 'rounded-2xl border border-gray-200 bg-white p-5 shadow-sm hover:shadow-md transition';
    @endphp

    {{-- Page header --}}
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Analytics</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-semibold text-gray-900">Platform Overview</h1>
            <p class="mt-1 text-sm text-gray-500">Usage, bookings, and service performance at a glance.</p>
        </div>

        <div
            class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-600 shadow-sm">
            <span class="inline-block h-2 w-2 rounded-full" style="background-color: {{ $oaPrimary }};"></span>
            Updated just now
        </div>
    </div>

    {{-- Export Section --}}
    <div class="mb-6">
        <x-export-form title="Analytics Summary" :exportRoute="route('admin.analytics.export-analytics')" :includeStatus="false" :includeSorting="false" />
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <!-- Bookings Export -->
        <x-export-form title="Bookings" :exportRoute="route('admin.analytics.export-bookings')" :includeStatus="true" :statusOptions="[
            'pending' => 'Pending',
            'confirmed' => 'Confirmed',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'no_show' => 'No Show',
        ]" :includeSorting="true"
            :sortOptions="[
                'scheduled_at' => 'Scheduled Date',
                'created_at' => 'Created Date',
                'status' => 'Status',
            ]" />

        <!-- Payments Export -->
        <x-export-form title="Payments" :exportRoute="route('admin.analytics.export-payments')" :includeStatus="true" :statusOptions="[
            'succeeded' => 'Succeeded',
            'pending' => 'Pending',
            'failed' => 'Failed',
        ]" :includeSorting="true"
            :sortOptions="[
                'created_at' => 'Created Date',
                'paid_at' => 'Paid Date',
                'amount' => 'Amount',
            ]" />
    </div>

    {{-- Stat cards --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="{{ $statCard }}">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Users</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ number_format($stats['total_users']) }}</p>
                    <p class="mt-1 text-sm text-gray-500">
                        <span class="font-semibold text-gray-900">{{ number_format($stats['total_patients']) }}</span>
                        Patients
                        <span class="mx-1 text-gray-300">•</span>
                        <span
                            class="font-semibold text-gray-900">{{ number_format($stats['total_resource_persons']) }}</span>
                        Professionals
                    </p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl"
                    style="background-color: rgba(63, 199, 135, 0.15); color: {{ $oaPrimary }};">
                    👥
                </div>
            </div>
        </div>

        <div class="{{ $statCard }}">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-gray-500">Verified Professionals</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">
                        {{ number_format($stats['verified_professionals']) }}</p>
                    @if (($stats['pending_verifications'] ?? 0) > 0)
                        <span
                            class="mt-2 inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-orange-100 text-orange-800 ring-1 ring-orange-200">
                            {{ number_format($stats['pending_verifications']) }} pending
                        </span>
                    @else
                        <p class="mt-1 text-sm text-gray-500">No pending verifications</p>
                    @endif
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl"
                    style="background-color: rgba(57, 172, 159, 0.15); color: {{ $oa1 }};">
                    🛡️
                </div>
            </div>
        </div>

        <div class="{{ $statCard }}">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Bookings</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ number_format($stats['total_bookings']) }}</p>
                    <p class="mt-1 text-sm text-gray-500">
                        <span class="font-semibold" style="color: {{ $oa3 }};">
                            {{ number_format($stats['completed_bookings']) }}
                        </span>
                        completed
                    </p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl"
                    style="background-color: rgba(40, 193, 163, 0.15); color: {{ $oa3 }};">
                    📅
                </div>
            </div>
        </div>

        <div class="{{ $statCard }}">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Revenue</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">${{ number_format($stats['total_revenue'], 2) }}
                    </p>
                    <p class="mt-1 text-sm text-gray-500">From {{ number_format($stats['completed_bookings']) }} completed
                        sessions</p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl"
                    style="background-color: rgba(61, 199, 174, 0.15); color: {{ $oa4 }};">
                    💰
                </div>
            </div>
        </div>
    </section>

    {{-- Two panels --}}
    <section class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-5 py-4">
                <h3 class="text-base font-semibold text-gray-900">Booking Status Distribution</h3>
                <p class="mt-1 text-sm text-gray-500">At-a-glance breakdown of booking outcomes.</p>
            </div>
            <div class="px-5 py-5 space-y-4">
                @foreach ($bookingStatusDistribution as $status)
                    @php
                        $percentage =
                            ($stats['total_bookings'] ?? 0) > 0 ? ($status->count / $stats['total_bookings']) * 100 : 0;
                        $key = $status->status->value;
                        $bar = $bookingBarColors[$key] ?? 'bg-gray-400';
                    @endphp
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <span
                                class="text-sm font-medium text-gray-700 capitalize">{{ str_replace('_', ' ', $key) }}</span>
                            <span class="text-sm text-gray-500">{{ number_format($percentage, 1) }}%</span>
                        </div>
                        <div class="h-2.5 w-full rounded-full bg-gray-200">
                            <div class="{{ $bar }} h-2.5 rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-5 py-4">
                <h3 class="text-base font-semibold text-gray-900">Service Delivery Modes</h3>
                <p class="mt-1 text-sm text-gray-500">How services are delivered across the platform.</p>
            </div>
            <div class="px-5 py-5 space-y-4">
                @foreach ($deliveryModeDistribution as $mode)
                    @php
                        $percentage =
                            ($stats['total_services'] ?? 0) > 0 ? ($mode->count / $stats['total_services']) * 100 : 0;
                        $key = $mode->delivery_mode->value;
                        $bar = $modeBarColors[$key] ?? 'bg-gray-400';
                    @endphp
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <span
                                class="text-sm font-medium text-gray-700 capitalize">{{ str_replace('_', ' ', $key) }}</span>
                            <span class="text-sm text-gray-500">{{ number_format($percentage, 1) }}%</span>
                        </div>
                        <div class="h-2.5 w-full rounded-full bg-gray-200">
                            <div class="{{ $bar }} h-2.5 rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Lists --}}
    <section class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-5 py-4">
                <h3 class="text-base font-semibold text-gray-900">Top Service Programs</h3>
                <p class="mt-1 text-sm text-gray-500">Sorted by total bookings.</p>
            </div>
            <div class="p-5">
                @if (($topServices ?? collect())->isEmpty())
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-6 text-sm text-gray-600">No services
                        available yet</div>
                @else
                    <ul class="divide-y divide-gray-200">
                        @foreach ($topServices ?? collect() as $index => $service)
                            <li class="flex items-center gap-4 py-4">
                                <span
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-gray-100 text-sm font-semibold text-gray-700">
                                    {{ $index + 1 }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-gray-900">{{ $service->title }}</p>
                                    <p class="mt-1 text-sm text-gray-500">${{ number_format($service->price, 2) }} ·
                                        {{ $service->duration_minutes }} min</p>
                                </div>
                                <span class="ml-auto inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium"
                                    style="background-color: rgba(63, 199, 135, 0.18); color: #0f3d2a;">
                                    {{ $service->bookings_count }} bookings
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-5 py-4">
                <h3 class="text-base font-semibold text-gray-900">Top Resource Persons</h3>
                <p class="mt-1 text-sm text-gray-500">Sorted by completed bookings.</p>
            </div>
            <div class="p-5">
                @if (($topResourcePersons ?? collect())->isEmpty())
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-6 text-sm text-gray-600">No resource persons
                        available yet</div>
                @else
                    <ul class="divide-y divide-gray-200">
                        @foreach ($topResourcePersons as $index => $resourcePerson)
                            <li class="flex items-center gap-4 py-4">
                                <span
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-gray-100 text-sm font-semibold text-gray-700">
                                    {{ $index + 1 }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-gray-900">{{ $resourcePerson->name }}</p>
                                    <p class="truncate text-sm text-gray-500">{{ $resourcePerson->email }}</p>
                                </div>
                                <span class="ml-auto inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium"
                                    style="background-color: rgba(61, 199, 174, 0.18); color: #0b3f36;">
                                    {{ $resourcePerson->resource_person_bookings_count }} completed
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </section>

    {{-- Table --}}
    <section class="mt-6 rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 px-5 py-4">
            <h3 class="text-base font-semibold text-gray-900">Recent Bookings</h3>
            <p class="mt-1 text-sm text-gray-500">Latest activity (most recent first).</p>
        </div>

        @if (($recentBookings ?? collect())->isEmpty())
            <div class="p-10 text-center text-sm text-gray-600">No bookings yet</div>
        @else
            <div class="p-5">
                <div class="overflow-x-auto rounded-xl border border-gray-200">
                    <table class="w-full text-left text-sm text-gray-700">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-5 py-3">Date</th>
                                <th class="px-5 py-3">Patient</th>
                                <th class="px-5 py-3">Professional</th>
                                <th class="px-5 py-3">Service</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @foreach ($recentBookings as $booking)
                                @php
                                    $key = $booking->status->value;
                                    $badge = $statusBadges[$key] ?? 'bg-gray-100 text-gray-800 ring-1 ring-gray-200';
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-3 whitespace-nowrap font-medium text-gray-900">
                                        {{ $booking->created_at->format('M d, Y') }}</td>
                                    <td class="px-5 py-3 whitespace-nowrap">{{ $booking->patient->name }}</td>
                                    <td class="px-5 py-3 whitespace-nowrap">{{ $booking->resourcePerson->name }}</td>
                                    <td class="px-5 py-3">
                                        <span
                                            class="block max-w-[520px] truncate">{{ \Illuminate\Support\Str::limit($booking->serviceProgram->title, 70) }}</span>
                                    </td>
                                    <td class="px-5 py-3">
                                        <span
                                            class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $badge }}">
                                            {{ ucfirst(str_replace('_', ' ', $key)) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 whitespace-nowrap text-right font-semibold text-gray-900">
                                        ${{ number_format($booking->serviceProgram->price, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </section>
@endsection
