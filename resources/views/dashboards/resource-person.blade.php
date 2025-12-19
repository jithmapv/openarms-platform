@php
    $oaPrimary = '#3FC787';

    // Optional stats (recommended to pass from controller)
    $stats = $stats ?? [];
    $upcomingSessions = (int)($stats['upcoming_sessions'] ?? 0);
    $totalBookings    = (int)($stats['total_bookings'] ?? 0);
    $activeServices   = (int)($stats['active_services'] ?? 0);

    $avgRating   = number_format((float)($profile->average_rating ?? 0), 1);
    $totalReviews = (int)($profile->total_reviews ?? 0);

    $status = $profile->verification_status?->value ?? 'pending';

    $toneMap = [
        'emerald' => ['bg' => 'rgba(63, 199, 135, 0.14)', 'fg' => $oaPrimary, 'ring' => 'ring-emerald-100'],
        'slate'   => ['bg' => 'rgba(15, 23, 42, 0.04)',   'fg' => '#0f172a',  'ring' => 'ring-slate-200'],
        'cyan'    => ['bg' => 'rgba(61, 199, 174, 0.14)', 'fg' => '#0b3f36',  'ring' => 'ring-emerald-100'],
        'rose'    => ['bg' => 'rgba(244, 63, 94, 0.10)',  'fg' => '#9f1239',  'ring' => 'ring-rose-100'],
    ];

    $statCards = [
        [
            'labelTop' => 'Upcoming',
            'label'    => 'Sessions',
            'value'    => $upcomingSessions,
            'href'     => route('resource-person.bookings.index'),
            'link'     => 'View schedule',
            'tone'     => 'emerald',
            'icon'     => 'calendar',
        ],
        [
            'labelTop' => 'Total',
            'label'    => 'Bookings',
            'value'    => $totalBookings,
            'href'     => route('resource-person.bookings.index'),
            'link'     => 'View history',
            'tone'     => 'slate',
            'icon'     => 'list',
        ],
        [
            'labelTop' => 'Active',
            'label'    => 'Services',
            'value'    => $activeServices,
            'href'     => route('resource-person.services.index'),
            'link'     => 'Manage services',
            'tone'     => 'cyan',
            'icon'     => 'briefcase',
        ],
        [
            'labelTop' => 'Average',
            'label'    => 'Rating',
            'value'    => "{$avgRating}★",
            'href'     => route('resource-person.bookings.index'),
            'link'     => $totalReviews > 0 ? "From {$totalReviews} review(s)" : 'No reviews yet',
            'tone'     => 'rose',
            'icon'     => 'star',
        ],
    ];

    $quickCards = [
        [
            'title' => 'Manage Services',
            'desc'  => 'Create and manage your service offerings and pricing.',
            'href'  => route('resource-person.services.index'),
            'cta'   => 'View services',
            'hint'  => null,
        ],
        [
            'title' => 'Set Availability',
            'desc'  => 'Configure your weekly schedule and time slots.',
            'href'  => route('resource-person.availability.index'),
            'cta'   => 'Manage availability',
            'hint'  => null,
        ],
        [
            'title' => 'My Bookings',
            'desc'  => 'View and manage client appointments.',
            'href'  => route('resource-person.bookings.index'),
            'cta'   => 'View bookings',
            'hint'  => null,
        ],
        [
            'title' => 'Google Calendar',
            'desc'  => 'Sync sessions and auto-create Google Meet links.',
            'href'  => $profile->google_access_token ? route('resource-person.google.disconnect') : route('resource-person.google.connect'),
            'cta'   => $profile->google_access_token ? 'Disconnect' : 'Connect now',
            'hint'  => $profile->google_access_token ? 'Connected' : null,
            'secondary' => $profile->google_access_token ? null : null,
        ],
    ];
@endphp

@extends('layouts.app')

