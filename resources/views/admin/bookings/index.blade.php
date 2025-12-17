@extends('layouts.admin')

@section('title', 'Admin - Bookings')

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
@endphp

{{-- Page header --}}
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Bookings</p>
        <h1 class="mt-1 text-2xl sm:text-3xl font-semibold text-gray-900">All Bookings</h1>
        <p class="mt-1 text-sm text-gray-500">Filter, review, and open booking details.</p>
    </div>

    <div class="flex items-center gap-2">
        @if(request()->hasAny(['status','search']) && (request('status') || request('search')))
            <a href="{{ route('admin.bookings.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Clear filters
            </a>
        @endif

        <span class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-600 shadow-sm">
            <span class="inline-block h-2 w-2 rounded-full" style="background-color: {{ $oaPrimary }};"></span>
            Total: {{ $bookings->total() }}
        </span>
    </div>
</div>

{{-- Filters --}}
<div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
    <div class="border-b border-gray-200 px-5 py-4">
        <h3 class="text-base font-semibold text-gray-900">Filters</h3>
        <p class="mt-1 text-sm text-gray-500">Use status or search by name.</p>
    </div>

    <div class="p-5">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <div class="md:col-span-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status"
                        class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900
                               focus:border-emerald-300 focus:ring-4 focus:ring-emerald-100">
                    <option value="">All Statuses</option>
                    @foreach(['pending','confirmed','completed','cancelled','no_show'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_',' ', $s)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Patient or provider name..."
                       class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900
                              focus:border-emerald-300 focus:ring-4 focus:ring-emerald-100">
            </div>

            <div class="md:col-span-2 flex items-end">
                <button type="submit"
                        class="w-full inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-white shadow-sm
                               focus:outline-none focus:ring-4"
                        style="background-color: {{ $oaPrimary }};"
                        onmouseover="this.style.filter='brightness(0.95)'"
                        onmouseout="this.style.filter='none'">
                    Apply
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="mt-6 rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
    <div class="border-b border-gray-200 px-5 py-4 flex items-center justify-between">
        <div>
            <h3 class="text-base font-semibold text-gray-900">Bookings</h3>
            <p class="mt-1 text-sm text-gray-500">Showing {{ $bookings->count() }} on this page.</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Patient</th>
                    <th class="px-6 py-3">Provider</th>
                    <th class="px-6 py-3">Service</th>
                    <th class="px-6 py-3">Date</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Payment</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($bookings as $booking)
                    @php
                        $statusKey = $booking->status->value ?? 'pending';
                        $statusCls = $statusBadges[$statusKey] ?? 'bg-gray-100 text-gray-800 ring-1 ring-gray-200';

                        $payKey = $booking->payment->status ?? null;
                        $payCls = $payKey ? ($paymentBadges[$payKey] ?? 'bg-gray-100 text-gray-800 ring-1 ring-gray-200') : null;
                    @endphp

                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">#{{ $booking->id }}</td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="font-medium text-gray-900">{{ $booking->patient->name }}</div>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="font-medium text-gray-900">{{ $booking->resourcePerson->name }}</div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="max-w-[420px] truncate text-gray-900">
                                {{ $booking->serviceProgram->title ?? $booking->serviceProgram->name }}
                            </div>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-gray-900">
                            {{ optional($booking->scheduled_at)->format('M j, Y g:i A') ?? '-' }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $statusCls }}">
                                {{ ucfirst(str_replace('_',' ', $statusKey)) }}
                            </span>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($booking->payment)
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $payCls }}">
                                    {{ ucfirst($booking->payment->status) }}
                                </span>
                            @else
                                <span class="text-sm text-gray-400">N/A</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <a href="{{ route('admin.bookings.show', $booking) }}"
                               class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                                View
                                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                            No bookings found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="border-t border-gray-200 px-5 py-4">
        {{ $bookings->links() }}
    </div>
</div>
@endsection
