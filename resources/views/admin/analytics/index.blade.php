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
        'pending'   => 'bg-yellow-500',
        'confirmed' => 'bg-blue-600',
        'completed' => 'bg-emerald-600',
        'cancelled' => 'bg-red-600',
        'no_show'   => 'bg-gray-500',
    ];

    $modeBarColors = [
        'online'    => 'bg-blue-600',
        'in_person' => 'bg-emerald-600',
        'both'      => 'bg-purple-600',
    ];

    $statusBadges = [
        'pending'   => 'bg-yellow-100 text-yellow-800 ring-1 ring-yellow-200',
        'confirmed' => 'bg-blue-100 text-blue-800 ring-1 ring-blue-200',
        'completed' => 'bg-emerald-100 text-emerald-800 ring-1 ring-emerald-200',
        'cancelled' => 'bg-red-100 text-red-800 ring-1 ring-red-200',
        'no_show'   => 'bg-gray-100 text-gray-800 ring-1 ring-gray-200',
    ];
@endphp

<div class="min-h-screen bg-gray-50">
    {{-- Top Navbar --}}
    <nav class="fixed top-0 z-50 w-full border-b border-gray-200 bg-white/90 backdrop-blur">
        <div class="h-16 px-4 lg:px-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button type="button"
                        class="inline-flex items-center rounded-lg p-2 text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 lg:hidden"
                        data-drawer-target="oa-sidebar"
                        data-drawer-toggle="oa-sidebar"
                        aria-controls="oa-sidebar">
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                        <path clip-rule="evenodd" fill-rule="evenodd"
                              d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 5A.75.75 0 012.75 9h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 9.75zm0 5a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75a.75.75 0 01-.75-.75z"/>
                    </svg>
                </button>

                <a href="{{ url('/admin/dashboard') }}" class="flex items-center gap-2">
                    <span class="text-xl font-semibold tracking-tight" style="color: {{ $oaPrimary }};">OpenArms</span>
                    <span class="hidden sm:inline text-xs font-medium text-gray-500">Admin</span>
                </a>
            </div>

            <div class="flex items-center gap-2">
                <div class="hidden md:block">
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-4.35-4.35m1.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text"
                               class="block w-80 rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 pl-10 text-sm text-gray-900
                                      focus:border-emerald-300 focus:ring-4 focus:ring-emerald-100"
                               placeholder="Search...">
                    </div>
                </div>

                <button type="button"
                        class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-medium text-white shadow-sm focus:outline-none focus:ring-4"
                        style="background-color: {{ $oaPrimary }};"
                        onmouseover="this.style.filter='brightness(0.95)'"
                        onmouseout="this.style.filter='none'">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 10v6m0 0l-3-3m3 3l3-3M4 4h16"/>
                    </svg>
                    Export
                </button>

                <div class="hidden sm:flex items-center gap-2 rounded-lg px-2 py-1.5 hover:bg-gray-100">
                    <span class="text-sm font-medium text-gray-700">Admin</span>
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full text-white text-sm font-semibold"
                          style="background: linear-gradient(135deg, {{ $oa2 }}, {{ $oa4 }});">
                        A
                    </span>
                </div>
            </div>
        </div>
    </nav>

    {{-- Sidebar --}}
    <aside id="oa-sidebar"
           class="fixed left-0 top-0 z-40 h-screen w-72 -translate-x-full border-r border-gray-200 bg-white pt-16 transition-transform lg:translate-x-0"
           aria-label="Sidebar">
        <div class="h-full overflow-y-auto px-3 pb-4">
            <div class="px-2 pt-4 pb-2">
                <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Menu</p>
            </div>

            <ul class="space-y-1">
                <li>
                    <a href="{{ url('/admin/dashboard') }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"/>
                        </svg>
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="{{ url('/admin/analytics') }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-semibold text-gray-900"
                       style="background: rgba(63, 199, 135, 0.12);">
                        <svg class="h-5 w-5" style="color: {{ $oaPrimary }};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M11 3v18m4-13v13m4-8v8M7 9v12M3 13v8"/>
                        </svg>
                        Analytics
                        <span class="ml-auto inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium text-emerald-800"
                              style="background-color: rgba(63, 199, 135, 0.18);">
                            Live
                        </span>
                    </a>
                </li>

                <li>
                    <a href="{{ url('/admin/verifications') }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Verifications
                    </a>
                </li>

                <li>
                    <a href="{{ url('/admin/reports') }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Reports
                    </a>
                </li>
            </ul>

            <div class="mt-6 px-2">
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                    <p class="text-sm font-semibold text-gray-900">Need help?</p>
                    <p class="mt-1 text-sm text-gray-500">Check admin docs or contact support.</p>
                    <a href="#"
                       class="mt-3 inline-flex w-full items-center justify-center rounded-lg px-3 py-2 text-sm font-medium text-white"
                       style="background-color: {{ $oa2 }};">
                        Support
                    </a>
                </div>
            </div>
        </div>
    </aside>

    {{-- Main --}}
    <main class="pt-16 lg:ml-72">
        <div class="mx-auto w-full max-w-[1600px] px-4 sm:px-6 lg:px-8 py-6 lg:py-8">

            {{-- Header --}}
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Analytics</p>
                    <h1 class="mt-1 text-2xl sm:text-3xl font-semibold text-gray-900">Platform Overview</h1>
                    <p class="mt-1 text-sm text-gray-500">Usage, bookings, and service performance at a glance.</p>
                </div>

                <div class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-600 shadow-sm">
                    <span class="inline-block h-2 w-2 rounded-full" style="background-color: {{ $oaPrimary }};"></span>
                    Updated just now
                </div>
            </div>

            {{-- Stat cards --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @php
                    $statCard = "rounded-xl border border-gray-200 bg-white p-5 shadow-sm hover:shadow-md transition";
                @endphp

                <div class="{{ $statCard }}">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Users</p>
                            <p class="mt-2 text-3xl font-semibold text-gray-900">{{ number_format($stats['total_users']) }}</p>
                            <p class="mt-1 text-sm text-gray-500">
                                <span class="font-semibold text-gray-900">{{ number_format($stats['total_patients']) }}</span> Patients
                                <span class="mx-1 text-gray-300">•</span>
                                <span class="font-semibold text-gray-900">{{ number_format($stats['total_resource_persons']) }}</span> Professionals
                            </p>
                        </div>
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg"
                             style="background-color: rgba(63, 199, 135, 0.15); color: {{ $oaPrimary }};">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="{{ $statCard }}">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Verified Professionals</p>
                            <p class="mt-2 text-3xl font-semibold text-gray-900">{{ number_format($stats['verified_professionals']) }}</p>
                            @if (($stats['pending_verifications'] ?? 0) > 0)
                                <span class="mt-2 inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-orange-100 text-orange-800 ring-1 ring-orange-200">
                                    {{ number_format($stats['pending_verifications']) }} pending
                                </span>
                            @else
                                <p class="mt-1 text-sm text-gray-500">No pending verifications</p>
                            @endif
                        </div>
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg"
                             style="background-color: rgba(57, 172, 159, 0.15); color: {{ $oa1 }};">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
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
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg"
                             style="background-color: rgba(40, 193, 163, 0.15); color: {{ $oa3 }};">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="{{ $statCard }}">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Revenue</p>
                            <p class="mt-2 text-3xl font-semibold text-gray-900">${{ number_format($stats['total_revenue'], 2) }}</p>
                            <p class="mt-1 text-sm text-gray-500">From {{ number_format($stats['completed_bookings']) }} completed sessions</p>
                        </div>
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg"
                             style="background-color: rgba(61, 199, 174, 0.15); color: {{ $oa4 }};">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Two panels --}}
            <section class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
                <div class="rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-5 py-4">
                        <h3 class="text-base font-semibold text-gray-900">Booking Status Distribution</h3>
                        <p class="mt-1 text-sm text-gray-500">At-a-glance breakdown of booking outcomes.</p>
                    </div>
                    <div class="px-5 py-5 space-y-4">
                        @foreach ($bookingStatusDistribution as $status)
                            @php
                                $percentage = ($stats['total_bookings'] ?? 0) > 0 ? ($status->count / $stats['total_bookings']) * 100 : 0;
                                $key = $status->status->value;
                                $bar = $bookingBarColors[$key] ?? 'bg-gray-400';
                            @endphp
                            <div>
                                <div class="mb-2 flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-700 capitalize">{{ str_replace('_',' ', $key) }}</span>
                                    <span class="text-sm text-gray-500">{{ number_format($percentage, 1) }}%</span>
                                </div>
                                <div class="h-2.5 w-full rounded-full bg-gray-200">
                                    <div class="{{ $bar }} h-2.5 rounded-full" style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-5 py-4">
                        <h3 class="text-base font-semibold text-gray-900">Service Delivery Modes</h3>
                        <p class="mt-1 text-sm text-gray-500">How services are delivered across the platform.</p>
                    </div>
                    <div class="px-5 py-5 space-y-4">
                        @foreach ($deliveryModeDistribution as $mode)
                            @php
                                $percentage = ($stats['total_services'] ?? 0) > 0 ? ($mode->count / $stats['total_services']) * 100 : 0;
                                $key = $mode->delivery_mode->value;
                                $bar = $modeBarColors[$key] ?? 'bg-gray-400';
                            @endphp
                            <div>
                                <div class="mb-2 flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-700 capitalize">{{ str_replace('_',' ', $key) }}</span>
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
                <div class="rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-5 py-4">
                        <h3 class="text-base font-semibold text-gray-900">Top Service Programs</h3>
                        <p class="mt-1 text-sm text-gray-500">Sorted by total bookings.</p>
                    </div>
                    <div class="p-5">
                        @if ($topServices->isEmpty())
                            <div class="rounded-lg border border-gray-200 bg-gray-50 p-6 text-sm text-gray-600">No services available yet</div>
                        @else
                            <ul class="divide-y divide-gray-200">
                                @foreach ($topServices as $index => $service)
                                    <li class="flex items-center gap-4 py-4">
                                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-gray-100 text-sm font-semibold text-gray-700">
                                            {{ $index + 1 }}
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <p class="truncate text-sm font-semibold text-gray-900">{{ $service->title }}</p>
                                            <p class="mt-1 text-sm text-gray-500">${{ number_format($service->price, 2) }} · {{ $service->duration_minutes }} min</p>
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

                <div class="rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-5 py-4">
                        <h3 class="text-base font-semibold text-gray-900">Top Resource Persons</h3>
                        <p class="mt-1 text-sm text-gray-500">Sorted by completed bookings.</p>
                    </div>
                    <div class="p-5">
                        @if ($topResourcePersons->isEmpty())
                            <div class="rounded-lg border border-gray-200 bg-gray-50 p-6 text-sm text-gray-600">No resource persons available yet</div>
                        @else
                            <ul class="divide-y divide-gray-200">
                                @foreach ($topResourcePersons as $index => $resourcePerson)
                                    <li class="flex items-center gap-4 py-4">
                                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-gray-100 text-sm font-semibold text-gray-700">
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
            <section class="mt-6 rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-5 py-4">
                    <h3 class="text-base font-semibold text-gray-900">Recent Bookings</h3>
                    <p class="mt-1 text-sm text-gray-500">Latest activity (most recent first).</p>
                </div>

                @if ($recentBookings->isEmpty())
                    <div class="p-10 text-center text-sm text-gray-600">No bookings yet</div>
                @else
                    <div class="p-5">
                        <div class="overflow-x-auto rounded-lg border border-gray-200">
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
                                            <td class="px-5 py-3 whitespace-nowrap font-medium text-gray-900">{{ $booking->created_at->format('M d, Y') }}</td>
                                            <td class="px-5 py-3 whitespace-nowrap">{{ $booking->patient->name }}</td>
                                            <td class="px-5 py-3 whitespace-nowrap">{{ $booking->resourcePerson->name }}</td>
                                            <td class="px-5 py-3">
                                                <span class="block max-w-[520px] truncate">{{ \Illuminate\Support\Str::limit($booking->serviceProgram->title, 70) }}</span>
                                            </td>
                                            <td class="px-5 py-3">
                                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $badge }}">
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

            <div class="h-10"></div>
        </div>
    </main>
</div>
@endsection
