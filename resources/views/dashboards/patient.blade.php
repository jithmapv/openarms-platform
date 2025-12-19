@php
    $vm = view_contract(
        $vm ?? get_defined_vars(),
        required: ['user', 'profile', 'pendingReviews'],
        defaults: ['title' => 'Patient Dashboard'],
    );

    $oaPrimary = '#3FC787';

    $user = $vm['user'];
    $profile = $vm['profile'];
    $pendingReviews = $vm['pendingReviews'] ?? collect();

    // Optional stats (recommended to pass from controller)
    $stats = $vm['stats'] ?? [];
    $upcomingSessions = (int)($stats['upcoming_sessions'] ?? 0);
    $totalBookings    = (int)($stats['total_bookings'] ?? 0);

    $profilePct = $profile->profile_completed ? 100 : (int)($stats['profile_pct'] ?? 60);

    $statCards = [
        [
            'labelTop' => 'Upcoming',
            'label'    => 'Sessions',
            'value'    => $upcomingSessions,
            'href'     => route('patient.bookings.index'),
            'link'     => 'View schedule',
            'tone'     => 'emerald',
            'icon'     => 'calendar',
        ],
        [
            'labelTop' => 'Total',
            'label'    => 'Bookings',
            'value'    => $totalBookings,
            'href'     => route('patient.bookings.index'),
            'link'     => 'View history',
            'tone'     => 'slate',
            'icon'     => 'list',
        ],
        [
            'labelTop' => 'Pending',
            'label'    => 'Reviews',
            'value'    => (int)($pendingReviews?->count() ?? 0),
            'href'     => route('patient.bookings.index'),
            'link'     => 'Write reviews',
            'tone'     => 'cyan',
            'icon'     => 'star',
        ],
        [
            'labelTop' => 'Profile',
            'label'    => 'Completion',
            'value'    => $profilePct . '%',
            'href'     => route('patient.profile.edit'),
            'link'     => 'Update profile',
            'tone'     => 'rose',
            'icon'     => 'user',
        ],
    ];

    $toneMap = [
        'emerald' => ['bg' => 'rgba(63, 199, 135, 0.14)', 'fg' => $oaPrimary, 'ring' => 'ring-emerald-100'],
        'slate'   => ['bg' => 'rgba(15, 23, 42, 0.04)',   'fg' => '#0f172a',  'ring' => 'ring-slate-200'],
        'cyan'    => ['bg' => 'rgba(61, 199, 174, 0.14)', 'fg' => '#0b3f36',  'ring' => 'ring-emerald-100'],
        'rose'    => ['bg' => 'rgba(244, 63, 94, 0.10)',  'fg' => '#9f1239',  'ring' => 'ring-rose-100'],
    ];

    $quickCards = [
        [
            'title' => 'Find Professionals',
            'desc'  => 'Browse verified professionals and book a session that fits your schedule.',
            'href'  => route('search.professionals'),
            'cta'   => 'Browse directory',
            'hint'  => null,
        ],
        [
            'title' => 'My Bookings',
            'desc'  => 'View upcoming sessions, meeting links, and your session history.',
            'href'  => route('patient.bookings.index'),
            'cta'   => 'View bookings',
            'hint'  => null,
        ],
        [
            'title' => 'Profile & Preferences',
            'desc'  => 'Improve matches by keeping your profile details up to date.',
            'href'  => route('patient.profile.edit'),
            'cta'   => 'Edit profile',
            'hint'  => $profile->profile_completed ? 'Complete' : 'Action needed',
        ],
    ];
@endphp

@extends('layouts.app')

@section('title', $vm['title'])

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="mx-auto w-full max-w-[1600px] px-4 sm:px-6 lg:px-8 py-6 lg:py-8">

        {{-- Header --}}
        <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em]" style="color: {{ $oaPrimary }};">Patient</p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">Dashboard</h1>
                <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-600">
                    Welcome back, <span class="font-semibold text-slate-900">{{ $user->name }}</span>. Manage your bookings and find professionals.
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

        {{-- Calm alert: profile incomplete --}}
        @if(!$profile->profile_completed)
            <section class="mb-6">
                <div class="rounded-2xl border border-amber-200 bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-semibold text-gray-900">Complete your profile for better matches</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Add a few details so professionals can understand your needs before the first session.
                    </p>
                    <div class="mt-4">
                        <a href="{{ route('patient.profile.edit') }}"
                           class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-white"
                           style="background-color: {{ $oaPrimary }};">
                            Complete profile
                        </a>
                    </div>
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
                                @case('star')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l2.02 6.216a1 1 0 00.95.69h6.538c.969 0 1.371 1.24.588 1.81l-5.29 3.842a1 1 0 00-.364 1.118l2.02 6.216c.3.921-.755 1.688-1.54 1.118l-5.29-3.842a1 1 0 00-1.176 0l-5.29 3.842c-.784.57-1.838-.197-1.54-1.118l2.02-6.216a1 1 0 00-.364-1.118L.84 11.643c-.783-.57-.38-1.81.588-1.81h6.538a1 1 0 00.95-.69l2.02-6.216z"/>
                                    </svg>
                                @break
                                @case('user')
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M16 14a4 4 0 10-8 0m8 0a4 4 0 01-8 0m8 0v1a7 7 0 01-14 0v-1"/>
                                    </svg>
                                @break
                            @endswitch
                        </div>
                    </div>
                </div>
            @endforeach
        </section>

        {{-- Pending reviews --}}
        @if(($pendingReviews?->count() ?? 0) > 0)
            <section class="mt-6">
                <div class="rounded-2xl border border-blue-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900">Pending reviews</h3>
                            <p class="mt-1 text-sm text-gray-600">
                                You have <span class="font-semibold text-gray-900">{{ $pendingReviews->count() }}</span>
                                session(s) ready for feedback.
                            </p>
                        </div>

                        <span class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold ring-1"
                              style="background-color: rgba(59, 130, 246, 0.10); color: #1e40af; border-color: rgba(59, 130, 246, 0.18);">
                            Action needed
                        </span>
                    </div>

                    <div class="mt-4 grid gap-3">
                        @foreach($pendingReviews as $booking)
                            <div class="rounded-xl border border-gray-200 bg-white p-4">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">
                                            {{ $booking->serviceProgram->title }}
                                        </p>
                                        <p class="mt-1 text-sm text-gray-600">
                                            With {{ $booking->resourcePerson->name }} • {{ $booking->scheduled_at->format('M d, Y') }}
                                        </p>
                                    </div>

                                    <a href="{{ route('patient.bookings.review.create', $booking) }}"
                                       class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-white"
                                       style="background-color: {{ $oaPrimary }};">
                                        Write review
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('patient.bookings.index') }}"
                           class="inline-flex items-center text-xs font-semibold hover:underline"
                           style="color: {{ $oaPrimary }};">
                            View all bookings <span class="ml-1">→</span>
                        </a>
                    </div>
                </div>
            </section>
        @endif

        {{-- Quick actions --}}
        <section class="mt-10">
            <div class="mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Quick actions</h2>
                <p class="mt-1 text-sm text-gray-600">Common tasks you’ll use often.</p>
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

                        <div class="mt-5">
                            <a href="{{ $card['href'] }}"
                               class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold text-white"
                               style="background-color: {{ $oaPrimary }};">
                                {{ $card['cta'] }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <div class="h-6"></div>
    </div>
</div>
@endsection
