@extends('layouts.admin')

@section('title', 'Admin - Resource Person Analytics')

@section('content')
    @php
        $oaPrimary = '#3FC787';
        $profile = $resourcePerson->resourcePersonProfile;
    @endphp

    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Analytics</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-semibold text-gray-900">
                {{ $resourcePerson->name }}
            </h1>
            <p class="mt-1 text-sm text-gray-500">Bookings and revenue analytics</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.resource-persons.index') }}"
                class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back
            </a>
        </div>
    </div>

    {{-- Date Range Filter --}}
    <div class="mb-6">
        <form method="GET" action="{{ route('admin.resource-persons.show', $resourcePerson) }}"
            class="flex flex-col sm:flex-row gap-2 sm:items-center">
            <div class="flex-1">
                <label for="start_date" class="block text-xs font-semibold text-gray-500 uppercase mb-1">Start Date</label>
                <input type="date" name="start_date" id="start_date"
                    value="{{ request('start_date', $startDate->format('Y-m-d')) }}"
                    class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-4 focus:ring-emerald-100" />
            </div>

            <div class="flex-1">
                <label for="end_date" class="block text-xs font-semibold text-gray-500 uppercase mb-1">End Date</label>
                <input type="date" name="end_date" id="end_date"
                    value="{{ request('end_date', $endDate->format('Y-m-d')) }}"
                    class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-4 focus:ring-emerald-100" />
            </div>

            <div class="flex-1">
                <label for="status" class="block text-xs font-semibold text-gray-500 uppercase mb-1">Status</label>
                <select name="status" id="status"
                    class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-4 focus:ring-emerald-100">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div class="flex gap-2 items-end">
                <button type="submit" class="rounded-lg px-4 py-2 text-sm font-semibold text-white shadow-sm"
                    style="background: linear-gradient(135deg, {{ $oaPrimary }}, #2FA278);">
                    Apply
                </button>
                @if (request()->hasAny(['start_date', 'end_date', 'status']))
                    <a href="{{ route('admin.resource-persons.show', $resourcePerson) }}"
                        class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Revenue Statistics --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Total Revenue</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900">
                        ${{ number_format($revenueStats['total_revenue'], 2) }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500">{{ $revenueStats['total_bookings'] }} bookings</p>
                </div>
                <div class="h-12 w-12 rounded-full flex items-center justify-center bg-emerald-50">
                    <svg class="h-6 w-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Professional Earnings</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900">
                        ${{ number_format($revenueStats['resource_person_earnings'], 2) }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500">After {{ $revenueStats['commission_percentage'] }}% commission
                    </p>
                </div>
                <div class="h-12 w-12 rounded-full flex items-center justify-center bg-blue-50">
                    <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Platform Commission</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900">
                        ${{ number_format($revenueStats['platform_commission'], 2) }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500">{{ $revenueStats['commission_percentage'] }}% of revenue</p>
                </div>
                <div class="h-12 w-12 rounded-full flex items-center justify-center bg-purple-50">
                    <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Avg Booking Value</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900">
                        ${{ number_format($revenueStats['average_booking_value'], 2) }}
                    </p>
                    <p class="mt-1 text-xs text-gray-500">Per booking</p>
                </div>
                <div class="h-12 w-12 rounded-full flex items-center justify-center bg-orange-50">
                    <svg class="h-6 w-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Bookings by Status --}}
    @if ($bookingsByStatus->isNotEmpty())
        <div class="mb-6 rounded-2xl border border-gray-200 bg-white shadow-sm p-5">
            <h2 class="text-base font-semibold text-gray-900 mb-4">Bookings by Status</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach ($bookingsByStatus as $status => $data)
                    @php
                        $statusColors = [
                            'pending' => [
                                'bg' => 'bg-yellow-50',
                                'text' => 'text-yellow-800',
                                'ring' => 'ring-yellow-200',
                            ],
                            'confirmed' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-800', 'ring' => 'ring-blue-200'],
                            'completed' => [
                                'bg' => 'bg-emerald-50',
                                'text' => 'text-emerald-800',
                                'ring' => 'ring-emerald-200',
                            ],
                            'cancelled' => ['bg' => 'bg-red-50', 'text' => 'text-red-800', 'ring' => 'ring-red-200'],
                        ];
                        $colors = $statusColors[$status->value] ?? [
                            'bg' => 'bg-gray-50',
                            'text' => 'text-gray-800',
                            'ring' => 'ring-gray-200',
                        ];
                    @endphp
                    <div class="rounded-lg {{ $colors['bg'] }} border {{ $colors['ring'] }} p-4">
                        <p class="text-xs font-semibold {{ $colors['text'] }} uppercase">{{ ucfirst($status->value) }}
                        </p>
                        <p class="mt-2 text-2xl font-bold {{ $colors['text'] }}">{{ $data->count }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Daily Bookings Chart --}}
    @if ($dailyBookings->isNotEmpty())
        <div class="mb-6 rounded-2xl border border-gray-200 bg-white shadow-sm p-5">
            <h2 class="text-base font-semibold text-gray-900 mb-4">Daily Bookings & Revenue</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase">Bookings</th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase">Revenue</th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase">Commission</th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase">Earnings</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @php
                            $period = new DatePeriod($startDate, new DateInterval('P1D'), $endDate->addDay());
                        @endphp
                        @foreach ($period as $date)
                            @php
                                $dateStr = $date->format('Y-m-d');
                                $bookingCount = $dailyBookings->get($dateStr)?->count ?? 0;
                                $revenueData = $revenueStats['daily_revenue']->get($dateStr);
                            @endphp
                            @if ($bookingCount > 0 || $revenueData)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                        {{ $date->format('M d, Y') }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-700 text-right">
                                        {{ $bookingCount }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-700 text-right">
                                        ${{ number_format($revenueData?->total_revenue ?? 0, 2) }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-700 text-right">
                                        ${{ number_format($revenueData?->total_commission ?? 0, 2) }}
                                    </td>
                                    <td class="px-4 py-3 text-sm font-semibold text-emerald-600 text-right">
                                        ${{ number_format($revenueData?->earnings ?? 0, 2) }}
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Bookings List --}}
    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-gray-200 px-5 py-4">
            <h2 class="text-base font-semibold text-gray-900">Bookings Details</h2>
            <p class="mt-1 text-sm text-gray-500">All bookings within the selected date range</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date &
                            Time</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Patient
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Service
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Amount
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Earnings</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($bookings as $booking)
                        @php
                            $statusBadge = [
                                'pending' => 'bg-yellow-50 text-yellow-800 ring-1 ring-yellow-200',
                                'confirmed' => 'bg-blue-50 text-blue-800 ring-1 ring-blue-200',
                                'completed' => 'bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200',
                                'cancelled' => 'bg-red-50 text-red-800 ring-1 ring-red-200',
                            ];
                            $badgeCls =
                                $statusBadge[$booking->status->value] ??
                                'bg-gray-50 text-gray-800 ring-1 ring-gray-200';
                            $payment = $booking->payment;
                            $earnings = $payment ? $payment->amount - $payment->platform_commission : 0;
                        @endphp

                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $booking->scheduled_at->format('M d, Y') }}<br>
                                <span class="text-xs text-gray-500">{{ $booking->scheduled_at->format('g:i A') }}</span>
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $booking->patient->name }}
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $booking->serviceProgram->title ?? 'N/A' }}
                            </td>

                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium {{ $badgeCls }}">
                                    {{ ucfirst($booking->status->value) }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-900 text-right">
                                @if ($payment)
                                    ${{ number_format($payment->amount, 2) }}
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-sm font-semibold text-emerald-600 text-right">
                                @if ($payment && $payment->status === 'succeeded')
                                    ${{ number_format($earnings, 2) }}
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                No bookings found for the selected date range.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
