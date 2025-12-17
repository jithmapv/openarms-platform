@extends('layouts.admin')

@section('title', 'Admin - Payments')

@section('content')
@php
    $oaPrimary = '#3FC787';

    $statusBadges = [
        'completed' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200',
        'pending'   => 'bg-amber-50 text-amber-800 ring-1 ring-amber-200',
        'failed'    => 'bg-rose-50 text-rose-700 ring-1 ring-rose-200',
        'refunded'  => 'bg-gray-100 text-gray-700 ring-1 ring-gray-200',
    ];

    $hasFilters = request('status') || request('refunded');
@endphp

{{-- Header --}}
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Payments</p>
        <h1 class="mt-1 text-2xl sm:text-3xl font-semibold text-gray-900">Payment Management</h1>
        <p class="mt-1 text-sm text-gray-500">
            Track revenue, refunds, and payment statuses across the platform.
        </p>
    </div>

    <div class="flex items-center gap-2">
        @if($hasFilters)
            <a href="{{ route('admin.payments.index') }}"
               class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Clear filters
            </a>
        @endif

        <a href="{{ route('admin.payments.refunds') }}"
           class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-white shadow-sm focus:outline-none focus:ring-4"
           style="background-color: {{ $oaPrimary }};"
           onmouseover="this.style.filter='brightness(0.95)'"
           onmouseout="this.style.filter='none'">
            View Refunds
        </a>
    </div>
</div>

{{-- Stats --}}
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
    <div class="rounded-2xl bg-emerald-50 p-5 ring-1 ring-emerald-200">
        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Total Revenue</p>
        <p class="mt-2 text-3xl font-semibold text-emerald-900">
            ${{ number_format($totalRevenue, 2) }}
        </p>
        <p class="mt-1 text-sm text-emerald-700">Completed payments</p>
    </div>

    <div class="rounded-2xl bg-rose-50 p-5 ring-1 ring-rose-200">
        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Total Refunded</p>
        <p class="mt-2 text-3xl font-semibold text-rose-900">
            ${{ number_format($totalRefunded, 2) }}
        </p>
        <p class="mt-1 text-sm text-rose-700">Refunded transactions</p>
    </div>

    <div class="rounded-2xl bg-amber-50 p-5 ring-1 ring-amber-200">
        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Pending Payments</p>
        <p class="mt-2 text-3xl font-semibold text-amber-900">
            {{ number_format($pendingPayments) }}
        </p>
        <p class="mt-1 text-sm text-amber-700">Awaiting completion</p>
    </div>
</div>

{{-- Filters --}}
<div class="mt-6 rounded-2xl border border-gray-200 bg-white shadow-sm">
    <div class="border-b border-gray-200 px-5 py-4">
        <h2 class="text-base font-semibold text-gray-900">Filters</h2>
        <p class="mt-1 text-sm text-gray-500">Refine payment records by status.</p>
    </div>

    <div class="p-5">
        <form method="GET" class="grid grid-cols-1 gap-4 md:grid-cols-12">
            <div class="md:col-span-4">
                <label class="mb-2 block text-sm font-medium text-gray-700">Status</label>
                <select name="status"
                        class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900
                               focus:border-emerald-300 focus:ring-4 focus:ring-emerald-100"
                        onchange="this.form.submit()">
                    <option value="">All</option>
                    @foreach(['pending','completed','failed','refunded'] as $s)
                        <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                            {{ ucfirst($s) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-4">
                <label class="mb-2 block text-sm font-medium text-gray-700">Refunded</label>
                <select name="refunded"
                        class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900
                               focus:border-emerald-300 focus:ring-4 focus:ring-emerald-100"
                        onchange="this.form.submit()">
                    <option value="">All</option>
                    <option value="1" {{ request('refunded') === '1' ? 'selected' : '' }}>
                        Refunded only
                    </option>
                </select>
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="mt-6 rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
    <div class="border-b border-gray-200 px-5 py-4">
        <h3 class="text-base font-semibold text-gray-900">Payments</h3>
        <p class="mt-1 text-sm text-gray-500">
            Showing {{ $payments->count() }} records on this page.
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Booking</th>
                    <th class="px-6 py-3">Patient</th>
                    <th class="px-6 py-3">Amount</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Date</th>
                    <th class="px-6 py-3">Refund</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($payments as $payment)
                    @php
                        $badge = $statusBadges[$payment->status] ?? 'bg-gray-100 text-gray-700 ring-1 ring-gray-200';
                    @endphp

                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900">#{{ $payment->id }}</td>

                        <td class="px-6 py-4">
                            <a href="{{ route('admin.bookings.show', $payment->booking) }}"
                               class="font-medium text-emerald-700 hover:underline">
                                Booking #{{ $payment->booking_id }}
                            </a>
                        </td>

                        <td class="px-6 py-4">{{ $payment->booking->patient->name }}</td>

                        <td class="px-6 py-4 font-semibold text-gray-900">
                            ${{ number_format($payment->amount, 2) }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-gray-700">
                            {{ $payment->created_at->format('M j, Y') }}
                        </td>

                        <td class="px-6 py-4">
                            @if($payment->refunded_at)
                                <span class="font-semibold text-rose-700">
                                    ${{ number_format($payment->refund_amount, 2) }}
                                </span>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            No payments found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="border-t border-gray-200 px-5 py-4">
        {{ $payments->links() }}
    </div>
</div>
@endsection