@section('title', 'Resource Person Dashboard')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="mx-auto w-full max-w-[1600px] px-4 sm:px-6 lg:px-8 py-6 lg:py-8">

        {{-- Header --}}
        <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em]" style="color: {{ $oaPrimary }};">Professional</p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">Dashboard</h1>
                <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-600">
                    Welcome back, <span class="font-semibold text-slate-900">{{ $user->name }}</span>. Manage your services, availability, and bookings.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-3 py-1 text-xs text-gray-600 shadow-sm">
                    <span class="h-2 w-2 rounded-full" style="background-color: {{ $oaPrimary }};"></span>
                    System active
                </span>

                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-3 py-1 text-xs text-gray-700 shadow-sm hover:bg-gray-50">
                    Home <span class="text-gray-400">→</span>
                </a>
            </div>
        </div>

        {{-- Verification status (calm) --}}
        @if($status === 'pending')
            <section class="mb-6">
                <div class="rounded-2xl border border-amber-200 bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-semibold text-gray-900">Verification pending</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Your profile is under review. You can continue setting up services and availability.
                    </p>
                </div>
            </section>
        @elseif($status === 'rejected')
            <section class="mb-6">
                <div class="rounded-2xl border border-rose-200 bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-semibold text-gray-900">Verification rejected</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        {{ $profile->verification_notes }}
                    </p>
                </div>
            </section>
        @elseif($status === 'verified')
            <section class="mb-6">
                <div class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-semibold text-gray-900">Verified professional</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Your profile is live and visible to clients.
                    </p>
                </div>
            </section>
        @endif

        {{-- Stats --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach($statCards as $card)
                @php $tone = $toneMap[$card['tone']] ?? $toneMap['slate']; @endphp

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-wide text-gray-500">{{ $card['labelTop'] }}</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">{{ $card['label'] }}</p>
                            <p class="mt-4 text-3xl font-semibold tracking-tight text-gray-900">{{ $card['value'] }}</p>

                            <a href="{{ $card['href'] }}"
                               class="mt-3 inline-flex items-center text-xs font-semibold hover:underline"
                               style="color: {{ $oaPrimary }};">
                                {{ $card['link'] }} <span class="ml-1">→</span>
                            </a>
                        </div>

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl ring-1 {{ $tone['ring'] }}"
                             style="background-color: {{ $tone['bg'] }}; color: {{ $tone['fg'] }};">
                            @switch($card['icon'])
                                @case('calendar')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                @break
                                @case('list')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                                    </svg>
                                @break
                                @case('briefcase')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M10 6h4a2 2 0 012 2v1H8V8a2 2 0 012-2z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M6 10h12v9a2 2 0 01-2 2H8a2 2 0 01-2-2v-9z"/>
                                    </svg>
                                @break
                                @case('star')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l2.02 6.216a1 1 0 00.95.69h6.538c.969 0 1.371 1.24.588 1.81l-5.29 3.842a1 1 0 00-.364 1.118l2.02 6.216c.3.921-.755 1.688-1.54 1.118l-5.29-3.842a1 1 0 00-1.176 0l-5.29 3.842c-.784.57-1.838-.197-1.54-1.118l2.02-6.216a1 1 0 00-.364-1.118L.84 11.643c-.783-.57-.38-1.81.588-1.81h6.538a1 1 0 00.95-.69l2.02-6.216z"/>
                                    </svg>
                                @break
                            @endswitch
                        </div>
                    </div>
                </div>
            @endforeach
        </section>

        {{-- Quick actions --}}
        <section class="mt-10">
            <div class="mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Quick actions</h2>
                <p class="mt-1 text-sm text-gray-600">Jump to common professional workflows.</p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($quickCards as $card)
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="text-base font-semibold text-gray-900">{{ $card['title'] }}</h3>
                                <p class="mt-2 text-sm leading-6 text-gray-600">{{ $card['desc'] }}</p>
                            </div>

                            @if(!empty($card['hint']))
                                <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold ring-1"
                                      style="background-color: rgba(63, 199, 135, 0.12); color: {{ $oaPrimary }}; border-color: rgba(63, 199, 135, 0.22);">
                                    {{ $card['hint'] }}
                                </span>
                            @endif
                        </div>

                        <div class="mt-5 flex flex-wrap items-center gap-2">
                            @if($profile->google_access_token)
                                <a href="{{ route('resource-person.google.disconnect') }}"
                                   onclick="return confirm('Are you sure you want to disconnect Google Calendar?')"
                                   class="inline-flex items-center justify-center rounded-xl bg-white px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-200 hover:bg-gray-50">
                                    Disconnect
                                </a>
                            @endif

                            <a href="{{ $card['href'] }}"
                               class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-white"
                               style="background-color: {{ $oaPrimary }};">
                                {{ $card['cta'] }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($profile->verified_at)
                <p class="mt-6 text-xs text-gray-500">
                    Verified on {{ $profile->verified_at->format('M d, Y') }} • {{ $avgRating }}★ from {{ $totalReviews }} review(s)
                </p>
            @endif
        </section>

        <div class="h-6"></div>
    </div>
</div>
@endsection
