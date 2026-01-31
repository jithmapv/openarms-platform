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

    {{-- Revenue Statistics --}} <div class="mb-6 rounded-xl bg-blue-50 border border-blue-200 p-4">
        <div class="flex items-start gap-3">
            <svg class="h-5 w-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="text-sm text-blue-800">
                <p class="font-semibold">Commission Rate Information</p>
                <p class="mt-1">The commission percentage shown is the weighted average from all completed bookings in the
                    selected period. Each booking retains its original commission rate from when it was created, so changes
                    to platform settings only affect future bookings.</p>
            </div>
        </div>
    </div>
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
                    <p class="mt-1 text-xs text-gray-500">After
                        {{ number_format($revenueStats['commission_percentage'], 1) }}% avg. commission</p>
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
                    <p class="mt-1 text-xs text-gray-500">{{ number_format($revenueStats['commission_percentage'], 1) }}%
                        weighted avg. rate</p>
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
    <div class="mb-8 rounded-2xl bg-gradient-to-br from-gray-50 to-white border border-gray-200 shadow-lg p-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Bookings Overview</h2>
                <p class="text-sm text-gray-600 mt-1">Complete status breakdown for all booking types</p>
            </div>
            <div class="px-5 py-3 bg-white rounded-xl border-2 border-gray-200 shadow-sm">
                <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Total Bookings</p>
                <p class="text-3xl font-black text-gray-900 mt-1">{{ $bookingsByStatus->sum('count') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6">
            @php
                $allStatuses = [
                    'pending' => [
                        'bg' => 'from-amber-400 to-yellow-500',
                        'cardBg' => 'bg-gradient-to-br from-amber-50 to-yellow-50',
                        'border' => 'border-amber-200',
                        'text' => 'text-amber-900',
                        'iconColor' => 'text-amber-600',
                        'label' => 'Pending',
                        'description' => 'Awaiting confirmation',
                        'lightBadge' => 'bg-amber-100 text-amber-800',
                        'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
                    ],
                    'confirmed' => [
                        'bg' => 'from-blue-400 to-indigo-500',
                        'cardBg' => 'bg-gradient-to-br from-blue-50 to-indigo-50',
                        'border' => 'border-blue-200',
                        'text' => 'text-blue-900',
                        'iconColor' => 'text-blue-600',
                        'label' => 'Confirmed',
                        'description' => 'Scheduled & ready',
                        'lightBadge' => 'bg-blue-100 text-blue-800',
                        'icon' => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                    ],
                    'completed' => [
                        'bg' => 'from-emerald-400 to-teal-500',
                        'cardBg' => 'bg-gradient-to-br from-emerald-50 to-teal-50',
                        'border' => 'border-emerald-200',
                        'text' => 'text-emerald-900',
                        'iconColor' => 'text-emerald-600',
                        'label' => 'Completed',
                        'description' => 'Successfully finished',
                        'lightBadge' => 'bg-emerald-100 text-emerald-800',
                        'icon' =>
                            'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z',
                    ],
                    'cancelled' => [
                        'bg' => 'from-rose-400 to-red-500',
                        'cardBg' => 'bg-gradient-to-br from-rose-50 to-red-50',
                        'border' => 'border-rose-200',
                        'text' => 'text-rose-900',
                        'iconColor' => 'text-rose-600',
                        'label' => 'Cancelled',
                        'description' => 'Cancelled by user',
                        'lightBadge' => 'bg-rose-100 text-rose-800',
                        'icon' => 'M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                    ],
                    'no_show' => [
                        'bg' => 'from-gray-400 to-slate-500',
                        'cardBg' => 'bg-gradient-to-br from-gray-50 to-slate-50',
                        'border' => 'border-gray-200',
                        'text' => 'text-gray-900',
                        'iconColor' => 'text-gray-600',
                        'label' => 'No Show',
                        'description' => 'Patient did not attend',
                        'lightBadge' => 'bg-gray-100 text-gray-800',
                        'icon' =>
                            'M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636',
                    ],
                ];
                $totalBookings = $bookingsByStatus->sum('count');
            @endphp

            @foreach ($allStatuses as $statusKey => $config)
                @php
                    $count = $bookingsByStatus->get($statusKey)?->count ?? 0;
                    $percentage = $totalBookings > 0 ? ($count / $totalBookings) * 100 : 0;
                @endphp
                <div
                    class="group relative overflow-hidden rounded-2xl {{ $config['cardBg'] }} border-2 {{ $config['border'] }} hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                    {{-- Top gradient bar --}}
                    <div class="h-1.5 w-full bg-gradient-to-r {{ $config['bg'] }}"></div>

                    <div class="p-6">
                        {{-- Icon & Badge --}}
                        <div class="flex items-center justify-between mb-5">
                            <div
                                class="h-14 w-14 rounded-2xl {{ $config['iconBg'] }} flex items-center justify-center shadow-sm">
                                <svg class="h-7 w-7 {{ $config['iconColor'] }}" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $config['icon'] }}" />
                                </svg>
                            </div>
                            @if ($totalBookings > 0 && $count > 0)
                                <span class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $config['lightBadge'] }} border">
                                    {{ number_format($percentage, 1) }}%
                                </span>
                            @endif
                        </div>

                        {{-- Status Label --}}
                        <div class="mb-5">
                            <h3 class="text-base font-bold {{ $config['text'] }} uppercase tracking-wide mb-1.5">
                                {{ $config['label'] }}
                            </h3>
                            <p class="text-sm {{ $config['text'] }} opacity-70 leading-tight">
                                {{ $config['description'] }}</p>
                        </div>

                        {{-- Count with progress bar --}}
                        <div class="space-y-3">
                            <div class="flex items-baseline gap-2">
                                <p class="text-5xl font-black {{ $config['text'] }} leading-none">
                                    {{ $count }}
                                </p>
                            </div>
                            <p class="text-sm {{ $config['text'] }} opacity-60 font-semibold">
                                {{ $count != 1 ? 'Bookings' : 'Booking' }}
                            </p>
                            {{-- Progress bar --}}
                            @if ($totalBookings > 0)
                                <div class="w-full h-1.5 bg-white/60 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r {{ $config['bg'] }} rounded-full transition-all duration-500"
                                        style="width: {{ $percentage }}%"></div>
                                </div>
                            @else
                                <div class="w-full h-1.5 bg-gray-200 rounded-full"></div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Daily Bookings Chart --}}
    @if ($dailyBookings->isNotEmpty())
        <div class="mb-6 rounded-2xl border border-gray-200 bg-white shadow-sm p-5">
            <h2 class="text-base font-semibold text-gray-900 mb-4">Daily Bookings & Revenue</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase">Bookings
                            </th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase">Revenue</th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase">Commission
                            </th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-gray-500 uppercase">Earnings
                            </th>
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
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Date &
                            Time</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Patient
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Service
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Status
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
